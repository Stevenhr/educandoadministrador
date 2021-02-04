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
        /*$messages = [
		    'i_fk_id_horaIni.required'      => 'El campo :attribute se encuentra vacio.',
		    'i_fk_id_horaFin.required'      => 'El campo :attribute se encuentra vacio.',
		    'i_fk_id_asiLunes.required'      => 'El campo :attribute se encuentra vacio.',
		    'i_fk_id_asiMartes.required'      => 'El campo :attribute se encuentra vacio.',
		    'i_fk_id_asiMierco.required'      => 'El campo :attribute se encuentra vacio.',
		    'i_fk_id_asiJueves.required'      => 'El campo :attribute se encuentra vacio.',
		    'i_fk_id_asiViernes.required'      => 'El campo :attribute se encuentra vacio.',
        ];

		$validator = Validator::make($request->all(),
		    [
                'i_fk_id_horaIni' => 'required',
                'i_fk_id_horaFin' => 'required',
                'i_fk_id_asiLunes' => 'required',
                'i_fk_id_asiMartes' => 'required',
                'i_fk_id_asiMierco' => 'required',
                'i_fk_id_asiJueves' => 'required',
                'i_fk_id_asiViernes' => 'required',
        	],$messages);
        

        if ($validator->fails())
            return response()->json(array('status' => 'error', 'errors' => $validator->errors()));*/
            return $this->horarioRepository->crear($request);
        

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
