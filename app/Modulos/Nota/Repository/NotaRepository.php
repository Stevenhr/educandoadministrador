<?php

namespace App\Modulos\Nota\Repository;

use App\Modulos\Nota\Interfaces\NotaInterface;
use App\Modulos\Nota\Nota;
use Illuminate\Support\Facades\Cache;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use  App\Modulos\Trabajo\Trabajo;

class NotaRepository implements NotaInterface
{
	public function __construct(){}

	public function crear($data){

		$nota = new Nota;
		return $this->procesar($nota, $data);

	}

	public function dataTable($relaciones=[]){}
	public function show($relaciones=[]){}

	public function actualizar($data, $id){

		$nota = Nota::find($id);
		return $this->procesar($nota, $data);
	}

	public function obtener($id, $relaciones = []){

		$nota = Nota::find($id);

		if (count($relaciones))
            $nota->load($relaciones);

		return $nota;

	}
    
	public function eliminar($id){
		$nota = Nota::find($id);
		return $nota->delete();
	}

	public function obtenerTodo( $relaciones = []){}

	private function procesar($nota, $request){

		$nota->i_fk_id_trabajo = $request['id_trabajo'];
        $nota->i_fk_id_usu_estudiante =  Auth::id();
		$nota->tx_observacion= $request['tx_observaciones'];
        $nota->dt_fecha_entrega= now();
        
        if(isset($request['documento'])){
            
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20, $nota->i_pk_id )."_evidencia.".$file->clientExtension();


				$ext = strtolower($file->clientExtension());
				
				if($ext!="pdf"){
					$mensajes = [
						'message'=>'Debe ser un PDF',
						'title'=>'No puede cargar el archivo, debe ser en PDF.',
						'type'=>'error',
						'id_trabajo'=>$nota->i_fk_id_trabajo,
						'id_nota'=>$nota->i_pk_id,
						'ruta' =>''
					];
										
					return $mensajes;
				}

                $oldfileexists = \Storage::disk('evidencia')->exists($nota->tx_evidencia);
            
                if($oldfileexists){
                    \Storage::disk('evidencia')->delete( $nota->tx_evidencia );
                } 

	        $nota->tx_evidencia=$nombre;
            \Storage::disk('evidencia')->put($nombre,  \File::get($file));
        }
		else{
			$mensajes = [
				'message'=>'No se puede realizar la operacion',
				'title'=>'No se ha selecionado ningun archivo. ',
                'type'=>'error',
                'id_trabajo'=>$nota->i_fk_id_trabajo,
                'id_nota'=>$nota->i_pk_id,
                'ruta' =>''
			];
								
			return $mensajes;
		}


		$nota->save();

		if($nota->i_pk_id != 0){

			$mensajes = [
				'message'=>'Exito en la operacion',
				'title'=>'Solución agregada correctamente',
                'type'=>'success',
                'id_trabajo'=>$nota->i_fk_id_trabajo,
				'id_nota'=>$nota->i_pk_id,
                'ruta' => route('ver_archivo', [ 'archivo' => $nota->tx_evidencia, 'disk' => 'evidencia' ])
			];
			return $mensajes;
		}else{
			$mensajes = [
				'message'=>'No se puede realizar la operacion',
				'title'=>'No se ha podido cargar la solución',
                'type'=>'error',
                'id_trabajo'=>$nota->i_fk_id_trabajo,
                'id_nota'=>$nota->i_pk_id,
                'ruta' =>''
			];
								
			return $mensajes;
		}

