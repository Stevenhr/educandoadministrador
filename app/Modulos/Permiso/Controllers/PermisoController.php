<?php

namespace App\Modulos\Permiso\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\Estado\Estado;
use educando\usuario\User;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Asignatura\Asignatura;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use DB;
use App\Modulos\Permiso\Permiso;
use Yajra\DataTables\DataTables;
use App\Modulos\Horario\Horario;

class PermisoController extends Controller
{


	public function __construct(ParametroDetalleRepository $configuracion){
        $this->parametrosRepository=$configuracion;

    }


    public function inicio_gestion_permisos()
    {

    			$estudiantes=collect([]);
    			$acudiente=auth()->user()->id;
                $aprobacionMatricula = Configuracion::APROBADOMATRICULA;
                $matriculasAcudiente = Matricula::where('i_fk_id_user',$acudiente)
                ->where('i_estado', $aprobacionMatricula)
                ->with('matriculaDatos')->get();

                foreach ($matriculasAcudiente as $key => $matricula) {
                    $matricula->usuario =User::where('id' , $matricula->i_fk_user_estudiante)->first();
                    if($matricula->usuario != null){
                        $estudiantes->push($matricula->usuario);
                    }
                }

                $estudiantes->each(function($estudiante){
                	$estudiante->nombre= $estudiante->name.' '.$estudiante->vc_primer_apellido;

                });
                

       		$data =[
        		 'estudiantes'=>$estudiantes->pluck('nombre' , 'id')->toArray(),
        		 'tiposPermiso'=>$this->parametrosRepository->obtenerParametro(Estado::TIPO_PERMISO),
                 'modulos'=>$this->parametrosRepository->obtenerParametro(Estado::MODULOS),
                 'asignaturas'=>[]
            ];

        return view("material.sections.permisos-inasistencias.gestion-permisos", $data);
    }

     public function obtenerAsignaturasEstudiante(Request $request)
    {

    	/*$grupousuario=DB::table('tbl_grupo_usuario')->where( 'i_fk_id_usuario', $request['estudiante'] )->where('deleted_at' , null)->first();
    	$grupo=GrupoAcademico::where('i_pk_id',$grupousuario->i_fk_id_grupo)->first();

    	$asignaturasGrado=DB::table('tbl_grados_asignatura')->where('i_fk_id_grado',$grupo->grado->i_pk_id)->where('deleted_at' , null)->get();

        

    	$asignaturas = collect([]);
    	foreach ($asignaturasGrado as $key => $asignaturaGrado) {
    		$asignaturas->push(Asignatura::where('i_pk_id' ,$asignaturaGrado->i_fk_id_asignatura )->first());
    	}

    	$date_act=date('l', strtotime($request->fecha));
		$listado = $this->busqueda_por_dia($date_act ,  $grupo->i_pk_id , $asignaturas);*/
		$vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;

		$listado = Asignatura::where('i_pk_id','!=',Configuracion::ID_DESCANSO)
								->where('i_pk_id', '!=', Configuracion::ID_NA)
								->where('deleted_at' , null)
								->where('i_vigencia', $vigenciaActual)
								->get();

        return response()->json([
            'asignaturas' => $listado
        ]);

    }



    public function crear(Request $request){
		
    	$asignaturas =$request['asignaturas'];

    	foreach ($asignaturas as $key => $asignatura) {

    		$grupousuario=DB::table('tbl_grupo_usuario')->where( 'i_fk_id_usuario', $request['estudiante'] )->where('deleted_at' , null)->first();
    		$grupo=GrupoAcademico::where('i_pk_id',$grupousuario->i_fk_id_grupo)->first();
            $asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->
            where('i_fk_id_asignatura',$asignatura)->where('i_fk_id_grupo' , $grupo->i_pk_id)->where('i_estado_temp', 0)->where('deleted_at' , null)->first();
			//dd($asignaturadocentegrupo);
            if($asignaturadocentegrupo != null){
				
		            $permiso = new Permiso;

		    		if(isset($request['archivo']) ){
				        if($request['archivo'] != null && $request['archivo'] != ''){

				        	if($key == 0){
					        $file = $request['archivo'];
					        $nombre = $this->generateRandomString(20,$request['fecha'],$request['estudiante']  ).".".$file->clientExtension();


					        \Storage::disk('evidenciasPermisos')->put($nombre,  \File::get($file));


					        }
			           		 $permiso->vc_evidencia =$nombre;
				        }
				        
		            
		        	}
		            $docente =$asignaturadocentegrupo->i_fk_id_docente;
		            $permiso->i_fk_id_estudiante =intval($request['estudiante']);
				    $permiso->i_fk_id_acudiente =auth()->user()->id;
				    $permiso->i_fk_id_docente =$docente;
				    $permiso->i_fk_id_asignatura =intval($asignatura);
				    $permiso->i_fk_id_modulo =intval($request['modulo']);
				    $permiso->i_fk_id_tipo_permiso =intval($request['tipoPermiso']);
				    $permiso->dt_fecha_permiso =$request['fecha'];
				    $permiso->vc_descripcion =$request['descripcion'];
					$permiso->i_vigencia = Configuracion::VIGENCIA_ACTUAL_NEW;
					
				    if ($permiso->save()) {
		              $mensajes = [
		                     'message'=>'Exito en la operacion',
		                        'title'=>'Datos creados correctamente',
		                        'type'=>'success'
		                             ];

		                    
		            
		             } else {
		                    $mensajes = [
		                    'message'=>'Ocurrio un problema al crear los datos ',
		                    'title'=>'Lo sentimos',
		                    'type'=>'error'
		                     ];
		                 
		           
		             }

            }else{
            	 $mensajes = [
                    'message'=>'No se han registrado todas las solicitudes, no hay docente asignado para una de las asignaturas',
                    'title'=>'Lo sentimos',
                    'type'=>'info'
                     ];
            }
            

        
    
		    
    	}
    	
        return $mensajes;
    }

