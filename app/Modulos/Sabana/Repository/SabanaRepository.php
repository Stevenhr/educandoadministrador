<?php

namespace App\Modulos\Sabana\Repository;

use App\Modulos\Sabana\Interfaces\SabanaInterface;
use Illuminate\Support\Facades\Cache;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Modulos\Usuario\User;
use educando\usuario\ParametroDetalles;
use  App\Modulos\Trabajo\Trabajo;


class SabanaRepository implements SabanaInterface
{
	public function __construct(){}
	public function crear($data){}
	public function dataTable($relaciones=[]){}
	public function show($relaciones=[]){}
	public function actualizar($request, $id){}
	public function obtener($id, $relaciones = []){}
	public function eliminar($id){}
	public function obtenerTodo( $relaciones = []){}
	public function obtenerTabla($request){}


	
    public function data_asignatura_docente($grupo,$periodo)
    {

		$grupo_asig_docente = [];
        foreach ($grupo->asignaturas as $key => $asignatura) {
            $user = User::find($asignatura->pivot->i_fk_id_docente);
            $grupo_asig_docente[] = [
                'grupo'=>$grupo->vc_grupo,
                'idgrupo'=>$grupo->i_pk_id,
                'asignatura'=>$asignatura->vc_nombre,
                'idasignatura'=>$asignatura->i_pk_id,
                'docente'=>$user->FullApellidos,
                'iddocente'=>$asignatura->pivot->i_fk_id_docente,
            ];
        }

        $modperiodos = ParametroDetalles::where('i_fk_id_padre', $periodo)
        ->orderBy('i_pk_id', 'asc')
        ->pluck('i_pk_id')
        ->toArray();
        
        $resumen = $this->resumenAsignaturasPorGrupo($grupo->i_pk_id, $periodo);
       

         return Datatables::of($grupo_asig_docente)
            ->addColumn('grupo', function ($row) {
                return $row['grupo'];
            })->addColumn('asignatura', function ($row) {
                return $row['asignatura'];
            })->addColumn('docente', function ($row) {
                return $row['docente'];
            })->addColumn('periodo', function ($row) use ($periodo){
                $parametro = ParametroDetalles::find($periodo);
                return $parametro->vc_parametro_detalle;
            })->addColumn('M1', function ($row) use ($resumen,$modperiodos,$periodo){
                $modulosAsignatura = $resumen[$row['idasignatura']] ?? collect();
                $total = $modulosAsignatura[$modperiodos[0]] ?? 0;
                    return '<a role="button" href="" class="ver_notas btn c-btn-border-1x c-btn-green-sharp"  data-modulo="'.$modperiodos[0].'" data-grupo="'.$row['idgrupo'].'" data-nomgrupo="'.$row['grupo'].'" data-asignatura="'.$row['idasignatura'].'" data-nomasignatura="'.$row['asignatura'].'" data-docente="'.$row['docente'].'"  data-periodo="'.$periodo.'"  title="ver evidencia"  data-target="#ver_notas" >'.$total.'</a>';                          
            })->addColumn('M2', function ($row) use ($resumen,$modperiodos,$periodo){
                $modulosAsignatura = $resumen[$row['idasignatura']] ?? collect();
                $total =  $modulosAsignatura[$modperiodos[1]] ?? 0;
                    return '<a role="button" href="" class="ver_notas btn c-btn-border-1x c-btn-green-sharp"  data-modulo="'.$modperiodos[1].'" data-grupo="'.$row['idgrupo'].'" data-nomgrupo="'.$row['grupo'].'" data-asignatura="'.$row['idasignatura'].'" data-nomasignatura="'.$row['asignatura'].'" data-docente="'.$row['docente'].'"  data-periodo="'.$periodo.'"  title="ver evidencia"  data-target="#ver_notas" >'.$total.'</a>';                              
            })->addColumn('M3', function ($row) use ($resumen,$modperiodos,$periodo){
                $modulosAsignatura = $resumen[$row['idasignatura']] ?? collect();
                $total =  $modulosAsignatura[$modperiodos[2]] ?? 0;
                    return '<a role="button" href="" class="ver_notas btn c-btn-border-1x c-btn-green-sharp"  data-modulo="'.$modperiodos[2].'" data-grupo="'.$row['idgrupo'].'" data-nomgrupo="'.$row['grupo'].'" data-asignatura="'.$row['idasignatura'].'" data-nomasignatura="'.$row['asignatura'].'" data-docente="'.$row['docente'].'"  data-periodo="'.$periodo.'"  title="ver evidencia"  data-target="#ver_notas" >'.$total.'</a>';                
            })->addColumn('Periodo', function ($row) use ($resumen,$modperiodos,$periodo){
                $modulosAsignatura = $resumen[$row['idasignatura']] ?? collect();
                $total = $modulosAsignatura->sum();
                    return '<a role="button" href="" class="ver_notas btn green-sharp"  data-grupo="'.$row['idgrupo'].'" data-nomgrupo="'.$row['grupo'].'" data-asignatura="'.$row['idasignatura'].'"  data-nomasignatura="'.$row['asignatura'].'" data-docente="'.$row['docente'].'"  data-periodo="'.$periodo.'"  title="ver evidencia"  data-target="#ver_notas" >'.$total.'</a>';                
            })->rawColumns(['Periodo','M1','M2','M3'])->make(true);

    }

    public function resumenAsignaturasPorGrupo($grupoId, $periodoId)
    {
        $cacheKey = "grupo:{$grupoId}:periodo:{$periodoId}:asignaturas_resumen";

        return Cache::tags([
            "grupo_{$grupoId}",
            "periodo_{$periodoId}",
        ])->remember($cacheKey, now()->addMinutes(10), function () use ($grupoId, $periodoId) {

            logger('🟥 CONSULTANDO BD RESUMEN ASIGNATURAS');

            $modulos = ParametroDetalles::where('i_fk_id_padre', $periodoId)
                ->pluck('i_pk_id');

            return DB::table('tbl_trabajos')
                ->select(
                    'i_fk_id_asignatura',
                    'i_fk_id_modulo',
                    DB::raw('COUNT(*) as total')
                )
                ->where('i_fk_id_grupo', $grupoId)
                ->whereNull('deleted_at')
                ->whereIn('i_fk_id_modulo', $modulos)
                ->groupBy('i_fk_id_asignatura', 'i_fk_id_modulo')
                ->get()
                ->groupBy('i_fk_id_asignatura')
                ->map(function ($items) {
                    // 👇 aquí queda modulo => total
                    return $items->pluck('total', 'i_fk_id_modulo');
                });
        });
    }

}
