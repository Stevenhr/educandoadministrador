<?php

namespace App\Modulos\Asignatura\Repository;

use App\Modulos\Asignatura\Repository\AsignaturaInterface;
use DB;
use educando\usuario\ParametroDetalles;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use educando\usuario\User;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Asignatura\Asignatura;

class AsignaturaRepository implements AsignaturaInterface{

    public function crear($data){}
	public function actualizar($request, $id){}
	public function obtener($id, $relaciones = []){}
	public function eliminar($id){}
    public function dataTable($relaciones = []){}
    public function procesar($modulo, $request){}
    public function obtenerTodo($relaciones = []){}


    public function obtenerTablaAsignaturas($request){

    	//dd($request->idGrado);
    	//$asignaturas=Asignatura::where('deleted_at','2020-07-09')->get();
    	$asignaturas=Asignatura::all();
    	 $coleccion=collect([]);
         $listado = collect([]);
    	foreach ($asignaturas as $key => $asignatura) {
            $asignaturasasignadas=DB::table('tbl_grados_asignatura')->where('i_fk_id_grado' , $request->idGrado)->where('i_fk_id_asignatura',$asignatura->i_pk_id)->where('deleted_at' , null)->first();
            if($asignaturasasignadas == null){
            	$listado=$coleccion->push($asignatura);
		        $listado->all();
            }

    	}

    	
         return Datatables::of($listado->sortBy('i_pk_id'))
         	->addColumn('check', function ($row) {
         		$estado="";
                $check ='<div class="mt-checkbox-list">
                          <label class="mt-checkbox"> 
                           <input type="checkbox" id="check #'.$row->i_pk_id.'" value="'.$row->i_pk_id.'" name="check #'.$row->i_pk_id.'" '.$estado.'   data-target="#check" data-rel="'.$row->i_pk_id.'">
                                                <span></span>
                           </label>    
                             <span class="label label-success" id="'.$row->i_pk_id.'_id_label_ok"></span>
                             <span class="label label-danger" id="'.$row->i_pk_id.'_id_label_dele"></span>
                          </div>';
                return $check;
           
            })
            ->addColumn('id', function ($row) {
            	return $row->i_pk_id;
            })
            ->addColumn('nombre', function ($row) {
                return $row->vc_nombre;
            })
            ->addColumn('descripcion', function ($row) {
                return $row->vc_descripcion;

            })->rawColumns(['check'])->make(true);

    }
    
}