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

        

        $modperiodos = ParametroDetalles::where('i_fk_id_padre',$periodo)->get()->pluck('i_pk_id')->toArray(); 
        sort($modperiodos);
	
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
            })->addColumn('M1', function ($row) use ($modperiodos,$periodo){
                $trabajos =Trabajo::with('notas')
                    ->where('i_fk_id_grupo' , $row['idgrupo'])
                    ->where('i_fk_id_asignatura' , $row['idasignatura'])
                    ->where('i_fk_id_modulo',$modperiodos[0])
                    ->get();
                    return '<a role="button" href="" class="ver_notas btn c-btn-border-1x c-btn-green-sharp"  data-modulo="'.$modperiodos[0].'" data-grupo="'.$row['idgrupo'].'" data-nomgrupo="'.$row['grupo'].'" data-asignatura="'.$row['idasignatura'].'" data-nomasignatura="'.$row['asignatura'].'" data-docente="'.$row['docente'].'"  data-periodo="'.$periodo.'"  title="ver evidencia"  data-target="#ver_notas" >'.count($trabajos).'</a>';                          
            })->addColumn('M2', function ($row) use ($modperiodos,$periodo){
                $trabajos =Trabajo::with('notas')
                    ->where('i_fk_id_grupo' , $row['idgrupo'])
                    ->where('i_fk_id_asignatura' , $row['idasignatura'])
                    ->where('i_fk_id_modulo',$modperiodos[1])
                    ->get();
                    return '<a role="button" href="" class="ver_notas btn c-btn-border-1x c-btn-green-sharp"  data-modulo="'.$modperiodos[1].'" data-grupo="'.$row['idgrupo'].'" data-nomgrupo="'.$row['grupo'].'" data-asignatura="'.$row['idasignatura'].'" data-nomasignatura="'.$row['asignatura'].'" data-docente="'.$row['docente'].'"  data-periodo="'.$periodo.'"  title="ver evidencia"  data-target="#ver_notas" >'.count($trabajos).'</a>';                              
            })->addColumn('M3', function ($row) use ($modperiodos,$periodo){
                $trabajos =Trabajo::with('notas')
                    ->where('i_fk_id_grupo' , $row['idgrupo'])
                    ->where('i_fk_id_asignatura' , $row['idasignatura'])
                    ->where('i_fk_id_modulo',$modperiodos[2])
                    ->get();
                return '<a role="button" href="" class="ver_notas btn c-btn-border-1x c-btn-green-sharp"  data-modulo="'.$modperiodos[2].'" data-grupo="'.$row['idgrupo'].'" data-nomgrupo="'.$row['grupo'].'" data-asignatura="'.$row['idasignatura'].'" data-nomasignatura="'.$row['asignatura'].'" data-docente="'.$row['docente'].'"  data-periodo="'.$periodo.'"  title="ver evidencia"  data-target="#ver_notas" >'.count($trabajos).'</a>';                
            })->addColumn('Periodo', function ($row) use ($modperiodos,$periodo){
                $trabajos =Trabajo::with('notas')
                    ->where('i_fk_id_grupo' , $row['idgrupo'])
                    ->where('i_fk_id_asignatura' , $row['idasignatura'])
                    ->whereIn('i_fk_id_modulo',$modperiodos)
                    ->get();
                return '<a role="button" href="" class="ver_notas btn green-sharp"  data-grupo="'.$row['idgrupo'].'" data-nomgrupo="'.$row['grupo'].'" data-asignatura="'.$row['idasignatura'].'"  data-nomasignatura="'.$row['asignatura'].'" data-docente="'.$row['docente'].'"  data-periodo="'.$periodo.'"  title="ver evidencia"  data-target="#ver_notas" >'.count($trabajos).'</a>';                
            })->rawColumns(['Periodo','M1','M2','M3'])->make(true);

    }

}
