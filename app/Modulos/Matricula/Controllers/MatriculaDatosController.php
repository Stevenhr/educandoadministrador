<?php

namespace App\Modulos\Matricula\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Modulos\Matricula\Repository\MatriculaDatosInterface;
use App\Modulos\Modulo\Requests\UpdateModuloRequest;
use App\Modulos\Modulo\Requests\SaveModuloRequest;
use educando\usuario\Repository\ParametroDetalleRepository;
use educando\usuario\Repository\UsuarioInterface;
use educando\usuario\Requests\ActualizarUsuarioRequest; 
use educando\usuario\Estado;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Usuario\User;
use App\Modulos\Configuracion\Configuracion;

class MatriculaDatosController  extends Controller {

	protected $matriculaDatosRepository;
    protected $usuarioRepository;
    protected $parametrosRepository;

    public function __construct(MatriculaDatosInterface $matriculaDatosRepository, ParametroDetalleRepository $configuracion, UsuarioInterface $usuarioRepository ){
        $this->matriculaDatosRepository=$matriculaDatosRepository;
        $this->parametrosRepository=$configuracion;
        $this->usuarioRepository=$usuarioRepository;
    }  


	public function inicio($cod_metricula)
    {
      
    }

 
    public function data()
    {
        return $this->matriculaDatosRepository->dataTableVin();
    }

    public function actualizar(UpdateModuloRequest $request)
    {
       
    }

    public function crear(SaveModuloRequest $request)
    {
       
    }


    public function registroImg(Request $request)
    {
        $respuesta = $this->matriculaDatosRepository->crearRegistroImg($request);
        
        return response()->json(['success'=>$respuesta]); 
    }


}
