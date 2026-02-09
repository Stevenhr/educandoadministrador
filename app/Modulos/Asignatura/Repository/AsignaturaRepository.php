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
use Illuminate\Support\Facades\Auth;

class AsignaturaRepository implements AsignaturaInterface{

    public function crear($request){
        
        $modulo = new Asignatura;
        
        $modulo->vc_nombre = $request['vc_nombre'];
        $modulo->vc_descripcion = $request['vc_descripcion'];
        if (isset($request['i_estado'])) {
            $modulo->i_estado = 1;
        }else{
            $modulo->i_estado = 0;
        }
        $modulo->i_ser = $request['i_ser'];
        $modulo->i_saber = $request['i_saber'];
        $modulo->i_hacer = $request['i_hacer'];
        $modulo->i_vigencia = $request['i_vigencia'];
        $modulo->save();

        foreach ($request['i_fk_id_areas'] as $key => $id) {
                    
            $modulo->areas()->attach($id,[
                'i_fk_id_usu_accion'=> Auth::id()
            ]);
    
        }
                
        return $modulo;
            
    }

    public function actualizar($request, $id){

        $modulo = Asignatura::find($request['i_pk_id']);
        
        $modulo->vc_nombre = $request['vc_nombre'];
        $modulo->vc_descripcion = $request['vc_descripcion'];
        if (isset($request['i_estado'])) {
            $modulo->i_estado = 1;
        }else{
            $modulo->i_estado = 0;
        }
        $modulo->i_ser = $request['i_ser'];
        $modulo->i_saber = $request['i_saber'];
        $modulo->i_hacer = $request['i_hacer'];
        $modulo->i_vigencia = $request['i_vigencia'];
        $modulo->save();
        
        $modulo->areas()->detach();

        foreach ($request['i_fk_id_areas'] as $key => $id) {
            $modulo->areas()->attach($id,[
                'i_fk_id_usu_accion'=> Auth::id()
            ]);
    
        }
                
        return $modulo;

    }
    
    public function obtener($id, $relaciones = [])
	{
        $asignatura = Asignatura::find($id);

		if (count($relaciones))
            $asignatura->load($relaciones);

		return $asignatura;
	}
    
	public function eliminar($id){
        $asignatura = Asignatura::find($id);
        DB::table('tbl_dimensiones_areas_asignaturas')->where('i_fk_id_asignatura' , intval($id))->update(["deleted_at" => new \DateTime()]);
		return $asignatura->delete();
    }

    public function dataTable($relaciones = []){}

    public function procesar($asignaturas, $request){
        
    }
    public function obtenerTodo($relaciones = []){}
    
    
    public function obtenerAsignaturasGrupo($gradoId){

        $asignaturas = Asignatura::where('i_estado', 1)
        ->whereHas('grados', function ($q) use ($gradoId) {
            $q->where('tbl_parametros_detalles.i_pk_id', $gradoId);
        })->get();

        // Mapear al formato requerido
        $data = $asignaturas->map(function ($registro) {
            return [
                'id'   => $registro->i_pk_id,
                'text' => $registro->vc_nombre, // o vc_asignatura si esa es la columna real
            ];
        });

        return response()->json($data);
    }


