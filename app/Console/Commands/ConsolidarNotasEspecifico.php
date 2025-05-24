<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\NotasConsolidadorService;
use App\Modulos\Usuario\User;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Matricula\Matricula;
use Illuminate\Support\Facades\DB;
use App\Modulos\GruposAcademicos\GrupoAcademico;

class ConsolidarNotasEspecifico extends Command
{
    protected $signature = 'notas:consolidar-especifico 
                            {--vigencia=2024} 
                            {--periodo=1} 
                            {--grupo=}';

    protected $description = 'Calcula consolidado de notas por módulo para todos los estudiantes.';

    public function handle()
    {
        $vigencia = $this->option('vigencia');
        $periodo  = $this->option('periodo');
        $grupo    = $this->option('grupo');

        $this->info("🚀 Consolidando estudiantes del grupo $grupo - vigencia $vigencia - periodo $periodo...");

        $estadoAprobado = Configuracion::APROBADOMATRICULA;
        $servicio = new NotasConsolidadorService();

        $procesados = $saltados = $errores = 0;

        //$grupo_obj =GrupoAcademico::where('i_pk_id' , $grupo)->with('Grado')->first();
                
        //$this->line("🧑 Grado {$grupo_obj->Grado->i_pk_id}");

        Matricula::where('vc_year', $vigencia)
            ->where('i_estado', $estadoAprobado)
            //->where('i_pk_id', 4982)
            //->where('vc_grado', $grupo_obj->Grado->i_pk_id)
            ->chunk(50, function ($matriculas) use ($grupo, $vigencia, $periodo, $servicio, &$procesados, &$saltados, &$errores) {
                
                foreach ($matriculas as $matricula) {
                    $estudianteId = $matricula->i_fk_user_estudiante;
                     $this->line("🧑 Procesando estudiante ID {$estudianteId}");
                    // Verificar si pertenece al grupo solicitado
                 
                    $grupoAsignado = DB::table('tbl_grupo_usuario')
                        ->where('i_fk_id_usuario', $estudianteId)
                        ->where('i_vigengia', $vigencia)
                        ->whereNull('deleted_at')
                        ->value('i_fk_id_grupo'); // Retorna solo el id del grupo

                    if (!$grupoAsignado) {
                        $saltados++;
                        continue;
                    }

                    try {
                        $servicio->procesarEstudiante($estudianteId, $grupoAsignado, $vigencia, $periodo);
                        $procesados++;
                    } catch (\Throwable $e) {
                        $errores++;
                        \Log::error("[Consolidado] Error con estudiante {$estudianteId}: " . $e->getMessage());
                    }
                }

            });

        $this->info("✅ Consolidado finalizado.");
        $this->line("📊 Procesados: $procesados");
        $this->line("⏩ Saltados (fuera de grupo): $saltados");
        $this->line("❌ Errores: $errores");
    }
}
