<?php

namespace App\Modulos\Asignatura\Repository;

use App\Modulos\Asignatura\Repository\AsignaturaInterface;
use DB;
use educando\usuario\ParametroDetalles;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use educando\usuario\User;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Asignatura\Asignatura;

class AsignaturaRepository implements AsignaturaInterface{

    public function crear($data){}
	public function actualizar($request, $id){}
	public function obtener($id, $relaciones = []){}
	public function eliminar($id){}
    public function dataTable($relaciones = []){}
    public function procesar($modulo, $request){}
    public function obtenerTodo($relaciones = []){}
    
}