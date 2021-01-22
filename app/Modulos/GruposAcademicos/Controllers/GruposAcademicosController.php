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
            'directores'=>$this->usuarioRepository->obtenerUser(Configuracion::DIRECTOR)->pluck('full_name','id')->toArray(),
        ];
        
        return view("material.sections.grupos-academicos.index",$data);
    }

    public function create(){}

    public function store(Request $request){}

    public function show(Request $request){
        //dd($request->all());
        $grupos=GrupoAcademico::where('i_fk_grado',$request['i_grados'])->where('vc_year',$request['i_year'])->pluck('vc_grupo','i_pk_id');

        $estudiantes = $this->matriculaRepository->obtenerEstudianteMatricula($request['i_year'],$request['i_grados'], ['matriculaDatos']);
        
        $data =[
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'estudiantes'=>$estudiantes,
            'grupos'=>$grupos->toArray(),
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

        $usuarios_id = explode(",", $request['id_usuario']);
        foreach ($usuarios_id as $key => $id) {
             $usuario = User::find($id);
             $usuario->i_fk_grupo=intval($request['i_fk_grupo']);
             $usuario->save();

        }

        return response()->json(["mensaje" => "Grupo asignado correctamente "], 200);

          
    }

        public function listado_inicio(){
              $data =[
                 'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
                 'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
                 'grupos'=>null
                 ];
    
             return view('material.sections.grupos-academicos.listadoestudiantesgrupo.listadoestudiantesgrupo', $data);
        }


        public function busqueda(Request $request){

               $aprobacionMatricula = Configuracion::APROBADOMATRICULA;
                $matriculas = Matricula::where('vc_grado',$request->grado)
                ->where('vc_year',$request->vigencia)
                ->where('i_estado', $aprobacionMatricula)
                ->with('matriculaDatos','matriculaDatosAdicionales')->get();
                $coleccion=collect([]);
                $listado = collect([]);
                foreach ($matriculas as $key => $matricula) {
                    $matricula->tipoDocumento =ParametroDetalles::find($matricula->i_fk_tipo_documento);
                    $matricula->grado =ParametroDetalles::find(intval($matricula->vc_grado));

                    $matricula->estudiante = User::where('i_fk_grupo',$request->grupo)->where('id',$matricula->i_fk_user_estudiante)->first();

                    if($matricula->estudiante != null){
                          $matricula->grupo=GrupoAcademico::where('i_pk_id',$matricula->estudiante->i_fk_grupo)->first();
                     $listado=$coleccion->push($matricula);
                     $listado->all();
                    }
                }

                dd($listado);
              $data =[
                 'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
                 'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
                 'listado'=>$listado
                 ];
          return view('material.sections.grupos-academicos.listadoestudiantesgrupo.listadoestudiantesgrupo', $data);
        }

        public function obtener_grupos_por_grado($idGrado){
            return response()->json(GrupoAcademico::where('i_fk_grado',$idGrado)->get());
        }

        public function obtener_tabla(Request $request) {
       
        return $this->gruposAcademicosRepository->obtenerTabla($request);
        
        }
        public function eliminar($id){

         //$usuario= User::where('i_fk_grupo',$id)->first();
         $usuario= User::find($id);
         $usuario->i_fk_grupo = null;
         if($usuario->save()){
            return response()->json(["mensaje" => "Estudiante eliminado del grupo"], 200);
         }else{
            return response()->json(["mensaje" => "Ocurrio un problema al eliminar al estudiante del grupo"], 200);
         }


    }

}