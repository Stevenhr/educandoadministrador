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
use App\Modulos\GruposAcademicos\Repository\GruposAcademicosInterface;
use PDF;
use Illuminate\Support\Carbon;
use App\Modulos\Asignatura\Repository\AsignaturaInterface;
use App\Modulos\Asignatura\Asignatura;
use App\Modulos\Estado\Estado;


class AsignaturaController extends Controller
{
    protected $parametroRepository;
    protected $gruposAcademicosRepository;
    protected $AsignaturaRepository;
    protected $usuarioRepository;

    public function __construct(ParametroDetalleRepository $configuracion, UsuarioInterface $usuarioRepository, GruposAcademicosInterface $gruposAcademicosRepository, AsignaturaInterface $asignaturaRepository){
        $this->parametrosRepository=$configuracion;
        $this->asignaturaRepository = $asignaturaRepository;
        $this->gruposAcademicosRepository = $gruposAcademicosRepository;
        $this->usuarioRepository = $usuarioRepository;
    }

    public function index()
    {
        $id_usuario=auth()->user()->id;
        //$conceptos = ConceptosGasto::with(['tipo', 'vigencia'])->get();
        $asignaturas = Asignatura::all();

        $data = [
            'asignaturas'=>$asignaturas,
            'vigencia' => $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'areas'    => $this->parametrosRepository->obtenerParametro(Configuracion::AREAS_ACADEMICAS),
            'usuario'=>$id_usuario,

        ]; 
        //dd($data);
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

     public function inicio_vinculacion(){
        $asignaturas=Asignatura::all();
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

        public function obtener_tabla_asignaturas_grupo(Request $request){
            return $this->asignaturaRepository->obtenerTablaAsignaturasGrupoDocente($request);
        }

        public function asignar_asignaturas_docente_grupo(Request $request){
            return $this->asignaturaRepository->asignarDocenteAsignaturagrupo($request);
       }
}