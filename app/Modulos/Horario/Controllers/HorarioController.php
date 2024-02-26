<?php

namespace App\Modulos\Horario\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Modulos\Modulo\Requests\UpdateModuloRequest;
use App\Modulos\Modulo\Requests\SaveModuloRequest;
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\Horario\Interfaces\HorarioInterface;
use educando\usuario\Repository\UsuarioInterface;
use educando\usuario\Requests\ActualizarUsuarioRequest; 
use App\Modulos\Estado\Estado;
use App\Modulos\Usuario\User;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Horario\Horario;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use App\Modulos\Asignatura\Asignatura;
use Validator;

class HorarioController  extends Controller {

    protected $usuarioRepository;
    protected $parametrosRepository;
    protected $horarioRepository;

    public function __construct(ParametroDetalleRepository $configuracion, UsuarioInterface $usuarioRepository, HorarioInterface $horarioRepository){    
        $this->parametrosRepository=$configuracion;
        $this->usuarioRepository=$usuarioRepository;
        $this->horarioRepository=$horarioRepository;
    }  


	public function index()
    {

        $id_usuario=auth()->user()->id;
        $vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;
        $asignaturas = Asignatura::where('deleted_at' , null)->where('i_vigencia', $vigenciaActual)->pluck('vc_nombre', 'i_pk_id')->toArray();
        $horarios = Horario::where('deleted_at',null)->get();
       
        $data = [
            'horarios' => $horarios, 
            'asignaturas' => $asignaturas,
            'grados'   =>  $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'horas'   =>   $this->parametrosRepository->obtenerParametro(Estado::CODIGO_HORAS),
            'years' =>  $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'usuario'=>$id_usuario,

        ]; 
        //dd($data);

        return view('material.sections.horario.index',$data);
    }

    public function store(Request $request){
        
        $messages = [
		    // 'i_fk_id_horaIni.required'      => 'El campo :attribute se encuentra vacio.',
		    // 'i_fk_id_horaFin.required'      => 'El campo :attribute se encuentra vacio.',
		    'i_fk_id_asiLunes.required'      => 'El campo :attribute se encuentra vacio.',
		    'i_fk_id_asiMartes.required'      => 'El campo :attribute se encuentra vacio.',
		    'i_fk_id_asiMierco.required'      => 'El campo :attribute se encuentra vacio.',
		    'i_fk_id_asiJueves.required'      => 'El campo :attribute se encuentra vacio.',
		    'i_fk_id_asiViernes.required'      => 'El campo :attribute se encuentra vacio.',
        ];

		$validator = Validator::make($request->all(),
		    [
                // 'i_fk_id_horaIni' => 'required',
                // 'i_fk_id_horaFin' => 'required',
                'i_fk_id_asiLunes' => 'required',
                'i_fk_id_asiMartes' => 'required',
                'i_fk_id_asiMierco' => 'required',
                'i_fk_id_asiJueves' => 'required',
                'i_fk_id_asiViernes' => 'required',
        	],$messages);
        

        if ($validator->fails())
            return response()->json(array('status' => 'error', 'errors' => $validator->errors()));
            
        if($request['id']==0){  
            return $this->horarioRepository->crear($request);
        }else{
            return $this->horarioRepository->actualizar($request, $request['id']);
        }

    }

    public function data(Request $request){
        return $this->horarioRepository->obtenerTabla($request);
    }

    public function editar($id){

        $asignaturas = Asignatura::where('deleted_at' , null)->pluck('vc_nombre', 'i_pk_id')->toArray();
        $horarios = Horario::where('deleted_at',null)->get();
        $horario = $this->horarioRepository->obtener($id, []);
        $id_usuario=auth()->user()->id;
    
        $data = [
            'horario'=>$horario,
            'horarios' => $horarios, 
            'asignaturas' => $asignaturas,
            'grados'   =>  $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'horas'   =>   $this->parametrosRepository->obtenerParametro(Estado::CODIGO_HORAS),
            'years' =>  $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'usuario'=>$id_usuario,

        ]; 

        return view('material.sections.horario.index',$data);
        
    }

    public function actualizar(UpdateModuloRequest $request){}
    public function crear(SaveModuloRequest $request){}
    public function show(){}

    public function eliminarHorario($id){

        if ($this->horarioRepository->eliminar($id)) {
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

    //funcion para mostrar Horario a estudiantes
    public function miHorario(){

        $id_usuario = auth()->user()->id;
        $vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;
        $estudiante = User::where('id',$id_usuario)->with('grupo_estudiante')->first();
        // dd($estudiante->grupo_estudiante->where('vc_year', $vigenciaActual));
        $data = [
            'estudiante'=>$estudiante,
            'usuario'=>$id_usuario,
            'grupo'=> $estudiante->grupo_estudiante->where('vc_year', $vigenciaActual)->first(),
        ]; 

        return view('material.sections.horario.form.misHorarios', $data);

    }

    //funcion para mostrar Horario a estudiantes
    public function miHorarioGrupo($id){
        $grupo = GrupoAcademico::with('usuarios')->find($id);
        //dd($estudiante);
        $data = [
            'estudiante'=>null,
            'grupo'=>$grupo,
        ]; 

        return view('material.sections.horario.form.misHorarios', $data);

    }

    public function obtenerMiHorarioTabla(){
        return $this->horarioRepository->obtenerTablaMiHorario();
    }

    public function obtenerMiHorarioGrupo(Request $request){
        return $this->horarioRepository->obtenerTablaMiHorarioGrupo($request);
    }

    public function editarHorario($id){

        $editarHorario = $this->horarioRepository->editar($id);
        
        return $editarHorario;
       
    }


}
