<?php

namespace App\Modulos\Boletin\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ParametroRequest;
use App\Modulos\Parametro\Repository\ParametroInterface;
use educando\usuario\Repository\UsuarioInterface;
use educando\usuario;
use App\Modulos\Usuario\User;
use Yajra\DataTables\DataTables;
use educando\usuario\ParametroDetalles;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Validator;
use App\Modulos\Boletin\Interfaces\BoletinInterface;
use Illuminate\Support\Facades\Auth;
use App\Modulos\Configuracion\Configuracion;

class BoletinController extends Controller
{

    public function __construct(){}
    
    public function index(){}

    public function create(){}

    public function store(Request $request){}

    public function show(Request $request){}

    public function edit($id){}

    public function update(Request $request, $id){}

    public function destroy($id){}

    public function eliminar($id){}

    public function actualizar(Request $request){}

}