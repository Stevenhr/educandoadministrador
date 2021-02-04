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


class ObservadorController  extends Controller {
   
        protected $usuarioRepository;
        protected $observadorRepository;
        protected $gruposAcademicosRepository;

    public function __construct(ObservadorInterface $observadorRepository, UsuarioInterface $usuarioRepository, GruposAcademicosInterface $gruposAcademicosRepository){

        $this->observadorRepository = $observadorRepository;
        $this->usuarioRepository = $usuarioRepository;
        $this->gruposAcademicosRepository = $gruposAcademicosRepository;

    }  


	public function index(){

        $id_docente=auth()->user()->id;
        $docenteGrupos = User::with('grupos')->where('id', $id_docente)->where('deleted_at', null)->first();
    
        foreach ($docenteGrupos->grupos as $key => $grupo) {
            $grupos = [
                $grupo->i_pk_id => $grupo->vc_grupo, 
            ];

        }

        $data = [
            'docente'=>$id_docente,
            'grupos'=>$grupos,
            'observacion'=> null,
        ]; 

        return view('material.sections.observador.index', $data);
    }

    public function store(Request $request){
        $messages = [
		    'grupo.required'      => 'El campo :attribute se encuentra vacio.',
		    'estudiante.required'      => 'El campo :attribute se encuentra vacio.',
		    'fecha.required'      => 'El campo :attribute se encuentra vacio.',
		    'observacion.required'      => 'El campo :attribute se encuentra vacio.',
		    'acciones.required'      => 'El campo :attribute se encuentra vacio.',
		    'seguimiento.required'      => 'El campo :attribute se encuentra vacio.',
		    'obtenido.required'      => 'El campo :attribute se encuentra vacio.',
        ];

		$validator = Validator::make($request->all(),
		[
                'grupo' => 'required',
                'estudiante' => 'required',
                'fecha' => 'required',
                'observacion' => 'required',
                'acciones' => 'required',
                'seguimiento' => 'required',
                'obtenido' => 'required',
        ],$messages);
        

        if ($validator->fails())
            return response()->json(array('status' => 'error', 'errors' => $validator->errors()));

        if ($this->observadorRepository->crear($request->all())) {
            $mensajes = [
                'message'=>'Datos creados correctamente.',
                'title'=>'Éxito',
                'type'=>'success'
            ];

            return redirect('/observador/anotaciones')->with($mensajes);
        } else {
            $mensajes = [
                'message'=>'No se pudo completar tu solicitud.',
                'title'=>'Lo sentimos',
                'type'=>'error'
            ];


            return redirect('/observador/anotaciones')->with($mensajes)->withInput();
        }
        
    }

    public function data(Request $request){}
    public function editar($id){}
    public function actualizar(UpdateModuloRequest $request){}
    public function crear(SaveModuloRequest $request){}
    public function show(){}

    public function api_estudiantes(Request $request)
    {
        return  $this->gruposAcademicosRepository->obtenerEstudiantePorGrupo($request);
    }

   
}
