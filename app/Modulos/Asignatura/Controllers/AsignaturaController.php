<?php

namespace App\Modulos\Asignatura\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ParametroRequest;
use App\Modulos\Parametro\Repository\ParametroInterface;
use educando\usuario\Repository\UsuarioInterface;
use educando\usuario;
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\Usuario\User;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Matricula\Repository\MatriculaInterface;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use Yajra\DataTables\DataTables;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Parametrizable\ParametroDetalles;
use Illuminate\Support\Facades\DB;
use App\Modulos\GruposAcademicos\Repository\GruposAcademicosInterface;
use PDF;
use Illuminate\Support\Carbon;
use App\Modulos\Asignatura\Repository\AsignaturaInterface;
use App\Modulos\Asignatura\Asignatura;
use App\Modulos\Estado\Estado;
use Illuminate\Support\Facades\Crypt;
use App\Modulos\Trabajo\Interfaces\TrabajoInterface;
use App\Modulos\Nota\Interfaces\NotaInterface;
use Illuminate\Support\Facades\Auth;
use  App\Modulos\Trabajo\Trabajo;
use  App\Modulos\Docente\Desarrollo;
use Illuminate\Support\Facades\Cache;
use App\Jobs\CalcularNotasAsignaturaJob;
class AsignaturaController extends Controller
{
    protected $parametroRepository;
    protected $gruposAcademicosRepository;
    protected $AsignaturaRepository;
    protected $usuarioRepository;
    protected $trabajoRepository;
    protected $notaRepository;

    public function __construct(TrabajoInterface $trabajoRepository,NotaInterface $notaRepository, ParametroDetalleRepository $configuracion, UsuarioInterface $usuarioRepository, GruposAcademicosInterface $gruposAcademicosRepository, AsignaturaInterface $asignaturaRepository){
        $this->parametrosRepository=$configuracion;
        $this->asignaturaRepository = $asignaturaRepository;
        $this->gruposAcademicosRepository = $gruposAcademicosRepository;
        $this->usuarioRepository = $usuarioRepository;
        $this->trabajoRepository = $trabajoRepository;
        $this->notaRepository = $notaRepository;
    }

    public function index()
    {
        $id_usuario=auth()->user()->id;
        $asignaturas = Asignatura::with(['areas'])->get();

        $data = [
            'asignaturas'=>$asignaturas,
            'vigencia' => $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'areas'    => $this->parametrosRepository->obtenerParametro(Configuracion::AREAS_ACADEMICAS),
            'usuario'=>$id_usuario,

        ]; 
        
        return view("material.sections.asignatura.index",$data);
    }

    public function crearAsignatura(Request $request)
    {
        if ($this->asignaturaRepository->crear($request->all())) {
            $mensajes = [
                'message'=>'Datos creados correctamente.',
                'title'=>'Éxito',
                'type'=>'success'
            ];

            return redirect('/asignaturas')->with($mensajes);
        } else {
            $mensajes = [
                'message'=>'No se pudo completar tu solicitud.',
                'title'=>'Lo sentimos',
                'type'=>'error'
            ];


            return redirect('/asignaturas')->with($mensajes)->withInput();
        }
    }

    public function create(){}

    public function edit($id){

        $asignatura = $this->asignaturaRepository->obtener($id, ['areas']);
        $asignaturas = Asignatura::with(['areas'])->get();
        $id_usuario=auth()->user()->id;

        $data = [
            'asignaturas'=>$asignaturas,
            'asignatura'=>$asignatura,
            'vigencia' => $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'areas'    => $this->parametrosRepository->obtenerParametro(Configuracion::AREAS_ACADEMICAS),
            'usuario'=>$id_usuario,
        ];

        return view("material.sections.asignatura.index",$data);
    }

    public function update(Request $request, $id){

        if ($this->asignaturaRepository->actualizar($request->all() , $id)) {
            $mensajes = [
                'message'=>'Datos actualizados correctamente.',
                'title'=>'¡Bien hecho!',
                'type'=>'success'
            ];
            return redirect('/asignaturas')->with($mensajes);
        } else {
            $mensajes = [
                'message'=>'No se pudo completar tu solicitud.',
                'title'=>'Lo sentimos',
                'type'=>'error'
            ];
            return redirect('/asignaturas')->with($mensajes)->withInput();
        }

    }

    public function destroy($id){
        
        if ($this->asignaturaRepository->eliminar($id)) {
            $mensajes = [
                'message'=>'Exito en la operacion',
                'title'=>'Datos eliminados correctamente',
                'type'=>'success'
            ];

            return $mensajes;
            
        }else{
            $mensajes = [
                'message'=>'Ocurrio un problema al eliminar los datos ',
                'title'=>'Lo sentimos',
                'type'=>'error'
            ];
            return $mensajes;    
        }

    }

    public function show(Request $request){}

     public function inicio_vinculacion(){
        $asignaturas=Asignatura::where('i_pk_id','!=',Configuracion::ID_DESCANSO)
                                ->where('i_pk_id', '!=', Configuracion::ID_NA)
                                ->get();
        //dd($asignaturas);


         $data = [
            'grados' => $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
        ]; 
        
        return view("material.sections.asignatura.vinculacionAsignaturaGrado.indexVinculacionAsignaturas" , $data);
    }

    public function obtener_tabla(Request $request){
        return $this->asignaturaRepository->obtenerTablaAsignaturas($request);
    }

    public function asignar_asignatura(Request $request){

        
         $now = new \DateTime();
        $asignaturas_id = explode(",", $request['id_asignaturas']);
        if($request['id_asignaturas'] === null){
            $mensajes = [
                'message'=>'No se puede realizar la operacion',
                'title'=>'No selecciono ninguna asignatura para asignar al grado',
                'type'=>'error'
                     ];
            return $mensajes;
        }else{
        foreach ($asignaturas_id as $key => $id) {
               $asignaturas=DB::table('tbl_grados_asignatura')->where('i_fk_id_grado' , $request['id_grado'])->where('i_fk_id_asignatura',$id)->where('deleted_at' , null)->first();
                if($asignaturas != null){
                   DB::table('tbl_grados_asignatura')->where('i_fk_id_grado' , $request['id_grado'])->where('i_fk_id_asignatura',$id)->update(["deleted_at" => $now]); 
                }
               
                
                 DB::table('tbl_grados_asignatura')->insert([
                        'i_fk_id_grado' => intval($request['id_grado']),
                        'i_fk_id_asignatura'=>intval($id),
                        'created_at'=>$now,
                        'updated_at'=>$now
                    ]);

         }
         $mensajes = [
                'message'=>'Exito en la operacion',
                'title'=>'Asignaturas asignadas correctamente',
                'type'=>'success'
                     ];

            return $mensajes;
        }
    }


