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
use Illuminate\Support\Facades\DB;
use PDF;
use Illuminate\Support\Carbon;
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
        $vigenciaActual = Configuracion::VIGENCIA_ACTUAL;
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
                }
               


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
                        $fecha=Carbon::now()->toDateString();;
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

}