       // return $nota;
    }
    
    public function generateRandomString($length = 10, $id) { 
	    return $id."_".substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length); 
	} 

	public function get_nota($idtrabajo, $idEstudiante){
		$nota = Nota::where('i_fk_id_trabajo',$idtrabajo)->where('i_fk_id_usu_estudiante',$idEstudiante)->first();
		return $nota;
	}

	public function eliminarEvidenciasNotas($request){
        	 $notas_id = explode(",", $request['notas']);

		    $tipoTarea =0;
		    $grupo = 0;

		    foreach ($notas_id as $key => $nota) {
		 	
		    	$notaTemp = Nota::find($nota);
		    	$oldfileexists = \Storage::disk('evidencia')->exists($notaTemp->tx_evidencia);
            	$trabajo=Trabajo::find($notaTemp->i_fk_id_trabajo);
            	if ($trabajo != null) {
            		$tipoTarea =1;
            		$grupo =$trabajo->i_fk_id_grupo;
            	}else{
            		$trabajo = DB::table('tbl_trabajos')->where('i_pk_id' , $notaTemp->i_fk_id_trabajo)->first();
            		$grupo =$trabajo->i_fk_id_grupo;

            	}
                if($oldfileexists){
                    if(\Storage::disk('evidencia')->delete($notaTemp->tx_evidencia)){

                    	$mensajes = [
                     	'message'=>'Exito en la operacion',
                        'title'=>'Datos eliminados correctamente',
                        'type'=>'success',
                        'grupo'=>$grupo,
                        'tipoTarea'=>$tipoTarea
                             ];

                    }
                	 
               	}else{

               	$mensajes = [
                    'message'=>'Algunos de los archivos no fueron eliminados ya que no existen',
                    'title'=>'Lo sentimos',
                    'type'=>'info',
                    'grupo'=>$grupo,
                    'tipoTarea'=>$tipoTarea
                     ];

               	}
				   
				$notaTemp->delete();

		    }
        
         return $mensajes;
	}

	public function actualizarNotaSabana($request){

		if($request['idEdit'] == 0){
			$nota = new Nota;
			$nota->i_fk_id_trabajo=$request['idTrabajo'];
			$nota->i_fk_id_usu_estudiante=$request['idEstudiante'];
		
		}else{
		  $nota = Nota::find($request['idEdit']);
		}
		
		$nota->i_calificacion =$request['notaEdit'];
		$nota->i_estado_aplicacion =$request['aplicacionEdit'];

		if ($nota->save()){
			 $mensajes = [
                     'message'=>'Exito en la operacion',
                        'title'=>'Datos actualizados correctamente',
                        'type'=>'success',
                        'asignatura'=>$request['idAsignatura'],
                        'grupo'=>$request['idGrupo'],
                        'modulo'=>$request['idModulo'] , 
                        'periodo'=>$request['idPeriodo']
                             ];
		}else{
			$mensajes = [
                    'message'=>'Ocurrio un problema al actualizar los datos ',
                    'title'=>'Lo sentimos',
                    'type'=>'error',
                    'asignatura'=>$request['idAsignatura'],
                    'grupo'=>$request['idGrupo'],
                    'modulo'=>$request['idModulo'], 
                    'periodo'=>$request['idPeriodo']
                     ];
		}

		return $mensajes;
	}

	public function guardar_notificacion_trabajo($request)
	{
		
        $modelo = Nota::where('i_fk_id_trabajo',$request->idTrab)
						->where('i_fk_id_usu_estudiante',$request->idEstu)
						->first();

        if($request['notificacion']==1){
            $modelo->i_notificacion = $request['notificacion'];
        }else{
			$modelo->i_notificacion = NULL;
		}

		$modelo->save();
		            
        return $request->idEstu;
    }

	public function observacionesNotificacion($idGrupo, $idAsignatura, $idEstudiante){
		$nota = Nota::with([
			'trabajo'
		])
		->where('i_notificacion',1)
		->where('i_fk_id_usu_estudiante',$idEstudiante)
		->wherehas('trabajo',function($query) use ($idGrupo, $idAsignatura) {
			$query->where('i_fk_id_grupo',$idGrupo)->where('i_fk_id_asignatura',$idAsignatura); 
		})
		->get(['i_pk_id', 'tx_observacion_docente','i_fk_id_trabajo']);
		return $nota;
	}

	
	public function getReporteNotasConsolidadoVigencia($vigencia)
    {
			$results = DB::table('tbl_notas')
				->join('tbl_trabajos', 'tbl_notas.i_fk_id_trabajo', '=', 'tbl_trabajos.i_pk_id')
				->join('tbl_grupos', 'tbl_trabajos.i_fk_id_grupo', '=', 'tbl_grupos.i_pk_id')
				->join('tbl_asignaturas', 'tbl_trabajos.i_fk_id_asignatura', '=', 'tbl_asignaturas.i_pk_id')
				->join('tbl_users', 'tbl_notas.i_fk_id_usu_estudiante', '=', 'tbl_users.id')
				->join('tbl_parametros_detalles as detalle1', 'tbl_trabajos.i_fk_id_modulo', '=', 'detalle1.i_pk_id')
				->join('tbl_parametros_detalles as detalle2', 'tbl_grupos.i_fk_grado', '=', 'detalle2.i_pk_id')
				->join('tbl_parametros_detalles as detalle3', 'tbl_trabajos.i_fk_id_tipo', '=', 'detalle3.i_pk_id')
				->join('tbl_parametros_detalles as detalle4', 'detalle1.i_fk_id_padre', '=', 'detalle4.i_pk_id')
				->select(
					'detalle2.vc_parametro_detalle as Grado',
					'tbl_grupos.vc_grupo as Grupo',
					'tbl_asignaturas.vc_nombre as Asignatura',
					'detalle4.vc_parametro_detalle as Periodo',
					'detalle1.vc_parametro_detalle as Módulo',
					'detalle3.vc_parametro_detalle as TipoSaber',
					'detalle3.vc_codigo_interno as Saber',
					'tbl_trabajos.i_pk_id as IdTrabajo',
					'tbl_trabajos.vc_tarea as Trabajo',
					'tbl_trabajos.tx_observacion as Descripción',
					'tbl_notas.i_pk_id as id_nota',
					DB::raw('COALESCE(tbl_notas.i_calificacion, 2::numeric) as Nota'),
					'tbl_users.i_cedula as NumIdentificación',
					'tbl_users.name as Nombre',
					'tbl_users.vc_segundo_nombre as SegundoNombre',
					'tbl_users.vc_primer_apellido as Apellido'
				)
				->where('tbl_grupos.vc_year', '=', $vigencia)
				->get();

			$filename = "reporte_notas_{$vigencia}.csv";
			$path = storage_path("app/public/assets/csv_reports/{$filename}");
	
			// Crear el archivo CSV en el disco 'csv_reports'
			$file = fopen($path, 'w');
			// Escribir los encabezados
			fputcsv($file, [
				'Grado', 'Grupo', 'Asignatura', 'Periodo', 'Módulo', 'TipoSaber',
				'Saber', 'IdTrabajo', 'Trabajo', 'Descripción', 'id_nota', 'Nota',
				'NumIdentificación', 'Nombre', 'SegundoNombre', 'Apellido'
			]);
			// Escribir los datos
			foreach ($results as $result) {
				fputcsv($file, (array) $result);
			}
			fclose($file);
	
			// Devolver la ruta pública del archivo CSV
			$fileUrl = \Storage::disk('csv_reports')->url($filename);
			return response()->json(['file_path' => $fileUrl]);
	}
	

	
}