    public function eliminar_asignatura_grado($idGrado , $idAsignatura){

               
                $asignaturas=DB::table('tbl_grados_asignatura')->where('i_fk_id_grado' , intval($idGrado ))->where('i_fk_id_asignatura',intval($idAsignatura))->where('deleted_at' , null)->first();
                $asignaGrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_asignatura',intval($idAsignatura))->where('deleted_at' , null)->first();
                
                if($asignaGrupo != null)
                    $asignaturas=null;
                //dd($asignaturas);
                if($asignaturas != null){
                   if(DB::table('tbl_grados_asignatura')->where('i_fk_id_grado' , intval($idGrado))->where('i_fk_id_asignatura',intval($idAsignatura))->update(["deleted_at" => new \DateTime()]))
                   {
                     $mensajes = [
                     'message'=>'Exito en la operacion',
                        'title'=>'Asignatura eliminada  del grado',
                        'type'=>'success'
                             ];

                    return $mensajes;

                   }else{
                    $mensajes = [
                    'message'=>'Ocurrio un problema al eliminar la asignatura del grado',
                    'title'=>'Lo sentimos',
                    'type'=>'error'
                     ];
                    
                    return $mensajes;

                   }
                }else{
                    $mensajes = [
                        'message'=>'No se puede eliminar la asignatura del Grado, ya que tiene grupos enlazados',
                        'title'=>'Lo sentimos',
                        'type'=>'error'
                    ];
                        
                        return $mensajes;
                }

    }


        public function inicio_vinculacion_docente(){
            $data = [
                'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
                'grados' => $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
                'docentes' => $this->usuarioRepository->obtenerPorTipoUsuario(Configuracion::TIPO_DOCENTE)->pluck('full_name','id')->toArray(),
            ]; 
            return view("material.sections.asignatura.vinvulacionAsignaturaDocente.vinvulacionAsignaturaDocente" , $data);
        }

        public function api_grupos(Request $request)
        {
            return  $this->gruposAcademicosRepository->obtenerGrupo($request);
        }

        public function api_asignaturas_grado(Request $request)
        {
            return  $this->asignaturaRepository->obtenerAsignaturasGrupo($request->val_grado);
        }

        public function obtener_tabla_asignaturas_grupo(Request $request){
            return $this->asignaturaRepository->obtenerTablaAsignaturasGrupoDocente($request);
        }

        public function asignar_asignaturas_docente_grupo(Request $request){
            return $this->asignaturaRepository->asignarDocenteAsignaturagrupo($request);
       }

        public function obtener_tabla_asignaturas_areas(Request $request)
        {
            return $this->asignaturaRepository->obtenerTablaAsignaturasAreas($request);
        }

        public function eliminarAsignatura($id)
        {
            
        }
        public function eliminarAsignaturaDocente($id)
        {
            return $this->asignaturaRepository->eliminarAsignaturaDocente($id);
            
        }
        public function inicio_mis_asignaturas_p1(){
            return $this->numTrabajosPeriodo(Configuracion::PERIODO_1);          
        }
        public function inicio_mis_asignaturas_p2(){
            return $this->numTrabajosPeriodo(Configuracion::PERIODO_2);          
        }
        public function inicio_mis_asignaturas_p3(){
            return $this->numTrabajosPeriodo(Configuracion::PERIODO_3);          
        }
        public function inicio_mis_asignaturas_p4(){
            return $this->numTrabajosPeriodo(Configuracion::PERIODO_4);          
        }


      private function numTrabajosPeriodo($numperiodo){

        $id_usuario=auth()->user()->id;
        $estudiante = User::where('id' ,$id_usuario )->first(['id','vc_primer_apellido','vc_segundo_apellido','name']);
            
        $grupousuarios=DB::table('tbl_grupo_usuario')->where('i_fk_id_usuario' , $estudiante->id)->where('deleted_at' , null)->where('i_vigengia' , Configuracion::VIGENCIA_ACTUAL_NEW)->first(['i_fk_id_grupo']);
        $periodo1Mod = ParametroDetalles::with('modulos')->where('i_fk_id_padre',$numperiodo)->get()->pluck('i_pk_id')->toArray();
        
        $elementos =0;
        if($grupousuarios != null){
             $grupo=GrupoAcademico::where('i_pk_id' , $grupousuarios->i_fk_id_grupo)->first(['i_pk_id','vc_grupo']);
             $asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_grupo',$grupo->i_pk_id)->where('i_estado_temp',0)->where('deleted_at' , null)->get();
            
             foreach ($asignaturadocentegrupo as $key => $asignaturagrupo) {

                    $asignaturagrupo->asignatura = Asignatura::where('i_pk_id' ,$asignaturagrupo->i_fk_id_asignatura )->first(['i_pk_id', 'vc_nombre', 'vc_color']);
                    $asignaturagrupo->docente    = User::where('id' , $asignaturagrupo->i_fk_id_docente)->first(['name', 'vc_primer_apellido', 'vc_perfil_pic']);

                    if($asignaturagrupo->asignatura != null){
                        $asignaturagrupo->trabajos = $asignaturagrupo->asignatura->trabajos->where('i_fk_id_grupo' , $grupousuarios->i_fk_id_grupo)->where('i_evidencia' , 1)->where('i_estado' , 1)->whereIn('i_fk_id_modulo',$periodo1Mod);
                        
                                $idPendeintes = '0';
                                $contNotas=0;
                                $idModulo = '0';
                                $contNivela = 0;

                                if(count($asignaturagrupo->trabajos)>0){
                                    
                                    foreach ($asignaturagrupo->trabajos as $key => $trabajo) {
                                        $numTrabajos = $trabajo->notas->where('i_fk_id_usu_estudiante' , $id_usuario);
                                    
                                        # code...
                                        $numTra = count($numTrabajos);
                                        if($numTra>0){
                                            $contNotas += 1;
                                        }
                                        else{
                                            if($trabajo->i_nivelacion == 0){
                                                $idPendeintes = $idPendeintes.",".$trabajo->i_pk_id;

                                            }else{
                                                $arrayNivel = json_decode($trabajo->js_estudiantes_nivelacion);
                                                if(in_array($id_usuario, $arrayNivel)){
                                                    $idPendeintes = $idPendeintes.",".$trabajo->i_pk_id;
                                                    $contNivela ++;
                                                }
                                            }

                                        }

                                    }
                                }
                             
                                $asignaturagrupo->trabajos_pendientes =$asignaturagrupo->trabajos->where('i_nivelacion',0)->count()-$contNotas+$contNivela;

                                
                                $asignaturagrupo->trabajos_pendientes_id = $idPendeintes;
                    }

             }


        }
        

        $data =[
            'estudiante'=>$estudiante,
            'grupo'=>isset($grupo) ?$grupo->vc_grupo:'',
            'asignaturas'=>isset($asignaturadocentegrupo) ? $asignaturadocentegrupo : null,
            'periodos' => ParametroDetalles::with('modulos')->find($numperiodo),
        ];
        
        // dd($asignaturadocentegrupo);
    
       
        return view("material.sections.asignatura.misAsignaturas.inicio_mis_asignaturas",$data );

      }

