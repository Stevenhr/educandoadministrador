<?php

namespace App\Modulos\Comunicado\Repository;

use App\Modulos\Comunicado\Interfaces\ComunicadoInterface;
use DB;
use educando\usuario\ParametroDetalles;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use educando\usuario\User;
use Illuminate\Support\Facades\Auth;
use App\Modulos\Comunicado\Comunicado;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Estado\Estado;

class ComunicadoRepository implements ComunicadoInterface{

 	public function crear($data){
		$comunicado = new Comunicado;
		return $this->procesar($comunicado, $data);
	}

	public function actualizar($request, $id){

		$contenido = isset($request['comunicado']) ? trim($request['comunicado']) : '';

		if ($contenido === '') {
			return [
				'message' => 'El comunicado no puede estar vacio',
				'title' => 'Lo sentimos',
				'type' => 'error'
			];
		}

		$comunicado = Comunicado::where('i_pk_id', $id)
								->where(function($query) {
									$query->where('i_remitente', Auth::id())
										  ->orWhere('i_fk_id_docente', Auth::id());
								})
								->first();

		if (!$comunicado) {
			return [
				'message' => 'No se encontro el comunicado o no tienes permisos para editarlo',
				'title' => 'Lo sentimos',
				'type' => 'error'
			];
		}

		$comunicado->vc_comunicado = $contenido;

		if ($comunicado->save()) {
			return [
				'message' => 'Comunicado actualizado correctamente',
				'title' => 'Exito en la operacion',
				'type' => 'success'
			];
		}

		return [
			'message' => 'Ocurrio un problema al actualizar el comunicado',
			'title' => 'Lo sentimos',
			'type' => 'error'
		];
	}

    public function obtener($id, $relaciones = []){}
    
	public function eliminar($id){

		$idUser = Auth::id();
		$comunicado = Comunicado::where('i_pk_id', $id)
								->where(function($query) use ($idUser) {
									$query->where('i_fk_id_docente', $idUser)
										  ->orWhere('i_fk_id_estudiante', $idUser)
										  ->orWhere('i_fk_id_acudiente', $idUser)
										  ->orWhere('i_remitente', $idUser);
								})
								->first();

		if (!$comunicado) {
			return [
				'message' => 'No se encontro el comunicado o no tienes permisos para eliminarlo',
				'title' => 'Lo sentimos',
				'type' => 'error'
			];
		}

		if ($comunicado->delete()) {
			return [
				'message' => 'Comunicado eliminado correctamente',
				'title' => 'Exito en la operacion',
				'type' => 'success'
			];
		}

		return [
			'message' => 'Ocurrio un problema al eliminar el comunicado',
			'title' => 'Lo sentimos',
			'type' => 'error'
		];
	}

	public function obtenerTodo($relaciones = []){}

    public function dataTable($relaciones = []){}

    public function procesar($comunicado, $data){
		
		if(!empty($data['docente_rece'])){
			
			foreach ($data['docente_rece'] as $key => $docenteRec) {
				
				$comunicado = new Comunicado;

				$comunicado->i_fk_id_docente = $data['docente'];
			
				if(isset($data['acudiente'])){
					$comunicado->i_fk_id_acudiente = $data['acudiente'];
				}else{
					if(isset($matricula->usuario->id)){
						$comunicado->i_fk_id_acudiente = $matricula->usuario->id;
					}else{
						$comunicado->i_fk_id_acudiente = NULL;
					}	
				}
				
				if(isset($data['grupo'])){
					$comunicado->i_fk_id_grupo = $data['grupo'];
				}else{
					if(isset($matricula->grados->grupo[0]->i_pk_id)){
						$comunicado->i_fk_id_grupo = $matricula->grados->grupo[0]->i_pk_id;
					}else{
						$comunicado->i_fk_id_grupo = NULL;
					}
			
				}
				
				$comunicado->i_fk_id_estudiante = $docenteRec;
				$comunicado->vc_comunicado = $data['comunicado'];
				$comunicado->i_vigencia = $data['vigencia'];
				$comunicado->i_remitente = Auth::user()->id;
				$comunicado->vc_tipo = $data['vc_tipo'] ?? null;
				$comunicado->vc_titulo = $data['vc_titulo'] ?? null;
				$comunicado->vc_adjunto = $data['vc_adjunto'] ?? null;
				
				$comunicado->save();
		
			}

			return ($comunicado);	

		}else{
			
			foreach ($data['estudiante'] as $key => $estudiante) {
				
				$comunicado = new Comunicado;

				$matricula = Matricula::with('usuario', 'grados.grupo.docentes')
						->where('i_fk_user_estudiante', $estudiante)
						->where('i_estado', Estado::APROBADO)
						->where('deleted_at' , null)
						->first();

				if(isset($data['docente'])){
					$comunicado->i_fk_id_docente = $data['docente'];
				}else{
					$comunicado->i_fk_id_docente = $matricula->grados->grupo[0]->docentes[0]->id;
				}
				
				if(isset($data['acudiente'])){
					$comunicado->i_fk_id_acudiente = $data['acudiente'];
				}else{
					if(isset($matricula->usuario->id)){
						$comunicado->i_fk_id_acudiente = $matricula->usuario->id;
					}else{
						$comunicado->i_fk_id_acudiente = NULL;
					}	
				}
		
				if(isset($data['grupo'])){
					$comunicado->i_fk_id_grupo = $data['grupo'];
				}else{
					if(isset($matricula->grados->grupo[0]->i_pk_id)){
						$comunicado->i_fk_id_grupo = $matricula->grados->grupo[0]->i_pk_id;
					}else{
						$comunicado->i_fk_id_grupo = NULL;
					}
			
				}
		
			if(empty($data['estudiante']) && !empty($data['docente_rece'])){
					$comunicado->i_fk_id_estudiante = $data['docente_rece'];
				}else{
					$comunicado->i_fk_id_estudiante = $estudiante;
				}
				
				$comunicado->vc_comunicado = $data['comunicado'];
				$comunicado->i_vigencia = $data['vigencia'];
				$comunicado->i_fk_id_estudiante = $estudiante;
				$comunicado->i_remitente = Auth::user()->id;
				$comunicado->vc_tipo = $data['vc_tipo'] ?? null;
				$comunicado->vc_titulo = $data['vc_titulo'] ?? null;
				$comunicado->vc_adjunto = $data['vc_adjunto'] ?? null;
				
				$comunicado->save();
				
				
			}
			
			return ($comunicado);

		}
	
	}

