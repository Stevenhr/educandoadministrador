<?php

namespace App\Modulos\Comunicado\Repository;

use App\Modulos\Comunicado\Repository\ComunicadoInterface;
use DB;
use educando\usuario\ParametroDetalles;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use educando\usuario\User;
use Illuminate\Support\Facades\Auth;

class ComunicadoRepository implements ComunicadoInterface{

 	public function crear($data){}

	public function actualizar($request, $id){}

    public function obtener($id, $relaciones = []){}
    
	public function eliminar($id){}

	public function obtenerTodo($relaciones = []){}

    public function dataTable($relaciones = []){}

    public function procesar($modulo, $request){}
    
}