       public function paginateCollection($collection, $perPage, $pageName = 'page', $fragment = null)
            {
                $currentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage($pageName);
                $currentPageItems = $collection->slice(($currentPage - 1) * $perPage, $perPage);
                parse_str(request()->getQueryString(), $query);
                unset($query[$pageName]);
                $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
                    $currentPageItems,
                    $collection->count(),
                    $perPage,
                    $currentPage,
                    [
                        'pageName' => $pageName,
                        'path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath(),
                        'query' => $query,
                        'fragment' => $fragment
                    ]
                );

                return $paginator;
            }
        
            public function trabajos_estudiante(Request $request){
    
                $id_usuario=Auth::id();

                $separada =[];
                if($request->idPendientes)
                $separada = explode(',', $request->idPendientes);
                $notificaiones = $this->notaRepository->observacionesNotificacion($request->grupo,$request->asignatura,$id_usuario);
                
                $data =[
                    'trabajos'=> $this->trabajoRepository->misTrabajos($request->grupo, $request->asignatura, $id_usuario, $request->idperiodo)->groupBy('i_fk_id_modulo'),
                    'pendientes'=> $this->trabajoRepository->obtenerVarios($separada),
                    'grupo' => GrupoAcademico::find($request->grupo),
                    'asignatura' => Asignatura::find($request->asignatura),
                    'id_usuario' => $id_usuario,
                    'notificaiones' => $notificaiones,
                    'periodo' => Configuracion::getPeriodoId($request->idperiodo),
                ];
              
                return view("material.sections.asignatura.trabajos.index_trabajos", $data );
            }


            public function guardar_trabajo_solucion(Request $request){
            
                if($request['id_nota']==0){
                    $data = $this->notaRepository->crear($request->all());
                }else{
                    //dd($request->all());
                    $data = $this->notaRepository->actualizar($request->all(),$request['id_nota']);
                }
               
                return $data ;
            }


            public function asignatura_nota(Request $request)
            {
                
                $id =Auth::id();
                $id_grupo = $request->id_grupo;
                $id_grado = $request->id_grado;
                $id_periodo = $request->id_periodo;
                $id_modulo  = $request->id_modulo;

                $grado = ParametroDetalles::has('grupo.docentes')->with(['grupo.docentes' => function($query) use ($id, $id_grupo ) {
                    $query->with('asignaturas')->where('i_fk_id_docente', $id)->where('i_fk_id_grupo', $id_grupo);
                },'grupo.asignaturas'])->where('i_fk_id_parametro',Estado::CODIGO_GRADOS)->find($id_grado);
                
                    //dd($grado);
                
                $filtered_collection =[];
                $filtered_collection = $grado->grupo->unique()->filter(function($item)
                                    {
                                        if(count($item->docentes)>0)
                                        {
                                            return $item;
                                        }
                                    });
                 
                $data = [
                    'grupo'=>$filtered_collection->first(),
                    'docente'=>$id,
                    'estudiante'=>'',
                    'periodo'=>ParametroDetalles::find($id_periodo),
                    'modulo' =>ParametroDetalles::find($id_modulo),
                ];
                
                return view("material.sections.asignatura.notas.index_notas", $data );
            }

            public function asignatura_nota_periodo(Request $request)
            {
                
                $id =Auth::id();
                $id_grupo = $request->id_grupo;
                $id_grado = $request->id_grado;
                $id_periodo = $request->id_periodo;

                $grado = ParametroDetalles::has('grupo.docentes')->with(['grupo.docentes' => function($query) use ($id, $id_grupo ) {
                    $query->with('asignaturas')->where('i_fk_id_docente', $id)->where('i_fk_id_grupo', $id_grupo);
                },'grupo.asignaturas'])->where('i_fk_id_parametro',Estado::CODIGO_GRADOS)->find($id_grado);
                
                    //dd($grado);
                
                $filtered_collection =[];
                $filtered_collection = $grado->grupo->unique()->filter(function($item)
                                    {
                                        if(count($item->docentes)>0)
                                        {
                                            return $item;
                                        }
                                    });
                 
                $data = [
                    'grupo'=>$filtered_collection->first(),
                    'docente'=>$id,
                    'estudiante'=>'',
                    'periodo'=>ParametroDetalles::find($id_periodo)
                ];
                
                return view("material.sections.asignatura.notas.index_notas_periodo", $data );
            }

            public function asignatura_nota_estudiante(Request $request)
            {
                
                $vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;
                $id =Auth::id();
                $estudiante = User::with(['grupo_estudiante.asignaturas'=> function ($query)  {
                    $query->wherePivot('i_estado_temp',0);
                }])->find($id);
                
                $data = [
                    //'grupo'=>$estudiante->grupo_estudiante->last(),
                    'grupo'=>$estudiante->grupo_estudiante->where('vc_year', $vigenciaActual)->first(),
                    'docente'=>'',
                    'estudiante'=>$id,
                    'datosestudiante'=>$estudiante,
                    'periodo1'=>ParametroDetalles::find(Configuracion::PERIODO_1),
                    'periodo2'=>ParametroDetalles::find(Configuracion::PERIODO_2),
                    'periodo3'=>ParametroDetalles::find(Configuracion::PERIODO_3),
                    'periodo4'=>ParametroDetalles::find(Configuracion::PERIODO_4),
                
                ];
                
                return view("material.sections.asignatura.notas.index_notas_estudiante", $data );
            }


             public function mostrar_notas_asignatura(Request $request){
                
              
                $trabajos = isset($request->modulo) 
                ? $this->trabajoRepository->obtenerPorGrupoAsignaturaModulo($request->grupo, $request->asignatura, $request->modulo, ['notas','modulo','tipo']) 
                : $this->trabajoRepository->obtenerPorGrupoAsignatura($request->grupo, $request->asignatura, ['notas','modulo','tipo']);

                $trabajosModulos = collect([]);
                $modulosperiodo = ParametroDetalles::where('i_fk_id_padre',$request->periodo)->get();
                $trabajosModulos = $modulosperiodo->flatMap(function ($modulo) use ($trabajos) {
                    return $trabajos->where('i_fk_id_modulo', $modulo->i_pk_id);
                });


                

                $trabajos = $request->modulo 
                ? $trabajos->where('i_fk_id_modulo', $request->modulo) 
                : ($trabajosModulos->isNotEmpty() ? $trabajosModulos : collect([]));         


                $titulos = [];
                $titulos [] = [
                    "title"=> 'Estudiante', 
                    "targets"=> 0
                ];

                $columnas = [];

                $SERpromedioPonderado = Configuracion::SER_PONDERADO; // 30
                $SAHpromedioPonderado = Configuracion::SAH_PONDERADO; // 30
                $SABpromedioPonderado = Configuracion::SAB_PONDERADO; // 40
                
                if($trabajos){

                    $cont=1;
                    $convenhtml = '';
                    $porcentajeTotalPeriodo = 0;
                    $sumatoriaMod = 0;
                    $notaNivelacion = 0;
                    $arra = [];
                  
                    foreach ($trabajos->groupBy('i_fk_id_modulo') as $moduloId => $trabajosModulo) {
                        $arra[] = $moduloId ." ". $trabajosModulo->pluck('i_pk_id');
                       
                        $modulo_nom = $trabajosModulo->first()->modulo->vc_parametro_detalle ?? '';
                        $convenhtml =$convenhtml.'<br><b>'.strtoupper($modulo_nom).':</b> <br><table class="table table-bordered table-sm">
                            <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Nota</th>
                                <th scope="col">Fecha Creación</th>
                                <th scope="col">Fecha Limite</th>
                                <th scope="col">Módulo</th>
                                <th scope="col">Tipo</th>
                                <th scope="col">Tarea</th>
                                <th scope="col">Evidencia</th>
                                <th scope="col">Nivelación</th>
                                <th scope="col">Descripción</th>
                            </tr>
                            </thead>
                            <tbody>';
                        # code...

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
                        foreach ($trabajosModulo->sortBy('i_fk_id_tipo') as $key => $value) {
                            $calificacion = 'N.A';
                            
                            //dd($value->tipo->vc_codigo_interno);
                            $evidencia = ($value->i_evidencia) ? "Si" : "No" ;
                            $nivelacion = ($value->i_nivelacion) ? "Si" : "No" ;
                            $colorDeFondo = "";
                            if($request->estudiante){
                                $nota = ($value->notas->where('i_fk_id_usu_estudiante',$request->estudiante)->last()) ? $value->notas->where('i_fk_id_usu_estudiante',$request->estudiante)->last(): 'n.p' ;
                                

                                if(isset($nota) && is_object($nota) && $nota != null && $nota->i_estado_aplicacion != 1 ){

                                    if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 ){
                                        $calificacion = 'N.A';
                                    }else{
                                    
                                        if($nivelacion=="Si")
                                        $notaNivelacion = $nota->i_calificacion;

                                        $sumaNota += $nota->i_calificacion;
                                        $numeroNota++;
                                        $arra[] = $nota->i_calificacion;
                                        $calificacion = $nota->i_calificacion;
                                    
                                        if(strcasecmp($value->tipo->vc_codigo_interno,  "Sser") == 0 ){
                                            $SERsumaNota += $nota->i_calificacion;
                                            $SERnumeroNota++;
                                        }else  if(strcasecmp($value->tipo->vc_codigo_interno,  "SSa") == 0 ){
                                            $SABsumaNota += $nota->i_calificacion;
                                            $SABnumeroNota++;
                                        }else if(strcasecmp($value->tipo->vc_codigo_interno,  "SH") == 0 ){
                                            $SAHsumaNota += $nota->i_calificacion;
                                            $SAHnumeroNota++;      
                                        }

                                        if($value->tipo->vc_codigo_interno == "SSer" && !$nota){
                                            $SERsumaNota += 2;
                                            $SERnumeroNota++;
                                            
                                        }

                                        if($value->tipo->vc_codigo_interno == "SSa" && !$nota ){
                                            $SABsumaNota += 2;
                                            $SABnumeroNota++;
                                        
                                        }
                                        if($value->tipo->vc_codigo_interno == "SH" && !$nota){
                                            $SAHsumaNota += 2;
                                            $SAHnumeroNota++;
                                        }
                                    }
                                    
                                }
                                

                                $colorDeFondo = $calificacion < 3.5 ? '#ffa2a2' : '#8eff8e';
                                if($calificacion=='N/A')
                                $colorDeFondo = '#e7ecf1';
                            }

                            $convenhtml =$convenhtml.'<tr><td><b>'.$value->i_pk_id.' </b></td><td style="background: '. $colorDeFondo .'" ><b>'.$calificacion.'</b> </td><td>'.$value->created_at->format('Y-m-d').' </td><td>'.$value->dt_fecha_entrega.' </td> <td>'.$value->modulo->vc_parametro_detalle.'</td><td>'.$value->tipo->vc_parametro_detalle.'</td><td>'.$value->vc_tarea.'</td><td>'.$evidencia.'</td><td>'.$nivelacion.'</td><td>'.$value->tx_observacion.'</td></tr>';
                            
                            # code...
    
                            if($cont==1)
                            $columnas  [] = [
                                "data" => "".$titulos[0]['title'],
                            ];
    
                            $titulos [] = [
                                "title"=> ''.$value->i_pk_id, 
                                "targets"=> $cont,
                                "js_estudiantes_nivelacion" => $value->js_estudiantes_nivelacion,
                                "i_nivelacion"=> ''.$value->i_nivelacion
                            ];
                            
                            $columnas  [] = [
                                "data" => "".$value->i_pk_id,
                            ];
    
                            $cont++;
                            
                        }


                        if($request->estudiante){
                            $arra[] = $SERnumeroNota." ".$SABnumeroNota." ".$SAHnumeroNota;
                            $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 0;     
                            
                            $SERpromedioNota = ($SERnumeroNota>0) ? round($SERsumaNota/$SERnumeroNota,1) : 0;                      
                            $SABpromedioNota = ($SABnumeroNota>0) ? round($SABsumaNota/$SABnumeroNota,1) : 0;                      
                            $SAHpromedioNota = ($SAHnumeroNota>0) ? round($SAHsumaNota/$SAHnumeroNota,1) : 0;

                            // Guardamos copia para saber si fueron rellenados
                            $SERoriginal = $SERpromedioNota;
                            $SABoriginal = $SABpromedioNota;
                            $SAHoriginal = $SAHpromedioNota;

                            // Calcular promedio base con los que existen
                            $promedios = array_filter([$SERpromedioNota, $SABpromedioNota, $SAHpromedioNota], function ($v) {
                                return $v > 0;
                            });
                            $promedioBase = !empty($promedios) ? array_sum($promedios) / count($promedios) : 0;

                            // Rellenar los vacíos con el promedio base
                            $SERpromedioNota = ($SERpromedioNota > 0) ? $SERpromedioNota : $promedioBase;
                            $SABpromedioNota = ($SABpromedioNota > 0) ? $SABpromedioNota : $promedioBase;
                            $SAHpromedioNota = ($SAHpromedioNota > 0) ? $SAHpromedioNota : $promedioBase;

                            // Calcular porcentaje ponderado de cada saber (escala sobre 5)
                            $porcentajeSSer = $SERpromedioNota * 0.30;
                            $porcentajeSSab = $SABpromedioNota * 0.40;
                            $porcentajeSah  = $SAHpromedioNota * 0.30;
                             $arra[] = $porcentajeSSer;
                             $arra[] = $porcentajeSSab;
                             $arra[] = $porcentajeSah;
                            // Total final
                            $porcentajeTotal = $porcentajeSSer + $porcentajeSSab + $porcentajeSah;

                            $convenhtml .= '</tbody></table>';
                            $convenhtml .= '<div class="row number-stats margin-bottom-30">';

                            

                            $convenhtml .= $this->generar_bloque("SSer (μ  * 0.30)", $porcentajeSSer, $SERoriginal == 0);
                            $convenhtml .= $this->generar_bloque("SSa (μ  * 0.40)", $porcentajeSSab, $SABoriginal == 0);
                            $convenhtml .= $this->generar_bloque("SH (μ  * 0.30)", $porcentajeSah, $SAHoriginal == 0);

                            $convenhtml .= '
                            <div class="col-md-3 col-sm-3 col-xs-3">
                                <div class="stat-center">
                                    <div class="stat-chart">
                                        <div id="sparkline_bar2"></div>
                                    </div>
                                    <div class="stat-number">
                                        <div class="title"> <b>TOTAL ' . strtoupper($modulo_nom) . '.</b></div>
                                        <div class="number"> <b>' .  number_format($porcentajeTotal, 2) . '</b> </div>
                                    </div>
                                </div>
                            </div>
                            </div><hr>';

                            $sumatoriaMod++;
                            $porcentajeTotalPeriodo += $porcentajeTotal;

                        }
                    }

                    $porcentajeTotal = ($sumatoriaMod>0) ? $porcentajeTotalPeriodo/$sumatoriaMod : 0;
                    $porcentajeTotal = number_format($porcentajeTotal, 2);
                    $arra[] = $porcentajeTotal;
                    //dd($arra);
                   
                    $titulos [] = [
                        "title"=> 'Nota Periodo', 
                        "targets"=> $cont, 
                        "js_estudiantes_nivelacion" => '',
                        "i_nivelacion"=> ''
                    ];
                    
                    if($request->estudiante){
                        $porcentajeTotalPeriodo = ($sumatoriaMod>0) ? $porcentajeTotalPeriodo/$sumatoriaMod : 0;

                        $convenhtml =$convenhtml.'<hr><br><div class="row number-stats margin-bottom-30">
                        
                                                    <div class="col-md-6mostrar_notas_asignatura
                                                     col-sm-6mostrar_notas_asignatura
                                                     col-xs-6mostrar_notas_asignatura
                                                     center">
                                                        <div class="stat-left">
                                                            <div class="stat-chart">
                                                                <!-- do not line break "sparkline_bar" div. sparkline chart has an issue when the container div has line break -->
                                                                <div id="sparkline_bar2"></div>
                                                            </div>
                                                            <div class="stat-number  text-light-success bg-success">
                                                                <div class="title text-success"> <b>NOTA PERIODO</b></div>
                                                                <div class="number text-success"> <b>'.number_format($porcentajeTotalPeriodo, 2).'</b> </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                </div><hr>';
                        if($notaNivelacion!=0){
 
                            $convenhtml =$convenhtml.'<hr><br><div class="row number-stats margin-bottom-30">
                        
                                                    <div class="col-md-6mostrar_notas_asignatura
                                                     col-sm-6mostrar_notas_asignatura
                                                     col-xs-6mostrar_notas_asignatura
                                                     center">
                                                        <div class="stat-left ">
                                                        El estudiante presento nivelación, su nota es:
                                                        <br>
                                                                <div class="stat-number  text-light-success bg-yellow">
                                                                    <div class="title text-success"> <b>NOTA NIVELACIÓN</b></div>
                                                                    
                                                                    <div class="number text-success"> <b>'.number_format($notaNivelacion, 2).'</b> </div>
                                                                </div>
                                            
                                                        </div>
                                                    </div>
                                                    
                                                </div><hr>';
                        }
                    }
                }


                $grupo = GrupoAcademico::with('usuarios')->find($request->grupo);
                $estdiantes = [];

                
                if($request->estudiante)
                $datas =  $grupo->usuarios->where('id',$request->estudiante);
                else
                $datas = $grupo->usuarios->sortBy('id');


                $notas = $this->notaRepository->get_notas_por_grupo($request->grupo, $request->asignatura, $request->modulo, $request->estudiante);
                $notasPorUsuario = $notas->groupBy('i_fk_id_usu_estudiante');
                
                foreach ($datas  as $key => $estudiante) {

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
                    # code...

                    $porcentajeTotal = 0;

                    $titulos_id_trabajos = array_values(array_filter(array_map(function($item) {
                        return is_numeric($item['title']) ? $item['title'] : null;
                    }, $titulos)));
                    

                    $trabaConEvidencia = $this->trabajoRepository->obtenerPorIdTrabajoArray($titulos_id_trabajos)->where('i_nivelacion',1);
                             
                                                
                    $array_trabajo_evidencia = [];
                    if(count($trabaConEvidencia)>0){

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

                                    
                                        $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 'P.N';                      
                                        $SERpromedioNota = $promedioNota;                      
                                        $SABpromedioNota = $promedioNota;                      
                                        $SAHpromedioNota = $promedioNota;

                                         // Calcular porcentaje ponderado de cada saber (escala sobre 5)
                                        if($SERpromedioNota != 'P.N' ){
                                            $porcentajeSSer = $SERpromedioNota * 0.30;
                                            $porcentajeSSab = $SABpromedioNota * 0.40;
                                            $porcentajeSah  = $SAHpromedioNota * 0.30;

                                            $porcentajeTotal = $porcentajeSSer + $porcentajeSSab + $porcentajeSah;
                                        }else{
                                            $porcentajeTotal = 0;
                                        }

                                        // Total final
                        }
                        else
                        {

                            $trabajos = $this->trabajoRepository->obtenerPorIdTrabajoArray($titulos_id_trabajos)->where('i_nivelacion',0);
                            $cont=1;
                            $porcentajeTotalPeriodo = 0;
                            $sumatoriaMod = 0;

                            $arra = [];
                            foreach ($trabajos->groupBy('i_fk_id_modulo') as $moduloId => $trabajosModulo) {
                                $arra[] = $moduloId ." ". $trabajosModulo->pluck('i_pk_id');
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
                                
                                foreach ($trabajosModulo->sortBy('i_fk_id_tipo') as $key => $value) {
                                        $calificacion = 'N.A';
                                        $nota = $value->notas->where('i_fk_id_usu_estudiante', $estudiante->id)->last();
                                        /* 
                                        if(isset($nota) && is_object($nota) && $nota != null && $nota->i_estado_aplicacion != 1 ){
                                            
                                            if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                            $nota->i_calificacion = 1;

                                            $sumaNota += $nota->i_calificacion;
                                            $numeroNota++;
                                            $arra[] = $nota->i_calificacion;

                                        
                                            if(strcasecmp($value->tipo->vc_codigo_interno,  "Sser") == 0 ){
                                                $SERsumaNota += $nota->i_calificacion;
                                                $arra[] = " Sser ".$nota->i_calificacion;
                                                $SERnumeroNota++;
                                            }else  if(strcasecmp($value->tipo->vc_codigo_interno,  "SSa") == 0 ){
                                                $SABsumaNota += $nota->i_calificacion;
                                                $arra[] = " SSa ".$nota->i_calificacion;
                                                $SABnumeroNota++;
                                            }else if(strcasecmp($value->tipo->vc_codigo_interno,  "SH") == 0 ){
                                                $SAHsumaNota += $nota->i_calificacion;
                                                $arra[] = " SH ".$nota->i_calificacion;
                                                $SAHnumeroNota++;      
                                            }
                                            
                                        }else{
                                    
                                            if($value->tipo->vc_codigo_interno == "SSer" && !$nota && $nota!=""){
                                                $SERsumaNota += 2;
                                                $arra[] = " ullSser ".$SERsumaNota." -".$nota;
                                                $SERnumeroNota++;
                                                
                                            }

                                            if($value->tipo->vc_codigo_interno == "SSa" && !$nota && $nota!="" ){
                                                $SABsumaNota += 2;
                                                $arra[] = " ullSSa ".$SABsumaNota." -".$nota;
                                                $SABnumeroNota++;
                                            
                                            }
                                            if($value->tipo->vc_codigo_interno == "SH" && !$nota && $nota!=""){
                                                $SAHsumaNota += 2;
                                                $arra[] = " ullSH ".$SAHsumaNota." -".$nota;
                                                $SAHnumeroNota++;
                                            }
                                        } */
                                        
                                        if(isset($nota) && is_object($nota) && $nota != null && $nota->i_estado_aplicacion != 1 ){

                                            if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 ){
                                                $calificacion = 'N.A';
                                            }else{
                                            
                                                if($nivelacion=="Si")
                                                $notaNivelacion = $nota->i_calificacion;

                                                $sumaNota += $nota->i_calificacion;
                                                $numeroNota++;
                                                $arra[] = $nota->i_calificacion;
                                                $calificacion = $nota->i_calificacion;
                                            
                                                if(strcasecmp($value->tipo->vc_codigo_interno,  "Sser") == 0 ){
                                                    $SERsumaNota += $nota->i_calificacion;
                                                    $SERnumeroNota++;
                                                }else  if(strcasecmp($value->tipo->vc_codigo_interno,  "SSa") == 0 ){
                                                    $SABsumaNota += $nota->i_calificacion;
                                                    $SABnumeroNota++;
                                                }else if(strcasecmp($value->tipo->vc_codigo_interno,  "SH") == 0 ){
                                                    $SAHsumaNota += $nota->i_calificacion;
                                                    $SAHnumeroNota++;      
                                                }

                                                if($value->tipo->vc_codigo_interno == "SSer" && !$nota){
                                                    $SERsumaNota += 2;
                                                    $SERnumeroNota++;
                                                    
                                                }

                                                if($value->tipo->vc_codigo_interno == "SSa" && !$nota ){
                                                    $SABsumaNota += 2;
                                                    $SABnumeroNota++;
                                                
                                                }
                                                if($value->tipo->vc_codigo_interno == "SH" && !$nota){
                                                    $SAHsumaNota += 2;
                                                    $SAHnumeroNota++;
                                                }
                                            }
                                            
                                        }

                                            
                                    
                                }
                                $arra[] = $SERnumeroNota." ".$SABnumeroNota." ".$SAHnumeroNota;
                                $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) : 0;     
                                
                                $SERpromedioNota = ($SERnumeroNota>0) ? round($SERsumaNota/$SERnumeroNota,1) : 0;                      
                                $SABpromedioNota = ($SABnumeroNota>0) ? round($SABsumaNota/$SABnumeroNota,1) : 0;                      
                                $SAHpromedioNota = ($SAHnumeroNota>0) ? round($SAHsumaNota/$SAHnumeroNota,1) : 0;

                                // Guardamos copia para saber si fueron rellenados
                                $SERoriginal = $SERpromedioNota;
                                $SABoriginal = $SABpromedioNota;
                                $SAHoriginal = $SAHpromedioNota;

                            

                                

                                // Calcular promedio base con los que existen
                                $promedios = array_filter([$SERpromedioNota, $SABpromedioNota, $SAHpromedioNota], function ($v) {
                                    return $v > 0;
                                });
                                $promedioBase = !empty($promedios) ? array_sum($promedios) / count($promedios) : 0;

                                // Rellenar los vacíos con el promedio base
                                $SERpromedioNota = ($SERpromedioNota > 0) ? $SERpromedioNota : $promedioBase;
                                $SABpromedioNota = ($SABpromedioNota > 0) ? $SABpromedioNota : $promedioBase;
                                $SAHpromedioNota = ($SAHpromedioNota > 0) ? $SAHpromedioNota : $promedioBase;

                                // Calcular porcentaje ponderado de cada saber (escala sobre 5)
                                $porcentajeSSer = $SERpromedioNota * 0.30;
                                $porcentajeSSab = $SABpromedioNota * 0.40;
                                $porcentajeSah  = $SAHpromedioNota * 0.30;

                                    $arra[] = $porcentajeSSer;
                                    $arra[] = $porcentajeSSab;
                                    $arra[] = $porcentajeSah;

            


                                // Total final
                                $porcentajeTotal = $porcentajeSSer + $porcentajeSSab + $porcentajeSah;
                                $sumatoriaMod++;
                                $porcentajeTotalPeriodo += $porcentajeTotal;

                            }
                            
                            $porcentajeTotal = ($sumatoriaMod>0) ? $porcentajeTotalPeriodo/$sumatoriaMod : 0;
                            $porcentajeTotal = number_format($porcentajeTotal, 2);
                            $arra[] = $porcentajeTotal;
                        }


                    foreach ($titulos as $key => $titulo) {
                        # code...
                        //dd($titulo);
                        if($key>0){

                            if($titulo['title'] != 'Nota Periodo') {
                                
                                    if (isset($notasPorUsuario[$estudiante->id])) {
                                        //$nota = $notasPorUsuario[$estudiante->id]->first();
                                        // Filtrar por i_fk_id_trabajo dentro del grupo del estudiante
                                        $notasFiltradas = $notasPorUsuario[$estudiante->id]->filter(function ($nota) use ($titulo) {
                                            return $nota->i_fk_id_trabajo == $titulo['title'];
                                        });

                                        // Tomar la primera nota filtrada, si existe
                                        $nota = $notasFiltradas->first();
                                        
                                    } else {
                                        $nota = null; // Manejo del caso en que no existe
                                    }

                                    //if($estudiante->id==3415)
                                    //dd($nota);
                                    
                                    // dd($nota->trabajo);
                                    //$nota = $this->notaRepository->get_nota($titulo['title'],$estudiante->id);
                                        
                                    if($nota != null){
                                    $datosAEnviar=[$nota->i_pk_id ,($nota->i_calificacion == null) ? 0 : $nota->i_calificacion, $nota->i_estado_aplicacion , $request['grupo'] , $request['asignatura'], ($request['modulo'])? $request['modulo'] : '' ,($request['periodo'])? $request['periodo'] : '' ];
                                    $datos_string = implode(",", $datosAEnviar);
                                    }else{
                                        $datosAEnviar=[0 ,$titulo['title'], $estudiante->id, $request['grupo'] , $request['asignatura'], ($request['modulo'])? $request['modulo'] : '',($request['periodo'])? $request['periodo'] : ''   ];
                                    $datos_string = implode(",", $datosAEnviar);
                                    }

                                    if($nota){

                                        if($nota->i_estado_aplicacion == 1){
                                            $estdian[''.$titulo['title']]= '<a  href=""  class="bg-blue-soft bg-font-blue-soft"  data-datos="' . $datos_string. '" title="Editar nota" data-toggle="modal" data-target="#editar_nota" >n.a</a>';
                                        }else{

                                            if($request->estudiante){

                                                $estdian[''.$titulo['title']]= ($nota->i_calificacion!='')
                                                ?'<a  href="" data-datos="' . $datos_string. '" title="Editar nota" data-toggle="modal" data-target="#editar_nota" >'.$nota->i_calificacion .'</a>'
            
                                                :'<a  href=""  class="bg-yellow-soft bg-font-yellow-soft"  data-datos="' . $datos_string. '" title="" data-toggle="modal" data-target="#editar_nota" >s.c</a>';
                                            
                                            } else {

                                                if($nota->i_calificacion!='')
                                                    $estdian[''.$titulo['title']] ='<input type="number"   step="0.5" min="0" max="5" class="califica_nota_sin_evidencia" value="'.$nota->i_calificacion.'" name="form_id_asignatura" id ="form_id_asignatura" data-trabajo="'.$nota->i_fk_id_trabajo.'"  data-estudiante="'.$estudiante->id.'" ><span style="display:none" class="glyphicon glyphicon-ok font-green-jungle" id="'.$estudiante->id.'_label"> </span> ';
                                                else
                                                    $estdian[''.$titulo['title']] = '<input type="number"   step="0.5" min="0" max="5" class="califica_nota_sin_evidencia" value="" name="form_id_asignatura" id ="form_id_asignatura" data-trabajo="'.$nota->i_fk_id_trabajo.'"  data-estudiante="'.$estudiante->id.'" ><span style="display:none" class="glyphicon glyphicon-ok font-green-jungle" id="'.$estudiante->id.'_label"> </span> ';
                                            }

                                        }
                                        

                                    }else{

                                    
                                            
                                            
                                            if($titulo['i_nivelacion'] == 1){

                                                $js_estudiantes_nivelacion = json_decode($titulo['js_estudiantes_nivelacion']);
                                                
                                                $array_trabajo_evidencia = [];
                                                if($js_estudiantes_nivelacion)
                                                if (in_array($estudiante->id, $js_estudiantes_nivelacion)) {
                                                    array_push($array_trabajo_evidencia, $titulo);
                                                }
                                                if(count($array_trabajo_evidencia)>0   )
                                                    if($request->estudiante){
                                                        $estdian[''.$titulo['title']] = '<a href="" class="bg-red-intense bg-font-red-intense"  data-datos="' . $datos_string. '" title="Editar nota" data-toggle="modal" data-target="#editar_nota">n.p</a><span style="display:none" class="glyphicon glyphicon-ok font-green-jungle" id="'.$estudiante->id.'_label"> </span> ';
                                                    } else {
                                                        $estdian[''.$titulo['title']] = '<a href="" class="bg-red-intense bg-font-red-intense"  data-datos="' . $datos_string. '" title="Editar nota" data-toggle="modal" data-target="#editar_nota">n.p</a><input type="number"   step="0.5" min="0" max="5" class=" califica_nota_sin_evidencia red" value="" name="form_id_asignatura" id ="form_id_asignatura" data-trabajo="'.$titulo['title'].'"  data-estudiante="'.$estudiante->id.'" ><span style="display:none" class="glyphicon glyphicon-ok font-green-jungle" id="'.$estudiante->id.'_label"> </span> ';
                                                    }
                                                else
                                                $estdian[''.$titulo['title']]= '<a href="" class="bg-yellow-mint bg-font-yellow-mint"  data-datos="' . $datos_string. '" title="Editar nota" data-toggle="modal" data-target="#editar_nota">n.a</a>';

                                            }else{

                                                //$estdian[''.$titulo['title']] = '<input type="number"   step="0.5" min="0" max="5" class=" califica_nota_sin_evidencia red" value="" name="form_id_asignatura" id ="form_id_asignatura" data-trabajo="'.$titulo['title'].'"  data-estudiante="'.$estudiante->id.'" ><span style="display:none" class="glyphicon glyphicon-ok font-green-jungle" id="'.$estudiante->id.'_label"> </span> ';

                                                if($request->estudiante){

                                                    $estdian[''.$titulo['title']]= '<a  href="" data-datos="" title="Editar nota" data-toggle="modal" data-target="#editar_nota" >n.p</a>';

                                                } else {
                                                    $estdian[''.$titulo['title']] = '<input type="number"   step="0.5" min="0" max="5" class=" califica_nota_sin_evidencia red" value="" name="form_id_asignatura" id ="form_id_asignatura" data-trabajo="'.$titulo['title'].'"  data-estudiante="'.$estudiante->id.'" ><span style="display:none" class="glyphicon glyphicon-ok font-green-jungle" id="'.$estudiante->id.'_label"> </span> ';
                                                }
                                            }
                                    }
                            }
                            
                            
                          
                        }
                        else{
                            $estdian [''.$titulo['title']] = ''.$estudiante->FullApellidos;
                        }
                            
                    }
                   
                    $colorClase = $porcentajeTotal < 3.5 ? 'font-red' : 'font-green-jungle'; // Seleccionar clase según la nota

                    $estdian['Nota Final'] = '<span style="color: ' . ($porcentajeTotal < 3 ? 'red' : 'green') . ';" class="' . $colorClase . '">' . $porcentajeTotal.'</span>';
                    
                    $estdiantes [] =$estdian;
                }

                $columnas  [] = [
                    "data" => "Nota Final",
                ];

                
               
                $data = [
                    'titulos'=> $titulos,
                    'datos'=> $estdiantes,
                    'columnas'=> $columnas,
                    'convenhtml'=>$convenhtml,
                ];
              
                return response()->json($data) ;
            }
            
            
            
            public function mostrar_notas_asignatura_redis(Request $request)
            {
                $key = "notas:periodo:{$request->periodo}:grupo:{$request->grupo}:asignatura:{$request->asignatura}";
                $lockKey = "lock:$key";

                $dataRedis = Cache::get($key);

                if (!$dataRedis) {
                    $lock = Cache::lock($lockKey, 30);

                    if ($lock->get()) {
                        // 🔥 Disparar cálculo ASÍNCRONO
                        CalcularNotasAsignaturaJob::dispatch(
                            $request->periodo,
                            $request->grupo,
                            $request->asignatura
                        )->delay(now()->addSeconds(2));
                    }

                    // 🟡 Respuesta controlada al frontend
                    return response()->json([
                        'error' => true,
                        'status' => 'processing',
                        'message' => 'Calculando notas..., por favor espere unos segundos y vuelva a intentar.'
                    ], 202);
                   
                }

                $titulos = [];
                $columnas = [];
                $datos = [];

                // 🔹 Columna estudiante
                $titulos[] = ['title' => 'Estudiante', 'targets' => 0];
                $columnas[] = ['data' => 'estudiante'];

                $colIndex = 1;

                // 🔹 Columnas por trabajo (desde Redis)
                if ($request->filled('modulo')) {
                    // 👉 Solo el módulo enviado
                    $modulosPeriodo = [
                        $request->modulo => true
                    ];
                } else {
                    // 👉 Módulos del período
                    $modulosPeriodo = ParametroDetalles::where('i_fk_id_padre', $request->periodo)
                        ->pluck('i_pk_id')
                        ->toArray();

                    $modulosPeriodo = array_flip($modulosPeriodo);
                }

                foreach ($dataRedis['modulos'] as $moduloId => $modulo) {
                    if (!isset($modulosPeriodo[$moduloId])) {
                        continue;
                    }
                    foreach ($modulo['trabajos'] as $trabajoId => $trabajo) {
                        $titulos[] = [
                            'title' => (string) $trabajoId,
                            'targets' => $colIndex,
                            'i_nivelacion' => $trabajo['nivelacion']
                        ];

                        $columnas[] = ['data' => (string) $trabajoId];
                        $colIndex++;
                    }
                }

                // 🔹 Nota final
                $titulos[] = ['title' => 'Nota Final', 'targets' => $colIndex];
                $columnas[] = ['data' => 'Nota Final'];

                // 🔹 Filas (estudiantes)
                foreach ($dataRedis['estudiantes'] as $estudianteId => $estudiante) {
                    $fila = [];
                    $fila['estudiante'] = $estudiante['nombre'];

                    foreach ($dataRedis['modulos'] as $moduloId => $modulo) {

                        if (!isset($modulosPeriodo[$moduloId])) {
                            continue;
                        }

                        foreach ($modulo['trabajos'] as $trabajoId => $trabajo) {
                            // Aquí SOLO lees la nota ya calculada
                            $nota = $estudiante['trabajos'][$trabajoId] ?? '';
                            $fila[(string)$trabajoId] ='<input type="number"   step="0.5" min="0" max="5" class="califica_nota_sin_evidencia" value="'.$nota.'" name="form_id_asignatura" id ="form_id_asignatura" data-trabajo="'.$trabajoId.'"  data-estudiante="'.$estudianteId.'" ><span style="display:none" class="glyphicon glyphicon-ok font-green-jungle" id="'.$estudianteId.'_label"> </span> ';
                        }
                    }

                    $color = $estudiante['nota_periodo'] < 3.5 ? 'red' : 'green';
                    $fila['Nota Final'] =
                        '<span style="color:' . $color . '">' .
                        number_format($estudiante['nota_periodo'], 2) .
                        '</span>';
                    
                    $datos[] = $fila;
                }

                return response()->json([
                    'titulos' => $titulos,
                    'columnas' => $columnas,
                    'datos' => $datos,
                    'convenhtml' => $dataRedis['convenhtml'] 
                ]);
            }



            public function generar_bloque($titulo, $nota, $promediado) {
                $color = $promediado ? 'red' : 'black';
                $mensajePromediado = $promediado ? '<div style="font-size: 12px; color: red;">Promediado</div>' : '';

                return '
                <div class="col-md-3 col-sm-3 col-xs-3">
                    <div class="stat-center">
                        <div class="stat-chart">
                            <div id="sparkline_bar"></div>
                        </div>
                        <div class="stat-number">
                            <div class="title">' . $titulo . '</div>
                            <div class="number" style="color: ' . $color . '; font-size: 20px;">' . number_format($nota, 2) . '</div>
                            ' . $mensajePromediado . '
                        </div>
                    </div>
                </div>';
            }

            public function mis_contenidos(Request $request)
            {
                $vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;
                $id =Auth::id();
                $estudiante = User::with(['grupo_estudiante.asignaturas'=> function ($query)  {
                    $query->wherePivot('i_estado_temp',0);
                }])->find($id);

                $grupo = $estudiante->grupo_estudiante->where('vc_year', $vigenciaActual)->first();
                
                $data = [
                    'grupo'=> $grupo,
                ];
                
                return view("material.sections.contenido.index_contenido", $data );
            }

            public function data_contenidos(Request $request)
            {

                $contenidos = Desarrollo::where('i_fk_id_grupo', $request->id_grupo)->get();

                return Datatables::of($contenidos->sortByDesc('i_pk_id'))
                ->addColumn('id', function ($row) {
                    return $row->i_pk_id;
                })->addColumn('fecha', function ($row) {
                    return $row->dt_fecha;
                })->addColumn('descripcion', function ($row) {
                    return $row->vc_descripcion;
                })->addColumn('usuario', function ($row) {
                    return $row->usuario->full_name;
                })->addColumn('contenido', function ($row) {
                    
                    $url = route('ver_archivo', [ 'archivo' => (isset($row->vc_evidencia) )? $row->vc_evidencia:'', 'disk' => 'desarrolloActividades' ]);

                    return  '<a role="button" id="div_formulario_recibo"  href="'.$url.'" class="btn green btn-xs" target="_blank">
                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                            </a>';

                })
                ->rawColumns(['contenido'])->make(true);
            }

          


}