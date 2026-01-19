<?php

namespace App\Jobs;

use App\Services\CalcularNotasAsignaturaService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
class CalcularNotasAsignaturaJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected  $periodo;
    protected  $grupo;
    protected  $asignatura;

    public function __construct( $periodo,  $grupo,  $asignatura)
    {
        $this->periodo = $periodo;
        $this->grupo = $grupo;
        $this->asignatura = $asignatura;
    }

    public function handle(CalcularNotasAsignaturaService $service)
    {
        Log::info('🟢 Job CalcularNotasAsignaturaJob ejecutándose', [
            'periodo' => $this->periodo,
            'grupo' => $this->grupo,
            'asignatura' => $this->asignatura,
        ]);

        $data = $service->ejecutar(
            $this->periodo,
            $this->grupo,
            $this->asignatura
        );

        $key = "notas:periodo:{$this->periodo}:grupo:{$this->grupo}:asignatura:{$this->asignatura}";

        Cache::forever($key, $data);
    }
}
