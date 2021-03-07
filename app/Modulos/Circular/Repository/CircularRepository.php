<?php

namespace App\Modulos\Circular\Repository;

use App\Modulos\Circular\Interfaces\CircularInterface;
use DB;
use Yajra\DataTables\DataTables;
use educando\usuario\User;
use Illuminate\Support\Facades\Auth;
use App\Modulos\Circular\Circular;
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
		$matricula['i_fk_id_user'] = Auth::id();
		$matricula['vc_imagen_foto'] = $base64;
		
		$matricula->save();
        
        return true;
    }
    
}