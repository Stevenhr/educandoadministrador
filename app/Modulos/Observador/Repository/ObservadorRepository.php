<?php

namespace App\Modulos\Observador\Repository;

use App\Modulos\Observador\Interfaces\ObservadorInterface;
use App\Modulos\Observador\Observador;
use Illuminate\Support\Facades\Cache;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Modulos\Usuario\User;
use Illuminate\Support\Carbon;
use App\Modulos\Asistencia\Asistencia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ObservadorRepository implements ObservadorInterface
{
	public function __construct(){}

	public function crear($data){
		$observacion = new Observador;
		return $this->procesar($observacion, $data);
	}

	public function dataTable($relaciones=[]){}
	public function show($relaciones=[]){}

	public function actualizar($request, $id){}

	public function actualizarObservacion($data){
		$id = $data['i_pk_id'];
		$observacion = Observador::find($id);
		return $this->procesar($observacion, $data);
	}

	public function obtener($id, $relaciones = []){}
    
	public function eliminar($id){
		$observador = Observador::find($id);
		return $observador->delete();
	}

	public function obtenerTodo( $relaciones = []){}

	private function procesar($observacion, Request $request){
		// dd($request->all());
		if ($request->hasFile('archivo')) {
			$nombre = $this->generateRandomString(20,$request['id_estudiante'] ).".".$request->file('archivo')->clientExtension();
			\Storage::disk('observador')->put($nombre,\File::get($request->file('archivo')));
			$observacion->vc_evidencia = $nombre;
		}else {
			$observacion->vc_evidencia = null;
		}
		
		$observacion->i_fk_id_grupo = $request['id_grupo'];
		$observacion->i_fk_id_estudiante = $request['id_estudiante'];
		$observacion->dt_fecha_observacion = $request['fecha'];
		$observacion->vc_observacion = $request['observacion'];
		$observacion->vc_acciones = $request['acciones'];
		$observacion->vc_seguimiento = $request['seguimiento'];
		$observacion->vc_resultado = $request['obtenido'];
		$observacion->vc_descargos = isset($request['descargos']) ? $request['descargos'] : NULL;
		$observacion->vc_compromisos = isset($request['compromisos']) ? $request['compromisos'] : NULL;

		$observacion->save();
		
		if($observacion->i_pk_id != 0){

			$mensajes = [
				'message'=>'Exito en la operacion',
				'title'=>'Observación creada correctamente',
				'type'=>'success'
			];
			return $mensajes;
		}else{
			dd('entro aca');
			$mensajes = [
				'message'=>'No se puede realizar la operacion',
				'title'=>'No se ha realizado el registro de la Observación',
				'type'=>'error'
			];
								
			return $mensajes;
		}
		
	}

	public function obtenerTabla($request){}

	public function obtenerTablaObservaciones($request){
		//dd($request['idEstud']);
		$observaciones = Observador::with('estudiante','grupo')->where('i_fk_id_grupo', $request['idGrupo'])->where('i_fk_id_estudiante',$request['idEstud'])->get();
       
		$query = Observador::with('estudiante','grupo');
		    if (Auth::id() !== 4094) {
		        // usuario normal: filtra por grupo y estudiante
		        $query->where('i_fk_id_grupo',     $request['idGrupo'])
		              ->where('i_fk_id_estudiante',$request['idEstud']);
		    }
		    $observaciones = $query->get();
         return Datatables::of($observaciones->sortBy('i_pk_id'))
          
         	->addColumn('grupo', function ($row) {
                return $row->grupo->vc_grupo;
            })
            ->addColumn('estudiante', function ($row) {
                return $row->estudiante->FullApellidos;
			})
			->addColumn('fecha', function ($row) {
				return $row->dt_fecha_observacion;
            })
            ->addColumn('observacion', function ($row) {
				return $row->vc_observacion;
			})
			->addColumn('acciones', function ($row) {
				return $row->vc_acciones;
			})
			->addColumn('evidencia', function ($row) {

			   $evidencia =$row->vc_evidencia;
               $path = url('storage/assets/observador/'.$evidencia);

               $acciones=' <a role="button" href="'.$path.'" data-boton="' .$path . '" id="evidencia" class = "btn purple btn-outline btn-xs" data-target="#visualizacion_acudiente" title="Visualizado" target="_blank" ><i class="fa fa-eye"></i>Ver</a>';

               return $evidencia == null ? 'Sin evidencia' : $acciones;

				// $ruta = route('ver_archivo_observacion',['archivo'=>(isset($row->vc_evidencia)) ? $row->vc_evidencia: '' , 'disk' => 'observador']);

				// return  '<a role="button" id="evidencia"  href="'.$ruta.'" class="btn purple" target="_blank">
                //                 <i class="fa fa-eye"></i> 
                //             </a>';
			})
			// ->addColumn('seguimiento', function ($row) {
			// 	return $row->vc_seguimiento;
			// })
			// ->addColumn('resultado', function ($row) {    
			// 	return $row->vc_resultado;
			// })
			// ->addColumn('descargos', function ($row) {    
			// 	return isset($row->vc_descargos) ? $row->vc_descargos : 'Sin Registrar';
			// })
			// ->addColumn('compromisos', function ($row) {    
			// 	return isset($row->vc_compromisos) ? $row->vc_compromisos : 'Sin Registrar';
			// })
			->addColumn('editar', function ($row) {
                $acciones ='
                <a role="button" href="" data-gram="' . $row->i_pk_id . '"data-grupo="' . $row->grupo->i_pk_id . '"data-estudiante="' . $row->estudiante->id . '"data-fecha="' . $row->dt_fecha_observacion .  '"data-acciones="' . $row->vc_acciones . '"data-observacion="' . $row->vc_observacion . '"data-seguimiento="' . $row->vc_seguimiento . '"data-resultado="' . $row->vc_resultado . '"data-compromisos="' . $row->vc_compromisos . '"data-descargos="' . $row->vc_descargos . '" class="edit-modal btn btn-info fa fa-pencil"  title="Editar" data-toggle="modal" data-target="#editar_observacion" ></a>';
                return $acciones;
            })
            ->addColumn('eliminar', function ($row) {
                $acciones = '
                <a role="button" href="" data-gram="' . $row->i_pk_id . '"data-grupo="' . $row->grupo->i_pk_id . '"data-estudiante="' . $row->estudiante->id .  '" class="delete btn btn-danger fa fa-trash"  title="Eliminar" data-toggle="modal" data-target="#eliminar_observacion" ></a>';
                return $acciones;
            })
			->rawColumns(['editar','eliminar','evidencia'])->make(true);

	}

	public function obtenerTablaObservacionesCoor($request){
		
		$date = Carbon::parse($request['fecha'])->format('Y-m-d');
		$dateFin = Carbon::parse($request['fin'])->format('Y-m-d');
		
		$observaciones = Observador::with('estudiante','grupo')
						 ->whereIn('i_fk_id_grupo', $request['idGrupo'])
						 ->whereBetween('dt_fecha_observacion', array($date, $dateFin))
						 ->get();
		
         return Datatables::of($observaciones->sortBy('i_pk_id'))
          
         	->addColumn('grupo', function ($row) {
                return $row->grupo->vc_grupo;
            })
            ->addColumn('estudiante', function ($row) {
                return $row->estudiante->FullApellidos;
			})
			->addColumn('fecha', function ($row) {
				return $row->dt_fecha_observacion;
            })
            ->addColumn('observacion', function ($row) {
				return $row->vc_observacion;
			})
			->addColumn('acciones', function ($row) {
				return $row->vc_acciones;
			})
			->addColumn('seguimiento', function ($row) {
				return $row->vc_seguimiento;
			})
			->addColumn('resultado', function ($row) {    
				return $row->vc_resultado;
			})
			->addColumn('descargos', function ($row) {    
				return isset($row->vc_descargos) ? $row->vc_descargos : 'Sin Registrar';
			})
			->addColumn('compromisos', function ($row) {    
				return isset($row->vc_compromisos) ? $row->vc_compromisos : 'Sin Registrar';
			})
			->rawColumns([])->make(true);

	}

	public function obtenerTablaInasistenciasCoor($request){
	
		$date = Carbon::parse($request['fecha'])->format('Y-m-d');
		$dateFin = Carbon::parse($request['fin'])->format('Y-m-d');

		$inasistencias = Asistencia::with('estudiante','grupo','asignatura','docente')
						 ->whereIn('i_fk_id_grupo', $request['idGrupo'])
						 ->whereBetween('dt_fecha_inasistencia', array($date, $dateFin))
						 ->get();
		
         return Datatables::of($inasistencias->sortBy('i_pk_id'))
          
         	->addColumn('grupo', function ($row) {
				return $row->grupo->vc_grupo;
            })
            ->addColumn('estudiante', function ($row) {
                return $row->estudiante->FullApellidos;
			})
			->addColumn('fecha', function ($row) {
				return $row->dt_fecha_inasistencia;
            })
            ->addColumn('asignatura', function ($row) {
				return $row->asignatura->vc_nombre;
			})
			->addColumn('docente', function ($row) {
				return $row->docente->full_name;
			})
			->rawColumns([])->make(true);

	}

	public function generateRandomString($length = 10, $id) { 
	    return $id."_".substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length); 
    } 

	public function ver_archivo_observacion($archivo,$disk){

        $exists = \Storage::disk($disk)->exists($archivo);
        

        //verificamos si el archivo existe y lo retornamos
        if ($exists)
        {
            return \Storage::disk($disk)->download($archivo);
        }
        abort(404);

    }
	

}
