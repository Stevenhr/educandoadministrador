<?php

namespace App\Services;

use App\Modulos\Usuario\User;
use App\Modulos\Asignatura\Asignatura;
use App\Modulos\Nota\ConsolidadoNotaEspecifico;
use App\Modulos\Parametrizable\ParametroDetalles;
use App\Modulos\Configuracion\Configuracion;

class NotasConsolidadorService
{
    public function procesarEstudiante($estudianteId, $grupoId, $vigencia, $periodoId)
    {
        
        $estudiante = User::with([
            'matriculaEstudiante.grados.asignaturas'
        ])->findOrFail($estudianteId);


          
        $matricula = $estudiante->matriculaEstudiante()->where('vc_year', $vigencia)->first();
        if (!$matricula || !isset($matricula->grados)) {
            return null;
        }

        

        $modulosPeriodo = ParametroDetalles::where('i_fk_id_padre', $periodoId)->get();

        foreach ($matricula->grados->asignaturas->where('i_vigencia', $vigencia)->where('i_estado', '>=', 1) as $asignatura) {

           
            $trabajos = $asignatura->trabajos->where('i_fk_id_grupo', $grupoId)->where('i_nivelacion', 0);
 
            // Filtrar trabajos por módulos del periodo
            $trabajosPorModulo = $modulosPeriodo->flatMap(function ($modulo) use ($trabajos) {
                return $trabajos->where('i_fk_id_modulo', $modulo->i_pk_id);
            });


            $agrupadosPorModulo = $trabajosPorModulo->groupBy('i_fk_id_modulo');

            foreach ($agrupadosPorModulo as $moduloId => $trabajosModulo) {
                $moduloNombre = optional($trabajosModulo->first()->modulo)->vc_parametro_detalle ?? 'Sin módulo';

                $SERsum = $SABsum = $SAHsum = 0;
                $SERcount = $SABcount = $SAHcount = 0;

                foreach ($trabajosModulo as $trabajo) {
                    $nota = $trabajo->notas->where('i_fk_id_usu_estudiante', $estudiante->id)->last();

                    if (!$nota || $nota->i_estado_aplicacion == 1) {
                        continue;
                    }

                    $cal = $nota->i_calificacion;
                    if (is_null($cal) || $cal <= 0) {
                        $cal = 1;
                    }

                    $tipo = strtoupper($trabajo->tipo->vc_codigo_interno);
                    if ($tipo === 'SSER') {
                        $SERsum += $cal;
                        $SERcount++;
                    } elseif ($tipo === 'SSA') {
                        $SABsum += $cal;
                        $SABcount++;
                    } elseif ($tipo === 'SH') {
                        $SAHsum += $cal;
                        $SAHcount++;
                    }
                }

                $promSER = $SERcount > 0 ? round($SERsum / $SERcount, 1) : 0;
                $promSAB = $SABcount > 0 ? round($SABsum / $SABcount, 1) : 0;
                $promSAH = $SAHcount > 0 ? round($SAHsum / $SAHcount, 1) : 0;

                // Calcular promedio base
                $promedios = array_filter([$promSER, $promSAB, $promSAH], function ($v) {
                    return $v > 0;
                });

                $promedioBase = count($promedios) > 0 ? array_sum($promedios) / count($promedios) : 0;

                // Rellenar los ceros con el promedio base
                $promSER = ($promSER > 0) ? $promSER : $promedioBase;
                $promSAB = ($promSAB > 0) ? $promSAB : $promedioBase;
                $promSAH = ($promSAH > 0) ? $promSAH : $promedioBase;

                // Calcular ponderados
                $ponderadoSER = round($promSER * Configuracion::SER_PONDERADO / 100, 2);
                $ponderadoSAB = round($promSAB * Configuracion::SAB_PONDERADO / 100, 2);
                $ponderadoSAH = round($promSAH * Configuracion::SAH_PONDERADO / 100, 2);

                $totalPonderado = $ponderadoSER + $ponderadoSAB + $ponderadoSAH;

                // Guardar en la tabla
                ConsolidadoNotaEspecifico::updateOrCreate(
                    [
                        'i_fk_id_estudiante' => $estudiante->id,
                        'i_fk_id_grupo' => $grupoId,
                        'i_fk_id_periodo' => $periodoId,
                        'vc_year' => $vigencia,
                        'i_fk_id_asignatura' => $asignatura->i_pk_id,
                        'i_fk_id_modulo' => $moduloId,
                    ],
                    [
                        'vc_modulo' => $moduloNombre,
                        'd_ser' => $promSER,
                        'd_saber' => $promSAB,
                        'd_saberh' => $promSAH,
                        'd_promedio_total' => $totalPonderado,
                    ]
                );
            }
        }

        return true;
    }
}