    public function obtenerTablaAsignaturas($request){
    	//dd($request->idGrado);
    	//$asignaturas=Asignatura::where('deleted_at','2020-07-09')->get();
    	$asignaturas=Asignatura::where('i_pk_id', '!=', Configuracion::ID_DESCANSO)
                                 ->where('i_pk_id', '!=', Configuracion::ID_NA)
                                 ->where('i_vigencia', Configuracion::VIGENCIA_ACTUAL_NEW)
                                 ->where('i_estado', 1)
                                 ->get();
        // dd($asignaturas);
    	// $coleccion=collect([]);
        // $listado = collect([]);
    	foreach ($asignaturas as $key => $asignatura) {
    		$asignatura->grado=$request->idGrado;
            // ajustar la consulta de la tabla tbl_grados_asignatura y agrergar un where donde valide el año en el campo created_at para que solo traiga las asignaturas asignadas al grado en el año vigente, utiliza now() para obtener el año actual
            $asignaturasasignadas=DB::table('tbl_grados_asignatura')->where('i_fk_id_grado' , $request->idGrado)->where('i_fk_id_asignatura',$asignatura->i_pk_id)->where('deleted_at' , null)->whereYear('created_at', date('Y'))->first();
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

                 $estado='<span class="label label-danger" id="'.$row->i_pk_id.'_id_label_ok">Sin asignar </span>';
         
            	}else if($row->estado === 1){
            	 $estado ='<span class="label label-success" id="'.$row->i_pk_id.'_id_label_dele">Asignada</span>';
            	}

                return $estado;

            })->rawColumns(['check' , 'estado'])->make(true);

    }

    public function obtenerTablaAsignaturasGrupoDocente($request){

    	
        //$asignaturas=Asignatura::where('deleted_at','2020-07-09')->get();
        $grupo = GrupoAcademico::with('grado.asignaturas')->where('vc_year',$request->idvigencia)->find($request->idGrupo);
        
        if ($grupo){
            //asignaturas es una relacion pivote tbl_grados_asignatura debo filtrar por el campo created_at para traer solo las asignaturas del año vigente y validar que el campo deleted_at sea null para traer solo las asignaturas asignadas al grado que no han sido eliminadas, luego debo ordenar por el campo i_pk_id
            $data = $grupo->grado->asignaturas->where('i_vigencia',$request->idvigencia)->filter(function ($value, $key) {
            return $value->pivot->deleted_at === null && \Carbon\Carbon::parse($value->pivot->created_at)->year == date('Y');
        });
        }else{
            $data= collect([]);
        }


         return Datatables::of( $data->sortBy('i_pk_id'))
          ->addColumn('check', function ($row) use ($grupo){
                    
                $check ='
                          <label class="mt-checkbox"> 
                           <input type="checkbox" id="check #'.$row->i_pk_id.'" value="'.$row->i_pk_id.'"  name="check #'.$row->i_pk_id.'"  data-target="#check" data-grupo="'.$grupo->i_pk_id.'">
                                <span></span>
                           </label>    
                             
                        ';
                return $check;
        
         })    
         ->addColumn('grupo', function ($row) use ($grupo) {
                
                return $grupo->vc_grupo;
           
            })
            ->addColumn('nombre', function ($row) {
                return $row->vc_nombre;
            })
            ->addColumn('descripcion', function ($row) {
                return $row->vc_descripcion;

            })->addColumn('docente', function ($row) use ($grupo){
                $doc='';
                $usu_doc = $row->docentes->filter(function ($value, $key) use ($grupo){
                    return $value->pivot->i_fk_id_grupo === $grupo->i_pk_id;
                })->first();

                if($usu_doc)
                $doc = $usu_doc->full_name;

                return $doc;

            })->addColumn('ihs', function ($row) use ($grupo) {
                $ihs='';

                $usu_doc = $row->docentes->filter(function ($value, $key) use ($grupo){
                    return $value->pivot->i_fk_id_grupo === $grupo->i_pk_id;
                })->first();

                if($usu_doc)
                $ihs=$usu_doc->pivot->i_ihs;
            	
                return $ihs;

            })->addColumn('porcentaje', function ($row) use ($grupo){
                $porcentaje='';

                $usu_doc = $row->docentes->filter(function ($value, $key) use ($grupo){
                    return $value->pivot->i_fk_id_grupo === $grupo->i_pk_id;
                })->first();

                if($usu_doc)
                $porcentaje=$usu_doc->pivot->i_porcentaje;
            	
                return $porcentaje;
            })->addColumn('eliminar', function ($row) use ($grupo){
  
                $registro = DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_grupo', $grupo->i_pk_id)->where('i_fk_id_asignatura' , $row->i_pk_id)->first();
                $data =[($registro == null) ? 0 : $registro->i_pk_id ,$grupo->i_pk_id];
                $data_String= implode(',', $data);
                $estado='

                <a role="button" href="" data-accion="' . $data_String . '" class="delete btn btn-danger fa fa-trash"  title="Eliminar" data-toggle="modal" data-target="#eliminar_asociacion" ></a>';

                return $estado;


            })->rawColumns(['check' , 'eliminar'])->make(true);

    }


    public function asignarDocenteAsignaturagrupo($request){
        $now = new \DateTime();
        $asignaturas_id = explode(",", $request['id_asignaturas']);

            if($request['id_asignaturas'] === null){
               $mensajes = [
                   'message'=>'No se puede realizar la operacion',
                   'title'=>'No selecciono ninguna asignatura para asignar al grado',
                   'type'=>'error'
                        ];
               return $mensajes;
            }else{
                foreach ($asignaturas_id as $key => $id) {
                    

                    $asignatura= Asignatura::find($id);

                    $asignatura->docentes()->wherePivot('i_fk_id_grupo', $request['id_grupo'])->detach();
                    
                    $asignatura->docentes()->attach($request['docente'],[
                        'i_fk_id_grupo'=>$request['id_grupo'],
                        'i_ihs'=>$request['ihs'],
                        'i_porcentaje'=>$request['porcentaje'],
                        'i_fk_id_usu_accion'=> Auth::id()
                        ]);
    
                }
                $mensajes = [
                    'message'=>'Exito en la operacion',
                    'title'=>'Asignaturas asignadas correctamente',
                    'type'=>'success'
                            ];
    
                return $mensajes;
            }

    }
    public function eliminarAsignaturaDocente($id){
        $now = new \DateTime();
        if($id == 0 ){
            $mensajes = [
                    'message'=>'No existe registro para eliminar',
                    'title'=>'Lo sentimos',
                    'type'=>'info'
                     ];
                   return $mensajes;

        }else{
             $registro=DB::table('tbl_asignatura_docente_grupo')
            ->where('i_pk_id', $id)->first();
        if($registro->deleted_at === null){
            $registroEliminar= DB::table('tbl_asignatura_docente_grupo')
            ->where('i_pk_id', $id)
            ->update(['deleted_at' => $now]);


            if ($registroEliminar) {
              $mensajes = [
                     'message'=>'Exito en la operacion',
                        'title'=>'Datos eliminados correctamente',
                        'type'=>'success'
                             ];

                    return $mensajes;
            
             } else {
                    $mensajes = [
                    'message'=>'Ocurrio un problema al eliminar los datos ',
                    'title'=>'Lo sentimos',
                    'type'=>'error'
                     ];
                   return $mensajes;
           
             }
        }else{
            $mensajes = [
                    'message'=>'No existe registro para eliminar',
                    'title'=>'Lo sentimos',
                    'type'=>'info'
                     ];
                   return $mensajes; 

        }

        }
       

 
            
    }
    public function obtenerTablaAsignaturasAreas($request){

    	//dd($request->idGrado);
    	//$asignaturas=Asignatura::where('deleted_at','2020-07-09')->get();
        $asignaturas=Asignatura::with('areas')->where('i_estado',1)->where("i_vigencia","<>",2470)->get();
    	// $coleccion=collect([]);
        // $listado = collect([]);
        // dd($asignaturas);
         return Datatables::of($asignaturas->sortBy('i_pk_id'))
                ->addColumn('i_pk_id', function ($row) {
                    return $row->i_pk_id;
                })
                ->addColumn('asignatura', function ($row) {
                    return $row->vc_nombre;
                })
                ->addColumn('descripcion', function ($row) {
                    return $row->vc_descripcion;
                })
                ->addColumn('areas', function ($row) use ($asignaturas){
                    $asig = [];
                    if($row->areas){
                        foreach ($row->areas as $key => $value) {
                            $asig[] = $value->vc_parametro_detalle;
                        }
                    }
                    
                    return $asig;
    
                })
                ->addColumn('vigencia', function ($row) {
                    $vigencia='';
                    if($row->i_vigencia === 2471){
                        $vigencia= '2022';
                    }else{
                        $vigencia='N/A'; 
                    }
                    return $vigencia;
                })
                ->addColumn('ser', function ($row) {
                    return $row->i_ser.'%';
                })
                ->addColumn('saber', function ($row) {
                    return $row->i_saber.'%';
                })
                ->addColumn('hacer', function ($row) {
                    return $row->i_hacer.'%';
                })
                ->addColumn('editar', function ($row) {
                    $acciones = '
                    <a class="edit-modal btn btn-info fa fa-pencil" href="'.url('/obtenerGestionAsignaturas'.'/'.$row->i_pk_id) .'"></a>';
                    return $acciones;
                })
                ->addColumn('eliminar', function ($row) {
                    $acciones = '
                    <a role="button" href="" data-gram="' . $row->i_pk_id . '" class="delete btn btn-danger fa fa-trash"  title="Eliminar" data-toggle="modal" data-target="#eliminar_asignatura" ></a>';
                    return $acciones;
                })
                ->addColumn('i_estado', function ($row) {
                    $estado='';
                    if($row->i_estado === 1){
                        $estado='<span class="label label-success">Activo</span>';
                    

                    }else{
                    $estado='<span class="label label-danger">Inactivo</span>'; 

                    }
                    return $estado;
                })->rawColumns(['i_estado','editar', 'eliminar'])->make(true);


    }
            
}