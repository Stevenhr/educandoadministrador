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
use educando\usuario\User;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Matricula\Repository\MatriculaInterface;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use Yajra\DataTables\DataTables;
use App\Modulos\Matricula\Matricula;
use educando\usuario\ParametroDetalles;
use App\Modulos\Parametrizable\ParametroDetalles as ParametroDetalles2;
use Illuminate\Support\Facades\DB;
use PDF;
use Illuminate\Support\Carbon;
use  App\Modulos\Trabajo\Trabajo;
use App\Modulos\Nota\Nota;

class GruposAcademicosController extends Controller
{
    protected $parametroRepository;
    protected $gruposAcademicosRepository;
    protected $matriculaRepository;

    public function __construct(
        ParametroInterface $parametroRepository, GruposAcademicosInterface $gruposAcademicosRepository, UsuarioInterface $usuarioRepository, ParametroDetalleRepository $configuracion, MatriculaInterface $matriculaRepository){
        $this->parametroRepository = $parametroRepository;
        $this->usuarioRepository = $usuarioRepository;
        $this->gruposAcademicosRepository = $gruposAcademicosRepository;
        $this->parametrosRepository=$configuracion;
        $this->matriculaRepository=$matriculaRepository;
    }

    public function index()
    {
    
        $data =[
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'sedes'=>$this->parametrosRepository->obtenerParametro(Configuracion::SEDE),
            'jornadas'=>$this->parametrosRepository->obtenerParametro(Configuracion::JORNADA),
            'directores'=>$this->usuarioRepository->obtenerPorTipoUsuario(Configuracion::DIRECTOR_USER)->pluck('full_name','id')->toArray(),
        ];

        return view("material.sections.grupos-academicos.index",$data);
    }

    public function create(){}

    public function store(Request $request){}

    public function show(Request $request){
        
        $grupos=GrupoAcademico::where('i_fk_grado',$request['i_grados'])
        ->where('vc_year',$request['i_year'])
        ->where('deleted_at', null)
        ->pluck('vc_grupo','i_pk_id');
      
        $estudiantes = $this->matriculaRepository->obtenerEstudianteMatricula($request['i_year'],$request['i_grados'], ['matriculaDatos']);
        
        $data =[
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'estudiantes'=>$estudiantes,
            'grupos'=>$grupos->toArray(),
            'vigenciaSelec'=>  ParametroDetalles::find($request['i_year'])->vc_parametro_detalle,
            'gradoSelec'=>  ParametroDetalles::find($request['i_grados'])->vc_parametro_detalle,
        ];


        return view('material.sections.grupos-academicos.indexVinculacionGrupos',$data);

    }

    public function edit($id){}

    public function update(Request $request, $id){}

    public function destroy($id){}

    public function obtenerDataGrupos()
    {
        return $this->gruposAcademicosRepository->obtenerDataGrupos(); 
    }

