<?php

namespace App\Modulos\Observador\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Modulos\Modulo\Requests\UpdateModuloRequest;
use App\Modulos\Modulo\Requests\SaveModuloRequest;
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\Usuario\User;
use Validator;
use App\Modulos\Observador\Interfaces\ObservadorInterface;
use educando\usuario\Repository\UsuarioInterface;
use App\Modulos\GruposAcademicos\Repository\GruposAcademicosInterface;
use App\Modulos\Observador\Observador;
use App\Modulos\Estado\Estado;
use App\Modulos\Configuracion\Configuracion;

class ObservadorController  extends Controller {
   
        protected $usuarioRepository;
        protected $observadorRepository;
        protected $gruposAcademicosRepository;
        protected $parametrosRepository;

    public function __construct(ParametroDetalleRepository $configuracion, ObservadorInterface $observadorRepository, UsuarioInterface $usuarioRepository, GruposAcademicosInterface $gruposAcademicosRepository){
        $this->parametrosRepository=$configuracion;
        $this->observadorRepository = $observadorRepository;
        $this->usuarioRepository = $usuarioRepository;
        $this->gruposAcademicosRepository = $gruposAcademicosRepository;

    }  


	public function index(){


        $vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;
        $id_docente=auth()->user()->id;
        $docenteGrupos = User::with(['grupos'=> function ($q) use ($vigenciaActual){
            return $q->where('vc_year', $vigenciaActual);
        }])->where('id', $id_docente)->where('deleted_at', null)->first();
       
        $grupos = [];
        foreach ($docenteGrupos->grupos->unique() as $key => $grupo) {
            $grupos[$grupo->i_pk_id ] =  $grupo->vc_grupo;
        }

        $vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;
        $userId = auth()->id();
    
        if ($userId === 4094) {
            // superusuario: trae todos los grupos de la vigencia
            $gruposModel = app(config('modelos.gruposAcademicos'))
                ->where('vc_year', $vigenciaActual)
                ->get();
            $grupos = $gruposModel->pluck('vc_grupo', 'i_pk_id')->toArray();
        } else {
            // usuario normal: lógica existente
            $docenteGrupos = User::with(['grupos'=> function ($q) use ($vigenciaActual){
                $q->where('vc_year', $vigenciaActual);
            }])->find($userId);
        
            $grupos = [];
            foreach ($docenteGrupos->grupos->unique() as $grupo) {
                $grupos[$grupo->i_pk_id] = $grupo->vc_grupo;
            }
        }
 

        $data = [
            'docente'=>$id_docente,
            'docente'=> $userId,
            'grupos'=>$grupos,
        ]; 
        return view('material.sections.observador.index', $data);
    }

    public function store(Request $request){
        
        $messages = [
		    'fecha.required'      => 'El campo :attribute se encuentra vacio.',
		    'observacion.required'      => 'El campo :attribute se encuentra vacio.',
		    'acciones.required'      => 'El campo :attribute se encuentra vacio.',
		    //'seguimiento.required'      => 'El campo :attribute se encuentra vacio.',
		    //'obtenido.required'      => 'El campo :attribute se encuentra vacio.',
        ];

		$validator = Validator::make($request->all(),
		[
                'fecha' => 'required',
                'observacion' => 'required',
                'acciones' => 'required',
                //'seguimiento' => 'required',
                //'obtenido' => 'required',
        ],$messages);
        

        if ($validator->fails())
            return response()->json(array('status' => 'error', 'errors' => $validator->errors()));

        
        if($request['i_pk_id']==0){
            return $this->observadorRepository->crear($request);
        }else{
            return $this->observadorRepository->actualizarObservacion($request);
        }
        
               
    }

    public function data(Request $request){
        return $this->observadorRepository->obtenerTablaObservaciones($request);
    }
    public function editar($id){}
    public function actualizar(UpdateModuloRequest $request){}
    public function crear(SaveModuloRequest $request){}
    public function show(){}

    public function eliminar($id)
    {
        if ($this->observadorRepository->eliminar($id)) {
            $mensajes = [
                'message'=>'Exito en la operacion',
                'title'=>'Datos eliminados correctamente',
                'type'=>'success'
            ];

            return $mensajes;
            
        } else {
            $mensajes = [
                'message'=>'Ocurrio un problema al eliminar los datos ',
                'title'=>'Lo sentimos',
                'type'=>'error'
            ];
        return $mensajes;
           
        }
    
    }

    public function api_estudiantes(Request $request)
    {
        return  $this->gruposAcademicosRepository->obtenerEstudiantePorGrupo($request);
    }

    public function index_estudiante(){

        $id_estudiante=auth()->user()->id;
        $estudiante=User::where('id',$id_estudiante)->first();
        $observaciones = Observador::with('estudiante','grupo')->where('i_fk_id_estudiante',$id_estudiante)->where('deleted_at' , null)->get();
   
       $data=[

            'anotaciones' =>$observaciones,
            'estudiante'=>$estudiante
       ];
    



        return view('material.sections.observador.index_anotaciones_estudiante', $data);
    }


    public function update_estudiante(Request $request){

        $observacion = Observador::find($request['i_pk_id']);
        $observacion->vc_descargos=$request['descargos'];
        $observacion->vc_compromisos=$request['compromisos'];
        if($observacion->save()){
                    $mensajes = [
                        'message'=>'Exito en la operacion',
                        'title'=>'Datos guardados con Exito',
                        'type'=>'success'
                     ];
        } else{
                    $mensajes = [
                        'message'=>'Lo sentimos no se pudo completar la operacion',
                        'title'=>'Ocurrio un error',
                        'type'=>'error'
                     ];
        }

                     
        return $mensajes;
    }

    public function indexVistaDocente(){

        $data = [
            'years'  => $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'grados' => $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
        ]; 
        return view('material.sections.observador.Index_vista_docente', $data);
    }

    public function dataCoor(Request $request){
        return $this->observadorRepository->obtenerTablaObservacionesCoor($request);
    }

    public function dataICoor(Request $request){
        return $this->observadorRepository->obtenerTablaInasistenciasCoor($request);
    }

    public function ver_archivo_observacion($archivo,$disk){
        return $this->observadorRepository->ver_archivo_observacion($archivo,$disk);
    }
 
}
