<?php

namespace App\Modulos\Horario\Repository;

use App\Modulos\Horario\Interfaces\HorarioInterface;
use App\Modulos\Horario\Horario;
use Illuminate\Support\Facades\Cache;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HorarioRepository implements HorarioInterface
{
	public function __construct(){}

	public function crear($data){}

    public function dataTable($relaciones=[]){}

	public function actualizar($request, $id){}

	public function obtener($id, $relaciones = []){}
    
	public function eliminar($id){}

	public function obtenerTodo( $relaciones = []){}

	private function procesar($modelo, $request){}

}
