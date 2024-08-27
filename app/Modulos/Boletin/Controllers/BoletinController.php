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
use App\Modulos\Nota\ConsolidadoNotas;
use App\Modulos\Insignia\Insignia;
use App\Modulos\Trabajo\ViewTrabajoNota;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use App\Modulos\Asistencia\Asistencia;
use App\Modulos\Asignatura\Asignatura;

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

        $grupousuarios=DB::table('tbl_grupo_usuario')->where('i_fk_id_grupo' , $request->idGrupo)->where('i_vigengia' , $request->idvigencia)->get();
        
        foreach ($grupousuarios->unique('i_fk_id_usuario') as $key => $value) {
            $estudiante =User::where('id', $value->i_fk_id_usuario)->first();
            $estudiantes->push($estudiante);
        }
        
     return Datatables::of($estudiantes->sortBy('id'))
        ->addColumn('estudiantes', function ($row) {
    
            return $row->FullApellidos;

        })->addColumn('primer', function ($row) use ($request) {
            $acciones = '
            <a role="button" href="'.route('generar_boletin', ['id' =>  $row->id, 'periodo' =>  1, 'vigencia'=>  $request->idvigencia]).'"  class="btn btn-icon-only red glyphicon glyphicon-download-alt
            "  target="blank" title="primer" ></a>
            <a role="button" href="'.route('generar_boletin_online', ['id' =>  $row->id, 'periodo' =>  1, 'vigencia'=>  $request->idvigencia]).'"  class="btn btn-icon-only blue glyphicon glyphicon-export"  target="blank" title="primer" ></a>';
            return $acciones;
        })->addColumn('segundo', function ($row)use ($request) {
            $acciones = '
            <a role="button" href="'.route('generar_boletin', ['id' =>  $row->id, 'periodo' =>  2, 'vigencia'=>  $request->idvigencia]).'" class="btn btn-icon-only red glyphicon glyphicon-download-alt"  title="segundo" target="blank" ></a>
            <a role="button" href="'.route('generar_boletin_online', ['id' =>  $row->id, 'periodo' =>  2, 'vigencia'=>  $request->idvigencia]).'"  class="btn btn-icon-only blue glyphicon glyphicon-export"  target="blank" title="primer" ></a>';
            return $acciones;
        })->addColumn('tercero', function ($row) use ($request){
            $acciones = '
            <a role="button" href="'.route('generar_boletin', ['id' =>  $row->id, 'periodo' =>  3, 'vigencia'=>  $request->idvigencia]).'" class="btn btn-icon-only red glyphicon glyphicon-download-alt"  title="tercero" target="blank" ></a>
            <a role="button" href="'.route('generar_boletin_online', ['id' =>  $row->id, 'periodo' =>  3, 'vigencia'=>  $request->idvigencia]).'"  class="btn btn-icon-only blue glyphicon glyphicon-export"  target="blank" title="primer" ></a>';
            return $acciones;
        })->addColumn('cuarto', function ($row) use ($request){
            $acciones = '
            <a role="button" href="'.route('generar_boletin', ['id' =>  $row->id, 'periodo' =>  4, 'vigencia'=>  $request->idvigencia]).'" class="btn btn-icon-only red glyphicon glyphicon-download-alt"  title="cuarto" target="blank"></a>
            <a role="button" href="'.route('generar_boletin_online', ['id' =>  $row->id, 'periodo' =>  4, 'vigencia'=>  $request->idvigencia]).'"  class="btn btn-icon-only blue glyphicon glyphicon-export"  target="blank" title="primer" ></a>';
            return $acciones;
        })->addColumn('final', function ($row) use ($request){
            $acciones = '
            <a role="button" href="'.route('generar_boletin_final', ['id' =>  $row->id, 'periodo' =>  5, 'vigencia'=>  $request->idvigencia]).'" class="btn btn-icon-only red glyphicon glyphicon-download-alt"  title="final" target="blank" ></a>
            <a role="button" href="'.route('generar_boletin_online_final', ['id' =>  $row->id, 'periodo' =>  5, 'vigencia'=>  $request->idvigencia]).'"  class="btn btn-icon-only blue glyphicon glyphicon-export"  target="blank" title="primer" ></a>';
            return $acciones;
        })
        ->rawColumns(['primer','segundo','tercero','cuarto','final' ])->make(true);
    
    }


    public function boletinPdf(Request $request, $id, $periodo, $vigencia)
    {
        $estudiante = User::with('matriculasEstudiante')->find($id);
        $dataAcademico =[];

        
        $periodo = ParametroDetalles::with('modulos')->where('i_fk_id_parametro',Configuracion::PERIODO)->where('vc_codigo_interno',$periodo)->first();

        $periodo1Mod = ParametroDetalles::with('modulos')->where('i_fk_id_padre',Configuracion::PERIODO_1)->get()->pluck('i_pk_id')->toArray();
        $periodo2Mod = ParametroDetalles::with('modulos')->where('i_fk_id_padre',Configuracion::PERIODO_2)->get()->pluck('i_pk_id')->toArray();
        $periodo3Mod = ParametroDetalles::with('modulos')->where('i_fk_id_padre',Configuracion::PERIODO_3)->get()->pluck('i_pk_id')->toArray();
        $periodo4Mod = ParametroDetalles::with('modulos')->where('i_fk_id_padre',Configuracion::PERIODO_4)->get()->pluck('i_pk_id')->toArray();
        
     
        $consolidado =  ConsolidadoNotas::where('i_fk_id_estudiante',$estudiante->id)
                        ->where('i_fk_id_grupo',$estudiante->grupo_estudiante->where('vc_year',$vigencia)->first()->i_pk_id)
                        ->where('vc_year',$vigencia)
                        ->get(['i_pk_id','i_fk_id_estudiante','i_fk_id_grado','i_fk_id_grupo','vc_year','i_fk_id_periodo','tx_notas','d_promedio','d_promedio_comportamiento','d_promedio_insignias']);

        

        //foreach($estudiante->matriculaEstudiante->grados->asignaturas->where('i_estado','>=',1)->where('i_vigencia',$vigencia) as $asignatura){ 

        $matriculaVigencia = $estudiante->matriculaEstudiante()->where('vc_year',Configuracion::VIGENCIA_ACTUAL_NEW)->first();

        foreach($matriculaVigencia->grados->asignaturas->where('i_estado','>=',1)->where('i_vigencia',$vigencia) as $asignatura){    
            if($matriculaVigencia->grados->vc_codigo_interno == 'inicial'){
        
                $dataAcademico[] = [
                    'nom_area' =>(count($asignatura->areas->where('vc_codigo_interno','Dimensión'))>0) ? $asignatura->areas->where('vc_codigo_interno','Dimensión')->first()->vc_parametro_detalle: null,
                    'area' =>$asignatura->areas->where('vc_codigo_interno','Dimensión')->first(),
                    'nom_asignatura' =>$asignatura->vc_nombre,
                    'asignatura' =>$asignatura,
                    
                ];
            }
            else{
                $dataAcademico[] = [
                    'nom_area' =>(count($asignatura->areas->where('vc_codigo_interno','area'))>0) ? $asignatura->areas->where('vc_codigo_interno','area')->first()->vc_parametro_detalle : null,
                    'area' =>$asignatura->areas->where('vc_codigo_interno','area')->first(),
                    'nom_asignatura' =>$asignatura->vc_nombre,
                    'asignatura' =>$asignatura,
                    
                ];
            }
        }

        $dataAcademico = collect($dataAcademico)->groupBy('nom_area');
        
        $observacionBoletin = ObservacionBoletin::with('estudiante', 'grados','grupo','vigencia')->where('deleted_at' , null)->where('vc_year',$vigencia)->where('i_fk_id_estudiante' , $id)->where('i_fk_id_periodo' , $periodo->i_pk_id)->get();
        $sedimos=Sedimo::where('i_fk_id_estudiante' , $id)->where('deleted_at', null)->get();

        $consolidadoP1 = $consolidado->where('i_fk_id_periodo', Configuracion::PERIODO_1);
        $consolidadoP2 = $consolidado->where('i_fk_id_periodo', Configuracion::PERIODO_2);
        $consolidadoP3 = $consolidado->where('i_fk_id_periodo', Configuracion::PERIODO_3);
        $consolidadoP4 = $consolidado->where('i_fk_id_periodo', Configuracion::PERIODO_4);
        
        $data = [
            'estudiante' =>$estudiante,
            'matricula' =>$estudiante->matriculaEstudiante()->where('vc_year',$vigencia)->first(),
            'grupo' =>$estudiante->grupo_estudiante->where('vc_year',$vigencia)->first(),
            'areasInfo'=>$dataAcademico,
            'periodo'=>$periodo,
            'inasistencia'=>$estudiante->asistencias,
            'observacionBoletin'=>$observacionBoletin,
            'notaComportamiento1' => round($sedimos->whereIn('i_fk_id_modulo',$periodo1Mod)->pluck('d_nota')->avg(),1),
            'notaComportamiento2' => round($sedimos->whereIn('i_fk_id_modulo',$periodo2Mod)->pluck('d_nota')->avg(),1),
            'notaComportamiento3' => round($sedimos->whereIn('i_fk_id_modulo',$periodo3Mod)->pluck('d_nota')->avg(),1),
            'notaComportamiento4' => round($sedimos->whereIn('i_fk_id_modulo',$periodo4Mod)->pluck('d_nota')->avg(),1),
            'coordiandora' => User::find(Configuracion::COORDINADOR_USER),
            'director' => User::find(Configuracion::RECTOR_USER),
            'consolidadoP1' => (count($consolidadoP1)>0) ? $consolidadoP1->first() : null,
            'notasP1' => (count($consolidadoP1)>0) ?  collect(json_decode( $consolidadoP1->first()->tx_notas)): null,
            'consolidadoP2' => (count($consolidadoP2)>0) ? $consolidadoP2->first() : null,
            'notasP2' =>  (count($consolidadoP2)>0) ? collect(json_decode( $consolidadoP2->first()->tx_notas)): null,
            'consolidadoP3' => (count($consolidadoP3)>0) ? $consolidadoP3->first() : null,
            'notasP3' => (count($consolidadoP3)>0) ? collect(json_decode( $consolidadoP3->first()->tx_notas)) : null,
            'consolidadoP4' => (count($consolidadoP4)>0) ? $consolidadoP4->first() : null,
            'notasP4' => (count($consolidadoP4)>0) ? collect(json_decode( $consolidadoP4->first()->tx_notas)): null,
        ];

        $view =  view('material.sections.boletin.boletinPdf',$data);
        
        //return $view;
        //exit();
       
        $pdf = PDF::loadHTML($view);
        return $pdf->download($estudiante->FullApellidos."_".date("Ymd") .".pdf"); 

    }


    public function boletinPdfOnline(Request $request, $id, $idperiodo, $vigencia)
    {
        $estudiante = User::with('matriculasEstudiante')->find($id);
        $dataAcademico =[];
        
        $periodo = ParametroDetalles::with('modulos')->where('i_fk_id_parametro',Configuracion::PERIODO)->where('vc_codigo_interno',$idperiodo)->first();
        
        $periodo1Mod = ParametroDetalles::with('modulos')->where('i_fk_id_padre',Configuracion::PERIODO_1)->get()->pluck('i_pk_id')->toArray();
        $periodo2Mod = ParametroDetalles::with('modulos')->where('i_fk_id_padre',Configuracion::PERIODO_2)->get()->pluck('i_pk_id')->toArray();
        $periodo3Mod = ParametroDetalles::with('modulos')->where('i_fk_id_padre',Configuracion::PERIODO_3)->get()->pluck('i_pk_id')->toArray();
        $periodo4Mod = ParametroDetalles::with('modulos')->where('i_fk_id_padre',Configuracion::PERIODO_4)->get()->pluck('i_pk_id')->toArray();
        
        //dd($estudiante->grupo_estudiante);
        $consolidado =  ConsolidadoNotas::where('i_fk_id_estudiante',$estudiante->id)
                        ->where('i_fk_id_grupo',$estudiante->grupo_estudiante->where('vc_year',$vigencia)->first()->i_pk_id)
                        ->where('vc_year',$vigencia)
                        ->get(['i_pk_id','i_fk_id_estudiante','i_fk_id_grado','i_fk_id_grupo','vc_year','i_fk_id_periodo','tx_notas','d_promedio','d_promedio_comportamiento','d_promedio_insignias']);

        

        //foreach($estudiante->matriculaEstudiante->grados->asignaturas->where('i_estado','>=',1)->where('i_vigencia',$vigencia) as $asignatura){ 

        $matriculaVigencia = $estudiante->matriculaEstudiante()->where('vc_year',Configuracion::VIGENCIA_ACTUAL_NEW)->first();
        
        foreach($matriculaVigencia->grados->asignaturas->where('i_estado','>=',1)->where('i_vigencia',$vigencia) as $asignatura){    

            if($asignatura->areas[0]->vc_parametro_detalle != "Comportamiento")
            

            if($matriculaVigencia->grados->vc_codigo_interno == 'inicial'){
                $dataAcademico[] = [
                    'nom_area' =>(count($asignatura->areas->where('vc_codigo_interno','Dimensión'))>0) ? $asignatura->areas->where('vc_codigo_interno','Dimensión')->first()->vc_parametro_detalle: null,
                    'area' =>$asignatura->areas->where('vc_codigo_interno','Dimensión')->first(),
                    'nom_asignatura' =>$asignatura->vc_nombre,
                    'asignatura' =>$asignatura,
                    
                ];
            }
            else{
                $dataAcademico[] = [
                    'nom_area' =>(count($asignatura->areas->where('vc_codigo_interno','area'))>0) ? $asignatura->areas->where('vc_codigo_interno','area')->first()->vc_parametro_detalle : null,
                    'area' =>$asignatura->areas->where('vc_codigo_interno','area')->first(),
                    'nom_asignatura' =>$asignatura->vc_nombre,
                    'asignatura' =>$asignatura,
                    
                ];
            }
        }

        $dataAcademico = collect($dataAcademico)->groupBy('nom_area');
        
        $observacionBoletin = ObservacionBoletin::with('estudiante', 'grados','grupo','vigencia')->where('deleted_at' , null)->where('vc_year',$vigencia)->where('i_fk_id_estudiante' , $id)->where('i_fk_id_periodo' , $periodo->i_pk_id)->get();
        
        $sedimos=Sedimo::where('i_fk_id_estudiante' , $id)->where('deleted_at', null)->get();

        $consolidadoP1 = $consolidado->where('i_fk_id_periodo', Configuracion::PERIODO_1);
        $consolidadoP2 = $consolidado->where('i_fk_id_periodo', Configuracion::PERIODO_2);
        $consolidadoP3 = $consolidado->where('i_fk_id_periodo', Configuracion::PERIODO_3);
        $consolidadoP4 = $consolidado->where('i_fk_id_periodo', Configuracion::PERIODO_4);
        
        $data = [
            'estudiante' =>$estudiante,
            'matricula' =>$estudiante->matriculaEstudiante()->where('vc_year',$vigencia)->first(),
            'grupo' =>$estudiante->grupo_estudiante->where('vc_year',$vigencia)->first(),
            'areasInfo'=>$dataAcademico,
            'periodo'=>$periodo,
            'inasistencia'=>$estudiante->asistencias,
            'observacionBoletin'=>$observacionBoletin,
            'notaComportamiento1' => round($sedimos->whereIn('i_fk_id_modulo',$periodo1Mod)->pluck('d_nota')->avg(),1),
            'notaComportamiento2' => round($sedimos->whereIn('i_fk_id_modulo',$periodo2Mod)->pluck('d_nota')->avg(),1),
            'notaComportamiento3' => round($sedimos->whereIn('i_fk_id_modulo',$periodo3Mod)->pluck('d_nota')->avg(),1),
            'notaComportamiento4' => round($sedimos->whereIn('i_fk_id_modulo',$periodo4Mod)->pluck('d_nota')->avg(),1),
            'coordiandora' => User::find(Configuracion::COORDINADOR_USER),
            'director' => User::find(Configuracion::RECTOR_USER),
            'consolidadoP1' => (count($consolidadoP1)>0) ? $consolidadoP1->first() : null,
            'notasP1' => (count($consolidadoP1)>0) ?  collect(json_decode( $consolidadoP1->first()->tx_notas)): null,
            'consolidadoP2' => (count($consolidadoP2)>0) ? $consolidadoP2->first() : null,
            'notasP2' =>  (count($consolidadoP2)>0) ? collect(json_decode( $consolidadoP2->first()->tx_notas)): null,
            'consolidadoP3' => (count($consolidadoP3)>0) ? $consolidadoP3->first() : null,
            'notasP3' => (count($consolidadoP3)>0) ? collect(json_decode( $consolidadoP3->first()->tx_notas)) : null,
            'consolidadoP4' => (count($consolidadoP4)>0) ? $consolidadoP4->first() : null,
            'notasP4' => (count($consolidadoP4)>0) ? collect(json_decode( $consolidadoP4->first()->tx_notas)): null,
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
            'periodos'=>$this->parametrosRepository->obtenerParametro(Configuracion::PERIODO),
        ];

        return view('material.sections.boletin.observacionBoletines', $data);

    }

    public function createObservacionBoletin(Request $request){
        return $this->boletinRepository->crear($request->all());
    }

    public function tableObservacionBoletin(Request $request){

        $observacionBoletin = ObservacionBoletin::with('estudiante', 'grados','grupo','vigencia','observacion','periodos')
                                ->where('i_fk_id_grupo' , $request['idGrupo'])
                                ->where('i_fk_id_periodo' , $request['idPeriodo'])
                                ->where('vc_year' , $request['idVigencia'])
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
            return ($row->i_tipo==1) ? $row->observacion->vc_parametro_detalle : $row->tx_observacion;
        })->addColumn('periodo', function ($row) {
            return $row->periodos->vc_parametro_detalle;
        })->addColumn('tipo', function ($row) {
            return ($row->i_tipo==1) ? 'Observador' : 'Enfermeria' ;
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


    public function index_puesto(){

        $asignaturas = Asignatura::where('i_estado', 1)->pluck('vc_nombre','i_pk_id')->toArray();
        ksort($asignaturas);
        $grupos = GrupoAcademico::where('i_estado', 1)
        ->orderBy('vc_grupo')
        ->get(['i_pk_id', 'vc_grupo', 'i_fk_grado'])->toArray();
         ksort($grupos);

        $data =[
            'asignaturas'=>$asignaturas,
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'periodos'=>$this->parametrosRepository->obtenerParametro(Configuracion::PERIODO),
            'grupos'=>$grupos,
        ];
      
        return view('material.sections.puestos.index', $data);
       
    }

    public function actualizar_notas_puesto(Request $request) {
        
        $estudiantes =[];

        $grupousuarios=DB::table('tbl_grupo_usuario')
                        ->where('i_fk_id_grupo' , $request->val_grupo)
                        ->where('deleted_at', null)
                        ->get(['i_fk_id_usuario']);
        
        $periodo = ParametroDetalles::with('modulos')->find($request->val_periodo);
        $modulos = $periodo->modulos->pluck('i_pk_id')->toArray();
     

        foreach ($grupousuarios as $key => $value) {
            $estudiante =User::where('id', $value->i_fk_id_usuario)->first(['id']);
            
                $array_promedios = [];
                $sumaTotalAsignatura = 0;
                $numeroTotalAsignatura = 0;                      
                $promedioTotalAsignatura = 0; 
            
            $matriculaVigencia = $estudiante->matriculaEstudiante()->where('vc_year',$request->val_vigencia)->first();
           
            if( $matriculaVigencia   &&  isset($matriculaVigencia->grados)){ 

                foreach($matriculaVigencia->grados->asignaturas->where('i_vigencia',$request->val_vigencia)->where('i_estado','>=',1) as $asignatura){ 
                    //if($asignatura->vc_nombre !="Comportamiento"){

                                $sumaNota = 0;
                                $numeroNota = 0;                      
                                $promedioNota = 0;   

                                $SERsumaNota = 0;
                                $SERnumeroNota = 0;                      
                                $SERpromedioNota = 0;           

                                $SABsumaNota = 0;
                                $SABnumeroNota = 0;                      
                                $SABpromedioNota = 0;  

                                $SAHsumaNota = 0;
                                $SAHnumeroNota = 0;                      
                                $SAHpromedioNota = 0;

                                $trabaConEvidencia = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)
                                                        ->where('i_fk_id_grupo',$request->val_grupo)->where('i_nivelacion',1);
                              
                                                      
                                $array_trabajo_evidencia = [];
                                if(count($trabaConEvidencia)>0 ){

                                    foreach($trabaConEvidencia  as $key =>  $trabajo){
                                        $js_estudiantes_nivelacion = json_decode($trabajo->js_estudiantes_nivelacion);

                                        if (in_array($estudiante->id, $js_estudiantes_nivelacion)) {
                                            array_push($array_trabajo_evidencia, $trabajo);
                                        }
                                    }
                                }

                               

                                $SERpromedioPonderado = Configuracion::SER_PONDERADO;
                                $SAHpromedioPonderado = Configuracion::SAH_PONDERADO;
                                $SABpromedioPonderado = Configuracion::SAB_PONDERADO;

                                
                                if(count($array_trabajo_evidencia)>0){

                                    
                                        foreach($array_trabajo_evidencia  as $key =>  $trabajo){
    
                                            $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();
                                            if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                $nota->i_calificacion = 1;

                                                $sumaNota += $nota->i_calificacion;
                                                $numeroNota++;
                                                
                                            }
                                            
                                        }

                                    
                                        $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 'P.N';                      
                                        $SERpromedioNota = $promedioNota;                      
                                        $SABpromedioNota = $promedioNota;                      
                                        $SAHpromedioNota = $promedioNota;
                                }
                                else{
                                    
                                        foreach($asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo',$request->val_grupo)->where('i_nivelacion',0)  as $key =>  $trabajo){
                                            
                                                $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();

                                                if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                    if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                    $nota->i_calificacion = 1;

                                                    $sumaNota += $nota->i_calificacion;
                                                    $numeroNota++;

                                                    if($trabajo->tipo->vc_codigo_interno == "SSer"){
                                                        $SERsumaNota += $nota->i_calificacion;
                                                        $SERnumeroNota++;
                                                    }

                                                    if($trabajo->tipo->vc_codigo_interno == "SSa"){
                                                        $SABsumaNota += $nota->i_calificacion;
                                                        $SABnumeroNota++;
                                                    }

                                                    if($trabajo->tipo->vc_codigo_interno == "SH"){
                                                        $SAHsumaNota += $nota->i_calificacion;
                                                        $SAHnumeroNota++;
                                                    }
                                                    
                                                }

                                                
                                                if($trabajo->tipo->vc_codigo_interno == "SSer" && !$nota){
                                                    $SERsumaNota += 2;
                                                    $SERnumeroNota++;
                                                }

                                                if($trabajo->tipo->vc_codigo_interno == "SSa" && !$nota ){
                                                    $SABsumaNota += 2;
                                                    $SABnumeroNota++;
                                                }
                                                if($trabajo->tipo->vc_codigo_interno == "SH" && !$nota){
                                                    $SAHsumaNota += 2;
                                                    $SAHnumeroNota++;
                                                }

                                        }

                                       
                                    
                                        $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 0;                      
                                        $SERpromedioNota = ($SERnumeroNota>0) ? round($SERsumaNota/$SERnumeroNota,1) : 0;                      
                                        $SABpromedioNota = ($SABnumeroNota>0) ? round($SABsumaNota/$SABnumeroNota,1) : 0;                      
                                        $SAHpromedioNota = ($SAHnumeroNota>0) ? round($SAHsumaNota/$SAHnumeroNota,1) : 0;
                                }
                                
                                

                                if($SERpromedioNota == 'P.N' )// si la nota de nivelacion esta pendiente
                                    $promedioAsignatura = 3.3;
                                else{
                                    $porcentajeSSer = ($SERpromedioPonderado>0) ? ($SERpromedioNota * $SERpromedioPonderado)/5: 0;
                                    $porcentajeSah = ($SAHpromedioPonderado>0) ? ($SAHpromedioNota*$SAHpromedioPonderado)/5  : 0;
                                    $porcentajeSSab = ($SABpromedioPonderado>0) ?  ($SABpromedioNota*$SABpromedioPonderado)/5 : 0;
                                    $porcentajeTotal = $porcentajeSSer+$porcentajeSah+$porcentajeSSab;
                                    $promedioAsignatura = ($porcentajeTotal>0) ? round(($porcentajeTotal*5)/100,1) : 0;
                                }

                                
                                $ihs = $asignatura->docentes()->wherePivot('i_fk_id_grupo', $request->val_grupo)->first(); 
                                $ina = count($estudiante->asistencias->where('i_fk_id_asignatura',$asignatura->i_pk_id));

                                if(is_numeric($promedioAsignatura)){
                                    $sumaTotalAsignatura += $promedioAsignatura;
                                    $numeroTotalAsignatura++;
                                }
                                //if(!isset($ihs->pivot))
                            
                              
                                
                                $array_promedios[] = [
                                    'id_asignatura' =>$asignatura->i_pk_id,
                                    'asignatura' =>$asignatura->vc_nombre,
                                    'promedio' =>$promedioAsignatura,
                                    'ser' =>($SERpromedioNota>0) ? $SERpromedioNota : "N/A",
                                    'saber' =>($SABpromedioNota>0) ? $SABpromedioNota : "N/A",
                                    'saberh' =>($SAHpromedioNota>0) ? $SAHpromedioNota : "N/A",
                                    'ihs' =>$ihs->pivot->i_ihs,
                                    'ina' =>$ina,
                                ];

                               

                    //}

                }
                
                #if($numeroTotalAsignatura==0){
                 #   dd($estudiante->matriculaEstudiante->grados);
                #}
                $promedioTotalAsignatura = $sumaTotalAsignatura/$numeroTotalAsignatura;
            }


            //$sedimos=Sedimo::where('i_fk_id_estudiante' , $estudiante->id)->where('deleted_at', null)->get(['d_nota']);

            $consolidado = ConsolidadoNotas::where('i_fk_id_estudiante',$estudiante->id)
                                        ->where('i_fk_id_grupo',$request->val_grupo)
                                        ->where('vc_year',$request->val_vigencia)
                                        ->where('i_fk_id_periodo',$request->val_periodo)
                                        ->first(['i_pk_id','i_fk_id_estudiante','i_fk_id_grado','i_fk_id_grupo','vc_year','i_fk_id_periodo','tx_notas','d_promedio','d_promedio_comportamiento','d_promedio_insignias']);
           
            //$num_insignia   =   Insignia::where('i_fk_id_estudiante', $estudiante->id)->where('deleted_at', null)->get(['i_pk_id']);


            if($consolidado !=null ){
              
                $consolidado->i_fk_id_estudiante  = $estudiante->id;
                $consolidado->i_fk_id_grado     = $request->val_grado;
                $consolidado->i_fk_id_grupo     = $request->val_grupo;
                $consolidado->vc_year           = $request->val_vigencia;
                $consolidado->i_fk_id_periodo   = $request->val_periodo;
                $consolidado->tx_notas          = json_encode($array_promedios);
                $consolidado->d_promedio        = round($promedioTotalAsignatura,1);
                $consolidado->d_promedio_comportamiento        = 0;
                $consolidado->d_promedio_insignias             = 0;
                $consolidado->save();
                ///dd($consolidado->i_pk_id);
            }else{

                $consolidado = new ConsolidadoNotas;
                $consolidado->i_fk_id_estudiante  = $estudiante->id;
                $consolidado->i_fk_id_grado     = $request->val_grado;
                $consolidado->i_fk_id_grupo     = $request->val_grupo;
                $consolidado->vc_year           = $request->val_vigencia;
                $consolidado->i_fk_id_periodo   = $request->val_periodo;
                $consolidado->tx_notas          = json_encode($array_promedios);
                $consolidado->d_promedio        = round($promedioTotalAsignatura,1);
                $consolidado->d_promedio_comportamiento        = 0;
                $consolidado->d_promedio_insignias             = 0;
                $consolidado->save();
            }


       
            
        }
        return $estudiantes;
    }

    public function actualizar_notas_estudiante(Request $request) {
        
        $estudiantes =[];
        $asignaturaSeleccionada = $request->asignaturas;
       
        
        $periodo = ParametroDetalles::with('modulos')->find($request->periodo);
        $modulos = $periodo->modulos->pluck('i_pk_id')->toArray();
            // id = 2255
            $estudiante =User::where('id', $request->estudiante)->first(['id']);
            
                $array_promedios = [];
                $sumaTotalAsignatura = 0;
                $numeroTotalAsignatura = 0;                      
                $promedioTotalAsignatura = 0; 
            
            $matriculaVigencia = $estudiante->matriculaEstudiante()->where('vc_year',$request->vigencia)->first();
            
            if($matriculaVigencia && isset($matriculaVigencia->grados)){ 

                if(is_null($asignaturaSeleccionada)) {
                foreach($matriculaVigencia->grados->asignaturas->where('i_vigencia',$request->vigencia)->where('i_estado','>=',1) as $asignatura){ 
                    //if($asignatura->vc_nombre !="Comportamiento"){

                                $sumaNota = 0;
                                $numeroNota = 0;                      
                                $promedioNota = 0;   

                                $SERsumaNota = 0;
                                $SERnumeroNota = 0;                      
                                $SERpromedioNota = 0;           

                                $SABsumaNota = 0;
                                $SABnumeroNota = 0;                      
                                $SABpromedioNota = 0;  

                                $SAHsumaNota = 0;
                                $SAHnumeroNota = 0;                      
                                $SAHpromedioNota = 0;
                                
                                $trabaConEvidencia = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)
                                                        ->where('i_fk_id_grupo',$request->grupo)->where('i_nivelacion',1);
                   
                                // if ($estudiante->id == 2255 || $estudiante->id == 2189 || $estudiante->id == 551 || $estudiante->id == 1017 || $estudiante->id == 649 || $estudiante->id == 658 || $estudiante->id == 697 || $estudiante->id == 896) {

                                //     $gruposusuario = DB::table('tbl_grupo_usuario')->where('i_fk_id_usuario', $estudiante->id)->where('i_vigengia', $request->vigencia)->get();

                                //     foreach ($gruposusuario as $key => $grupo) {
                                //         if ($grupo->deleted_at != null) {
                                //             $grupoAnt = $grupo->i_fk_id_grupo;
                                //         }
                                //     }
                                    
                                //     if ($trabaConEvidencia->count() == 0) {
                                //         $trabaConEvidencia = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo', $grupoAnt)->where('i_nivelacion',1);
                                //     }
                                // }
                                                
                                $array_trabajo_evidencia = [];
                                if(count($trabaConEvidencia)>0){

                                    foreach($trabaConEvidencia  as $key =>  $trabajo){
                                        $js_estudiantes_nivelacion = json_decode($trabajo->js_estudiantes_nivelacion);

                                        if (in_array($estudiante->id, $js_estudiantes_nivelacion)) {
                                            array_push($array_trabajo_evidencia, $trabajo);
                                        }
                                    }
                                }

                               

                                $SERpromedioPonderado = Configuracion::SER_PONDERADO;
                                $SAHpromedioPonderado = Configuracion::SAH_PONDERADO;
                                $SABpromedioPonderado = Configuracion::SAB_PONDERADO;

                                
                                if(count($array_trabajo_evidencia)>0){

                                    
                                        foreach($array_trabajo_evidencia  as $key =>  $trabajo){
    
                                            $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();
                                            if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                $nota->i_calificacion = 1;

                                                $sumaNota += $nota->i_calificacion;
                                                $numeroNota++;
                                                
                                            }
                                            
                                        }

                                    
                                        $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 'P.N';                      
                                        $SERpromedioNota = $promedioNota;                      
                                        $SABpromedioNota = $promedioNota;                      
                                        $SAHpromedioNota = $promedioNota;
                                }
                                else{

                                //     if ($estudiante->id == 2255 || $estudiante->id == 2189 || $estudiante->id == 551 || $estudiante->id == 1017 || $estudiante->id == 649 || $estudiante->id == 658 || $estudiante->id == 697 || $estudiante->id == 896) {

                                //         $gruposusuario = DB::table('tbl_grupo_usuario')->where('i_fk_id_usuario', $estudiante->id)->where('i_vigengia', $request->vigencia)->get();
                                        
                                //         foreach ($gruposusuario as $key => $grupo) {
                                //             if ($grupo->deleted_at != null) {
                                //                 $grupoAnt = $grupo->i_fk_id_grupo;
                                //             }
                                //         }
                                        
                                //         $trabajos = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo', $grupoAnt)->where('i_nivelacion',0);

                                //    }else{

                                       $trabajos = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo',$request->grupo)->where('i_nivelacion',0);
                                        $sumaNota = 0;
                                $numeroNota = 0;                      
                                $promedioNota = 0;   

                                $SERsumaNota = 0;
                                $SERnumeroNota = 0;                      
                                $SERpromedioNota = 0;           

                                $SABsumaNota = 0;
                                $SABnumeroNota = 0;                      
                                $SABpromedioNota = 0;  

                                $SAHsumaNota = 0;
                                $SAHnumeroNota = 0;                      
                                $SAHpromedioNota = 0;
                                
                                $trabaConEvidencia = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)
                                                        ->where('i_fk_id_grupo',$request->grupo)->where('i_nivelacion',1);
                                
                                // if ($estudiante->id == 2255 || $estudiante->id == 2189 || $estudiante->id == 551 || $estudiante->id == 1017 || $estudiante->id == 649 || $estudiante->id == 658 || $estudiante->id == 697 || $estudiante->id == 896) {

                                //     $gruposusuario = DB::table('tbl_grupo_usuario')->where('i_fk_id_usuario', $estudiante->id)->where('i_vigengia', $request->vigencia)->get();

                                //     foreach ($gruposusuario as $key => $grupo) {
                                //         if ($grupo->deleted_at != null) {
                                //             $grupoAnt = $grupo->i_fk_id_grupo;
                                //         }
                                //     }
                                    
                                //     if ($trabaConEvidencia->count() == 0) {
                                //         $trabaConEvidencia = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo', $grupoAnt)->where('i_nivelacion',1);
                                //     }
                                // }
                                                
                                $array_trabajo_evidencia = [];
                                if(count($trabaConEvidencia)>0){

                                    foreach($trabaConEvidencia  as $key =>  $trabajo){
                                        $js_estudiantes_nivelacion = json_decode($trabajo->js_estudiantes_nivelacion);

                                        if (in_array($estudiante->id, $js_estudiantes_nivelacion)) {
                                            array_push($array_trabajo_evidencia, $trabajo);
                                        }
                                    }
                                }

                               

                                $SERpromedioPonderado = Configuracion::SER_PONDERADO;
                                $SAHpromedioPonderado = Configuracion::SAH_PONDERADO;
                                $SABpromedioPonderado = Configuracion::SAB_PONDERADO;

                                
                                if(count($array_trabajo_evidencia)>0){

                                    
                                        foreach($array_trabajo_evidencia  as $key =>  $trabajo){
    
                                            $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();
                                            if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                $nota->i_calificacion = 1;

                                                $sumaNota += $nota->i_calificacion;
                                                $numeroNota++;
                                                
                                            }
                                            
                                        }

                                    
                                        $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 'P.N';                      
                                        $SERpromedioNota = $promedioNota;                      
                                        $SABpromedioNota = $promedioNota;                      
                                        $SAHpromedioNota = $promedioNota;
                                }

                                //    }
                                        
                                        foreach($trabajos  as $key =>  $trabajo){
                                                
                                                $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();

                                                if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                    if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                    $nota->i_calificacion = 1;

                                                    $sumaNota += $nota->i_calificacion;
                                                    $numeroNota++;

                                                    if($trabajo->tipo->vc_codigo_interno == "SSer"){
                                                        $SERsumaNota += $nota->i_calificacion;
                                                        $SERnumeroNota++;
                                                    }

                                                    if($trabajo->tipo->vc_codigo_interno == "SSa"){
                                                        $SABsumaNota += $nota->i_calificacion;
                                                        $SABnumeroNota++;
                                                    }

                                                    if($trabajo->tipo->vc_codigo_interno == "SH"){
                                                        $SAHsumaNota += $nota->i_calificacion;
                                                        $SAHnumeroNota++;
                                                    }
                                                    
                                                }

                                                
                                                if($trabajo->tipo->vc_codigo_interno == "SSer" && !$nota){
                                                    $SERsumaNota += 2;
                                                    $SERnumeroNota++;
                                                }

                                                if($trabajo->tipo->vc_codigo_interno == "SSa" && !$nota ){
                                                    $SABsumaNota += 2;
                                                    $SABnumeroNota++;
                                                }
                                                if($trabajo->tipo->vc_codigo_interno == "SH" && !$nota){
                                                    $SAHsumaNota += 2;
                                                    $SAHnumeroNota++;
                                                }

                                        }

                                       
                                    
                                        $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 0;                      
                                        $SERpromedioNota = ($SERnumeroNota>0) ? round($SERsumaNota/$SERnumeroNota,1) : 0;                      
                                        $SABpromedioNota = ($SABnumeroNota>0) ? round($SABsumaNota/$SABnumeroNota,1) : 0;                      
                                        $SAHpromedioNota = ($SAHnumeroNota>0) ? round($SAHsumaNota/$SAHnumeroNota,1) : 0;
                                }
                                
                                

                                if($SERpromedioNota == 'P.N' )// si la nota de nivelacion esta pendiente
                                    $promedioAsignatura = 3.3;
                                else{
                                    $porcentajeSSer = ($SERpromedioPonderado>0) ? ($SERpromedioNota * $SERpromedioPonderado)/5: 0;
                                    $porcentajeSah = ($SAHpromedioPonderado>0) ? ($SAHpromedioNota*$SAHpromedioPonderado)/5  : 0;
                                    $porcentajeSSab = ($SABpromedioPonderado>0) ?  ($SABpromedioNota*$SABpromedioPonderado)/5 : 0;
                                    $porcentajeTotal = $porcentajeSSer+$porcentajeSah+$porcentajeSSab;
                                    $promedioAsignatura = ($porcentajeTotal>0) ? round(($porcentajeTotal*5)/100,1) : 0;
                                }

                                
                                $ihs = $asignatura->docentes()->wherePivot('i_fk_id_grupo', $request->grupo)->first(); 
                                $ina = count($estudiante->asistencias->where('i_fk_id_asignatura',$asignatura->i_pk_id));

                                if(is_numeric($promedioAsignatura)){
                                    $sumaTotalAsignatura += $promedioAsignatura;
                                    $numeroTotalAsignatura++;
                                }
                                //if(!isset($ihs->pivot))
                            
                              
                                
                                $array_promedios[] = [
                                    'id_asignatura' =>$asignatura->i_pk_id,
                                    'asignatura' =>$asignatura->vc_nombre,
                                    'promedio' =>$promedioAsignatura,
                                    'ser' =>($SERpromedioNota>0) ? $SERpromedioNota : "N/A",
                                    'saber' =>($SABpromedioNota>0) ? $SABpromedioNota : "N/A",
                                    'saberh' =>($SAHpromedioNota>0) ? $SAHpromedioNota : "N/A",
                                    'ihs' =>$ihs->pivot->i_ihs,
                                    'ina' =>$ina,
                                ];

                               

                    //}

                }
            }else{
                $asignatura = $asignaturaSeleccionada; 
           
                    //if($asignatura->vc_nombre !="Comportamiento"){

                                $sumaNota = 0;
                                $numeroNota = 0;                      
                                $promedioNota = 0;   

                                $SERsumaNota = 0;
                                $SERnumeroNota = 0;                      
                                $SERpromedioNota = 0;           

                                $SABsumaNota = 0;
                                $SABnumeroNota = 0;                      
                                $SABpromedioNota = 0;  

                                $SAHsumaNota = 0;
                                $SAHnumeroNota = 0;                      
                                $SAHpromedioNota = 0;
                                
                                $trabaConEvidencia = $asignaturaSeleccionada->trabajos->whereIn('i_fk_id_modulo',$modulos)
                                                        ->where('i_fk_id_grupo',$request->grupo)->where('i_nivelacion',1);
                                
                                // if ($estudiante->id == 2255 || $estudiante->id == 2189 || $estudiante->id == 551 || $estudiante->id == 1017 || $estudiante->id == 649 || $estudiante->id == 658 || $estudiante->id == 697 || $estudiante->id == 896) {

                                //     $gruposusuario = DB::table('tbl_grupo_usuario')->where('i_fk_id_usuario', $estudiante->id)->where('i_vigengia', $request->vigencia)->get();

                                //     foreach ($gruposusuario as $key => $grupo) {
                                //         if ($grupo->deleted_at != null) {
                                //             $grupoAnt = $grupo->i_fk_id_grupo;
                                //         }
                                //     }
                                    
                                //     if ($trabaConEvidencia->count() == 0) {
                                //         $trabaConEvidencia = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo', $grupoAnt)->where('i_nivelacion',1);
                                //     }
                                // }
                                                
                                $array_trabajo_evidencia = [];
                                if(count($trabaConEvidencia)>0){

                                    foreach($trabaConEvidencia  as $key =>  $trabajo){
                                        $js_estudiantes_nivelacion = json_decode($trabajo->js_estudiantes_nivelacion);

                                        if (in_array($estudiante->id, $js_estudiantes_nivelacion)) {
                                            array_push($array_trabajo_evidencia, $trabajo);
                                        }
                                    }
                                }

                               

                                $SERpromedioPonderado = Configuracion::SER_PONDERADO;
                                $SAHpromedioPonderado = Configuracion::SAH_PONDERADO;
                                $SABpromedioPonderado = Configuracion::SAB_PONDERADO;

                                
                                if(count($array_trabajo_evidencia)>0){

                                    
                                        foreach($array_trabajo_evidencia  as $key =>  $trabajo){
    
                                            $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();
                                            if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                $nota->i_calificacion = 1;

                                                $sumaNota += $nota->i_calificacion;
                                                $numeroNota++;
                                                
                                            }
                                            
                                        }

                                    
                                        $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 'P.N';                      
                                        $SERpromedioNota = $promedioNota;                      
                                        $SABpromedioNota = $promedioNota;                      
                                        $SAHpromedioNota = $promedioNota;
                                }
                                else{

                                //     if ($estudiante->id == 2255 || $estudiante->id == 2189 || $estudiante->id == 551 || $estudiante->id == 1017 || $estudiante->id == 649 || $estudiante->id == 658 || $estudiante->id == 697 || $estudiante->id == 896) {

                                //         $gruposusuario = DB::table('tbl_grupo_usuario')->where('i_fk_id_usuario', $estudiante->id)->where('i_vigengia', $request->vigencia)->get();
                                        
                                //         foreach ($gruposusuario as $key => $grupo) {
                                //             if ($grupo->deleted_at != null) {
                                //                 $grupoAnt = $grupo->i_fk_id_grupo;
                                //             }
                                //         }
                                        
                                //         $trabajos = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo', $grupoAnt)->where('i_nivelacion',0);

                                //    }else{

                                       $trabajos = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo',$request->grupo)->where('i_nivelacion',0);
                                        $sumaNota = 0;
                                $numeroNota = 0;                      
                                $promedioNota = 0;   

                                $SERsumaNota = 0;
                                $SERnumeroNota = 0;                      
                                $SERpromedioNota = 0;           

                                $SABsumaNota = 0;
                                $SABnumeroNota = 0;                      
                                $SABpromedioNota = 0;  

                                $SAHsumaNota = 0;
                                $SAHnumeroNota = 0;                      
                                $SAHpromedioNota = 0;
                                
                                $trabaConEvidencia = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)
                                                        ->where('i_fk_id_grupo',$request->grupo)->where('i_nivelacion',1);
                                
                                // if ($estudiante->id == 2255 || $estudiante->id == 2189 || $estudiante->id == 551 || $estudiante->id == 1017 || $estudiante->id == 649 || $estudiante->id == 658 || $estudiante->id == 697 || $estudiante->id == 896) {

                                //     $gruposusuario = DB::table('tbl_grupo_usuario')->where('i_fk_id_usuario', $estudiante->id)->where('i_vigengia', $request->vigencia)->get();

                                //     foreach ($gruposusuario as $key => $grupo) {
                                //         if ($grupo->deleted_at != null) {
                                //             $grupoAnt = $grupo->i_fk_id_grupo;
                                //         }
                                //     }
                                    
                                //     if ($trabaConEvidencia->count() == 0) {
                                //         $trabaConEvidencia = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo', $grupoAnt)->where('i_nivelacion',1);
                                //     }
                                // }
                                                
                                $array_trabajo_evidencia = [];
                                if(count($trabaConEvidencia)>0){

                                    foreach($trabaConEvidencia  as $key =>  $trabajo){
                                        $js_estudiantes_nivelacion = json_decode($trabajo->js_estudiantes_nivelacion);

                                        if (in_array($estudiante->id, $js_estudiantes_nivelacion)) {
                                            array_push($array_trabajo_evidencia, $trabajo);
                                        }
                                    }
                                }

                               

                                $SERpromedioPonderado = Configuracion::SER_PONDERADO;
                                $SAHpromedioPonderado = Configuracion::SAH_PONDERADO;
                                $SABpromedioPonderado = Configuracion::SAB_PONDERADO;

                                
                                if(count($array_trabajo_evidencia)>0){

                                    
                                        foreach($array_trabajo_evidencia  as $key =>  $trabajo){
    
                                            $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();
                                            if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                $nota->i_calificacion = 1;

                                                $sumaNota += $nota->i_calificacion;
                                                $numeroNota++;
                                                
                                            }
                                            
                                        }

                                    
                                        $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 'P.N';                      
                                        $SERpromedioNota = $promedioNota;                      
                                        $SABpromedioNota = $promedioNota;                      
                                        $SAHpromedioNota = $promedioNota;
                                }

                                //    }
                                        
                                        foreach($trabajos  as $key =>  $trabajo){
                                                
                                                $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();

                                                if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                    if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                    $nota->i_calificacion = 1;

                                                    $sumaNota += $nota->i_calificacion;
                                                    $numeroNota++;

                                                    if($trabajo->tipo->vc_codigo_interno == "SSer"){
                                                        $SERsumaNota += $nota->i_calificacion;
                                                        $SERnumeroNota++;
                                                    }

                                                    if($trabajo->tipo->vc_codigo_interno == "SSa"){
                                                        $SABsumaNota += $nota->i_calificacion;
                                                        $SABnumeroNota++;
                                                    }

                                                    if($trabajo->tipo->vc_codigo_interno == "SH"){
                                                        $SAHsumaNota += $nota->i_calificacion;
                                                        $SAHnumeroNota++;
                                                    }
                                                    
                                                }

                                                
                                                if($trabajo->tipo->vc_codigo_interno == "SSer" && !$nota){
                                                    $SERsumaNota += 2;
                                                    $SERnumeroNota++;
                                                }

                                                if($trabajo->tipo->vc_codigo_interno == "SSa" && !$nota ){
                                                    $SABsumaNota += 2;
                                                    $SABnumeroNota++;
                                                }
                                                if($trabajo->tipo->vc_codigo_interno == "SH" && !$nota){
                                                    $SAHsumaNota += 2;
                                                    $SAHnumeroNota++;
                                                }

                                        }

                                       
                                    
                                        $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 0;                      
                                        $SERpromedioNota = ($SERnumeroNota>0) ? round($SERsumaNota/$SERnumeroNota,1) : 0;                      
                                        $SABpromedioNota = ($SABnumeroNota>0) ? round($SABsumaNota/$SABnumeroNota,1) : 0;                      
                                        $SAHpromedioNota = ($SAHnumeroNota>0) ? round($SAHsumaNota/$SAHnumeroNota,1) : 0;
                                }
                                
                                

                                if($SERpromedioNota == 'P.N' )// si la nota de nivelacion esta pendiente
                                    $promedioAsignatura = 3.3;
                                else{
                                    $porcentajeSSer = ($SERpromedioPonderado>0) ? ($SERpromedioNota * $SERpromedioPonderado)/5: 0;
                                    $porcentajeSah = ($SAHpromedioPonderado>0) ? ($SAHpromedioNota*$SAHpromedioPonderado)/5  : 0;
                                    $porcentajeSSab = ($SABpromedioPonderado>0) ?  ($SABpromedioNota*$SABpromedioPonderado)/5 : 0;
                                    $porcentajeTotal = $porcentajeSSer+$porcentajeSah+$porcentajeSSab;
                                    $promedioAsignatura = ($porcentajeTotal>0) ? round(($porcentajeTotal*5)/100,1) : 0;
                                }

                                
                                $ihs = $asignatura->docentes()->wherePivot('i_fk_id_grupo', $request->grupo)->first(); 
                                $ina = count($estudiante->asistencias->where('i_fk_id_asignatura',$asignatura->i_pk_id));

                                if(is_numeric($promedioAsignatura)){
                                    $sumaTotalAsignatura += $promedioAsignatura;
                                    $numeroTotalAsignatura++;
                                }
                                //if(!isset($ihs->pivot))
                            
                              
                                
                                $array_promedios[] = [
                                    'id_asignatura' =>$asignatura->i_pk_id,
                                    'asignatura' =>$asignatura->vc_nombre,
                                    'promedio' =>$promedioAsignatura,
                                    'ser' =>($SERpromedioNota>0) ? $SERpromedioNota : "N/A",
                                    'saber' =>($SABpromedioNota>0) ? $SABpromedioNota : "N/A",
                                    'saberh' =>($SAHpromedioNota>0) ? $SAHpromedioNota : "N/A",
                                    'ihs' =>$ihs->pivot->i_ihs,
                                    'ina' =>$ina,
                                ];

                               

                    //}

                
            }
           
                #if($numeroTotalAsignatura==0){
                 #   dd($estudiante->matriculaEstudiante->grados);
                #}
                $promedioTotalAsignatura = $sumaTotalAsignatura/$numeroTotalAsignatura;
            }


            //$sedimos=Sedimo::where('i_fk_id_estudiante' , $estudiante->id)->where('deleted_at', null)->get(['d_nota']);

            $consolidado = ConsolidadoNotas::where('i_fk_id_estudiante',$request->estudiante)
                                        ->where('i_fk_id_grupo',$request->grupo)
                                        ->where('vc_year',$request->vigencia)
                                        ->where('i_fk_id_periodo',$request->periodo)
                                        ->first(['i_pk_id','i_fk_id_estudiante','i_fk_id_grado','i_fk_id_grupo','vc_year','i_fk_id_periodo','tx_notas','d_promedio','d_promedio_comportamiento','d_promedio_insignias']);
           
            //$num_insignia   =   Insignia::where('i_fk_id_estudiante', $estudiante->id)->where('deleted_at', null)->get(['i_pk_id']);


            if($consolidado !=null ){
              
                $consolidado->i_fk_id_estudiante  = $estudiante->id;
                $consolidado->i_fk_id_grado     = $request->grado;
                $consolidado->i_fk_id_grupo     = $request->grupo;
                $consolidado->vc_year           = $request->vigencia;
                $consolidado->i_fk_id_periodo   = $request->periodo;
                $consolidado->tx_notas          = json_encode($array_promedios);
                $consolidado->d_promedio        = round($promedioTotalAsignatura,1);
                $consolidado->d_promedio_comportamiento        = 0;
                $consolidado->d_promedio_insignias             = 0;
                $consolidado->save();
                ///dd($consolidado->i_pk_id);
            }else{

                $consolidado = new ConsolidadoNotas;
                $consolidado->i_fk_id_estudiante  = $estudiante->id;
                $consolidado->i_fk_id_grado     = $request->grado;
                $consolidado->i_fk_id_grupo     = $request->grupo;
                $consolidado->vc_year           = $request->vigencia;
                $consolidado->i_fk_id_periodo   = $request->periodo;
                $consolidado->tx_notas          = json_encode($array_promedios);
                $consolidado->d_promedio        = round($promedioTotalAsignatura,1);
                $consolidado->d_promedio_comportamiento        = 0;
                $consolidado->d_promedio_insignias             = 0;
                $consolidado->save();
            }


       
            
        
        return $estudiantes;
    }

    public function obtener_tabla_puesto(Request $request){


        /*$periodo = ParametroDetalles::with('modulos')->find($request->val_periodo);
        $modulos = $periodo->modulos->pluck('i_pk_id')->toArray();
        
        $datos = ViewTrabajoNota::where('i_fk_id_grupo',$request->val_grupo)
                                ->whereIn('i_fk_id_modulo',$modulos)
                                ->get(['vc_tarea',
                                'tx_observacion',
                                'vc_grupo',
                                'vc_nombre',
                                'i_calificacion',
                                'dt_fecha_entrega',
                                'tx_observacion_docente',
                                'name',
                                'vc_segundo_nombre',
                                'vc_primer_apellido',
                                'vc_segundo_apellido',
                                'dt_fecha_nacimiento',
                                'i_fk_id_modulo',
                                'i_fk_id_tipo',
                                'id',
                                'i_cedula',
                                'i_fk_id_grupo',
                                'i_fk_id_asignatura']);
        //dd($datos->groupBy('i_cedula'));*/
        
        $consolidado = ConsolidadoNotas::where('i_fk_id_grupo',$request->val_grupo)
                        ->where('vc_year',$request->val_vigencia)
                        ->where('i_fk_id_periodo',$request->val_periodo)
                        ->get();
        $var=0;
     return Datatables::of($consolidado)
        ->addColumn('puesto', function ($row) use ($var) {

        })->addColumn('estudiante', function ($row) {
            return $row->estudiante->FullApellidos;
        })->addColumn('grado', function ($row) {
            return $row->grado->vc_parametro_detalle;
        })->addColumn('grupo', function ($row) {
            return $row->grupo->vc_descripcion;
        })->addColumn('vigencia', function ($row) {
            return $row->vigencia->vc_parametro_detalle;
        })->addColumn('periodo', function ($row) {
            return $row->periodo->vc_parametro_detalle;
        })->addColumn('fecha', function ($row) {
            return $row->created_at;
        })->addColumn('promedio', function ($row) {
            return floatval($row->d_promedio);
        })->addColumn('promedio_comportamiento', function ($row) {
            return floatval($row->d_promedio_comportamiento);
        })->addColumn('promedio_insignia', function ($row) {
            return floatval($row->d_promedio_insignias);
        })->addColumn('estado', function ($row) {
            $estadoFinal = "";
            switch ($row->d_promedio) {
                case ($row->d_promedio < 3.5):
                      $estadoFinal = "BAJO";
                    break;
                case ($row->d_promedio >=3.5 && $row->d_promedio <= 3.9):
                      $estadoFinal = "BÁSICO";
                    break;
                case ($row->d_promedio > 3.9 && $row->d_promedio <= 4.5):
                      $estadoFinal = "ALTO";
                    break;
                case ($row->d_promedio > 4.5 && $row->d_promedio <= 5):
                      $estadoFinal = "SUPERIOR";
                    break;
            }

            return $estadoFinal;
        })->addColumn('bton_actualizar', function ($row) {
            $acciones = '<button type="button"  data-estudiante="' . $row->estudiante->id . '"  data-periodo="' . $row->periodo->i_pk_id . '" data-grupo="' . $row->grupo->i_pk_id . '"  data-grado="' . $row->grado->i_pk_id . '" data-vigencia="' . $row->vigencia->i_pk_id . '" class="btn btn-icon-only purple glyphicon glyphicon-refresh refrescar_notas"   ></a>';
            return $acciones;

        })
        ->rawColumns(['bton_actualizar'])->make(true);
    
    }


    public function actualizar_notas_puesto_job_P1(Request $request){
        $date = date("H:i:00");

        $periodo_conf = Configuracion::PERIODO_1;

        $var = 0;
        

        switch ($date) {
            case '21:00:00':
                $var = 99;
                break;
            case '21:20:00':
                $var = 100;
                break;
            case '21:40:00':
                $var = 101;
                break;
            case '21:50:00':
                $var =102;
                break;
            case '22:00:00':
                $var = 103;
                break;
            case '23:00:00':
                $var = 104;
                break;
            case '23:20:00':
                $var = 105;
                break;
            case '23:40:00':
                $var =106;
                break;
            case '00:00:00':
                $var = 107;
                break;
            case '00:20:00':
                $var = 108;
                break;
            case '00:40:00':
                $var = 109;
                break;
            case '00:60:00':
                $var = 110;
                break;
            case '01:00:00':
                $var = 112;
                break;
            case '01:20:00':
                $var = 113;
                break;
            case '01:40:00':
                $var = 114;
                break;
            case '02:00:00':
                $var = 115;
                break;
            case '02:20:00':
                $var = 116;
                break;
            case '02:40:00':
                $var = 117;
                break;
            case '03:00:00':
                $var = 118;
                break;
            case '03:20:00':
                $var = 119;
                break;
            case '03:40:00':
                $var = 120;
                break;
            case '04:00:00':
                $var = 121;
                break;
            case '04:20:00':
                $var = 122;
                break;
            case '04:40:00':
                $var = 123;
                break;
            case '05:00:00':
                $var = 124;
                break;
            case '05:20:00':
                $var = 125;
                break;
            case '05:40:00':
                $var = 126;
                break;
            case '06:20:00':
                $var = 127;
                break;
            case '06:40:00':
                $var = 128;
                break;
           
          

            default:
            $var = 0;
                break;
        }


        if($var>0){
            
            $grupo = GrupoAcademico::find($var);
    
            $idVigencia = $grupo->vc_year;
            $idGrado = $grupo->i_fk_grado;

            $estudiantes =[];

            $grupousuarios=DB::table('tbl_grupo_usuario')
                                ->where('i_fk_id_grupo' , $grupo->i_pk_id)
                                ->where('deleted_at', null)
                                ->get(['i_fk_id_usuario']);
            
            $periodo = ParametroDetalles::with('modulos')->find($periodo_conf);
            $modulos = $periodo->modulos->pluck('i_pk_id')->toArray();
        
            foreach ($grupousuarios as $key => $value) {
                $estudiante =User::where('id', $value->i_fk_id_usuario)->first(['id']);
                
                    $array_promedios = [];
                    $sumaTotalAsignatura = 0;
                    $numeroTotalAsignatura = 0;                      
                    $promedioTotalAsignatura = 0; 

                
                if(isset($estudiante->matriculaEstudiante->grados)){ 
                    foreach($estudiante->matriculaEstudiante->grados->asignaturas->where('i_vigencia',Configuracion::VIGENCIA_ACTUAL_NEW)->where('i_estado','>=',1) as $asignatura){ 
                        //if($asignatura->vc_nombre !="Comportamiento"){

                                    $sumaNota = 0;
                                    $numeroNota = 0;                      
                                    $promedioNota = 0;   

                                    $SERsumaNota = 0;
                                    $SERnumeroNota = 0;                      
                                    $SERpromedioNota = 0;           

                                    $SABsumaNota = 0;
                                    $SABnumeroNota = 0;                      
                                    $SABpromedioNota = 0;  

                                    $SAHsumaNota = 0;
                                    $SAHnumeroNota = 0;                      
                                    $SAHpromedioNota = 0;

                                    $trabaConEvidencia = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)
                                                            ->where('i_fk_id_grupo',$grupo->i_pk_id)->where('i_nivelacion',1);

                                         
                                    $array_trabajo_evidencia = [];
                                    if(count($trabaConEvidencia)>0 ){

                                        foreach($trabaConEvidencia  as $key =>  $trabajo){
                                            $js_estudiantes_nivelacion = json_decode($trabajo->js_estudiantes_nivelacion);

                                            if (in_array($estudiante->id, $js_estudiantes_nivelacion)) {
                                                array_push($array_trabajo_evidencia, $trabajo);
                                            }
                                        }
                                    }
                                    
                                    if(count($array_trabajo_evidencia)>0){

                              
                                            foreach($array_trabajo_evidencia  as $key =>  $trabajo){
                                                $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();
                                                if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                    if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                    $nota->i_calificacion = 1;

                                                    $sumaNota += $nota->i_calificacion;
                                                    $numeroNota++;
                                                    
                                                }
                                                
                                            }

                                        
                                            $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) :  'P.N';                        
                                            $SERpromedioNota = $promedioNota;                      
                                            $SABpromedioNota = $promedioNota;                      
                                            $SAHpromedioNota = $promedioNota;
                                    }
                                    else{
                                            foreach($asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo',$grupo->i_pk_id)->where('i_nivelacion',0)  as $key =>  $trabajo){
                                                
                                                $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();
                                                
                                                        

                                                    if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                        if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                        $nota->i_calificacion = 1;

                                                        $sumaNota += $nota->i_calificacion;
                                                        $numeroNota++;

                                                        if($trabajo->tipo->vc_codigo_interno == "SSer"){
                                                            $SERsumaNota += $nota->i_calificacion;
                                                            $SERnumeroNota++;
                                                        }

                                                        if($trabajo->tipo->vc_codigo_interno == "SSa"){
                                                            $SABsumaNota += $nota->i_calificacion;
                                                            $SABnumeroNota++;
                                                        }

                                                        if($trabajo->tipo->vc_codigo_interno == "SH"){
                                                            $SAHsumaNota += $nota->i_calificacion;
                                                            $SAHnumeroNota++;
                                                        }
                                                        
                                                    }

                                                    
                                                    if($trabajo->tipo->vc_codigo_interno == "SSer" && !$nota){
                                                        $SERsumaNota += 2;
                                                        $SERnumeroNota++;
                                                    }

                                                    if($trabajo->tipo->vc_codigo_interno == "SSa" && !$nota ){
                                                        $SABsumaNota += 2;
                                                        $SABnumeroNota++;
                                                    }
                                                    if($trabajo->tipo->vc_codigo_interno == "SH" && !$nota){
                                                        $SAHsumaNota += 2;
                                                        $SAHnumeroNota++;
                                                    }

                                            }

                                            $SERpromedioPonderado = Configuracion::SER_PONDERADO;
                                            $SAHpromedioPonderado = Configuracion::SAH_PONDERADO;
                                            $SABpromedioPonderado = Configuracion::SAB_PONDERADO;

                                        
                                            $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 0;                      
                                            $SERpromedioNota = ($SERnumeroNota>0) ? round($SERsumaNota/$SERnumeroNota,1) : 0;                      
                                            $SABpromedioNota = ($SABnumeroNota>0) ? round($SABsumaNota/$SABnumeroNota,1) : 0;                      
                                            $SAHpromedioNota = ($SAHnumeroNota>0) ? round($SAHsumaNota/$SAHnumeroNota,1) : 0;
                                    }
                                    

                                    if($SERpromedioNota == 'P.N' )// si la nota de nivelacion esta pendiente
                                        $promedioAsignatura = 3.3;
                                    else{
                                        $porcentajeSSer = ($SERpromedioPonderado>0) ? ($SERpromedioNota * $SERpromedioPonderado)/5: 0;
                                        $porcentajeSah = ($SAHpromedioPonderado>0) ? ($SAHpromedioNota*$SAHpromedioPonderado)/5  : 0;
                                        $porcentajeSSab = ($SABpromedioPonderado>0) ?  ($SABpromedioNota*$SABpromedioPonderado)/5 : 0;
                                        $porcentajeTotal = $porcentajeSSer+$porcentajeSah+$porcentajeSSab;
                                        $promedioAsignatura = ($porcentajeTotal>0) ? round(($porcentajeTotal*5)/100,1) : 0;
                                    }
                                        
                                    
                                    $ihs = $asignatura->docentes()->wherePivot('i_fk_id_grupo', $grupo->i_pk_id)->first(); 
                                    $ina = count($estudiante->asistencias->where('i_fk_id_asignatura',$asignatura->i_pk_id));

                                    if(is_numeric($promedioAsignatura)){
                                        $sumaTotalAsignatura += $promedioAsignatura;
                                        $numeroTotalAsignatura++;
                                    }

                                    $array_promedios[] = [
                                        'id_asignatura' =>$asignatura->i_pk_id,
                                        'asignatura' =>$asignatura->vc_nombre,
                                        'promedio' =>$promedioAsignatura,
                                        'ser' =>($SERpromedioNota>0) ? $SERpromedioNota : "N/A",
                                        'saber' =>($SABpromedioNota>0) ? $SABpromedioNota : "N/A",
                                        'saberh' =>($SAHpromedioNota>0) ? $SAHpromedioNota : "N/A",
                                        'ihs' =>$ihs->pivot->i_ihs,
                                        'ina' =>$ina,
                                    ];

                        //}

                    }

                    $promedioTotalAsignatura = $sumaTotalAsignatura/$numeroTotalAsignatura;
                }

                $sedimos=Sedimo::where('i_fk_id_estudiante' , $estudiante->id)->where('deleted_at', null)->get(['d_nota']);

                $consolidado = ConsolidadoNotas::where('i_fk_id_estudiante',$estudiante->id)
                                            ->where('i_fk_id_grupo',$grupo->i_pk_id)
                                            ->where('vc_year',$idVigencia)
                                            ->where('i_fk_id_periodo',$periodo_conf)
                                            ->first(['i_pk_id','i_fk_id_estudiante','i_fk_id_grado','i_fk_id_grupo','vc_year','i_fk_id_periodo','tx_notas','d_promedio','d_promedio_comportamiento','d_promedio_insignias']);
            
                $num_insignia   =   Insignia::where('i_fk_id_estudiante', $estudiante->id)->where('deleted_at', null)->get(['i_pk_id']);

                if($consolidado !=null ){
                
                    $consolidado->i_fk_id_estudiante  = $estudiante->id;
                    $consolidado->i_fk_id_grado     = $idGrado;
                    $consolidado->i_fk_id_grupo     = $grupo->i_pk_id;
                    $consolidado->vc_year           = $idVigencia;
                    $consolidado->i_fk_id_periodo   = $periodo_conf;
                    $consolidado->tx_notas          = json_encode($array_promedios);
                    $consolidado->d_promedio        = round($promedioTotalAsignatura,1);
                    $consolidado->d_promedio_comportamiento        = round($sedimos->pluck('d_nota')->avg(),1);
                    $consolidado->d_promedio_insignias             = count($num_insignia);
                    $consolidado->save();
                    ///dd($consolidado->i_pk_id);
                }else{

                    $consolidado = new ConsolidadoNotas;
                    $consolidado->i_fk_id_estudiante  = $estudiante->id;
                    $consolidado->i_fk_id_grado     = $idGrado;
                    $consolidado->i_fk_id_grupo     = $grupo->i_pk_id;
                    $consolidado->vc_year           = $idVigencia;
                    $consolidado->i_fk_id_periodo   = $periodo_conf;
                    $consolidado->tx_notas          = json_encode($array_promedios);
                    $consolidado->d_promedio        = round($promedioTotalAsignatura,1);
                    $consolidado->d_promedio_comportamiento        = round($sedimos->pluck('d_nota')->avg(),1);
                    $consolidado->d_promedio_insignias             = count($num_insignia);
                    $consolidado->save();
                }


        
                
            }
        }
    }

    public function actualizar_notas_puesto_job_P3(Request $request){
        $date = date("H:i:00");

        $periodo_conf = Configuracion::PERIODO_3;

        $var = 0;
        

        switch ($date) {
            case '22:00:00':
                $var = 36;
                break;
            case '22:30:00':
                $var = 37;
                break;
            case '22:40:00':
                $var = 38;
                break;
            case '22:50:00':
                $var = 39;
                break;
            case '22:55:00':
                $var = 42;
                break;
            case '23:00:00':
                $var = 43;
                break;
            case '23:15:00':
                $var = 44;
                break;
            case '23:25:00':
                $var = 45;
                break;
            case '23:35:00':
                $var = 46;
                break;
            case '23:45:00':
                $var = 47;
                break;
            case '23:55:00':
                $var = 48;
                break;
            case '23:55:00':
                $var = 49;
                break;
            case '00:50:00':
                $var = 50;
                break;
            case '00:15:00':
                $var = 51;
                break;
            case '00:25:00':
                $var = 52;
                break;
            case '00:35:00':
                $var = 53;
                break;
            case '00:45:00':
                $var = 54;
                break;
            case '00:55:00':
                $var = 55;
                break;
            case '01:05:00':
                $var = 56;
                break;
            case '01:15:00':
                $var = 57;
                break;
            case '01:25:00':
                $var = 58;
                break;
            case '01:35:00':
                $var = 59;
                break;
            case '01:45:00':
                $var = 60;
                break;
            case '01:55:00':
                $var = 61;
                break;
            case '02:05:00':
                $var = 62;
                break;
            case '02:15:00':
                $var = 63;
                break;
            case '02:25:00':
                $var = 64;
                break;
            case '02:35:00':
                $var = 65;
                break;
            case '02:45:00':
                $var = 66;
                break;
           
        

            default:
            $var = 0;
                break;
        }


        if($var>0){
            
            $grupo = GrupoAcademico::find($var);
    
            $prueb = new ObservacionBoletin;
            $prueb->i_fk_id_estudiante = 1043;
            $prueb->i_fk_id_grado = 2459;
            $prueb->i_fk_id_grupo = 11;
            $prueb->vc_year= 2470;
            $prueb->tx_observacion= $date." - ".$grupo->i_fk_grado;
            $prueb->i_observacion = 2607;
            $prueb->save();
            

            $idVigencia = $grupo->vc_year;
            $idGrado = $grupo->i_fk_grado;

            $estudiantes =[];

            $grupousuarios=DB::table('tbl_grupo_usuario')
                                ->where('i_fk_id_grupo' , $grupo->i_pk_id)
                                ->where('deleted_at', null)
                                ->get(['i_fk_id_usuario']);
            
            $periodo = ParametroDetalles::with('modulos')->find($periodo_conf);
            $modulos = $periodo->modulos->pluck('i_pk_id')->toArray();
        
            foreach ($grupousuarios as $key => $value) {
                $estudiante =User::where('id', $value->i_fk_id_usuario)->first(['id']);
                
                    $array_promedios = [];
                    $sumaTotalAsignatura = 0;
                    $numeroTotalAsignatura = 0;                      
                    $promedioTotalAsignatura = 0; 

                
                $matriculaVigencia = $estudiante->matriculaEstudiante()->where('vc_year',Configuracion::VIGENCIA_ACTUAL_NEW)->first();
            
                if( $matriculaVigencia   &&  isset($matriculaVigencia->grados)){ 
        
                    foreach($matriculaVigencia->grados->asignaturas->where('i_vigencia',Configuracion::VIGENCIA_ACTUAL_NEW)->where('i_estado','>=',1) as $asignatura){ 


                        //if($asignatura->vc_nombre !="Comportamiento"){

                                    $sumaNota = 0;
                                    $numeroNota = 0;                      
                                    $promedioNota = 0;   

                                    $SERsumaNota = 0;
                                    $SERnumeroNota = 0;                      
                                    $SERpromedioNota = 0;           

                                    $SABsumaNota = 0;
                                    $SABnumeroNota = 0;                      
                                    $SABpromedioNota = 0;  

                                    $SAHsumaNota = 0;
                                    $SAHnumeroNota = 0;                      
                                    $SAHpromedioNota = 0;

                                    $trabaConEvidencia = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo',$grupo->i_pk_id)->where('i_nivelacion',1);

                                         
                                    $array_trabajo_evidencia = [];
                                    if(count($trabaConEvidencia)>0 ){

                                        foreach($trabaConEvidencia  as $key =>  $trabajo){
                                            $js_estudiantes_nivelacion = json_decode($trabajo->js_estudiantes_nivelacion);

                                            if (in_array($estudiante->id, $js_estudiantes_nivelacion)) {
                                                array_push($array_trabajo_evidencia, $trabajo);
                                            }
                                        }
                                    }
                                    
                                    if(count($array_trabajo_evidencia)>0){

                              
                                            foreach($array_trabajo_evidencia  as $key =>  $trabajo){
                                                $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();
                                                if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                    if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                    $nota->i_calificacion = 1;

                                                    $sumaNota += $nota->i_calificacion;
                                                    $numeroNota++;
                                                    
                                                }
                                                
                                            }

                                        
                                            $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) :  'P.N';                        
                                            $SERpromedioNota = $promedioNota;                      
                                            $SABpromedioNota = $promedioNota;                      
                                            $SAHpromedioNota = $promedioNota;
                                    }
                                    else{
                                            foreach($asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo',$grupo->i_pk_id)->where('i_nivelacion',0)  as $key =>  $trabajo){
                                                
                                                $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();
                                                
                                                        

                                                    if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                        if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                        $nota->i_calificacion = 1;

                                                        $sumaNota += $nota->i_calificacion;
                                                        $numeroNota++;

                                                        if($trabajo->tipo->vc_codigo_interno == "SSer"){
                                                            $SERsumaNota += $nota->i_calificacion;
                                                            $SERnumeroNota++;
                                                        }

                                                        if($trabajo->tipo->vc_codigo_interno == "SSa"){
                                                            $SABsumaNota += $nota->i_calificacion;
                                                            $SABnumeroNota++;
                                                        }

                                                        if($trabajo->tipo->vc_codigo_interno == "SH"){
                                                            $SAHsumaNota += $nota->i_calificacion;
                                                            $SAHnumeroNota++;
                                                        }
                                                        
                                                    }

                                                    
                                                    if($trabajo->tipo->vc_codigo_interno == "SSer" && !$nota){
                                                        $SERsumaNota += 2;
                                                        $SERnumeroNota++;
                                                    }

                                                    if($trabajo->tipo->vc_codigo_interno == "SSa" && !$nota ){
                                                        $SABsumaNota += 2;
                                                        $SABnumeroNota++;
                                                    }
                                                    if($trabajo->tipo->vc_codigo_interno == "SH" && !$nota){
                                                        $SAHsumaNota += 2;
                                                        $SAHnumeroNota++;
                                                    }

                                            }

                                            $SERpromedioPonderado = Configuracion::SER_PONDERADO;
                                            $SAHpromedioPonderado = Configuracion::SAH_PONDERADO;
                                            $SABpromedioPonderado = Configuracion::SAB_PONDERADO;

                                        
                                            $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 0;                      
                                            $SERpromedioNota = ($SERnumeroNota>0) ? round($SERsumaNota/$SERnumeroNota,1) : 0;                      
                                            $SABpromedioNota = ($SABnumeroNota>0) ? round($SABsumaNota/$SABnumeroNota,1) : 0;                      
                                            $SAHpromedioNota = ($SAHnumeroNota>0) ? round($SAHsumaNota/$SAHnumeroNota,1) : 0;
                                    }
                                    

                                    if($SERpromedioNota == 'P.N' )// si la nota de nivelacion esta pendiente
                                        $promedioAsignatura = 3.3;
                                    else{
                                        $porcentajeSSer = ($SERpromedioPonderado>0) ? ($SERpromedioNota * $SERpromedioPonderado)/5: 0;
                                        $porcentajeSah = ($SAHpromedioPonderado>0) ? ($SAHpromedioNota*$SAHpromedioPonderado)/5  : 0;
                                        $porcentajeSSab = ($SABpromedioPonderado>0) ?  ($SABpromedioNota*$SABpromedioPonderado)/5 : 0;
                                        $porcentajeTotal = $porcentajeSSer+$porcentajeSah+$porcentajeSSab;
                                        $promedioAsignatura = ($porcentajeTotal>0) ? round(($porcentajeTotal*5)/100,1) : 0;
                                    }
                                        
                                    
                                    $ihs = $asignatura->docentes()->wherePivot('i_fk_id_grupo', $grupo->i_pk_id)->first(); 
                                    $ina = count($estudiante->asistencias->where('i_fk_id_asignatura',$asignatura->i_pk_id));

                                    if(is_numeric($promedioAsignatura)){
                                        $sumaTotalAsignatura += $promedioAsignatura;
                                        $numeroTotalAsignatura++;
                                    }

                                    $array_promedios[] = [
                                        'id_asignatura' =>$asignatura->i_pk_id,
                                        'asignatura' =>$asignatura->vc_nombre,
                                        'promedio' =>$promedioAsignatura,
                                        'ser' =>($SERpromedioNota>0) ? $SERpromedioNota : "N/A",
                                        'saber' =>($SABpromedioNota>0) ? $SABpromedioNota : "N/A",
                                        'saberh' =>($SAHpromedioNota>0) ? $SAHpromedioNota : "N/A",
                                        'ihs' =>$ihs->pivot->i_ihs,
                                        'ina' =>$ina,
                                    ];

                        //}

                    }

                    $promedioTotalAsignatura = $sumaTotalAsignatura/$numeroTotalAsignatura;
                }

                $sedimos=Sedimo::where('i_fk_id_estudiante' , $estudiante->id)->where('deleted_at', null)->get(['d_nota']);

                $consolidado = ConsolidadoNotas::where('i_fk_id_estudiante',$estudiante->id)
                                            ->where('i_fk_id_grupo',$grupo->i_pk_id)
                                            ->where('vc_year',$idVigencia)
                                            ->where('i_fk_id_periodo',$periodo_conf)
                                            ->first(['i_pk_id','i_fk_id_estudiante','i_fk_id_grado','i_fk_id_grupo','vc_year','i_fk_id_periodo','tx_notas','d_promedio','d_promedio_comportamiento','d_promedio_insignias']);
            
                $num_insignia   =   Insignia::where('i_fk_id_estudiante', $estudiante->id)->where('deleted_at', null)->get(['i_pk_id']);

                if($consolidado !=null ){
                
                    $consolidado->i_fk_id_estudiante  = $estudiante->id;
                    $consolidado->i_fk_id_grado     = $idGrado;
                    $consolidado->i_fk_id_grupo     = $grupo->i_pk_id;
                    $consolidado->vc_year           = $idVigencia;
                    $consolidado->i_fk_id_periodo   = $periodo_conf;
                    $consolidado->tx_notas          = json_encode($array_promedios);
                    $consolidado->d_promedio        = round($promedioTotalAsignatura,1);
                    $consolidado->d_promedio_comportamiento        = round($sedimos->pluck('d_nota')->avg(),1);
                    $consolidado->d_promedio_insignias             = count($num_insignia);
                    $consolidado->save();
                    ///dd($consolidado->i_pk_id);
                }else{

                    $consolidado = new ConsolidadoNotas;
                    $consolidado->i_fk_id_estudiante  = $estudiante->id;
                    $consolidado->i_fk_id_grado     = $idGrado;
                    $consolidado->i_fk_id_grupo     = $grupo->i_pk_id;
                    $consolidado->vc_year           = $idVigencia;
                    $consolidado->i_fk_id_periodo   = $periodo_conf;
                    $consolidado->tx_notas          = json_encode($array_promedios);
                    $consolidado->d_promedio        = round($promedioTotalAsignatura,1);
                    $consolidado->d_promedio_comportamiento        = round($sedimos->pluck('d_nota')->avg(),1);
                    $consolidado->d_promedio_insignias             = count($num_insignia);
                    $consolidado->save();
                }


        
                
            }
        }
    }

    public function actualizar_notas_puesto_job_P2(Request $request){
        $date = date("H:i:00");

        $periodo_conf = Configuracion::PERIODO_2;

        $var = 0;
        

        switch ($date) {
            case '22:30:00':
                $var = 3;
                break;
            case '22:40:00':
                $var = 4;
                break;
            case '22:50:00':
                $var = 5;
                break;
            case '22:55:00':
                $var = 6;
                break;
            case '23:00:00':
                $var = 7;
                break;
            case '23:15:00':
                $var = 8;
                break;
            case '23:25:00':
                $var = 9;
                break;
            case '23:35:00':
                $var = 10;
                break;
            case '23:45:00':
                $var = 11;
                break;
            case '23:55:00':
                $var = 12;
                break;
            case '23:55:00':
                $var = 13;
                break;
            case '00:50:00':
                $var = 14;
                break;
            case '00:15:00':
                $var = 15;
                break;
            case '00:25:00':
                $var = 16;
                break;
            case '00:35:00':
                $var = 17;
                break;
            case '00:45:00':
                $var = 18;
                break;
            case '00:55:00':
                $var = 19;
                break;
            case '01:05:00':
                $var = 20;
                break;
            case '01:15:00':
                $var = 21;
                break;
            case '01:25:00':
                $var = 22;
                break;
            case '01:35:00':
                $var = 23;
                break;
            case '01:45:00':
                $var = 24;
                break;
            case '01:55:00':
                $var = 25;
                break;
            case '02:05:00':
                $var = 26;
                break;
            case '02:15:00':
                $var = 27;
                break;
            case '02:25:00':
                $var = 28;
                break;
            case '02:35:00':
                $var = 29;
                break;
            case '02:45:00':
                $var = 30;
                break;
            case '02:55:00':
                $var = 31;
                break;
            case '03:05:00':
                $var = 32;
                break;
            case '03:15:00':
                $var = 33;
                break;
            case '03:25:00':
                $var = 34;
                break;
            case '03:35:00':
                $var = 35;
                break;
        

            default:
            $var = 0;
                break;
        }


        if($var>0){
            
            $grupo = GrupoAcademico::find($var);
    
            $prueb = new ObservacionBoletin;
            $prueb->i_fk_id_estudiante = 1043;
            $prueb->i_fk_id_grado = 2459;
            $prueb->i_fk_id_grupo = 11;
            $prueb->vc_year= 2470;
            $prueb->tx_observacion= $date." - ".$grupo->i_fk_grado;
            $prueb->i_observacion = 2607;
            $prueb->save();
            echo "¡Usuario creado correctamente!" ; 

            $idVigencia = $grupo->vc_year;
            $idGrado = $grupo->i_fk_grado;

            $estudiantes =[];

            $grupousuarios=DB::table('tbl_grupo_usuario')
                                ->where('i_fk_id_grupo' , $grupo->i_pk_id)
                                ->where('deleted_at', null)
                                ->get(['i_fk_id_usuario']);
            
            $periodo = ParametroDetalles::with('modulos')->find($periodo_conf);
            $modulos = $periodo->modulos->pluck('i_pk_id')->toArray();
        
            foreach ($grupousuarios as $key => $value) {
                $estudiante =User::where('id', $value->i_fk_id_usuario)->first(['id']);
                
                    $array_promedios = [];
                    $sumaTotalAsignatura = 0;
                    $numeroTotalAsignatura = 0;                      
                    $promedioTotalAsignatura = 0; 

                
                if(isset($estudiante->matriculaEstudiante->grados)){ 
                    foreach($estudiante->matriculaEstudiante->grados->asignaturas->where('i_vigencia',Configuracion::VIGENCIA_ACTUAL_NEW)->where('i_estado','>=',1) as $asignatura){ 
                        //if($asignatura->vc_nombre !="Comportamiento"){

                                    $sumaNota = 0;
                                    $numeroNota = 0;                      
                                    $promedioNota = 0;   

                                    $SERsumaNota = 0;
                                    $SERnumeroNota = 0;                      
                                    $SERpromedioNota = 0;           

                                    $SABsumaNota = 0;
                                    $SABnumeroNota = 0;                      
                                    $SABpromedioNota = 0;  

                                    $SAHsumaNota = 0;
                                    $SAHnumeroNota = 0;                      
                                    $SAHpromedioNota = 0;

                                    $trabaConEvidencia = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo',$grupo->i_pk_id)->where('i_nivelacion',1);

                                         
                                    $array_trabajo_evidencia = [];
                                    if(count($trabaConEvidencia)>0 ){

                                        foreach($trabaConEvidencia  as $key =>  $trabajo){
                                            $js_estudiantes_nivelacion = json_decode($trabajo->js_estudiantes_nivelacion);

                                            if (in_array($estudiante->id, $js_estudiantes_nivelacion)) {
                                                array_push($array_trabajo_evidencia, $trabajo);
                                            }
                                        }
                                    }
                                    
                                    if(count($array_trabajo_evidencia)>0){

                              
                                            foreach($array_trabajo_evidencia  as $key =>  $trabajo){
                                                $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();
                                                if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                    if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                    $nota->i_calificacion = 1;

                                                    $sumaNota += $nota->i_calificacion;
                                                    $numeroNota++;
                                                    
                                                }
                                                
                                            }

                                        
                                            $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) :  'P.N';                        
                                            $SERpromedioNota = $promedioNota;                      
                                            $SABpromedioNota = $promedioNota;                      
                                            $SAHpromedioNota = $promedioNota;
                                    }
                                    else{
                                            foreach($asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo',$grupo->i_pk_id)->where('i_nivelacion',0)  as $key =>  $trabajo){
                                                
                                                $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();
                                                
                                                        

                                                    if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                        if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                        $nota->i_calificacion = 1;

                                                        $sumaNota += $nota->i_calificacion;
                                                        $numeroNota++;

                                                        if($trabajo->tipo->vc_codigo_interno == "SSer"){
                                                            $SERsumaNota += $nota->i_calificacion;
                                                            $SERnumeroNota++;
                                                        }

                                                        if($trabajo->tipo->vc_codigo_interno == "SSa"){
                                                            $SABsumaNota += $nota->i_calificacion;
                                                            $SABnumeroNota++;
                                                        }

                                                        if($trabajo->tipo->vc_codigo_interno == "SH"){
                                                            $SAHsumaNota += $nota->i_calificacion;
                                                            $SAHnumeroNota++;
                                                        }
                                                        
                                                    }

                                                    
                                                    if($trabajo->tipo->vc_codigo_interno == "SSer" && !$nota){
                                                        $SERsumaNota += 2;
                                                        $SERnumeroNota++;
                                                    }

                                                    if($trabajo->tipo->vc_codigo_interno == "SSa" && !$nota ){
                                                        $SABsumaNota += 2;
                                                        $SABnumeroNota++;
                                                    }
                                                    if($trabajo->tipo->vc_codigo_interno == "SH" && !$nota){
                                                        $SAHsumaNota += 2;
                                                        $SAHnumeroNota++;
                                                    }

                                            }

                                            $SERpromedioPonderado = Configuracion::SER_PONDERADO;
                                            $SAHpromedioPonderado = Configuracion::SAH_PONDERADO;
                                            $SABpromedioPonderado = Configuracion::SAB_PONDERADO;

                                        
                                            $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 0;                      
                                            $SERpromedioNota = ($SERnumeroNota>0) ? round($SERsumaNota/$SERnumeroNota,1) : 0;                      
                                            $SABpromedioNota = ($SABnumeroNota>0) ? round($SABsumaNota/$SABnumeroNota,1) : 0;                      
                                            $SAHpromedioNota = ($SAHnumeroNota>0) ? round($SAHsumaNota/$SAHnumeroNota,1) : 0;
                                    }
                                    

                                    if($SERpromedioNota == 'P.N' )// si la nota de nivelacion esta pendiente
                                        $promedioAsignatura = 3.3;
                                    else{
                                        $porcentajeSSer = ($SERpromedioPonderado>0) ? ($SERpromedioNota * $SERpromedioPonderado)/5: 0;
                                        $porcentajeSah = ($SAHpromedioPonderado>0) ? ($SAHpromedioNota*$SAHpromedioPonderado)/5  : 0;
                                        $porcentajeSSab = ($SABpromedioPonderado>0) ?  ($SABpromedioNota*$SABpromedioPonderado)/5 : 0;
                                        $porcentajeTotal = $porcentajeSSer+$porcentajeSah+$porcentajeSSab;
                                        $promedioAsignatura = ($porcentajeTotal>0) ? round(($porcentajeTotal*5)/100,1) : 0;
                                    }
                                        
                                    
                                    $ihs = $asignatura->docentes()->wherePivot('i_fk_id_grupo', $grupo->i_pk_id)->first(); 
                                    $ina = count($estudiante->asistencias->where('i_fk_id_asignatura',$asignatura->i_pk_id));

                                    if(is_numeric($promedioAsignatura)){
                                        $sumaTotalAsignatura += $promedioAsignatura;
                                        $numeroTotalAsignatura++;
                                    }

                                    $array_promedios[] = [
                                        'id_asignatura' =>$asignatura->i_pk_id,
                                        'asignatura' =>$asignatura->vc_nombre,
                                        'promedio' =>$promedioAsignatura,
                                        'ser' =>($SERpromedioNota>0) ? $SERpromedioNota : "N/A",
                                        'saber' =>($SABpromedioNota>0) ? $SABpromedioNota : "N/A",
                                        'saberh' =>($SAHpromedioNota>0) ? $SAHpromedioNota : "N/A",
                                        'ihs' =>$ihs->pivot->i_ihs,
                                        'ina' =>$ina,
                                    ];

                        //}

                    }

                    $promedioTotalAsignatura = $sumaTotalAsignatura/$numeroTotalAsignatura;
                }

                $sedimos=Sedimo::where('i_fk_id_estudiante' , $estudiante->id)->where('deleted_at', null)->get(['d_nota']);

                $consolidado = ConsolidadoNotas::where('i_fk_id_estudiante',$estudiante->id)
                                            ->where('i_fk_id_grupo',$grupo->i_pk_id)
                                            ->where('vc_year',$idVigencia)
                                            ->where('i_fk_id_periodo',$periodo_conf)
                                            ->first(['i_pk_id','i_fk_id_estudiante','i_fk_id_grado','i_fk_id_grupo','vc_year','i_fk_id_periodo','tx_notas','d_promedio','d_promedio_comportamiento','d_promedio_insignias']);
            
                $num_insignia   =   Insignia::where('i_fk_id_estudiante', $estudiante->id)->where('deleted_at', null)->get(['i_pk_id']);

                if($consolidado !=null ){
                
                    $consolidado->i_fk_id_estudiante  = $estudiante->id;
                    $consolidado->i_fk_id_grado     = $idGrado;
                    $consolidado->i_fk_id_grupo     = $grupo->i_pk_id;
                    $consolidado->vc_year           = $idVigencia;
                    $consolidado->i_fk_id_periodo   = $periodo_conf;
                    $consolidado->tx_notas          = json_encode($array_promedios);
                    $consolidado->d_promedio        = round($promedioTotalAsignatura,1);
                    $consolidado->d_promedio_comportamiento        = round($sedimos->pluck('d_nota')->avg(),1);
                    $consolidado->d_promedio_insignias             = count($num_insignia);
                    $consolidado->save();
                    ///dd($consolidado->i_pk_id);
                }else{

                    $consolidado = new ConsolidadoNotas;
                    $consolidado->i_fk_id_estudiante  = $estudiante->id;
                    $consolidado->i_fk_id_grado     = $idGrado;
                    $consolidado->i_fk_id_grupo     = $grupo->i_pk_id;
                    $consolidado->vc_year           = $idVigencia;
                    $consolidado->i_fk_id_periodo   = $periodo_conf;
                    $consolidado->tx_notas          = json_encode($array_promedios);
                    $consolidado->d_promedio        = round($promedioTotalAsignatura,1);
                    $consolidado->d_promedio_comportamiento        = round($sedimos->pluck('d_nota')->avg(),1);
                    $consolidado->d_promedio_insignias             = count($num_insignia);
                    $consolidado->save();
                }


        
                
            }
        }
    }

    public function actualizar_notas_puesto_job_P4(Request $request){
        $date = date("H:i:00");

        $periodo_conf = Configuracion::PERIODO_4;

        $var = 0;
        

        switch ($date) {
            case '04:35:00':
                $var = 3;
                break;
            case '04:40:00':
                $var = 4;
                break;
            case '04:45:00':
                $var = 5;
                break;
            case '04:50:00':
                $var = 6;
                break;
            case '04:55:00':
                $var = 7;
                break;
            case '05:00:00':
                $var = 8;
                break;
            case '05:05:00':
                $var = 9;
                break;
            case '05:10:00':
                $var = 10;
                break;
            case '05:15:00':
                $var = 11;
                break;
            case '05:20:00':
                $var = 12;
                break;
            case '05:25:00':
                $var = 13;
                break;
            case '05:30:00':
                $var = 14;
                break;
            case '05:35:00':
                $var = 15;
                break;
            case '05:40:00':
                $var = 16;
                break;
            case '05:45:00':
                $var = 17;
                break;
            case '05:50:00':
                $var = 18;
                break;
            case '05:55:00':
                $var = 19;
                break;
            case '06:00:00':
                $var = 20;
                break;
            case '06:05:00':
                $var = 21;
                break;
            case '06:10:00':
                $var = 22;
                break;
            case '06:15:00':
                $var = 23;
                break;
            case '06:20:00':
                $var = 24;
                break;
            case '06:25:00':
                $var = 25;
                break;
            case '06:30:00':
                $var = 26;
                break;
            case '06:35:00':
                $var = 27;
                break;
            case '06:40:00':
                $var = 28;
                break;
            case '06:45:00':
                $var = 29;
                break;
            case '06:50:00':
                $var = 30;
                break;
            case '06:55:00':
                $var = 31;
                break;
            case '07:00:00':
                $var = 32;
                break;
            case '07:05:00':
                $var = 33;
                break;
            case '07:10:00':
                $var = 34;
                break;
            case '07:15:00':
                $var = 35;
                break;
        

            default:
            $var = 0;
                break;
        }


        if($var>0){
            
            $grupo = GrupoAcademico::find($var);
    
            $prueb = new ObservacionBoletin;
            $prueb->i_fk_id_estudiante = 1043;
            $prueb->i_fk_id_grado = 2459;
            $prueb->i_fk_id_grupo = 11;
            $prueb->vc_year= 2470;
            $prueb->tx_observacion= $date." - ".$grupo->i_fk_grado;
            $prueb->i_observacion = 2607;
            $prueb->save();
            echo "¡Usuario creado correctamente!" ; 

            $idVigencia = $grupo->vc_year;
            $idGrado = $grupo->i_fk_grado;

            $estudiantes =[];

            $grupousuarios=DB::table('tbl_grupo_usuario')
                                ->where('i_fk_id_grupo' , $grupo->i_pk_id)
                                ->where('deleted_at', null)
                                ->get(['i_fk_id_usuario']);
            
            $periodo = ParametroDetalles::with('modulos')->find($periodo_conf);
            $modulos = $periodo->modulos->pluck('i_pk_id')->toArray();
        
            foreach ($grupousuarios as $key => $value) {
                $estudiante =User::where('id', $value->i_fk_id_usuario)->first(['id']);
                
                    $array_promedios = [];
                    $sumaTotalAsignatura = 0;
                    $numeroTotalAsignatura = 0;                      
                    $promedioTotalAsignatura = 0; 

                
                if(isset($estudiante->matriculaEstudiante->grados)){ 
                    foreach($estudiante->matriculaEstudiante->grados->asignaturas->where('i_vigencia',Configuracion::VIGENCIA_ACTUAL_NEW)->where('i_estado','>=',1) as $asignatura){ 
                        //if($asignatura->vc_nombre !="Comportamiento"){

                                    $sumaNota = 0;
                                    $numeroNota = 0;                      
                                    $promedioNota = 0;   

                                    $SERsumaNota = 0;
                                    $SERnumeroNota = 0;                      
                                    $SERpromedioNota = 0;           

                                    $SABsumaNota = 0;
                                    $SABnumeroNota = 0;                      
                                    $SABpromedioNota = 0;  

                                    $SAHsumaNota = 0;
                                    $SAHnumeroNota = 0;                      
                                    $SAHpromedioNota = 0;

                                    $trabaConEvidencia = $asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo',$grupo->i_pk_id)->where('i_nivelacion',1);

                                         
                                    $array_trabajo_evidencia = [];
                                    if(count($trabaConEvidencia)>0 ){

                                        foreach($trabaConEvidencia  as $key =>  $trabajo){
                                            $js_estudiantes_nivelacion = json_decode($trabajo->js_estudiantes_nivelacion);

                                            if (in_array($estudiante->id, $js_estudiantes_nivelacion)) {
                                                array_push($array_trabajo_evidencia, $trabajo);
                                            }
                                        }
                                    }
                                    
                                    if(count($array_trabajo_evidencia)>0){

                              
                                            foreach($array_trabajo_evidencia  as $key =>  $trabajo){
                                                $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();
                                                if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                    if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                    $nota->i_calificacion = 1;

                                                    $sumaNota += $nota->i_calificacion;
                                                    $numeroNota++;
                                                    
                                                }
                                                
                                            }

                                        
                                            $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) :  'P.N';                        
                                            $SERpromedioNota = $promedioNota;                      
                                            $SABpromedioNota = $promedioNota;                      
                                            $SAHpromedioNota = $promedioNota;
                                    }
                                    else{
                                            foreach($asignatura->trabajos->whereIn('i_fk_id_modulo',$modulos)->where('i_fk_id_grupo',$grupo->i_pk_id)->where('i_nivelacion',0)  as $key =>  $trabajo){
                                                
                                                $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$estudiante->id)->first();
                                                
                                                        

                                                    if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                        if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                        $nota->i_calificacion = 1;

                                                        $sumaNota += $nota->i_calificacion;
                                                        $numeroNota++;

                                                        if($trabajo->tipo->vc_codigo_interno == "SSer"){
                                                            $SERsumaNota += $nota->i_calificacion;
                                                            $SERnumeroNota++;
                                                        }

                                                        if($trabajo->tipo->vc_codigo_interno == "SSa"){
                                                            $SABsumaNota += $nota->i_calificacion;
                                                            $SABnumeroNota++;
                                                        }

                                                        if($trabajo->tipo->vc_codigo_interno == "SH"){
                                                            $SAHsumaNota += $nota->i_calificacion;
                                                            $SAHnumeroNota++;
                                                        }
                                                        
                                                    }

                                                    
                                                    if($trabajo->tipo->vc_codigo_interno == "SSer" && !$nota){
                                                        $SERsumaNota += 2;
                                                        $SERnumeroNota++;
                                                    }

                                                    if($trabajo->tipo->vc_codigo_interno == "SSa" && !$nota ){
                                                        $SABsumaNota += 2;
                                                        $SABnumeroNota++;
                                                    }
                                                    if($trabajo->tipo->vc_codigo_interno == "SH" && !$nota){
                                                        $SAHsumaNota += 2;
                                                        $SAHnumeroNota++;
                                                    }

                                            }

                                            $SERpromedioPonderado = Configuracion::SER_PONDERADO;
                                            $SAHpromedioPonderado = Configuracion::SAH_PONDERADO;
                                            $SABpromedioPonderado = Configuracion::SAB_PONDERADO;

                                        
                                            $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 0;                      
                                            $SERpromedioNota = ($SERnumeroNota>0) ? round($SERsumaNota/$SERnumeroNota,1) : 0;                      
                                            $SABpromedioNota = ($SABnumeroNota>0) ? round($SABsumaNota/$SABnumeroNota,1) : 0;                      
                                            $SAHpromedioNota = ($SAHnumeroNota>0) ? round($SAHsumaNota/$SAHnumeroNota,1) : 0;
                                    }
                                    

                                    if($SERpromedioNota == 'P.N' )// si la nota de nivelacion esta pendiente
                                        $promedioAsignatura = 3.3;
                                    else{
                                        $porcentajeSSer = ($SERpromedioPonderado>0) ? ($SERpromedioNota * $SERpromedioPonderado)/5: 0;
                                        $porcentajeSah = ($SAHpromedioPonderado>0) ? ($SAHpromedioNota*$SAHpromedioPonderado)/5  : 0;
                                        $porcentajeSSab = ($SABpromedioPonderado>0) ?  ($SABpromedioNota*$SABpromedioPonderado)/5 : 0;
                                        $porcentajeTotal = $porcentajeSSer+$porcentajeSah+$porcentajeSSab;
                                        $promedioAsignatura = ($porcentajeTotal>0) ? round(($porcentajeTotal*5)/100,1) : 0;
                                    }
                                        
                                    
                                    $ihs = $asignatura->docentes()->wherePivot('i_fk_id_grupo', $grupo->i_pk_id)->first(); 
                                    $ina = count($estudiante->asistencias->where('i_fk_id_asignatura',$asignatura->i_pk_id));

                                    if(is_numeric($promedioAsignatura)){
                                        $sumaTotalAsignatura += $promedioAsignatura;
                                        $numeroTotalAsignatura++;
                                    }

                                    $array_promedios[] = [
                                        'id_asignatura' =>$asignatura->i_pk_id,
                                        'asignatura' =>$asignatura->vc_nombre,
                                        'promedio' =>$promedioAsignatura,
                                        'ser' =>($SERpromedioNota>0) ? $SERpromedioNota : "N/A",
                                        'saber' =>($SABpromedioNota>0) ? $SABpromedioNota : "N/A",
                                        'saberh' =>($SAHpromedioNota>0) ? $SAHpromedioNota : "N/A",
                                        'ihs' =>$ihs->pivot->i_ihs,
                                        'ina' =>$ina,
                                    ];

                        //}

                    }

                    $promedioTotalAsignatura = $sumaTotalAsignatura/$numeroTotalAsignatura;
                }

                //$sedimos=Sedimo::where('i_fk_id_estudiante' , $estudiante->id)->where('deleted_at', null)->get(['d_nota']);

                $consolidado = ConsolidadoNotas::where('i_fk_id_estudiante',$estudiante->id)
                                            ->where('i_fk_id_grupo',$grupo->i_pk_id)
                                            ->where('vc_year',$idVigencia)
                                            ->where('i_fk_id_periodo',$periodo_conf)
                                            ->first(['i_pk_id','i_fk_id_estudiante','i_fk_id_grado','i_fk_id_grupo','vc_year','i_fk_id_periodo','tx_notas','d_promedio','d_promedio_comportamiento','d_promedio_insignias']);
            
                //$num_insignia   =   Insignia::where('i_fk_id_estudiante', $estudiante->id)->where('deleted_at', null)->get(['i_pk_id']);

                if($consolidado !=null ){
                
                    $consolidado->i_fk_id_estudiante  = $estudiante->id;
                    $consolidado->i_fk_id_grado     = $idGrado;
                    $consolidado->i_fk_id_grupo     = $grupo->i_pk_id;
                    $consolidado->vc_year           = $idVigencia;
                    $consolidado->i_fk_id_periodo   = $periodo_conf;
                    $consolidado->tx_notas          = json_encode($array_promedios);
                    $consolidado->d_promedio        = round($promedioTotalAsignatura,1);
                    $consolidado->d_promedio_comportamiento        = 0;
                    $consolidado->d_promedio_insignias             = 0;
                    $consolidado->save();
                    ///dd($consolidado->i_pk_id);
                }else{

                    $consolidado = new ConsolidadoNotas;
                    $consolidado->i_fk_id_estudiante  = $estudiante->id;
                    $consolidado->i_fk_id_grado     = $idGrado;
                    $consolidado->i_fk_id_grupo     = $grupo->i_pk_id;
                    $consolidado->vc_year           = $idVigencia;
                    $consolidado->i_fk_id_periodo   = $periodo_conf;
                    $consolidado->tx_notas          = json_encode($array_promedios);
                    $consolidado->d_promedio        = round($promedioTotalAsignatura,1);
                    $consolidado->d_promedio_comportamiento        = 0;
                    $consolidado->d_promedio_insignias             = 0;
                    $consolidado->save();
                }


        
                
            }
        }
    }


       
    public function boletinPdfFinal(Request $request, $id, $idperiodo, $vigencia)
    {
       
        $estudiante = User::with(['matriculaEstudiante' => function($consulta) use ($vigencia) {
            $consulta->where('vc_year', $vigencia);
          }])->find($id);
        
        $dataAcademico =[];

        $periodo = ParametroDetalles::with('modulos')->where('i_fk_id_parametro',Configuracion::PERIODO)->where('vc_codigo_interno',$idperiodo)->first();
        
        $periodo1Mod = ParametroDetalles::with('modulos')->where('i_fk_id_padre',Configuracion::PERIODO_1)->get()->pluck('i_pk_id')->toArray();
        $periodo2Mod = ParametroDetalles::with('modulos')->where('i_fk_id_padre',Configuracion::PERIODO_2)->get()->pluck('i_pk_id')->toArray();
        $periodo3Mod = ParametroDetalles::with('modulos')->where('i_fk_id_padre',Configuracion::PERIODO_3)->get()->pluck('i_pk_id')->toArray();
        $periodo4Mod = ParametroDetalles::with('modulos')->where('i_fk_id_padre',Configuracion::PERIODO_4)->get()->pluck('i_pk_id')->toArray();
        
        $consolidado =  ConsolidadoNotas::where('i_fk_id_estudiante',$estudiante->id)
                        ->where('i_fk_id_grupo',$estudiante->grupo_estudiante->where('vc_year',$vigencia)->first()->i_pk_id)
                        ->where('vc_year',$vigencia)
                        ->where('i_fk_id_periodo','<>',2577)
                        ->when($estudiante->id == 1692, function ($query) {
                            return $query->where('i_fk_id_periodo','<>', Configuracion::PERIODO_1)->where('i_fk_id_periodo','<>', Configuracion::PERIODO_2);
                        })
                        ->when($estudiante->id == 1680, function ($query) {
                            return $query->where('i_fk_id_periodo','<>', Configuracion::PERIODO_1);
                        })
                        ->get(['i_pk_id','i_fk_id_estudiante','i_fk_id_grado','i_fk_id_grupo','vc_year','i_fk_id_periodo','tx_notas','d_promedio','d_promedio_comportamiento','d_promedio_insignias']);
        
        $asignatura_nota = [];
        
        foreach($estudiante->matriculaEstudiante->grados->asignaturas->where('i_estado','>=',1)->where('i_vigencia',$vigencia) as $asignatura){ 
            
            if($estudiante->matriculaEstudiante->grados->vc_codigo_interno == 'inicial'){
        
                $dataAcademico[] = [
                    'nom_area' =>(count($asignatura->areas->where('vc_codigo_interno','Dimensión'))>0) ? $asignatura->areas->where('vc_codigo_interno','Dimensión')->first()->vc_parametro_detalle: null,
                    'area' =>$asignatura->areas->where('vc_codigo_interno','Dimensión')->first(),
                    'nom_asignatura' =>$asignatura->vc_nombre,
                    'asignatura' =>$asignatura,
                    'i_pk_id' =>$asignatura->i_pk_id,  
                ];
                
            }
            else{
                $dataAcademico[] = [
                    'nom_area' =>(count($asignatura->areas->where('vc_codigo_interno','area'))>0) ? $asignatura->areas->where('vc_codigo_interno','area')->first()->vc_parametro_detalle : null,
                    'area' =>$asignatura->areas->where('vc_codigo_interno','area')->first(),
                    'nom_asignatura' =>$asignatura->vc_nombre,
                    'asignatura' =>$asignatura,
                    'i_pk_id' =>$asignatura->i_pk_id,
                ];
            }

            $sumNotas=0;
            $sumihs=0;
            $cont=0;
            $contadorNota=0;
           
            foreach ($consolidado as $key => $consol_periodo) {
                #dd(json_decode($consol_periodo->tx_notas));
                $notasp = collect(json_decode($consol_periodo->tx_notas));
                foreach ($notasp as $key => $notap) {
                    
                    if($notap->id_asignatura == $asignatura->i_pk_id){
                       
                        if(!is_numeric($notap->promedio) ){
                            $notap->promedio=2; // Nota pendiente
                        }
                            $sumNotas=$sumNotas+$notap->promedio;
                            $cont++;
                            $sumihs= $sumihs+$notap->ina;
                    }
                  
                }
                
            }
            
            $nom_area =null;

            if($estudiante->matriculaEstudiante->grados->vc_codigo_interno == 'inicial'){
                $nom_area = (count($asignatura->areas->where('vc_codigo_interno','Dimensión'))>0) ? $asignatura->areas->where('vc_codigo_interno','Dimensión')->first()->vc_parametro_detalle: null;
            }
            else
            {
                $nom_area = (count($asignatura->areas->where('vc_codigo_interno','area'))>0) ? $asignatura->areas->where('vc_codigo_interno','area')->first()->vc_parametro_detalle: null;
            }  
            if($cont>0)
            $asignatura_nota[$asignatura->i_pk_id]=[
                'promedio' =>round($sumNotas/$cont,1),
                'ihs' => $sumihs ,
                'nom_area' => $nom_area,
            ];
            
        }
        
        $dataAcademico = collect($dataAcademico)->groupBy('nom_area');
      
        $observacionBoletin = ObservacionBoletin::with('estudiante', 'grados','grupo','vigencia')->where('deleted_at' , null)->where('i_fk_id_estudiante' , $id)->where('vc_year',$vigencia)->where('i_fk_id_periodo' , $periodo->i_pk_id)->get();
        
        $sedimos=Sedimo::where('i_fk_id_estudiante' , $id)->where('i_vigengia', $vigencia)->where('deleted_at', null)->get();
        
        $promedioComportamiento = round($sedimos->whereIn('i_fk_id_modulo',$periodo1Mod)->pluck('d_nota')->avg(),1) + round($sedimos->whereIn('i_fk_id_modulo',$periodo2Mod)->pluck('d_nota')->avg(),1) + round($sedimos->whereIn('i_fk_id_modulo',$periodo3Mod)->pluck('d_nota')->avg(),1) + round($sedimos->whereIn('i_fk_id_modulo',$periodo4Mod)->pluck('d_nota')->avg(),1);
        
        $arrayComportamiento = [
            'promedio' => $promedioComportamiento/4,
            'ihs' => 0
        ];

        $inasistencia = Asistencia::where('i_fk_id_estudiante', $id)
						->where('i_fk_id_asignatura', 70)
						->whereYear('dt_fecha_inasistencia',2022)
						->count();
        // array_push($asignatura_nota, $arrayComportamiento);
       
        $asignatura_nota_coll = collect($asignatura_nota)->groupBy('nom_area');
        $definitivasnotas = [];
        $definitivas = [];
        $nom = '';
        
        foreach ($asignatura_nota_coll as $key => $areas_asignaturas) {
            if($key != "Comportamiento" &&  $key != ""){
                $contadorNotaAsig=0;
                $contadorSumaNota=0;
                foreach ($areas_asignaturas as $key => $asignat) {
                    # code...
                    $nom = (isset($asignat['nom_area'])) ? $asignat['nom_area']: '';
                    $contadorSumaNota+=round($asignat['promedio'] ,1);
                    $contadorNotaAsig++;

                    $definitivasnotas [] = [
                        'contadorSumaNota' => $contadorSumaNota,
                        'contadorNotaAsig' =>  $contadorNotaAsig
                    ];

                }

                $promedio = round($contadorSumaNota / $contadorNotaAsig ,1);

                $definitivas [] = [
                    'area' => $nom,
                    'definitiva' =>  $promedio,
                    'definitivasnotas' =>  $definitivasnotas
                ];
                
                if ($promedio < 3.5) {
                    $contadorNota++;
                }
            }
        }

        switch ($estudiante->matriculaEstudiante->grados->vc_parametro_detalle) {
            case ("PREJARDIN"):
                  $gradoPro = "JARDIN";
                break;
            case ("JARDIN"):
                  $gradoPro = "CERO";
                break;
            case ("CERO"):
                  $gradoPro = "PRIMERO";
                break;
            case ("PRIMERO"):
                  $gradoPro = "SEGUNDO";
                break;
            case ("SEGUNDO"):
                $gradoPro = "TERCERO";
                break;
            case ("TERCERO"):
                $gradoPro = "CUARTO";
                break;
            case ("CUARTO"):
                $gradoPro = "QUINTO";
                break;
            case ("QUINTO"):
                $gradoPro = "SEXTO";
                break;
            case ("SEXTO"):
                $gradoPro = "SEPTIMO";
                break;
            case ("SEPTIMO"):
                $gradoPro = "OCTAVO";
                break;
            case ("OCTAVO"):
                $gradoPro = "NOVENO";
                break;
            case ("NOVENO"):
                $gradoPro = "DECIMO";
                break;
            case ("DECIMO"):
                $gradoPro = "ONCE";
                break;
            case ("ONCE"):
                $gradoPro = "UNI";
                break;
        }
        // dd($contadorNota);
        if ($contadorNota === 0) {
            if ($gradoPro == "UNI") {
                $mensaje = "Recuerda siempre: no hay límite para lo que puedes hacer si sigues creyendo en ti mismo"; 
            }else{
                $mensaje = "Felicitaciones fue promovido a grado ".$gradoPro;
            }
        }elseif ($contadorNota === 1 || $contadorNota === 2) {
            if ($gradoPro == "UNI") {
                $mensaje = "Fue promovido con compromiso, ya que perdió ".$contadorNota." áreas(a)" ;
            }else{
                $mensaje = "Fue promovido a ".$gradoPro." con compromiso, ya que perdió ".$contadorNota." áreas(a)" ;
            } 
        }elseif ($contadorNota === 3 || $contadorNota > 3) {
            if ($gradoPro == "UNI") {
                $mensaje = "No aprobó el año lectivo, ya que perdió ".$contadorNota." áreas(a)";
            }else{
                $mensaje = "No aprobó el año lectivo, ya que perdió ".$contadorNota." áreas(a)";
            }  
        }
        
        $consolidadoP1 = $consolidado->where('i_fk_id_periodo', Configuracion::PERIODO_1);
        $consolidadoP2 = $consolidado->where('i_fk_id_periodo', Configuracion::PERIODO_2);
        $consolidadoP3 = $consolidado->where('i_fk_id_periodo', Configuracion::PERIODO_3);
        $consolidadoP4 = $consolidado->where('i_fk_id_periodo', Configuracion::PERIODO_4);
        
        $data = [
            'estudiante' =>$estudiante,
            'matricula' =>$estudiante->matriculaEstudiante,
            'grupo' =>$estudiante->grupo_estudiante->where('vc_year',$vigencia)->first(),
            'areasInfo'=>$dataAcademico,
            'periodo'=>$periodo,
            'inasistencia'=>$inasistencia,
            'observacionBoletin'=>$observacionBoletin,
            'notaComportamiento1' => round($sedimos->whereIn('i_fk_id_modulo',$periodo1Mod)->pluck('d_nota')->avg(),1),
            'notaComportamiento2' => round($sedimos->whereIn('i_fk_id_modulo',$periodo2Mod)->pluck('d_nota')->avg(),1),
            'notaComportamiento3' => round($sedimos->whereIn('i_fk_id_modulo',$periodo3Mod)->pluck('d_nota')->avg(),1),
            'notaComportamiento4' => round($sedimos->whereIn('i_fk_id_modulo',$periodo4Mod)->pluck('d_nota')->avg(),1),
            'coordiandora' => User::find(Configuracion::COORDINADOR_USER),
            'director' => User::find(Configuracion::RECTOR_USER),
            'consolidadoP1' => (count($consolidadoP1)>0) ? $consolidadoP1->first() : null,
            'notasP1' => (count($consolidadoP1)>0) ?  collect(json_decode( $consolidadoP1->first()->tx_notas)): null,
            'consolidadoP2' => (count($consolidadoP2)>0) ? $consolidadoP2->first() : null,
            'notasP2' =>  (count($consolidadoP2)>0) ? collect(json_decode( $consolidadoP2->first()->tx_notas)): null,
            'consolidadoP3' => (count($consolidadoP3)>0) ? $consolidadoP3->first() : null,
            'notasP3' => (count($consolidadoP3)>0) ? collect(json_decode( $consolidadoP3->first()->tx_notas)) : null,
            'consolidadoP4' => (count($consolidadoP4)>0) ? $consolidadoP4->first() : null,
            'notasP4' => (count($consolidadoP4)>0) ? collect(json_decode( $consolidadoP4->first()->tx_notas)): null,
            'consolidadoNotas' => $asignatura_nota,
            'mensaje' => $mensaje,
            'definitivas' => $definitivas,
        ];
        // dd($data);
        $view =  view('material.sections.boletin.boletinPdfFinal', $data);
        //return $view;
        //exit();
        $pdf = PDF::loadHTML($view);
        return $pdf->download($estudiante->FullApellidos."_".date("Ymd") .".pdf"); 
    }

    public function boletinPdfOnlineFinal(Request $request, $id, $idperiodo, $vigencia)
    {
        
        $estudiante = User::with(['matriculaEstudiante' => function($consulta) use ($vigencia) {
            $consulta->where('vc_year', $vigencia);
          }])->find($id);
        
        $dataAcademico =[];

        $periodo = ParametroDetalles::with('modulos')->where('i_fk_id_parametro',Configuracion::PERIODO)->where('vc_codigo_interno',$idperiodo)->first();
        
        $periodo1Mod = ParametroDetalles::with('modulos')->where('i_fk_id_padre',Configuracion::PERIODO_1)->get()->pluck('i_pk_id')->toArray();
        $periodo2Mod = ParametroDetalles::with('modulos')->where('i_fk_id_padre',Configuracion::PERIODO_2)->get()->pluck('i_pk_id')->toArray();
        $periodo3Mod = ParametroDetalles::with('modulos')->where('i_fk_id_padre',Configuracion::PERIODO_3)->get()->pluck('i_pk_id')->toArray();
        $periodo4Mod = ParametroDetalles::with('modulos')->where('i_fk_id_padre',Configuracion::PERIODO_4)->get()->pluck('i_pk_id')->toArray();
        
        $consolidado =  ConsolidadoNotas::where('i_fk_id_estudiante',$estudiante->id)
                        ->where('i_fk_id_grupo',$estudiante->grupo_estudiante->where('vc_year',$vigencia)->first()->i_pk_id)
                        ->where('i_fk_id_periodo','<>',2577)
                        ->where('vc_year',$vigencia)
                        ->when($estudiante->id == 1692, function ($query) {
                            return $query->where('i_fk_id_periodo','<>', Configuracion::PERIODO_1)->where('i_fk_id_periodo','<>', Configuracion::PERIODO_2);
                        })
                        ->when($estudiante->id == 1680, function ($query) {
                            return $query->where('i_fk_id_periodo','<>', Configuracion::PERIODO_1);
                        })
                        ->get(['i_pk_id','i_fk_id_estudiante','i_fk_id_grado','i_fk_id_grupo','vc_year','i_fk_id_periodo','tx_notas','d_promedio','d_promedio_comportamiento','d_promedio_insignias']);
        
        $asignatura_nota = [];
        
        foreach($estudiante->matriculaEstudiante->grados->asignaturas->where('i_estado','>=',1)->where('i_vigencia',$vigencia) as $asignatura){ 
            
            if($estudiante->matriculaEstudiante->grados->vc_codigo_interno == 'inicial'){
        
                $dataAcademico[] = [
                    'nom_area' =>(count($asignatura->areas->where('vc_codigo_interno','Dimensión'))>0) ? $asignatura->areas->where('vc_codigo_interno','Dimensión')->first()->vc_parametro_detalle: null,
                    'area' =>$asignatura->areas->where('vc_codigo_interno','Dimensión')->first(),
                    'nom_asignatura' =>$asignatura->vc_nombre,
                    'asignatura' =>$asignatura,
                    'i_pk_id' =>$asignatura->i_pk_id,  
                ];
                
            }
            else{
                $dataAcademico[] = [
                    'nom_area' =>(count($asignatura->areas->where('vc_codigo_interno','area'))>0) ? $asignatura->areas->where('vc_codigo_interno','area')->first()->vc_parametro_detalle : null,
                    'area' =>$asignatura->areas->where('vc_codigo_interno','area')->first(),
                    'nom_asignatura' =>$asignatura->vc_nombre,
                    'asignatura' =>$asignatura,
                    'i_pk_id' =>$asignatura->i_pk_id,
                ];
            }

            $sumNotas=0;
            $sumihs=0;
            $cont=0;
            $contadorNota=0;
           
            foreach ($consolidado as $key => $consol_periodo ) {
                #dd(json_decode($consol_periodo->tx_notas));
                $notasp = collect(json_decode($consol_periodo->tx_notas));
                foreach ($notasp as $key => $notap) {
                    
                    
                    if($notap->id_asignatura == $asignatura->i_pk_id){
                        if(!is_numeric($notap->promedio) ){
                            $notap->promedio=2; // Nota pendiente
                        }
                            $sumNotas=$sumNotas+$notap->promedio;
                            $cont++;
                            $sumihs= $sumihs+$notap->ina;
                    }
                  
                }
                
            }
            
            $nom_area =null;

            if($estudiante->matriculaEstudiante->grados->vc_codigo_interno == 'inicial'){
                $nom_area = (count($asignatura->areas->where('vc_codigo_interno','Dimensión'))>0) ? $asignatura->areas->where('vc_codigo_interno','Dimensión')->first()->vc_parametro_detalle: null;
            }
            else
            {
                $nom_area = (count($asignatura->areas->where('vc_codigo_interno','area'))>0) ? $asignatura->areas->where('vc_codigo_interno','area')->first()->vc_parametro_detalle: null;
            }  
            if($cont>0)
            $asignatura_nota[$asignatura->i_pk_id]=[
                'promedio' =>round($sumNotas/$cont,1),
                'ihs' => $sumihs ,
                'nom_area' => $nom_area,
            ];
            
        }
        
        $dataAcademico = collect($dataAcademico)->groupBy('nom_area');
      
        $observacionBoletin = ObservacionBoletin::with('estudiante', 'grados','grupo','vigencia')->where('deleted_at' , null)->where('i_fk_id_estudiante' , $id)->where('vc_year',$vigencia)->where('i_fk_id_periodo' , $periodo->i_pk_id)->get();
        
        $sedimos=Sedimo::where('i_fk_id_estudiante' , $id)->where('i_vigengia', $vigencia)->where('deleted_at', null)->get();
        
        $promedioComportamiento = round($sedimos->whereIn('i_fk_id_modulo',$periodo1Mod)->pluck('d_nota')->avg(),1) + round($sedimos->whereIn('i_fk_id_modulo',$periodo2Mod)->pluck('d_nota')->avg(),1) + round($sedimos->whereIn('i_fk_id_modulo',$periodo3Mod)->pluck('d_nota')->avg(),1) + round($sedimos->whereIn('i_fk_id_modulo',$periodo4Mod)->pluck('d_nota')->avg(),1);
        
        $inasistencia = Asistencia::where('i_fk_id_estudiante', $id)
						->where('i_fk_id_asignatura', 70)
						->whereYear('dt_fecha_inasistencia',2022)
						->count();
        
        $arrayComportamiento = [
            'promedio' => $promedioComportamiento/4,
            'ihs' => 0
        ];
        
        // array_push($asignatura_nota, $arrayComportamiento);
       
        $asignatura_nota_coll = collect($asignatura_nota)->groupBy('nom_area');
        $definitivasnotas = [];
        $definitivas = [];
        $nom = '';
        
        foreach ($asignatura_nota_coll as $key => $areas_asignaturas) {


            if($key != "Comportamiento" &&  $key != ""){

                $contadorNotaAsig=0;
                $contadorSumaNota=0;
                foreach ($areas_asignaturas as $key => $asignat) {
                    # code...
                    $nom = (isset($asignat['nom_area'])) ? $asignat['nom_area']: '';
                    $contadorSumaNota+=round($asignat['promedio'] ,1);
                    $contadorNotaAsig++;
    
                    $definitivasnotas [] = [
                        'contadorSumaNota' => $contadorSumaNota,
                        'contadorNotaAsig' =>  $contadorNotaAsig
                    ];
    
                }
    
                $promedio = round($contadorSumaNota / $contadorNotaAsig ,1);
    
                $definitivas [] = [
                    'area' => $nom,
                    'definitiva' =>  $promedio,
                    'definitivasnotas' =>  $definitivasnotas
                ];
                
                if ($promedio < 3.5) {
                    $contadorNota++;
                }
            }
        }
        
        switch ($estudiante->matriculaEstudiante->grados->vc_parametro_detalle) {
            case ("PREJARDIN"):
                  $gradoPro = "JARDIN";
                break;
            case ("JARDIN"):
                  $gradoPro = "CERO";
                break;
            case ("CERO"):
                  $gradoPro = "PRIMERO";
                break;
            case ("PRIMERO"):
                  $gradoPro = "SEGUNDO";
                break;
            case ("SEGUNDO"):
                $gradoPro = "TERCERO";
                break;
            case ("TERCERO"):
                $gradoPro = "CUARTO";
                break;
            case ("CUARTO"):
                $gradoPro = "QUINTO";
                break;
            case ("QUINTO"):
                $gradoPro = "SEXTO";
                break;
            case ("SEXTO"):
                $gradoPro = "SEPTIMO";
                break;
            case ("SEPTIMO"):
                $gradoPro = "OCTAVO";
                break;
            case ("OCTAVO"):
                $gradoPro = "NOVENO";
                break;
            case ("NOVENO"):
                $gradoPro = "DECIMO";
                break;
            case ("DECIMO"):
                $gradoPro = "ONCE";
                break;
            case ("ONCE"):
                $gradoPro = "UNI";
                break;
        }
        // dd($contadorNota);
        if ($contadorNota === 0) {
            if ($gradoPro == "UNI") {
                $mensaje = "Recuerda siempre: no hay límite para lo que puedes hacer si sigues creyendo en ti mismo"; 
            }else{
                $mensaje = "Felicitaciones fue promovido a grado ".$gradoPro;
            }
        }elseif ($contadorNota === 1 || $contadorNota === 2) {
            if ($gradoPro == "UNI") {
                $mensaje = "Fue promovido con compromiso, ya que perdió ".$contadorNota." áreas(a)" ;
            }else{
                $mensaje = "Fue promovido a ".$gradoPro." con compromiso, ya que perdió ".$contadorNota." áreas(a)" ;
            } 
        }elseif ($contadorNota === 3 || $contadorNota > 3) {
            if ($gradoPro == "UNI") {
                $mensaje = "No aprobó el año lectivo, ya que perdió ".$contadorNota." áreas(a)";
            }else{
                $mensaje = "No aprobó el año lectivo, ya que perdió ".$contadorNota." áreas(a)";
            }  
        }
        
        $consolidadoP1 = $consolidado->where('i_fk_id_periodo', Configuracion::PERIODO_1);
        $consolidadoP2 = $consolidado->where('i_fk_id_periodo', Configuracion::PERIODO_2);
        $consolidadoP3 = $consolidado->where('i_fk_id_periodo', Configuracion::PERIODO_3);
        $consolidadoP4 = $consolidado->where('i_fk_id_periodo', Configuracion::PERIODO_4);
        
        $data = [
            'estudiante' =>$estudiante,
            'matricula' =>$estudiante->matriculaEstudiante,
            'grupo' =>$estudiante->grupo_estudiante->where('vc_year',$vigencia)->first(),
            'areasInfo'=>$dataAcademico,
            'periodo'=>$periodo,
            'inasistencia'=>$inasistencia,
            'observacionBoletin'=>$observacionBoletin,
            'notaComportamiento1' => round($sedimos->whereIn('i_fk_id_modulo',$periodo1Mod)->pluck('d_nota')->avg(),1),
            'notaComportamiento2' => round($sedimos->whereIn('i_fk_id_modulo',$periodo2Mod)->pluck('d_nota')->avg(),1),
            'notaComportamiento3' => round($sedimos->whereIn('i_fk_id_modulo',$periodo3Mod)->pluck('d_nota')->avg(),1),
            'notaComportamiento4' => round($sedimos->whereIn('i_fk_id_modulo',$periodo4Mod)->pluck('d_nota')->avg(),1),
            'coordiandora' => User::find(Configuracion::COORDINADOR_USER),
            'director' => User::find(Configuracion::RECTOR_USER),
            'consolidadoP1' => (count($consolidadoP1)>0) ? $consolidadoP1->first() : null,
            'notasP1' => (count($consolidadoP1)>0) ?  collect(json_decode( $consolidadoP1->first()->tx_notas)): null,
            'consolidadoP2' => (count($consolidadoP2)>0) ? $consolidadoP2->first() : null,
            'notasP2' =>  (count($consolidadoP2)>0) ? collect(json_decode( $consolidadoP2->first()->tx_notas)): null,
            'consolidadoP3' => (count($consolidadoP3)>0) ? $consolidadoP3->first() : null,
            'notasP3' => (count($consolidadoP3)>0) ? collect(json_decode( $consolidadoP3->first()->tx_notas)) : null,
            'consolidadoP4' => (count($consolidadoP4)>0) ? $consolidadoP4->first() : null,
            'notasP4' => (count($consolidadoP4)>0) ? collect(json_decode( $consolidadoP4->first()->tx_notas)): null,
            'consolidadoNotas' => $asignatura_nota,
            'mensaje' => $mensaje,
            'definitivas' => $definitivas,
        ];
   
        $view =  view('material.sections.boletin.boletinPdfFinal', $data);
        return $view;
        exit();
    }
    


}