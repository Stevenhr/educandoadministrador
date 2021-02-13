<?php

namespace App\Modulos\Sabana\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Modulos\Modulo\Requests\UpdateModuloRequest;
use App\Modulos\Modulo\Requests\SaveModuloRequest;
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\Usuario\User;
use Validator;
use educando\usuario\Repository\UsuarioInterface;
use App\Modulos\Estado\Estado;
use App\Modulos\Configuracion\Configuracion;

class SabanaController  extends Controller {

    protected $parametrosRepository;

    public function __construct(ParametroDetalleRepository $configuracion){
        $this->parametrosRepository=$configuracion;
    }  


	public function index(){

        $data = [
            'years'    =>  $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'grados'   =>  $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'periodos' =>  $this->parametrosRepository->obtenerParametro(Configuracion::PERIODO),
        ]; 

        return view('material.sections.sabana.index_sabana', $data);
    }

    public function store(Request $request){
               
    }

    public function data(Request $request){
    
    }
    public function editar($id){}
    public function actualizar(UpdateModuloRequest $request){}
    public function crear(SaveModuloRequest $request){}
    public function show(){}

    public function eliminar($id)
    {
       
    }
   
}
