<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\NotasConsolidadorService;
use App\Modulos\Usuario\User;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Matricula\Matricula;
use Illuminate\Support\Facades\DB;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use App\Services\NotasConsolidadorGeneralService;

class ConsolidarNotas extends Command
{
    protected $signature = 'notas:consolidar';

    protected $description = 'Consolida las notas de todos los estudiantes por grupo.';

    public function handle()
    {
        $this->info("Iniciando consolidación de notas...");

        // Usamos chunk para evitar sobrecargar la memoria
        GrupoAcademico::where('vc_year', 2674)
        //>where('i_pk_id', 147)
        ->where('i_estado', 1)
        ->get()
        ->each(function ($grupo) {
            $this->info("Procesando grupo: {$grupo->i_pk_id} - {$grupo->vc_grupo}");

            // Procesamos los estudiantes en chunks de 100
            $grupo->usuarios()->chunk(40, function ($usuarios) use ($grupo) {
                foreach ($usuarios as $usuario) {
                    try {
                        $this->line(" - Procesando estudiante: {$usuario->name} (ID: {$usuario->id})");
                        //ajustar parametros del metodo actualizarNotasEstudiante para que reciba el id del estudiante y el id del grupo.
                        $resultado = app(NotasConsolidadorGeneralService::class)
                            ->actualizarNotasEstudiante($usuario->id, $grupo->i_pk_id, 2674, 2521);

                        $this->info("   ✔ {$resultado}");
                    } catch (\Exception $e) {
                        $this->error("   ✖ Error con estudiante {$usuario->id}: " . $e->getMessage());
                        \Log::error("Error al procesar estudiante {$usuario->id} en grupo {$grupo->i_pk_id}: " . $e->getMessage());
                    }
                }
            });
        });

        $this->info("Consolidación de notas completada.");
    }
}
