<?php

namespace App\Modulos\Sabana\Repository;

use App\Modulos\Sabana\Interfaces\SabanaInterface;
use Illuminate\Support\Facades\Cache;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Modulos\Usuario\User;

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


	
    public function data_asignatura_docente($grupo)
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

	
         return Datatables::of($grupo_asig_docente)
            ->addColumn('grupo', function ($row) {
                return $row['grupo'];
            })->addColumn('asignatura', function ($row) {
                return $row['asignatura'];
            })->addColumn('docente', function ($row) {
      
                return $row['docente'];
            })->addColumn('periodo', function ($row) {
                return '';                
            })->rawColumns([])->make(true);

    }

}
