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
use App\Modulos\Parametrizable\ParametroDetalles;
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
use App\Modulos\Boletin\ObservacionBoletin;
use App\Modulos\Sedimo\Sedimo;

class BoletinController extends Controller
{

    protected $parametroRepository;
    protected $gruposAcademicosRepository;
    protected $boletinRepository;

    public function __construct(
        ParametroDetalleRepository $configuracion,
        GruposAcademicosInterface $gruposAcademicosRepository,
        BoletinInterface $boletinRepository
    ){
        $this->parametrosRepository=$configuracion;
        $this->gruposAcademicosRepository = $gruposAcademicosRepository;
        $this->boletinRepository = $boletinRepository;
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

    public function edit($id){
        
    }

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
            <a role="button" href="'.route('generar_boletin', ['id' =>  $row->id, 'periodo' =>  1]).'"  class="btn btn-icon-only red glyphicon glyphicon-download-alt
            "  target="blank" title="primer" ></a>
            <a role="button" href="'.route('generar_boletin_online', ['id' =>  $row->id, 'periodo' =>  1]).'"  class="btn btn-icon-only blue glyphicon glyphicon-export"  target="blank" title="primer" ></a>';
            return $acciones;
        })->addColumn('segundo', function ($row) {
            $acciones = '
            <a role="button" href="'.route('generar_boletin', ['id' =>  $row->id, 'periodo' =>  2]).'" class="btn btn-icon-only red glyphicon glyphicon-download-alt"  title="segundo" target="blank" ></a>
            <a role="button" href="'.route('generar_boletin_online', ['id' =>  $row->id, 'periodo' =>  2]).'"  class="btn btn-icon-only blue glyphicon glyphicon-export"  target="blank" title="primer" ></a>';
            return $acciones;
        })->addColumn('tercero', function ($row) {
            $acciones = '
            <a role="button" href="'.route('generar_boletin', ['id' =>  $row->id, 'periodo' =>  3]).'" class="btn btn-icon-only red glyphicon glyphicon-download-alt"  title="tercero" target="blank" ></a>
            <a role="button" href="'.route('generar_boletin_online', ['id' =>  $row->id, 'periodo' =>  3]).'"  class="btn btn-icon-only blue glyphicon glyphicon-export"  target="blank" title="primer" ></a>';
            return $acciones;
        })->addColumn('cuarto', function ($row) {
            $acciones = '
            <a role="button" href="'.route('generar_boletin', ['id' =>  $row->id, 'periodo' =>  4]).'" class="btn btn-icon-only red glyphicon glyphicon-download-alt"  title="cuarto" target="blank"></a>
            <a role="button" href="'.route('generar_boletin_online', ['id' =>  $row->id, 'periodo' =>  4]).'"  class="btn btn-icon-only blue glyphicon glyphicon-export"  target="blank" title="primer" ></a>';
            return $acciones;
        })->addColumn('final', function ($row) {
            $acciones = '
            <a role="button" href="'.route('generar_boletin', ['id' =>  $row->id, 'periodo' =>  5]).'" class="btn btn-icon-only red glyphicon glyphicon-download-alt"  title="final" target="blank" ></a>
            <a role="button" href="'.route('generar_boletin_online', ['id' =>  $row->id, 'periodo' =>  5]).'"  class="btn btn-icon-only blue glyphicon glyphicon-export"  target="blank" title="primer" ></a>';
            return $acciones;
        })
        ->rawColumns(['primer','segundo','tercero','cuarto','final' ])->make(true);
    
    }


    public function boletinPdf(Request $request, $id, $periodo)
    {
        $estudiante = User::with('matriculaEstudiante')->find($id);
        $dataAcademico =[];

        
        $periodo = ParametroDetalles::with('modulos')->where('i_fk_id_parametro',Configuracion::PERIODO)->where('vc_codigo_interno',$periodo)->first();
        $modulos = $periodo->modulos->pluck('i_pk_id')->toArray();



        foreach($estudiante->matriculaEstudiante->grados->asignaturas->where('i_estado','>=',1) as $asignatura){ 
            
            if($estudiante->matriculaEstudiante->grados->vc_codigo_interno == 'inicial'){
                $dataAcademico[] = [
                    'nom_area' =>(count($asignatura->areas->where('vc_codigo_interno','Dimensión'))>0) ? $asignatura->areas->where('vc_codigo_interno','Dimensión')->first()->vc_parametro_detalle: null,
                    'area' =>$asignatura->areas->where('vc_codigo_interno','Dimensión')->first(),
                    'nom_asignatura' =>$asignatura->vc_nombre,
                    'asignatura' =>$asignatura,
                    
                ];
            }
            else{
                $dataAcademico[] = [
                    'nom_area' =>(count($asignatura->areas->where('vc_codigo_interno','Dimensión'))>0) ? $asignatura->areas->where('vc_codigo_interno','area')->first()->vc_parametro_detalle : null,
                    'area' =>$asignatura->areas->where('vc_codigo_interno','area')->first(),
                    'nom_asignatura' =>$asignatura->vc_nombre,
                    'asignatura' =>$asignatura,
                    
                ];
            }
        }

        $dataAcademico = collect($dataAcademico)->groupBy('nom_area');
        
        $observacionBoletin = ObservacionBoletin::with('estudiante', 'grados','grupo','vigencia')->where('deleted_at' , null)->where('i_fk_id_estudiante' , $id)->get();
        $sedimos=Sedimo::where('i_fk_id_estudiante' , $id)->where('deleted_at', null)->get();

        
        $data = [
            'estudiante' =>$estudiante,
            'matricula' =>$estudiante->matriculaEstudiante,
            'grupo' =>$estudiante->grupo_estudiante->first(),
            'areasInfo'=>$dataAcademico,
            'modulos'=>$modulos,
            'periodo'=>$periodo,
            'inasistencia'=>$estudiante->asistencias,
            'observacionBoletin'=>$observacionBoletin,
            'notaComportamiento' => round($sedimos->pluck('d_nota')->avg(),1),
            'coordiandora' => User::find(Configuracion::COORDINADOR_USER),
            'director' => User::find(Configuracion::RECTOR_USER)
        ];
       //dd($data);

        $view =  view('material.sections.boletin.boletinPdf',$data);
        
        //return $view;
        //exit();
       
        $pdf = PDF::loadHTML($view);
        return $pdf->download($estudiante->FullApellidos."_".date("Ymd") .".pdf"); 

    }


    public function boletinPdfOnline(Request $request, $id, $periodo)
    {
        $estudiante = User::with('matriculaEstudiante')->find($id);
        $dataAcademico =[];

        
        $periodo = ParametroDetalles::with('modulos')->where('i_fk_id_parametro',Configuracion::PERIODO)->where('vc_codigo_interno',$periodo)->first();
        $modulos = $periodo->modulos->pluck('i_pk_id')->toArray();



        foreach($estudiante->matriculaEstudiante->grados->asignaturas->where('i_estado','>=',1) as $asignatura){ 
            
            if($estudiante->matriculaEstudiante->grados->vc_codigo_interno == 'inicial'){
                $dataAcademico[] = [
                    'nom_area' =>(count($asignatura->areas->where('vc_codigo_interno','Dimensión'))>0) ? $asignatura->areas->where('vc_codigo_interno','Dimensión')->first()->vc_parametro_detalle: null,
                    'area' =>$asignatura->areas->where('vc_codigo_interno','Dimensión')->first(),
                    'nom_asignatura' =>$asignatura->vc_nombre,
                    'asignatura' =>$asignatura,
                    
                ];
            }
            else{
                $dataAcademico[] = [
                    'nom_area' =>(count($asignatura->areas->where('vc_codigo_interno','Dimensión'))>0) ? $asignatura->areas->where('vc_codigo_interno','area')->first()->vc_parametro_detalle : null,
                    'area' =>$asignatura->areas->where('vc_codigo_interno','area')->first(),
                    'nom_asignatura' =>$asignatura->vc_nombre,
                    'asignatura' =>$asignatura,
                    
                ];
            }
        }

        $dataAcademico = collect($dataAcademico)->groupBy('nom_area');
        
        $observacionBoletin = ObservacionBoletin::with('estudiante', 'grados','grupo','vigencia')->where('deleted_at' , null)->where('i_fk_id_estudiante' , $id)->get();
        $sedimos=Sedimo::where('i_fk_id_estudiante' , $id)->where('deleted_at', null)->get();

        
        $data = [
            'estudiante' =>$estudiante,
            'matricula' =>$estudiante->matriculaEstudiante,
            'grupo' =>$estudiante->grupo_estudiante->first(),
            'areasInfo'=>$dataAcademico,
            'modulos'=>$modulos,
            'periodo'=>$periodo,
            'inasistencia'=>$estudiante->asistencias,
            'observacionBoletin'=>$observacionBoletin,
            'notaComportamiento' => round($sedimos->pluck('d_nota')->avg(),1),
            'coordiandora' => User::find(Configuracion::COORDINADOR_USER),
            'director' => User::find(Configuracion::RECTOR_USER)
        ];
       //dd($data);

        $view =  view('material.sections.boletin.boletinPdf',$data);
        return $view;
        exit();
       
        $pdf = PDF::loadHTML($view);
        return $pdf->download($estudiante->FullApellidos."_".date("Ymd") .".pdf"); 

    }

    public function observacionesEstudiantes(){

        $id_docente=auth()->user()->id;
        $docenteGrupos = User::with('grupos')->where('id', $id_docente)->where('deleted_at', null)->first();
       
        $grupos = [];
        foreach ($docenteGrupos->grupos->unique() as $key => $grupo) {
            $grupos[$grupo->i_pk_id ] =  $grupo->vc_grupo;

        }

        $data =[
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'observacion'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_ANOTACIONES),
            'grupos'=>$grupos,
        ];

        return view('material.sections.boletin.observacionBoletines', $data);

    }

    public function createObservacionBoletin(Request $request){
        return $this->boletinRepository->crear($request->all());
    }

    public function tableObservacionBoletin(Request $request){

        $id_docente=auth()->user()->id;
        $docenteGrupos = User::with('grupos')->where('id', $id_docente)->where('deleted_at', null)->first(); 
        $idGrupo = $docenteGrupos->grupos[0]->i_pk_id;

        $observacionBoletin = ObservacionBoletin::with('estudiante', 'grados','grupo','vigencia','observacion')
                                ->where('i_fk_id_grupo' , $idGrupo)
                                ->where('deleted_at' , null)
                                ->get();
        
     return Datatables::of($observacionBoletin->sortBy('i_pk_id'))
        ->addColumn('estudiante', function ($row) {
            return $row->estudiante->FullApellidos;
        })->addColumn('grado', function ($row) {
            return $row->grados->vc_parametro_detalle;
        })->addColumn('grupo', function ($row) {
            return $row->grupo->vc_descripcion;
        })->addColumn('vigencia', function ($row) {
            return $row->vigencia->vc_parametro_detalle;
        })->addColumn('fecha', function ($row) {
            return $row->created_at;
        })->addColumn('observacion', function ($row) {
            return $row->observacion->vc_parametro_detalle;
        })->addColumn('editar', function ($row) {
            $acciones = '
            <a role="button" href="" data-gram="' . $row->i_pk_id . '"  class="edit-modal btn btn-info fa fa-pencil"  title="Editar" data-toggle="modal" data-target="#editar_observacion_bol" ></a>';
            return $acciones;
        })
        ->addColumn('eliminar', function ($row) {
            $acciones = '
            <a role="button" href="" data-gram="' . $row->i_pk_id . '" class="delete btn btn-danger fa fa-trash"  title="Eliminar" data-toggle="modal" data-target="#eliminar_observacion_bol" ></a>';
            return $acciones;
        })
        ->rawColumns(['editar','eliminar'])->make(true);
    
    }

    public function eliminarObservacionBoletin($idObservacion){

        $observacionBoletin = ObservacionBoletin::find($idObservacion);

        if($observacionBoletin != null){
           if($observacionBoletin->delete())
           {
                $mensajes = [
                'message'=>'Exito en la operacion',
                    'title'=>'Observación eliminada  del estudiante',
                    'type'=>'success'
                ];

                return $mensajes;

           }else{
            $mensajes = [
                'message'=>'Ocurrio un problema al eliminar la observación del estudiante',
                'title'=>'Lo sentimos',
                'type'=>'error'
            ];
            
            return $mensajes;

           }
        }else{
            $mensajes = [
                'message'=>'No se puede eliminar la observación del estudiante.',
                'title'=>'Lo sentimos',
                'type'=>'error'
            ];
                
                return $mensajes;
        }

    }

    public function editarObservacionBoletin($idObservacion){

        $observacionBoletin = ObservacionBoletin::find($idObservacion);
		return $observacionBoletin;
        
    }

}