<?php

namespace App\Modulos\Asignatura\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ParametroRequest;
use App\Modulos\Parametro\Repository\ParametroInterface;
use educando\usuario\Repository\UsuarioInterface;
use educando\usuario;
use educando\usuario\Repository\ParametroDetalleRepository;
use educando\usuario\User;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Matricula\Repository\MatriculaInterface;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use Yajra\DataTables\DataTables;
use App\Modulos\Matricula\Matricula;
use educando\usuario\ParametroDetalles;
use Illuminate\Support\Facades\DB;
use PDF;
use Illuminate\Support\Carbon;
use App\Modulos\Asignatura\Repository\AsignaturaInterface;
use App\Modulos\Asignatura\Asignatura;

class AsignaturaController extends Controller
{
    protected $parametroRepository;
    protected $AsignaturaRepository;

    public function __construct(ParametroDetalleRepository $configuracion, AsignaturaInterface $asignaturaRepository){
        $this->parametrosRepository=$configuracion;
        $this->asignaturaRepository = $asignaturaRepository;
    }

    public function index()
    {
        $data =[
            'areas'=>$this->parametrosRepository->obtenerParametro(Configuracion::AREAS_ACADEMICAS),
        ];
        
        return view("material.sections.asignatura.index",$data);
    }

    public function crearAsignatura(Request $request)
    {
        if($request['i_pk_id']==0){
            if ($this->asignaturaRepository->crear($request->all()))
            {
                return response()->json([
                    'title'     => '¡Bien hecho!',
                    'message'   => 'Datos creados correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'title'     => 'Lo sentimos',
                    'message'   => 'No se pudo completar tu solicitud.',
                ], 422);
            }
        }else{
            
            if ($this->asignaturaRepository->actualizar($request->all(),$request['i_pk_id']))
            {
                return response()->json([
                    'title'     => '¡Bien hecho!',
                    'message'   => 'Datos actualizados correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'title'     => 'Lo sentimos',
                    'message'   => 'No se pudo completar tu solicitud.',
                ], 422);
            }
        }
    }

    public function create(){}

    public function edit($id){}

    public function update(Request $request, $id){}

    public function destroy($id){}

    public function show(Request $request){}
}