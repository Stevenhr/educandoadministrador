<?php

namespace App\Modulos\Circular\Repository;

use App\Modulos\Circular\Interfaces\CircularInterface;
use DB;
use Yajra\DataTables\DataTables;
use educando\usuario\User;
use Illuminate\Support\Facades\Auth;
use App\Modulos\Circular\Circular;
use App\Modulos\Configuracion\Configuracion;
class CircularRepository implements CircularInterface{

 	public function crear($data){}

	public function actualizar($request, $id){}

    public function obtener($id, $relaciones = []){}
    
	public function eliminar($id){}

	public function obtenerTodo($relaciones = []){}

    public function dataTable($relaciones = []){}

    public function procesar($comunicado, $data){}

	public function uploadCircular($request)
	{
		
		$path = $request->file('circular');
		$type = pathinfo($path, PATHINFO_EXTENSION);
		$datImg = file_get_contents($path);
		$base64 = 'data:image/' . $type . ';base64,' . base64_encode($datImg);
	
		$circular = new Circular;
	
		$circular['vc_titulo'] = $request['vc_titulo'];
		$circular['vc_descripcion'] = $request['vc_descripcion'];
		$circular['i_fk_id_user_action'] = Auth::id();
		$circular['i_vista'] = $request['rad_todos'];
		$circular['vc_form_circular'] = $base64;
		
		$circular->save();
        
        return true;
    }

	public function viewCirculares($request){
		
		$circulares = Circular::where('i_fk_id_user_action', $request['user'])
							->where('deleted_at' , null)
							->orderBy('created_at', 'ASC')
							->get();

		
		$data = [];
		foreach ($circulares as $key => $circular) {
	
			$data[] = [
				'id' => $circular->i_pk_id,
				'titulo' => $circular->vc_titulo,
				'descripcion' => $circular->vc_descripcion,
				'picture' => $circular->vc_form_circular,
				'date' => $circular->created_at,
			];

		}

		$dat = [
			'info' =>$data
		];

		$returnHTML = "";
		$returnHTML = view('material.sections.circular.form.cards',$dat)->render();
		return response()->json(['success' => true, 'html'=>$returnHTML]);

	}

	public function getCirculares($idTipo){
		
		if($idTipo == Configuracion::TIPO_DOCENTE){

			$circulares = Circular::whereIn('i_vista', [1, 4])
							->where('deleted_at' , null)
							->orderBy('created_at', 'ASC')
							->get();
		}

		if($idTipo == Configuracion::TIPO_ACUDIENTE){

			$circulares = Circular::whereIn('i_vista', [1, 2])
							->where('deleted_at' , null)
							->orderBy('created_at', 'ASC')
							->get();
							
		}

		if($idTipo == Configuracion::TIPO_ESTUDIANTE){

			$circulares = Circular::whereIn('i_vista', [1, 3])
							->where('deleted_at' , null)
							->orderBy('created_at', 'ASC')
							->get();
							
		}
		
		return $circulares;

	}
    
}