<?php

namespace App\Services;

use App\Modulos\GruposAcademicos\GrupoAcademico;
use  App\Modulos\Trabajo\Trabajo;
use App\Modulos\Parametrizable\ParametroDetalles;

class CalcularNotasAsignaturaService
{
    protected $registroTrabajos = [];

    public function ejecutar(int $periodo, int $grupo, int $asignatura)
    {
        // 1️⃣ Traer módulos del período
        $modulos = ParametroDetalles::where('i_fk_id_padre', $periodo)->get();

        // 2️⃣ Traer trabajos con TODO precargado
        $trabajos = Trabajo::with([
            'notas',
            'tipo',
            'modulo'
        ])
        ->where('i_fk_id_grupo', $grupo)
        ->where('i_estado', 1)
        ->where('i_fk_id_asignatura', $asignatura)
        ->get();

        
        // 3️⃣ Estudiantes del grupo
        $grupoModel = GrupoAcademico::with('usuarios')->findOrFail($grupo);

        // 4️⃣ Inicializar estructura base
        $data = [
            'meta' => [
                'grupo' => $grupoModel->vc_grupo ?? '',
                'asignatura' => $asignatura,
                'periodo' => $periodo
            ],
            'modulos' => [],
            'estudiantes' => [],
            'convenhtml' => ''
        ];

        // 5️⃣ Preparar módulos
        foreach ($modulos as $modulo) {
            $data['modulos'][$modulo->i_pk_id] = [
                'nombre' => $modulo->vc_parametro_detalle,
                'trabajos' => []
            ];
        }

        // 6️⃣ Registrar trabajos por módulo
        foreach ($trabajos as $trabajo) {
            $data['modulos'][$trabajo->i_fk_id_modulo]['trabajos'][$trabajo->i_pk_id] = [
                'tipo' => $trabajo->tipo->vc_codigo_interno ?? '',
                'nivelacion' => (bool) $trabajo->i_nivelacion
            ];
        }

        foreach ($modulos as $modulo) {

            $trabajosModulo = $trabajos->where('i_fk_id_modulo', $modulo->i_pk_id);

            if ($trabajosModulo->isEmpty()) {
                continue;
            }

            $data['convenhtml'] .= $this->generarConveniosModulo(
                $modulo->vc_parametro_detalle,
                $trabajosModulo
            );
        }

        // 7️⃣ Calcular notas por estudiante
        foreach ($grupoModel->usuarios as $estudiante) {
            $data['estudiantes'][$estudiante->id] = $this->calcularEstudiante(
                $estudiante,
                $trabajos,
                $modulos
            );
        }

        return $data;
    }

    /**
     * 🔢 Cálculo completo por estudiante
     */
    protected function calcularEstudiante($estudiante, $trabajos, $modulos)
    {
        $resultado = [
            'nombre' => $estudiante->FullApellidos,
            'trabajos' => [],
            'modulos' => [],
            'nota_periodo' => 0
        ];

        $sumaPeriodo = 0;
        $contPeriodo = 0;

        foreach ($modulos as $modulo) {

            $trabajosModulo = $trabajos->where('i_fk_id_modulo', $modulo->i_pk_id);

            foreach ($trabajosModulo as $trabajo) {

                $nota = $trabajo->notas
                    ->where('i_fk_id_usu_estudiante', $estudiante->id)
                    ->where('i_estado_aplicacion', '!=', 1)
                    ->last();

                $resultado['trabajos'][$trabajo->i_pk_id] =
                    $nota ? $nota->i_calificacion : null;
            }

            $notaNivelacion = null;
            // 🔹 GUARDAR NOTA POR TRABAJO (AQUÍ)
            foreach ($trabajosModulo as $trabajo) {

                if (!$trabajo->i_nivelacion) {
                    continue;
                }

                $nota = $trabajo->notas
                    ->where('i_fk_id_usu_estudiante', $estudiante->id)
                    ->where('i_estado_aplicacion', '!=', 1)
                    ->last();

                if ($nota && $nota->i_calificacion > 0) {
                    $notaNivelacion = $nota->i_calificacion;
                    break; // 👈 la nivelación manda
                }

                $resultado['trabajos'][$trabajo->i_pk_id] =
                    $nota ? $nota->i_calificacion : null;
            }

            if ($notaNivelacion !== null) {

                $modData = [
                    'promedios' => [
                        'SSer' => $notaNivelacion,
                        'SSa'  => $notaNivelacion,
                        'SH'   => $notaNivelacion
                    ],
                    'nota_modulo' => round($notaNivelacion, 2),
                    'es_nivelacion' => true 
                ];

            } else {
                // 🔹 3. Si no hay nivelación, cálculo normal
                $modData = $this->calcularModulo($estudiante, $trabajosModulo);
                $modData['es_nivelacion'] = false;
            }

            $resultado['modulos'][$modulo->i_pk_id] = $modData;

            if ($modData['nota_modulo'] > 0) {
                $sumaPeriodo += $modData['nota_modulo'];
                $contPeriodo++;
            }
        }

        $resultado['nota_periodo'] = $contPeriodo > 0
            ? round($sumaPeriodo / $contPeriodo, 2)
            : 0;

        return $resultado;
    }

