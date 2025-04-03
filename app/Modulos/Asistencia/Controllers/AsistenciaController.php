<?php

namespace App\Modulos\Asistencia\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Modulos\Asignatura\Asignatura;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use App\Modulos\Horario\Horario;
use educando\usuario\User;
use Yajra\DataTables\DataTables;
use App\Modulos\Asistencia\Asistencia;
use Illuminate\Support\Carbon;
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\Estado\Estado;
use App\Modulos\Permiso\Permiso;
use App\Modulos\Configuracion\Configuracion;

class AsistenciaController extends Controller
{

	protected $parametrosRepository;

	public function __construct(
		ParametroDetalleRepository $configuracion
	){
        $this->parametrosRepository=$configuracion;
    }  

    public function inicio_asistencia_clase()
    {
        $id_docente=auth()->user()->id;
        //$asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$id_docente)->where('deleted_at' , null)->get();
		//$asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$id_docente)->where('deleted_at' , null)->get();
        //$grupos =collect([]);

        //foreach ($asignaturadocentegrupo as $key => $asignaturaGrupo) {
            //$grupos->push(GrupoAcademico::where('i_pk_id' , $asignaturaGrupo->i_fk_id_grupo)->first());

        //}


		$grupos = GrupoAcademico::where('i_estado', 1)->pluck('vc_grupo', 'i_pk_id')->toArray();

        $data = [

            'docente'=>$id_docente,
            'grupos'=>$grupos,

            'asignaturas'=>[]
        ]; 
        
        return view("material.sections.asistencia.asistencia_clase",$data);
    }

    public function inicio_inasistencias_estudiante()
    {
        $id_estudiante=auth()->user()->id;
		$vigenci = Configuracion::VIGENCIA_ACTUAL_NEW;
        $inasistencias= Asistencia::wherehas('grupo',function($query) use($vigenci){
            $query->where('vc_year',$vigenci);
        })->where('i_fk_id_estudiante' ,$id_estudiante )->where('deleted_at', null)->get();


        if($inasistencias->count()>0){

            foreach ($inasistencias as $key => $inasistencia) {

				if($inasistencia->grupo->vc_year == Configuracion::VIGENCIA_ACTUAL_NEW ){ 

					setlocale(LC_TIME,'es_ES');
					$meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
					$dias = array("Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo");
					$fecha = Carbon::parse($inasistencia->dt_fecha_inasistencia);
					$mes = $meses[($fecha->format('n')) - 1];
					$dia = $dias[($fecha->format('N')) - 1];
			
					$inasistencia->fecha = $dia.' '.$fecha->format('d') . ' de ' . $mes . ' de ' . $fecha->format('Y');
				
					// $fecha = Carbon::parse($inasistencia->dt_fecha_inasistencia);
					//$inasistencia->fecha =$fecha->formatLocalized('%A %d de %B del año %Y');
				
						if($inasistencia->tx_observacion === null){
							$inasistencia->tx_observacion = '';  
						}
						$inasistencia->asignatura=Asignatura::where('i_pk_id', $inasistencia->i_fk_id_asignatura)->first();
				}
			}
        }

        $estudiante=User::where('id',$id_estudiante)->first();
        $data=[
            'inasistencias'=>$inasistencias,
            'estudiante'=>$estudiante

        ];
        return view("material.sections.asistencia.estudiante.inasistencias_estudiante",$data);
    }


