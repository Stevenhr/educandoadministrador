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
        return view('material.sections.matricula.index');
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