    public function generateRandomString($length = 10, $fecha , $id) { 
	    return $fecha.'_'.$id."_".substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length); 
    } 


    public function inicio_visualizacion_docente()
    {
        return view("material.sections.permisos-inasistencias.solicitud-permisos-docente");
    }

	public function obtener_tabla_permisos_aprobados(Request $request) {

		$solicitudesPermiso = Permiso::where('deleted_at', null)
								->where('i_aprobado', null)
								->where('i_vigencia', Configuracion::VIGENCIA_ACTUAL_NEW)
								->orderBy('dt_fecha_permiso', 'DESC')
								->with('estudiante' ,'asignatura' , 'modulo' , 'tipoPermiso')
								->get();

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
	   
			   
		   })->addColumn('descripcion', function ($row) {

				 return $row->vc_descripcion;
	   
			   
		   })
		   ->addColumn('modulo', function ($row) {

		  return isset($row->modulo) ? $row->modulo->vc_parametro_detalle : 'Sin modulo';
	   
			   
		   })->addColumn('tipoPermiso', function ($row) {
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
		   })->addColumn('aprobar', function ($row) {
			   $acciones = '
			   <a role="button" href="" data-gram="' . $row->i_pk_id .'" class="btn btn-icon-only green"  title="Aprobar" data-toggle="modal" data-target="#aprobar_inasistencia" ><i class="fa fa-check-circle"></i></a>
			   <a role="button" href="" data-gram="' . $row->i_pk_id . '" class="delete btn btn-danger fa fa-trash"  title="Rechazar" data-toggle="modal" data-target="#rechazar_inasistencia" ></a>
			   ';
			   return $acciones;
		   })->rawColumns(['evidencia', 'aprobar', 'observacion'])->make(true);
	   
    }

    public function obtener_tabla_permisos_solicitados(Request $request) {

        $solicitudesPermiso=Permiso::where('i_fk_id_docente' ,auth()->user()->id )
		 							->where('deleted_at', null)
									->where('i_aprobado', 1)
									->where('i_vigencia', Configuracion::VIGENCIA_ACTUAL_NEW)
									->orderBy('dt_fecha_permiso', 'DESC')
									->with('estudiante' ,'asignatura' , 'modulo' , 'tipoPermiso')->get();

        // dd($solicitudesPermiso);
   
         return Datatables::of($solicitudesPermiso->sortBy('i_pk_id'))
            
           ->addColumn('estudiante', function ($row) {
         	 return isset($row->estudiante) ? $row->estudiante->vc_primer_apellido.' '.$row->estudiante->name :'sin nombre';

            })->addColumn('grupo', function ($row) {

            	$grupousuario=DB::table('tbl_grupo_usuario')->where( 'i_fk_id_usuario', $row->i_fk_id_estudiante )->where('deleted_at' , null)->first();
    			$grupo=GrupoAcademico::where('i_pk_id',$grupousuario->i_fk_id_grupo)->first();

         	 return isset($grupo) ? $grupo->vc_grupo : 'Sin grupo';
        
                
            })->addColumn('asignatura', function ($row) {

        
                return isset($row->asignatura) ? $row->asignatura->vc_nombre : 'Sin asignatura';
        
                
            })->addColumn('descripcion', function ($row) {

          		return $row->vc_descripcion;
        
                
            })
            ->addColumn('modulo', function ($row) {

           return isset($row->modulo) ? $row->modulo->vc_parametro_detalle : 'Sin modulo';
        
                
            })->addColumn('tipoPermiso', function ($row) {
                 return isset($row->tipoPermiso) ? $row->tipoPermiso->vc_parametro_detalle : 'Sin tipo permiso';
                  
           
            })->addColumn('fecha', function ($row ) {
                return isset($row->dt_fecha_permiso)? $row->dt_fecha_permiso
                :'Sin fecha';
            })->addColumn('evidencia', function ($row) {
               $evidencia =$row->vc_evidencia;
               $path = url('storage/assets/evidenciasPermisos/'.$evidencia);

               $acciones=' <a role="button" href="" data-boton="' .$path . '" id="visualizacion" class = "btn green btn-outline btn-xs" data-target="#visualizacion_acudiente" title="Visualizado" ><i class="fa fa-eye"></i>Ver</a>';

               return $evidencia == null ? 'Sin evidencia' : $acciones;


            })->rawColumns(['evidencia'])->make(true);  
    }

    public function descargar_archivo($archivo,$disk){

        $exists = \Storage::disk($disk)->exists($archivo);
        

        //verificamos si el archivo existe y lo retornamos
        if ($exists)
        {
            return \Storage::disk($disk)->download($archivo);
        }
        abort(404);

    }


     public function ver_url_archivo($archivo,$disk){

        $exists = \Storage::disk($disk)->exists($archivo);
        

        //verificamos si el archivo existe y lo retornamos
        if ($exists)
        {
            return \Storage::disk($disk)->url($archivo);
        }
        abort(404);

    }

    public function busqueda_por_dia($date , $grupo ,$asignaturas ){
    	 $asignaturasDelDia= collect([]);

    	switch($date){

    		case "Monday" :
    		
    		 foreach ($asignaturas as $key => $asignatura) {
    		    $Horario = Horario::where('i_fk_id_grupo' , $grupo)->where('i_fk_id_asignatura_lun' ,$asignatura->i_pk_id)->first();
    		    if($Horario != null){

    		 	 $asignaturasDelDia->push($asignatura);
    			 }


    		 }
    		 return $asignaturasDelDia;
    		 break;

    		case "Tuesday":


    		 foreach ($asignaturas as $key => $asignatura) {
    		    $Horario = Horario::where('i_fk_id_grupo' , $grupo)->where('i_fk_id_asignatura_mar' ,$asignatura->i_pk_id)->first();
    		    if($Horario != null){

    		 	 $asignaturasDelDia->push($asignatura);
    			 }


    		 }
    		 return $asignaturasDelDia;
    		 break;

    		case "Wednesday":

    		 foreach ($asignaturas as $key => $asignatura) {
    		    $Horario = Horario::where('i_fk_id_grupo' , $grupo)->where('i_fk_id_asignatura_mier' ,$asignatura->i_pk_id)->first();
    		    if($Horario != null){

    		 	 $asignaturasDelDia->push($asignatura);
    			 }


    		 }
    		 return $asignaturasDelDia;
    		 break;


    		case "Thursday":

    		foreach ($asignaturas as $key => $asignatura) {
    		    $Horario = Horario::where('i_fk_id_grupo' , $grupo)->where('i_fk_id_asignatura_jue' ,$asignatura->i_pk_id)->first();
    		    if($Horario != null){

    		 	 $asignaturasDelDia->push($asignatura);
    			 }


    		 }
    		 return $asignaturasDelDia;
    		 break;


    		case "Friday":

    		foreach ($asignaturas as $key => $asignatura) {
    		    $Horario = Horario::where('i_fk_id_grupo' , $grupo)->where('i_fk_id_asignatura_vie' ,$asignatura->i_pk_id)->first();
    		    if($Horario != null){

    		 	 $asignaturasDelDia->push($asignatura);
    			 }


    		 }
    		 return $asignaturasDelDia;
    		 break;

    		case "Saturday":
    		 return $asignaturasDelDia; 
    		 break;

    		case "Sunday":
    		 return $asignaturasDelDia; 
    		 break;
    	}
    }

	public function aprobarInasistencia($id)
    {
        $permiso = Permiso::find($id);
		$permiso['i_aprobado'] = 1;

		$permiso->save();

		$mensajes = [
			'message'=>'Aprobación Correcta',
			'title'=>'Se realizo la aprobación de la solicitud del permiso',
			'type'=>'success'
		];

		return $mensajes;
    }

	public function rechazarInasistencia($id)
    {
        $permiso = Permiso::find($id);
		$permiso['i_aprobado'] = 2;

		$permiso->save();

		$mensajes = [
			'message'=>'Rechazada Correctamente',
			'title'=>'Se rechazo la solicitud del permiso',
			'type'=>'error'
		];

		return $mensajes;
    }

	public function inicio_visualizacion_aprobacion()
    {

        $data =[
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
        ];

		return view("material.sections.permisos-inasistencias.aprobacion-permisos-coordinador", $data);
    }

	public function save_observacion(Request $request)
    {

		$permiso = Permiso::find($request->idPer);
		$permiso['tx_observacion'] = $request->observacion;
        $permiso->save();
        return $permiso;
    }

	public function indexSolicitudes()
    {

		$idUser=auth()->user()->id;
    
        $permisosaprobe = Permiso::with('estudiante','docente','acudiente','asignatura','modulo','tipoPermiso')
                                    ->where('i_fk_id_acudiente',$idUser)
									->where('i_aprobado', 1)
                                    ->where('deleted_at' , null)
                                    ->get();
		
		$permisosrecha = Permiso::with('estudiante','docente','acudiente','asignatura','modulo','tipoPermiso')
            						->where('i_fk_id_acudiente',$idUser)
									->where('i_aprobado', 2)
                                    ->where('deleted_at' , null)
                                    ->get();
		
       $data =[
            'permisosaprobe' => $permisosaprobe,
            'permisosrecha' => $permisosrecha,
       ];

		return view("material.sections.permisos-inasistencias.index-solicitudes", $data);
    }

}