    public function obtener_asignaturas_por_grupo($idGrupo, $idDocente){
    	$asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$idDocente)->where('i_fk_id_grupo',$idGrupo)->where('deleted_at' , null)->get();
    	 $asignaturas = collect([]);
    	foreach ($asignaturadocentegrupo as $key => $asignaturaGrupo) {
    		$asignaturas->push(Asignatura::where('i_pk_id' ,$asignaturaGrupo->i_fk_id_asignatura )->first());
    	}
    	return response()->json($asignaturas);
    }


    public function obtener_tabla(Request $request) {
        	$docente=auth()->user()->id;
        	$date_act=date('l', strtotime($request->fecha));
			//dd($date_act);
			$listado = $this->busqueda_por_dia($date_act , $docente , $request->idGrupo , $request->idAsignatura);
			
        	foreach ($listado as $key => $elemento) {
        		$elemento->grupo=GrupoAcademico::where('i_pk_id' , $elemento->i_fk_id_grupo)->first();
        		$elemento->asignatura =Asignatura::where('i_pk_id' ,$elemento->i_fk_id_asignatura )->first();
        		$elemento->docente = User::where('id',$elemento->i_fk_id_docente)->first();
        		$elemento->fecha =$request->fecha;
        	}
			
			return Datatables::of($listado->sortBy('i_pk_id'))
            ->addColumn('grupo', function ($row) {
                return isset($row->grupo)? $row->grupo->vc_grupo
                :'Grupo sin nombre';
            })
            ->addColumn('asignatura', function ($row) {

                return isset($row->asignatura)? $row->asignatura->vc_nombre
                :'Asignatura sin nombre';
            })
            ->addColumn('fecha', function ($row) {
                return isset($row->fecha) ? $row->fecha :'sin fecha';
            })
            ->addColumn('docente', function ($row) {
                  return isset($row->docente->name)? $row->docente->name.' '.$row->docente->vc_primer_apellido
                :'docente sin nombre ';
            })->addColumn('listado', function ($row) {
            	$datos=[ $row->grupo->i_pk_id ,$row->asignatura->i_pk_id , $row->fecha , $row->grupo->vc_grupo];

                $datos_string = implode(",", $datos);
                $acciones = '
                <a role="button" href="" data-gram="' . $datos_string. '" class="btn btn-primary fa fa-eye"  title="listado" data-toggle="modal" data-target="#listar_estudiantes" ></a>';
                return $acciones;
            })->rawColumns(['listado'])->make(true);
        
    }


     public function obtener_tabla_estudiantes(Request $request) {
     	   $estudiantes =collect([]);


        	$grupousuarios=DB::table('tbl_grupo_usuario')->where('i_fk_id_grupo' , $request->idGrupo)->where('deleted_at', null)->get();
        	foreach ($grupousuarios as $key => $value) {

        		$inasistencias= Asistencia::where('i_fk_id_grupo' ,$request->idGrupo)->where('i_fk_id_asignatura' ,$request->idAsignatura)->where('dt_fecha_inasistencia', $request->fecha)->where('i_fk_id_docente', auth()->user()->id)->where('i_fk_id_estudiante',$value->i_fk_id_usuario)->where('deleted_at' , null)->first();
        	   $estudiante =User::where('id', $value->i_fk_id_usuario)->first();
        		
        		if($inasistencias === null){
        			$estudiante->inasistencia= 1;
        			$estudiante->justificacion=0;
        		    $estudiante->observacion=null;

        		}else{
        			$estudiante->inasistencia= 0;
                    if($inasistencias->i_estado_justificacion == 1){
                        $estudiante->justificacion=$inasistencias->i_estado_justificacion;
                        if($inasistencias->tx_observacion != null){
                        $estudiante->observacion=$inasistencias->tx_observacion;
                        }

                    }else{
                        $estudiante->justificacion = 0;

                    }
        			
        		}

        		$estudiantes->push($estudiante);
        	
        	}

         return Datatables::of($estudiantes->sortBy('id'))
            ->addColumn('estudiante', function ($row) {
                return $row->vc_primer_apellido . ' '. $row->name;
            })
            ->addColumn('check', function ($row) {
            	$estado ='';
            	     if($row->inasistencia === 1){
            	     	$check ='
                          <label class="mt-checkbox"> 
                           <input type="checkbox" id="'.$row->id.'" value="'.$row->id.'" name="'.$row->id.'" '.$estado.'   data-target="#check" data-rel="'.$row->i_pk_id.'">
                                <span></span>
                           </label>    
                             
                        ';
            	     }else{
                        $check ='
                          <label class="mt-checkbox"> 
                           <input type="checkbox" checked="checked" id="'.$row->id.'" value="'.$row->id.'" name="'.$row->id.'" '.$estado.'   data-target="#check" data-rel="'.$row->i_pk_id.'"disabled>
                                <span></span>
                           </label>    
                             
                        ';
            	     }
         			 
         		
               
                return $check;
           
            })->addColumn('justificacion', function ($row) {
            	if($row->justificacion === 0 ){
            		$justificacion ='
   
                	     <label class="mt-checkbox"> 
                           <input type="checkbox" id="j.'.$row->id.'" value="j.'.$row->id.'" name="j.'.$row->id.'"   data-target="#check" data-rel="'.$row->i_pk_id.'" >
                                <span></span>
                           </label> 
  
                        ';

            	}else{
            		$justificacion ='
   
                	     <label class="mt-checkbox"> 
                           <input type="checkbox" checked="checked"  id="j.'.$row->id.'" value="j.'.$row->id.'" name="j.'.$row->id.'"   data-target="#check" data-rel="'.$row->i_pk_id.'" >
                                <span></span>
                           </label> 
  
                        ';
            	}
                
                 return $justificacion;

            })->addColumn('observacion', function ($row) {
            	if($row->observacion === null){
            		 $observacion ='
   
                	     <textarea id="o'.$row->id.'" name="o'.$row->id.'" value="0"rows="2" cols="25"></textarea>  
                        ';
                 return $observacion;
            	}else{
            		 $observacion ='
   
                	     <textarea id="o'.$row->id.'" name="o'.$row->id.'" value="0"rows="2" cols="25">'.$row->observacion.'</textarea>  
                        ';
                 return $observacion;

            	}
               

            })->addColumn('eliminar', function ($row) {
                $acciones = '
                <a role="button" href="" data-gram="' . $row->id .'" class="delete btn btn-danger fa fa-trash"  title="Eliminar" data-toggle="modal" data-target="#eliminar_inasistencia" ></a>';
                return $acciones;
            })
			->rawColumns(['check' , 'justificacion' , 'observacion','eliminar'])->make(true);
        
    }


    public function busqueda_por_dia($date , $docente , $grupo , $asignatura){


    	switch($date){
    		case "Monday" :
    		 $asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$docente)->where('i_fk_id_grupo', $grupo)->where('i_fk_id_asignatura' ,$asignatura)->where('deleted_at' , null)->get();
    		 $Horario = Horario::where('i_fk_id_grupo' , $asignaturadocentegrupo->first()->i_fk_id_grupo)->where('i_fk_id_asignatura_lun' , $asignaturadocentegrupo->first()->i_fk_id_asignatura )->first();

    		 if($Horario != null){

    		 	return $asignaturadocentegrupo;
    		 }else{

    		 	$lista = collect([]);
    		 return $asignaturadocentegrupo;  //antes lista
    		 	
    		 }
    		 break;
    		case "Tuesday":

    		$asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$docente)->where('i_fk_id_grupo', $grupo)->where('i_fk_id_asignatura' ,$asignatura)->where('deleted_at' , null)->get();
    		 $Horario = Horario::where('i_fk_id_grupo' , $asignaturadocentegrupo->first()->i_fk_id_grupo)->where('i_fk_id_asignatura_mar' , $asignaturadocentegrupo->first()->i_fk_id_asignatura )->first();
    		 if($Horario != null){
    		 	return $asignaturadocentegrupo;
    		 }else{
    		 	$lista = collect([]);
    		 return $asignaturadocentegrupo;
    		 	
    		 }
    		 break;
    		case "Wednesday":
    		$asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$docente)->where('i_fk_id_grupo', $grupo)->where('i_fk_id_asignatura' ,$asignatura)->where('deleted_at' , null)->get();
    		 $Horario = Horario::where('i_fk_id_grupo' , $asignaturadocentegrupo->first()->i_fk_id_grupo)->where('i_fk_id_asignatura_mier' , $asignaturadocentegrupo->first()->i_fk_id_asignatura )->first();
    		 if($Horario!= null){
    		 	return $asignaturadocentegrupo;
    		 }else{
    		 	$lista = collect([]);
    		 return $asignaturadocentegrupo;
    		 	
    		 }
    		 break;
    		case "Thursday":
    		$asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$docente)->where('i_fk_id_grupo', $grupo)->where('i_fk_id_asignatura' ,$asignatura)->where('deleted_at' , null)->get();
    		 $Horario = Horario::where('i_fk_id_grupo' , $asignaturadocentegrupo->first()->i_fk_id_grupo)->where('i_fk_id_asignatura_jue' , $asignaturadocentegrupo->first()->i_fk_id_asignatura )->first();
    		 if($Horario!= null){
    		 	return $asignaturadocentegrupo;
    		 }else{
    		 	$lista = collect([]);
    		 return $asignaturadocentegrupo;
    		 	
    		 }
    		 break;
    		case "Friday":
    		$asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$docente)->where('i_fk_id_grupo', $grupo)->where('i_fk_id_asignatura' ,$asignatura)->where('deleted_at' , null)->get();
    		 $Horario = Horario::where('i_fk_id_grupo' , $asignaturadocentegrupo->first()->i_fk_id_grupo)->where('i_fk_id_asignatura_vie' , $asignaturadocentegrupo->first()->i_fk_id_asignatura )->first();
    		 if($Horario!= null){
    		 	return $asignaturadocentegrupo;
    		 }else{
    		 	$lista = collect([]);
    		 return $asignaturadocentegrupo;

    		 }
    		 break;
    		case "Saturday":
    		 $lista = collect([]);
    		 return $lista; 
    		 break;
    		case "Sunday":
    		 $lista = collect([]);
    		 return $lista; 
    		 break;
    	}
    }


    public function asignar_inasistencia(Request $request){
        $estudiantes_id = explode(",", $request['id_estudiantes']);
        $justificaciones_id=explode(",",$request['id_justificado']);
        $observaciones=explode("," ,$request['id_observacion']);
        $id_estado =0;

        if($request['id_estudiantes'] === null){
            $mensajes = [
                'message'=>'No se puede realizar la operacion',
                'title'=>'No selecciono ningun estudiante para registrar la inasistencia',
                'type'=>'error'
                     ];
            return $mensajes;
        }else{
        	foreach ($estudiantes_id as $key => $id) {

        		$bandera=false;
        		$observacion =null;
        		if($justificaciones_id != null){
        			foreach ($justificaciones_id as $key => $justificacion) {
        				if($justificacion === $id){
                            $id_estado = 1;
        					$bandera = true;
        				}
        			}

        		}

        		if($bandera === true){
        			if($observaciones != null){
        				foreach ($observaciones as $key => $observacion_r) {
        				$newobservacion=explode("." ,$observacion_r);
        					if($newobservacion[1] === $id){
        			
        						$observacion =$newobservacion[0];
        					}
        				}
        			}
        			
        			 $mensajes =$this->guardarInasistencia($request['id_grupo'] , $request['id_asignatura'] ,
        		 	  $request['fecha_inasistencia'] , $observacion , $id , $id_estado);
        	
         
        		}else{

        	   	 $mensajes =$this->guardarInasistencia($request['id_grupo'] , $request['id_asignatura'] ,
        		 $request['fecha_inasistencia'] , $observacion , $id , $id_estado);
   			}






        	}
        		
        	return $mensajes;


        }
        

        
    }


    public function guardarInasistencia($grupo, $asignatura, $fecha , $observacion , $id , $id_estado){
    	$now = new \DateTime();
    	$inasistencias= Asistencia::where('i_fk_id_grupo' ,$grupo)->where('i_fk_id_asignatura' ,$asignatura)->where('dt_fecha_inasistencia',$fecha)->where('i_fk_id_docente', auth()->user()->id)->where('i_fk_id_estudiante',$id)->where('deleted_at' , null)->first();
    			if($observacion === ''){
			        $observacion = null;
			        }
               if($inasistencias === null){
               	     $inasistencia= new Asistencia;
               		 $inasistencia->i_fk_id_grupo =intval($grupo);
                	 $inasistencia->i_fk_id_asignatura =intval($asignatura);
                     $inasistencia->i_fk_id_estudiante =$id;
                     $inasistencia->i_fk_id_docente =auth()->user()->id;
                     $inasistencia->dt_fecha_inasistencia =$fecha;
                     $inasistencia->tx_observacion =$observacion;
                     $inasistencia->created_at =$now;
                     $inasistencia->updated_at =$now;
                     $inasistencia->i_estado_justificacion =$id_estado;
                     $inasistencia->save();
                     $mensajes = [
                		'message'=>'Exito en la operacion',
                		'title'=>'Inasistencias registradas con Exito',
                		'type'=>'success'
                     ];
                    
                     return $mensajes;
               }else{

               	         $inasistencias->i_fk_id_grupo =intval($grupo);
                	     $inasistencias->i_fk_id_asignatura =intval($asignatura);
                         $inasistencias->i_fk_id_estudiante =$id;
                         $inasistencias->i_fk_id_docente =auth()->user()->id;
                         $inasistencias->dt_fecha_inasistencia =$fecha;
                         $inasistencias->tx_observacion =$observacion;
                         $inasistencias->updated_at =$now;
                         $inasistencias->i_estado_justificacion =$id_estado;
                         $inasistencias->save();
 						$mensajes = [
                		'message'=>'Exito en la operacion',
                		'title'=>'Datos guardados con Exito',
                		'type'=>'success'
                     ];
                     
                    return $mensajes;

               }
    }

	public function eliminarInasistencia($id, $asignatura, $fecha)
    {
		
		$inasistencia = Asistencia::where('i_fk_id_estudiante', $id)
						->where('i_fk_id_asignatura', $asignatura)
						->whereDate('dt_fecha_inasistencia',$fecha)
						->first();

		$inasistencia = $inasistencia->delete();
        $mensajes = [
            'message'=>'Exito en la operacion',
            'title'=>'Datos eliminados correctamente',
            'type'=>'success'
        ];

        return $mensajes;
            
    }

	public function consultar_horario(Request $request){
	
    	$docente=auth()->user()->id;
        $date_act=date('l', strtotime($request->fecha));	
		$listado = $this->busqueda_por_dia($date_act , $docente , $request->idGrupo , $request->idAsignatura);
		
		if($listado->count() != 0){

			$mensajes = [
				'message'=>'Exito en la operacion',
				'title'=>'Datos eliminados correctamente',
				'type'=>'success'
			];
	
			return $mensajes;

		}else{

			$mensajes = [
				'message'=>'Error',
				'title'=>'La asignatura seleccionada para la fecha dada, no se encuentra en el Horario',
				'type'=>'error'
			];
	
			return $mensajes;
		}

    }

	public function reporteInasistencias()
    {
		$data = [
            'years'  => $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'grados' => $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
        ]; 

        return view("material.sections.asistencia.reporte_solicitudes_inasistencias",$data);
    }

	public function obtenerTablaSolicitudes(Request $request){

		$date = Carbon::parse($request['inicio'])->format('Y-m-d');
		$dateFin = Carbon::parse($request['fin'])->format('Y-m-d');
		
		if ($request->idEstado == 1) {
			$solicitudesPermiso = Permiso::where('deleted_at', null)
								->where('i_aprobado', 1)
								->whereBetween('dt_fecha_permiso', array($date, $dateFin))
								->orderBy('dt_fecha_permiso', 'DESC')
								->with('estudiante' ,'asignatura' , 'modulo' , 'tipoPermiso')
								->get();
		}

		if ($request->idEstado == 2) {
			$solicitudesPermiso = Permiso::where('deleted_at', null)
								->where('i_aprobado', 2)
								->whereBetween('dt_fecha_permiso', array($date, $dateFin))
								->orderBy('dt_fecha_permiso', 'DESC')
								->with('estudiante' ,'asignatura' , 'modulo' , 'tipoPermiso')
								->get();
		}

		if ($request->idEstado == 3) {
			$solicitudesPermiso = Permiso::where('deleted_at', null)
								->where('i_aprobado', null)
								->whereBetween('dt_fecha_permiso', array($date, $dateFin))
								->orderBy('dt_fecha_permiso', 'DESC')
								->with('estudiante' ,'asignatura' , 'modulo' , 'tipoPermiso')
								->get();
		}

	   //dd($solicitudesPermiso);
  
		return Datatables::of($solicitudesPermiso->sortBy('i_pk_id'))
		   
		  ->addColumn('estudiante', function ($row) {
			 return isset($row->estudiante) ? $row->estudiante->vc_primer_apellido.' '.$row->estudiante->name :'sin nombre';

		   })->addColumn('grupo', function ($row) {

			   $grupousuario=DB::table('tbl_grupo_usuario')->where( 'i_fk_id_usuario', $row->i_fk_id_estudiante )->where('deleted_at' , null)->first();
			   $grupo=GrupoAcademico::where('i_pk_id',$grupousuario->i_fk_id_grupo)->first();

			 return isset($grupo) ? $grupo->vc_grupo : 'Sin grupo';
	   
			   
		   })->addColumn('asignatura', function ($row) {

	   
			   return isset($row->asignatura) ? $row->asignatura->vc_nombre : 'Sin asignatura';
	   
			   
		   })->addColumn('motivo', function ($row) {

				 return $row->vc_descripcion;
	   
			   
		   })
		   ->addColumn('modulo', function ($row) {

		  return isset($row->modulo) ? $row->modulo->vc_parametro_detalle : 'Sin modulo';
	   
			   
		   })->addColumn('tipo', function ($row) {
				return isset($row->tipoPermiso) ? $row->tipoPermiso->vc_parametro_detalle : 'Sin tipo permiso';
				 
		  
		   })->addColumn('fecha', function ($row ) {
			   return isset($row->dt_fecha_permiso)? $row->dt_fecha_permiso
			   :'Sin fecha';
		   })->addColumn('evidencia', function ($row) {
			  $evidencia =$row->vc_evidencia;
			  $path = url('storage/assets/evidenciasPermisos/'.$evidencia);

			  $acciones=' <a role="button" href="" data-boton="' .$path . '" id="visualizacion" class = "btn green btn-outline btn-xs" data-target="#visualizacion_acudiente" title="Visualizado" ><i class="fa fa-eye"></i>Ver</a>';

			  return $evidencia == null ? 'Sin evidencia' : $acciones;


		   })->addColumn('observacion', function ($row) {
			$observacion ='
				<textarea class="form-control observacion" id="o'.$row->i_pk_id.'" data-name="'.$row->i_pk_id.'" value="0"rows="2" cols="25"></textarea>';
			return $observacion;
		   })->addColumn('estado', function ($row) {
			
				if ($row->i_aprobado == 1) {
					$boton='
						<span class="label label-success">Aprobado</span>
					';
				}
				if ($row->i_aprobado == 2) {
					$boton='
					<span class="label label-danger">Rechazado</span>
					';
				}
				if ($row->i_aprobado == null) {
					$boton='
					<span class="label label-warning">Pendiente</span>
					';
				}
			   return $boton;
		   })->rawColumns(['evidencia', 'estado', 'observacion'])->make(true);

	}

}