	public function getTimeLine($request){
		
		//tdd($request);

		if(isset($request['docente'])){
			foreach ($request['estudiante'] as $estudiante) {
				$comunicados = Comunicado::where('i_fk_id_docente', $request['docente'])
							->where('i_fk_id_estudiante', $estudiante)
							->where('i_fk_id_grupo', $request['grupo'])
							->orderBy('created_at', 'ASC')
							->get();
				
				$comunica = Comunicado::where('i_fk_id_docente', $estudiante)
				->where('i_fk_id_estudiante', $request['docente'])
				->where('i_fk_id_grupo', $request['grupo'])
				->orderBy('created_at', 'ASC')
				->get();
			}
			$comunicados = $comunicados->merge($comunica)->sortByDesc('created_at');
			
		}
		if(!isset($request['docente'])){
			
			$comunicados = Comunicado::where('i_fk_id_acudiente', $request['acudiente'])
							->where('i_fk_id_docente', $request['estudiante'])
							->orderBy('created_at', 'ASC')
							->get();

			$comunica = Comunicado::where('i_fk_id_acudiente', $request['acudiente'])
							->where('i_fk_id_estudiante', $request['estudiante'])
							->orderBy('created_at', 'ASC')
							->get();
			$comunicados = $comunicados->merge($comunica)->sortByDesc('created_at');

		}

		if(isset($request['docente_rece'])){

			$comunicados = Comunicado::where('i_fk_id_docente', $request['docente'])
							->where('i_fk_id_estudiante', $request['docente_rece'])
							->orderBy('created_at', 'ASC')
							->get();

		}
		//dd($comunicados);
		$data = [];
		foreach ($comunicados as $key => $comunicado) {

			$data[] = [
				'user_action' => User::find($comunicado->i_remitente)->fullname,
				'comunicado' => $comunicado->vc_comunicado,
				'picture' => User::find($comunicado->i_remitente)->vc_perfil_pic,
				'date' => $comunicado->created_at,
			];

		}

		$dat = [
			'info' =>$data
		];
	
        $returnHTML = "";
        $returnHTML = view('material.sections.comunicado.form.time_line',$dat)->render();
        return response()->json(['success' => true, 'html'=>$returnHTML]);

	}

	public function crearAcudiente($data){
		
		$matricula = Matricula::with('usuario', 'grados.grupo.docentes')
						->where('i_fk_user_estudiante', $data['estudiante'])
						->where('i_estado', Estado::APROBADO)
						->where('deleted_at' , null)
						->first();
						
		$comunicado = new Comunicado;

		$comunicado->i_fk_id_docente = $data['estudiante']; //usuario que envia mensaje
		$comunicado->i_fk_id_acudiente = $data['acudiente'];
		$comunicado->vc_comunicado = $data['comunicado'];
		$comunicado->i_vigencia = $data['vigencia'];
		$comunicado->i_remitente = Auth::user()->id;
		$comunicado->i_fk_id_grupo = $matricula->grados->grupo[0]->i_pk_id;
		$comunicado->i_fk_id_estudiante = $matricula->grados->grupo[0]->docentes[0]->id;//quien recibe mensaje
		
		$comunicado->save();

		return ($comunicado);
	}
    
}