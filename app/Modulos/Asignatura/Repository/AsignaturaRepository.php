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
use App\Modulos\GruposAcademicos\GrupoAcademico;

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
    	// $coleccion=collect([]);
        // $listado = collect([]);
    	foreach ($asignaturas as $key => $asignatura) {
    		$asignatura->grado=$request->idGrado;
            $asignaturasasignadas=DB::table('tbl_grados_asignatura')->where('i_fk_id_grado' , $request->idGrado)->where('i_fk_id_asignatura',$asignatura->i_pk_id)->where('deleted_at' , null)->first();
            if($asignaturasasignadas == null){
            	$asignatura->estado=0;
            	//$listado=$coleccion->push($asignatura);
		        //$listado->all();
            }else{
            	$asignatura->estado=1;
            }

    	}

   
         return Datatables::of($asignaturas->sortBy('i_pk_id'))
         	->addColumn('check', function ($row) {
         		$estado="";
         		if($row->estado === 0){
         			 $check ='
                          <label class="mt-checkbox"> 
                           <input type="checkbox" id="check #'.$row->i_pk_id.'" value="'.$row->i_pk_id.'" name="check #'.$row->i_pk_id.'" '.$estado.'   data-target="#check" data-rel="'.$row->i_pk_id.'">
                                <span></span>
                           </label>    
                             
                        ';
         		}else if($row->estado === 1){
         			/* $check ='<div class="mt-checkbox-list" disabled>
                          <label class="mt-checkbox"> 
                           <input type="checkbox" id="check #'.$row->i_pk_id.'" value="'.$row->i_pk_id.'" name="check #'.$row->i_pk_id.'" '.$estado.'   data-target="#check" data-rel="'.$row->i_pk_id.' "  disabled>
                                                <span class="label label-danger"></span>
                           </label>    
                             <span class="label label-success" id="'.$row->i_pk_id.'_id_label_ok"></span>
                             <span class="label label-danger" id="'.$row->i_pk_id.'_id_label_dele"></span>
                          </div>';*/
                         	 //$check='DISABLED';
                $datos=[ $row->grado ,$row->i_pk_id ];
            	$datos_string = implode(",", $datos);
                          $check ='
                <a role="button" href="" data-g="' . $datos_string. '" class="delete btn btn-danger fa fa-trash"  title="Eliminar" data-toggle="modal" data-target="#eliminar_asignatura" ></a>';

         		}
               
                return $check;
           
            })
            ->addColumn('nombre', function ($row) {
                return $row->vc_nombre;
            })
            ->addColumn('descripcion', function ($row) {
                return $row->vc_descripcion;

            })->addColumn('estado', function ($row) {
            	if($row->estado === 0){

                 $estado='<span class="label label-success" id="'.$row->i_pk_id.'_id_label_ok">Sin asignar </span>';
         
            	}else if($row->estado === 1){
            	 $estado ='<span class="label label-default" id="'.$row->i_pk_id.'_id_label_dele">Asignada</span>';
            	}

                return $estado;

            })->rawColumns(['check' , 'estado'])->make(true);

    }

    public function obtenerTablaAsignaturasGrupoDocente($request){

    	//dd($request->idGrado);
        //$asignaturas=Asignatura::where('deleted_at','2020-07-09')->get();
        $grupo = GrupoAcademico::with('grado.asignaturas')->find($request->idGrupo);
   
         return Datatables::of($grupo->grado->asignaturas->sortBy('i_pk_id'))
         	->addColumn('check', function ($row) {
               
                 $estado="";
                 $check ="";
         		if($row->estado === 0){
         			 $check ='
                          <label class="mt-checkbox"> 
                           <input type="checkbox" id="check #'.$row->i_pk_id.'" value="'.$row->i_pk_id.'" name="check #'.$row->i_pk_id.'" '.$estado.'   data-target="#check" data-rel="'.$row->i_pk_id.'">
                                <span></span>
                           </label>    
                             
                        ';
         		}else if($row->estado === 1){
         			/* $check ='<div class="mt-checkbox-list" disabled>
                          <label class="mt-checkbox"> 
                           <input type="checkbox" id="check #'.$row->i_pk_id.'" value="'.$row->i_pk_id.'" name="check #'.$row->i_pk_id.'" '.$estado.'   data-target="#check" data-rel="'.$row->i_pk_id.' "  disabled>
                                                <span class="label label-danger"></span>
                           </label>    
                             <span class="label label-success" id="'.$row->i_pk_id.'_id_label_ok"></span>
                             <span class="label label-danger" id="'.$row->i_pk_id.'_id_label_dele"></span>
                          </div>';*/
                         	 //$check='DISABLED';
                $datos=[ $row->grado ,$row->i_pk_id ];
            	$datos_string = implode(",", $datos);
                          $check ='
                <a role="button" href="" data-g="' . $datos_string. '" class="delete btn btn-danger fa fa-trash"  title="Eliminar" data-toggle="modal" data-target="#eliminar_asignatura" ></a>';

         		}
               
                return $check;
           
            })
            ->addColumn('nombre', function ($row) {
                return $row->vc_nombre;
            })
            ->addColumn('descripcion', function ($row) {
                return $row->vc_descripcion;

            })->addColumn('estado', function ($row) {
                $estado='';
            	if($row->estado === 0){

                 $estado='<span class="label label-success" id="'.$row->i_pk_id.'_id_label_ok">Sin asignar </span>';
         
            	}else if($row->estado === 1){
            	 $estado ='<span class="label label-default" id="'.$row->i_pk_id.'_id_label_dele">Asignada</span>';
            	}

                return $estado;

            })->rawColumns(['check' , 'estado'])->make(true);

    }
    
}