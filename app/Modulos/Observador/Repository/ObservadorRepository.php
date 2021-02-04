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

	public function obtener($id, $relaciones = []){}
    
	public function eliminar($id){}

	public function obtenerTodo( $relaciones = []){}

	private function procesar($horario, $request){}

	public function obtenerTabla($request){}

}