    public function crearGrupoAcademico(Request $request)
    {
        
        if ($request['i_estado'] == 2){
            return $this->gruposAcademicosRepository->eliminar($request['i_pk_id']);
        }

        if($request['i_pk_id']==0){
            if ($this->gruposAcademicosRepository->crear($request->all()))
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
            //dd($request->all());
            if ($this->gruposAcademicosRepository->actualizar($request->all(),$request['i_pk_id']))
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

    public function indexGruposEstudiantes()
    {
        
        $data =[
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'estudiantes'=>null,
        ];
    
        return view('material.sections.grupos-academicos.indexVinculacionGrupos',$data);
        
    }

    public function obtener_grupos(Request $request)
    {
        $grupos = $this->gruposAcademicosRepository->obtenerGrupo($request);
        return $grupos;
    }
    public function asignar_grupo(Request $request)
    {
        $vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;
        $now = new \DateTime();
        $usuarios_id = explode(",", $request['id_usuario']);
        
        if($request['id_usuario'] === null){
            $mensajes = [
                'message'=>'No se puede realizar la operacion',
                'title'=>'No selecciono ningun usuario para asignar grupo',
                'type'=>'error'
                     ];
            return $mensajes;
            //return response()->json(["mensaje" => "No selecciono ningun usuario para asignar grupo"], 200);
        }else{
            foreach ($usuarios_id as $key => $id) {

                $grupousuarios=DB::table('tbl_grupo_usuario')->where('i_fk_id_usuario' , $id)->where('deleted_at' , null)->first();

                if($grupousuarios != null)
                {
                    DB::table('tbl_grupo_usuario')->where('i_fk_id_usuario' , $id)->update(["deleted_at" => $now]); 
                }
                
                
                DB::table('tbl_grupo_usuario')->insert([

                    'i_fk_id_usuario' => intval($id),
                    'i_fk_id_grupo'=>intval($request['i_fk_grupo']),
                    'created_at'=>$now,
                    'updated_at'=>$now,
                    'i_vigengia'=>intval($vigenciaActual)

                ]);

            }

            $mensajes = [
                'message'=>'Exito en la operacion',
                'title'=>'Grupo asignado correctamente',
                'type'=>'success'
            ];

            return $mensajes;
         //return response()->json(["mensaje" => "Grupo asignado correctamente"], 200); 
        }
          
    }

        public function listado_inicio(){
            $data =[
                 'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
                 'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
                 'grupos'=>null
            ];

             return view('material.sections.grupos-academicos.listadoestudiantesgrupo.listadoestudiantesgrupo', $data);
        }


        public function obtener_grupos_por_grado($idGrado){
            return response()->json(GrupoAcademico::where('i_fk_grado',$idGrado)->where('deleted_at', null)->get());
        }

        public function obtener_grupos_por_grado_vigencia($idGrado, $vigencia){
            return response()->json(GrupoAcademico::where('i_fk_grado',$idGrado)->where('vc_year',$vigencia)->where('deleted_at', null)->get());
        }

        public function obtener_tabla(Request $request) {
        //dd($request->all());
        return $this->gruposAcademicosRepository->obtenerTabla($request);
        
        }

        public function eliminar($id){
               $grupousuarios=DB::table('tbl_grupo_usuario')->where('i_fk_id_usuario' , $id)->where('deleted_at' , null)->first();
                if($grupousuarios != null){
                   if(DB::table('tbl_grupo_usuario')->where('i_fk_id_usuario' , $id)->update(["deleted_at" => new \DateTime()]))
                   {
                     $mensajes = [
                     'message'=>'Exito en la operacion',
                        'title'=>'Estudiante eliminado del grupo',
                        'type'=>'success'
                             ];

                    return $mensajes;
                  //  return response()->json(["mensaje" => "Estudiante eliminado del grupo"], 200);
                   }else{
                    $mensajes = [
                    'message'=>'Ocurrio un problema al eliminar al estudiante del grupo',
                    'title'=>'Lo sentimos',
                    'type'=>'error'
                     ];
                    return $mensajes;
                   // return response()->json(["mensaje" => "Ocurrio un problema al eliminar al estudiante del grupo"], 200);
                   } 
                }Z
               


         }


         public function descargarImg($id){
            return $this->gruposAcademicosRepository->descargarImg($id);
         } 

         public function pdf(Request $request){
           // dd($request);

            if($request->grado_p != "0" && $request->grupo_p != "0"  && $request->vigencia_p !="0"){
                           $aprobacionMatricula = Configuracion::APROBADOMATRICULA;
                $matriculas = Matricula::where('vc_grado',$request->grado_p)
                ->where('vc_year',$request->vigencia_p)
                ->where('i_estado', $aprobacionMatricula)
                ->with('matriculaDatos' , 'matriculaDatosAdicionales')->get();
                $coleccion=collect([]);
                $listado = collect([]);
                $estudiante = collect([]);
        
                foreach ($matriculas as $key => $matricula) {
                    $matricula->tipoDocumento =ParametroDetalles::find($matricula->i_fk_tipo_documento);
                    $matricula->grado =ParametroDetalles::find(intval($matricula->vc_grado));

                   /* $matricula->estudiante = User::where('i_fk_grupo',$request->idGrupo)->where('id',$matricula->i_fk_user_estudiante)->first();*/
                    $matricula->estudiante = User::where('id',$matricula->i_fk_user_estudiante)->first();
                    
                    if($matricula->estudiante != null){

                     $grupousuarios=DB::table('tbl_grupo_usuario')->where('i_fk_id_usuario' , $matricula->estudiante->id)->where('i_fk_id_grupo' , $request->grupo_p)->where('deleted_at' , null)->first();
                        if($grupousuarios!= null ){
                         $matricula->grupo=GrupoAcademico::where('i_pk_id',$grupousuarios->i_fk_id_grupo)->first();
                         $matricula->director_curso=User::where('id' , $matricula->grupo->i_fk_id_user_director)->first();
                         $estudiante=$estudiante->push($matricula->estudiante);
                         $listado=$coleccion->push($matricula);
                             $listado->all();
                        }
                    }

                    
                }
                if($listado->count()){
                        $fecha=Carbdon::now()->toDateString();;
                         $grado=$listado->first()->grado->vc_parametro_detalle;
                        $grupo=$listado->first()->grupo->vc_grupo;
                         $directorCurso=$listado->first()->director_curso->name.' '
                        .$listado->first()->director_curso->vc_segundo_nombre.' '.
                        $listado->first()->director_curso->vc_primer_apellido
                        .' '.$listado->first()->director_curso->vc_segundo_apellido;
                    
                    $view =  view('material.sections.grupos-academicos.listadoestudiantesgrupo.pdf_lista_estudiantes',['data'=>$estudiante ,'grado'=>$grado ,'fecha'=>$fecha,'grupo'=>$grupo , 'directorCurso'=>$directorCurso])->render();
                      $pdf = PDF::loadHTML($view);
                    //return $pdf->stream();
                    return $pdf->download("Lista estudiantes Grado ".$grado." Grupo ".$grupo.".pdf"); 
                }else{
                    $mensajes = [
                'message'=>'Este grupo no tiene estudiantes',
                'title'=>'Lo sentimos',
                'type'=>'error'
                     ];
                    return back()->with($mensajes)->withInput();
                }
            
            //dd($datos);
            //return $view;
            //exit();
              
            }else{
                 $mensajes = [
                'message'=>'Por favor seleccione los campos de busqueda',
                'title'=>'No se puede realizar la operacion',
                'type'=>'error'
                     ];
                return back()->with($mensajes)->withInput();
            }


         }

         public function indexCambioEstudiantesGrupos()
        {
            
            $data =[
                'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
                'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
                'estudiantes'=>null,
            ];
        
            return view('material.sections.grupos-academicos.indexCambioEstudianteGrupo',$data);
            
        }

        public function mostrarEstudianesGrupos(Request $request){

            $grupos=GrupoAcademico::where('i_fk_grado',$request['i_grados'])
            ->where('vc_year',$request['i_year'])
            ->where('deleted_at', null)
            ->pluck('vc_grupo','i_pk_id');
          
            $estudiantes = $this->matriculaRepository->obtenerEstudianteConGrupo($request['i_year'],$request['i_grados'], ['matriculaDatos']);
            
            $data =[
                'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
                'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
                'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
                'estudiantes'=>$estudiantes,
                'grupos'=>$grupos->toArray(),
                'vigenciaSelec'=>  ParametroDetalles::find($request['i_year'])->vc_parametro_detalle,
                'gradoSelec'=>  ParametroDetalles::find($request['i_grados'])->vc_parametro_detalle,
            ];
    
    
            return view('material.sections.grupos-academicos.indexCambioEstudianteGrupo',$data);
    
        }

        public function cambiar_grupo(Request $request)
        {
            
            $vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;
            $now = new \DateTime();
            $usuarios_id = explode(",", $request['id_usuario']);
            
            if($request['id_usuario'] === null){
                $mensajes = [
                    'message'=>'No se puede realizar la operacion',
                    'title'=>'No selecciono ningun usuario para asignar grupo',
                    'type'=>'error'
                        ];
                return $mensajes;
                //return response()->json(["mensaje" => "No selecciono ningun usuario para asignar grupo"], 200);
            }else{

                $periodos = $this->parametrosRepository->obtenerParametro(Configuracion::PERIODO);
                
                foreach ($usuarios_id as $key => $id) {

                    $grupousuarios=DB::table('tbl_grupo_usuario')->where('i_fk_id_usuario' , $id)->where('deleted_at' , null)->first();
                    $grupo = GrupoAcademico::find($grupousuarios->i_fk_id_grupo);
                    
                    if($grupo->asignaturas)
                    foreach ($grupo->asignaturas as $key => $asignatura) {
                        # code...
                        if($periodos)
                        foreach ($periodos as $key2 => $periodo) {
                            # code...

                            $periodoi_interno = ParametroDetalles2::with('modulos')->find($key2);
                            $modulos = $periodoi_interno->modulos->pluck('i_pk_id')->toArray();
                            
                                    $promedioNota = 0;
                                    $trabaConEvidencia = Trabajo::with('notas')
                                                                ->whereIn('i_fk_id_modulo',$modulos)
                                                                ->where('i_fk_id_asignatura' , $asignatura->i_pk_id)
                                                                ->where('i_fk_id_grupo',$grupousuarios->i_fk_id_grupo)
                                                                ->where('i_nivelacion',1)
                                                                ->get();
                                                                
                                    $array_trabajo_evidencia = [];
                                    if(count($trabaConEvidencia)>0 ){

                                        foreach($trabaConEvidencia  as $key =>  $trabajo){
                                            $js_estudiantes_nivelacion = json_decode($trabajo->js_estudiantes_nivelacion);

                                            if (in_array($id, $js_estudiantes_nivelacion)) {
                                                array_push($array_trabajo_evidencia, $trabajo);
                                            }
                                        }
                                    }

                                    if(count($array_trabajo_evidencia)>0){

                                
                                            foreach($array_trabajo_evidencia  as $key =>  $trabajo){
                                                $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$id)->first();
                                                if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                    if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                    $nota->i_calificacion = 2;

                                                    $sumaNota += $nota->i_calificacion;
                                                    $numeroNota++;
                                                    
                                                }
                                                
                                            }

                                        
                                            $promedioNota = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) :  'P.N';                        
                                            
                                    }
                                    
                                    
                            if($modulos)
                            foreach ($modulos as $key => $idmodulo) {
                                # code...
                                
                               

                                $tip = ParametroDetalles2::where('i_fk_id_parametro',Estado::TIPO_TRABAJO)->get();
                                $groupedTipoTrabajo = $tip->groupBy('vc_codigo_interno');

                                foreach ($groupedTipoTrabajo as $key => $group) {
                                    # code...                                    
                                    
                                    
                                    if($promedioNota>0){
                                        
                                        $trabajos =Trabajo::with('notas')
                                        ->where('i_fk_id_grupo' , $request['i_fk_grupo'])
                                        ->where('i_fk_id_asignatura' , $asignatura->i_pk_id)
                                        ->where('i_fk_id_modulo' , $idmodulo)
                                        ->whereIn('i_fk_id_tipo' , $group->pluck('i_pk_id')->toArray())
                                        ->get();

                                        foreach ($trabajos as $key => $value) {
                                            # code...
                                            $nota = new Nota;
                                            $nota->i_fk_id_trabajo = $value->i_pk_id;
                                            $nota->i_fk_id_usu_estudiante = $id;
                                            $nota->tx_observacion= 'Migración de notas de grupo a otro grupo';
                                            $nota->dt_fecha_entrega= now();
                                            $nota->i_calificacion= $promedioNota;
                                            $nota->save();
                                        }
                                    
                                    }else{

                                        $trabajos =Trabajo::with('notas')
                                        ->where('i_fk_id_grupo' , $grupousuarios->i_fk_id_grupo)
                                        ->where('i_fk_id_asignatura' , $asignatura->i_pk_id)
                                        ->where('i_fk_id_modulo' , $idmodulo)
                                        ->whereIn('i_fk_id_tipo' , $group->pluck('i_pk_id')->toArray())
                                        ->where('i_nivelacion',0)
                                        ->get();
                                        $sumaNota = 0;
                                        $numeroNota= 0;
                                        $promedioNota2 = 0;   

                                        foreach($trabajos  as $key =>  $trabajo){
                                                
                                            $nota = $trabajo->notas->where('i_fk_id_usu_estudiante',$id)->first();
                                            
                                                if($nota != null && $nota->i_estado_aplicacion != 1 ){

                                                    if( $nota->i_calificacion==null  || $nota->i_calificacion <= 0 )
                                                    $nota->i_calificacion = 2;

                                                    $sumaNota += $nota->i_calificacion;
                                                    $numeroNota++;
                                                    
                                                }

                                                
                                                if(!$nota){
                                                    $sumaNota += 2;
                                                    $numeroNota++;
                                                }

                                        }
                                        $promedioNota2 = ($numeroNota>0) ? round($sumaNota/$numeroNota,1) :  0;    

                                        if($promedioNota2)
                                        {
                                            $trabajos =Trabajo::with('notas')
                                            ->where('i_fk_id_grupo' , $request['i_fk_grupo'])
                                            ->where('i_fk_id_asignatura' , $asignatura->i_pk_id)
                                            ->where('i_fk_id_modulo' , $idmodulo)
                                            ->whereIn('i_fk_id_tipo' , $group->pluck('i_pk_id')->toArray())
                                            ->get();

                                            foreach ($trabajos as $key => $value) {
                                                # code...
                                                $nota = new Nota;
                                                $nota->i_fk_id_trabajo = $value->i_pk_id;
                                                $nota->i_fk_id_usu_estudiante = $id;
                                                $nota->tx_observacion= 'Migración de notas de grupo a otro grupo';
                                                $nota->dt_fecha_entrega= now();
                                                $nota->i_calificacion= $promedioNota2;
                                                $nota->save();
                                            }
                                        }
                                    
                                    }
                                    
                                    
                                }
                               
                                
                               
                            }
                        }
                        
                    }
                    

                }

                $mensajes = [
                    'message'=>'Exito en la operacion',
                    'title'=>'Grupo asignado correctamente',
                    'type'=>'success'
                ];

                return $mensajes;
            //return response()->json(["mensaje" => "Grupo asignado correctamente"], 200); 
            }
            
        }

}