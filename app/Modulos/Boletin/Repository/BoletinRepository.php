<?php

namespace App\Modulos\Boletin\Repository;

use App\Modulos\Boletin\Interfaces\BoletinInterface;
use DB;
use Yajra\DataTables\DataTables;
use educando\usuario\User;
use Illuminate\Support\Facades\Auth;
use App\Modulos\Boletin\Boletin;
use App\Modulos\Configuracion\Configuracion;

class BoletinRepository implements BoletinInterface{

 	public function crear($data){}

	public function actualizar($request, $id){}

    public function obtener($id, $relaciones = []){}
    
	public function eliminar($id){}

	public function obtenerTodo($relaciones = []){}

    public function dataTable($relaciones = []){}

    public function procesar($comunicado, $data){}
    
}