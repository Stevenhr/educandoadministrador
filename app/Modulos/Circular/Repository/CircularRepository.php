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
    
}