<?php

namespace App\Modulos\GruposAcademicos\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ParametroRequest;
use App\Modulos\Parametro\Repository\ParametroInterface;
use App\Modulos\GruposAcademicos\Repository\GruposAcademicosInterface;
use educando\usuario\Repository\UsuarioInterface;
use educando\usuario;
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\Estado\Estado;

class GruposAcademicosController extends Controller
{
    protected $parametroRepository;
    protected $gruposAcademicosRepository;

    public function __construct(
        ParametroInterface $parametroRepository, GruposAcademicosInterface $gruposAcademicosRepository, UsuarioInterface $usuarioRepository, ParametroDetalleRepository $configuracion){
        $this->parametroRepository = $parametroRepository;
        $this->usuarioRepository = $usuarioRepository;
        $this->gruposAcademicosRepository = $gruposAcademicosRepository;
        $this->parametrosRepository=$configuracion;
    }

    public function index()
    {
        $data =[
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
        ];
        return view("material.sections.grupos-academicos.index",$data);
    }

    public function create(){}

    public function store(Request $request){}

    public function show($id){}

    public function edit($id){}

    public function update(Request $request, $id){}

    public function destroy($id){}

    public function obtenerDataGrupos()
    {
        return $this->gruposAcademicosRepository->obtenerDataGrupos(); 
    }

}