    /**
     * 📊 Cálculo por módulo (SER / SAB / SAH)
     */
    protected function calcularModulo($estudiante, $trabajosModulo)
    {
        $tipos = [
            'SSer' => [],
            'SSa'  => [],
            'SH'   => []
        ];
        
       
        
        foreach ($trabajosModulo as $trabajo) {
            $nota = $trabajo->notas
                ->where('i_fk_id_usu_estudiante', $estudiante->id)
                ->where('i_estado_aplicacion', '!=', 1)
                ->last();

            $calificacion = $nota ? $nota->i_calificacion : null;

            // 🔹 2. Usar nota para promedios (igual que antes)
            if ($calificacion > 0) {
                $tipos[$trabajo->tipo->vc_codigo_interno][] = $calificacion;
            }
        }

       

        $promedios = [
            'SSer' => $this->promedio($tipos['SSer']),
            'SSa'  => $this->promedio($tipos['SSa']),
            'SH'   => $this->promedio($tipos['SH'])
        ];

        // Relleno inteligente
        $base = collect($promedios)
            ->filter(function ($v) {
                return $v > 0;
            })
            ->avg();

        $base = $base ? $base : 0;

        foreach ($promedios as $k => $v) {
            if ($v == 0) $promedios[$k] = $base;
        }

        $notaModulo =
            ($promedios['SSer'] * 0.30) +
            ($promedios['SSa']  * 0.40) +
            ($promedios['SH']   * 0.30);

        return [
            'promedios' => $promedios,
            'nota_modulo' => round($notaModulo, 2)
        ];
    }

    protected function promedio(array $valores)
    {
        return count($valores) > 0
            ? round(array_sum($valores) / count($valores), 2)
            : 0;
    }

    protected function generarConveniosModulo($moduloNombre, $trabajosModulo): string
    {
        $html = '<br><b>' . strtoupper($moduloNombre) . ':</b>';
        $html .= '<table class="table table-bordered table-sm">';
        $html .= '
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tipo</th>
                    <th>Nivelación</th>
                    <th>Tarea</th>
                    <th>Descripción</th>
                </tr>
            </thead>
            <tbody>
        ';

        foreach ($trabajosModulo as $trabajo) {

            $colorNivelacion = $trabajo->i_nivelacion ? 'background-color: #fff3cd;' : '';

            $html .= '<tr>';
            $html .= '<td>' . $trabajo->i_pk_id . '</td>';
            $html .= '<td>' . ($trabajo->tipo->vc_parametro_detalle ?? '') . '</td>';
            $html .= '<td style="'.$colorNivelacion.'">' . ($trabajo->i_nivelacion ? 'Sí' : 'No') . '</td>';
            $html .= '<td>' . $trabajo->vc_tarea . '</td>';
            $html .= '<td>' . $trabajo->tx_observacion . '</td>';
            $html .= '</tr>';
        }

        $html .= '</tbody></table>';

        return $html;
    }

}
