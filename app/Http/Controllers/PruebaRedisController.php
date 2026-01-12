<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use App\Modulos\Nota\ConsolidadoNotaEspecifico;

class PruebaRedisController extends Controller
{
    /**
     * Ruta de prueba para Redis (boletín estudiante)
     */
    public function boletin($estudianteId, $periodoId, $vigencia)
    {
        $cacheKey = "boletin_estudiante_{$estudianteId}_periodo_{$periodoId}_vigencia_{$vigencia}";

        $boletin = Cache::tags([
            'boletines',
            "estudiante:{$estudianteId}",
            "periodo:{$periodoId}",
            "vigencia:{$vigencia}",
        ])->remember($cacheKey, now()->addMinutes(30), function () use ($estudianteId, $periodoId, $vigencia) {

            // 🔴 Esto SOLO se ejecuta si NO hay cache
            logger('🟥 CONSULTANDO BD PARA BOLETÍN', [
                'estudiante' => $estudianteId,
                'periodo' => $periodoId,
                'vigencia' => $vigencia,
            ]);

            return ConsolidadoNotaEspecifico::where('i_fk_id_estudiante', $estudianteId)
                ->where('i_fk_id_periodo', $periodoId)
                ->where('vc_year', $vigencia)
                ->orderBy('i_fk_id_asignatura')
                ->get();
        });

        return response()->json([
            'origen' => 'redis_si_no_ves_log_es_cache',
            'total_registros' => $boletin->count(),
            'data' => $boletin,
        ]);
    }
}
