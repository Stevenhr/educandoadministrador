<?php

namespace App\Modulos\Matricula\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Modulos\Modulo\ModuloInterface;
use App\Modulos\Modulo\Requests\UpdateModuloRequest;
use App\Modulos\Modulo\Requests\SaveModuloRequest;

class MatriculaController  extends Controller {

	protected $moduloRepository;

	public function __construct(ModuloInterface $school)
	{
		$this->moduloRepository = $school;
	}

	public function inicio()
    {
        
        $data = [
            'areas'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_AREAS),
            'tipoDocumentos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_TIPO_DOCUMENTO),
            'ciudades'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_CIUDAD),
            'generos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GENERO),
            'etnias'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_ETNIA),
            'eps'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_EPS),
            
        ];
        return view('material.sections.matricula.index',$data);
    }

    public function vincularMatricula()
    {
        $acudientes = $this->moduloRepository->obtenerTodo()->pluck( 'vc_modulo','i_pk_id')->toArray();
        return view('material.sections.matricula.vincularMatricula');
    }

    public function data()
    {
       
    }

    public function actualizar(UpdateModuloRequest $request)
    {
       
    }

    public function crear(SaveModuloRequest $request)
    {
       
    }

}
