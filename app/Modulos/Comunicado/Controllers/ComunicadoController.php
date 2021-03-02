<?php

namespace App\Modulos\Comunicado\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ParametroRequest;
use App\Modulos\Parametro\Repository\ParametroInterface;
use educando\usuario\Repository\UsuarioInterface;
use educando\usuario;
use educando\usuario\User;
use Yajra\DataTables\DataTables;
use educando\usuario\ParametroDetalles;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\Estado\Estado;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use App\Modulos\GruposAcademicos\Repository\GruposAcademicosInterface;
class ComunicadoController extends Controller
{
    protected $gruposAcademicosRepository;

    public function __construct(ParametroDetalleRepository $configuracion, GruposAcademicosInterface $gruposAcademicosRepository){
        $this->parametrosRepository = $configuracion;
        $this->gruposAcademicosRepository = $gruposAcademicosRepository;
    }
    
    public function index(){

        $id_usuario=auth()->user()->id;

        $data =[
            'grupos'=> GrupoAcademico::where('i_fk_id_user_director', $id_usuario)->where('deleted_at' , null)->pluck('vc_descripcion', 'i_pk_id')->toArray(),
        ];

        return view("material.sections.comunicado.index_comunicado", $data);
    }

    public function create(){}

    public function store(Request $request){}

    public function show(Request $request){}

    public function edit($id){}

    public function update(Request $request, $id){}

    public function destroy($id){}

    public function eliminar($id){}

    public function api_estudiantes(Request $request)
    {
        return  $this->gruposAcademicosRepository->obtenerEstudiantePorGrupo($request);
    }

}