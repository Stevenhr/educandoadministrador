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

    public function obtener($id, $relaciones = []){
    	return response()->json(Circular::find($id));
    }
    
	public function eliminar($id){
			$circular = Circular::find($id);
            if ($circular->delete()) {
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
	}

	public function obtenerTodo($relaciones = []){}

    public function dataTable($relaciones = []){}

    public function procesar($comunicado, $data){}

	public function uploadCircular($request)
	{
		
		
		$file = $request['circular'];
    	$nombre = $this->generateRandomString(20, Auth::id()).".".$file->clientExtension();
			
		\Storage::disk('circularesEvidencias')->put($nombre,  \File::get($file));
	
		$circular = new Circular;
	
		$circular['vc_titulo'] = $request['vc_titulo'];
		$circular['vc_descripcion'] = $request['vc_descripcion'];
		$circular['i_fk_id_user_action'] = Auth::id();
		$circular['i_vista'] = $request['rad_todos'];
		$circular['vc_form_circular'] = $nombre;
		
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

		$circulares = collect();
		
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

	public function updateCircular($request){
		$circular =  Circular::find($request['id']);
       if($request->file('circular')){
       	$path = $request->file('circular');
		$type = pathinfo($path, PATHINFO_EXTENSION);
		$datImg = file_get_contents($path);
		$base64 = 'data:image/' . $type . ';base64,' . base64_encode($datImg);
		$circular['vc_form_circular'] = $base64;

       }
		
		$circular['vc_titulo'] = $request['vc_titulo'];
		$circular['vc_descripcion'] = $request['vc_descripcion'];
		$circular['i_fk_id_user_action'] = Auth::id();
		$circular['i_vista'] = $request['rad_todos'];

		
		$circular->save();
        
        return true;

	}

	public function generateRandomString($length = 10, $id) { 
	    return $id."_".substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length); 
    }
    
}