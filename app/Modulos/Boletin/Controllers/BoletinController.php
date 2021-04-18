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
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\Estado\Estado;
use App\Modulos\GruposAcademicos\Repository\GruposAcademicosInterface;
use PDF;

class BoletinController extends Controller
{

    protected $parametroRepository;
    protected $gruposAcademicosRepository;

    public function __construct(
        ParametroDetalleRepository $configuracion,
        GruposAcademicosInterface $gruposAcademicosRepository
    ){
        $this->parametrosRepository=$configuracion;
        $this->gruposAcademicosRepository = $gruposAcademicosRepository;
    }
    
    public function index(){

        $data =[
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
        ];

        return view('material.sections.boletin.index_boletin', $data);

    }

    public function create(){}

    public function store(Request $request){}

    public function show(Request $request){}

    public function edit($id){}

    public function update(Request $request, $id){}

    public function destroy($id){}

    public function eliminar($id){}

    public function actualizar(Request $request){}

    public function api_grupos(Request $request)
    {
        return  $this->gruposAcademicosRepository->obtenerGrupo($request);
    }

    public function obtener_tabla_boletin(Request $request) {
        
        $estudiantes =collect([]);

        $grupousuarios=DB::table('tbl_grupo_usuario')->where('i_fk_id_grupo' , $request->idGrupo)->where('deleted_at', null)->get();
        
        foreach ($grupousuarios as $key => $value) {
            $estudiante =User::where('id', $value->i_fk_id_usuario)->first();
            $estudiantes->push($estudiante);
        
        }
        
     return Datatables::of($estudiantes->sortBy('id'))
        ->addColumn('estudiantes', function ($row) {
    
            return $row->FullApellidos;

        })->addColumn('primer', function ($row) {
            $acciones = '
            <a role="button" href="'.route('generar_boletin', ['id' =>  $row->id]).'" data-gram="' . $row->id .'" class="btn btn-icon-only blue fa fa-file-o"  title="primer" data-toggle="modal" data-target="#generar_boletin" ></a>';
            return $acciones;
        })->addColumn('segundo', function ($row) {
            $acciones = '
            <a role="button" href="" data-gram="' . $row->id .'" class="btn btn-icon-only blue fa fa-file-o"  title="segundo" data-toggle="modal" data-target="#generar_boletin" ></a>';
            return $acciones;
        })->addColumn('tercero', function ($row) {
            $acciones = '
            <a role="button" href="" data-gram="' . $row->id .'" class="btn btn-icon-only blue fa fa-file-o"  title="tercero" data-toggle="modal" data-target="#generar_boletin" ></a>';
            return $acciones;
        })->addColumn('cuarto', function ($row) {
            $acciones = '
            <a role="button" href="" data-gram="' . $row->id .'" class="btn btn-icon-only blue fa fa-file-o"  title="cuarto" data-toggle="modal" data-target="#generar_boletin" ></a>';
            return $acciones;
        })->addColumn('final', function ($row) {
            $acciones = '
            <a role="button" href="" data-gram="' . $row->id .'" class="btn btn-icon-only blue fa fa-file-o"  title="final" data-toggle="modal" data-target="#generar_boletin" ></a>';
            return $acciones;
        })
        ->rawColumns(['primer','segundo','tercero','cuarto','final' ])->make(true);
    
    }


    public function boletinPdf(Request $request, $id)
    {
        $estudiante = User::with('matriculaEstudiante')->find($id);
        $dataAcademico =[];
        foreach($estudiante->matriculaEstudiante->grados->asignaturas as $asignatura){ 
            if($estudiante->matriculaEstudiante->grados->vc_codigo_interno == 'inicial'){
                $dataAcademico[] = [
                    'nom_area' =>(count($asignatura->areas->where('vc_codigo_interno','Dimensión'))>0) ? $asignatura->areas->where('vc_codigo_interno','Dimensión')->first()->vc_parametro_detalle: null,
                    'area' =>$asignatura->areas->where('vc_codigo_interno','Dimensión')->first(),
                    'nom_asignatura' =>$asignatura->vc_nombre,
                    'asignatura' =>$asignatura
                ];
            }
            else{
                $dataAcademico[] = [
                    'nom_area' =>(count($asignatura->areas->where('vc_codigo_interno','Dimensión'))>0) ? $asignatura->areas->where('vc_codigo_interno','area')->first()->vc_parametro_detalle : null,
                    'area' =>$asignatura->areas->where('vc_codigo_interno','area')->first(),
                    'nom_asignatura' =>$asignatura->vc_nombre,
                    'asignatura' =>$asignatura
                ];
            }
        }
        $dataAcademico = collect($dataAcademico)->groupBy('nom_area');
        

        $data = [
            'estudiante' =>$estudiante,
            'matricula' =>$estudiante->matriculaEstudiante,
            'grupo' =>$estudiante->grupo_estudiante->first(),
            'areasInfo'=>$dataAcademico

        ];
        //dd($data);

        $view =  view('material.sections.boletin.boletinPdf',$data);

        return $view;
        exit();
        $pdf = PDF::loadHTML($view);
        return $pdf->download("Boletin".".pdf"); 

    }

}