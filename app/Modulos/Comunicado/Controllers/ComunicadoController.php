<?php

namespace App\Modulos\Comunicado\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ParametroRequest;
use App\Modulos\Parametro\Repository\ParametroInterface;
use educando\usuario\Repository\UsuarioInterface;
use educando\usuario;
use App\Modulos\Usuario\User;
use Yajra\DataTables\DataTables;
use educando\usuario\ParametroDetalles;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\Estado\Estado;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use App\Modulos\GruposAcademicos\Repository\GruposAcademicosInterface;
use App\Modulos\Comunicado\Interfaces\ComunicadoInterface;
use Validator;
use App\Modulos\Comunicado\Comunicado;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Configuracion\Configuracion;
class ComunicadoController extends Controller
{
    protected $gruposAcademicosRepository;
    protected $comunicadoRepository;
    protected $usuarioRepository;

    public function __construct(
        
        ParametroDetalleRepository $configuracion, 
        ComunicadoInterface $comunicadoRepository,
        UsuarioInterface $usuarioRepository,
        GruposAcademicosInterface $gruposAcademicosRepository){

        $this->parametrosRepository = $configuracion;
        $this->gruposAcademicosRepository = $gruposAcademicosRepository;
        $this->comunicadoRepository = $comunicadoRepository;
        $this->usuarioRepository = $usuarioRepository;

    }
    
    public function index(){

        $id_usuario = auth()->user()->id;
        $vigencia = Carbon::now()->year;
        $docentes = $this->usuarioRepository->obtenerPorTipoUsuario(Configuracion::TIPO_DOCENTE)->pluck('full_name','id')->toArray();
        $grupos = GrupoAcademico::where('deleted_at' , null)->where('vc_year', Configuracion::get_vigencia($vigencia))->orderBy('i_pk_id')->pluck('vc_descripcion', 'i_pk_id')->toArray();
        $comunicadosData = $this->obtenerComunicadosUsuario($id_usuario);

           $data =[
                'docente' => $id_usuario,
                'grupos'=> $grupos,
                'vigencia'=> $vigencia,
                'remitente' => $id_usuario,
                'docentes' => $docentes,
                'comunicados' => $comunicadosData['comunicados'],
                'comunicadosSend' => $comunicadosData['comunicadosSend'],
             'permitirEdicionComunicado' => true,
            ];

   

        return view("material.sections.comunicado.index_comunicado", $data);
    }

    public function create(){}

    public function store(Request $request){

        $data = $request->all();

        if ($request->hasFile('vc_adjunto')) {
            $data['vc_adjunto'] = $request->file('vc_adjunto')
                ->store('comunicados', 'public');
        }

        return $this->comunicadoRepository->crear($data);

    }

    public function show(Request $request){}

    public function edit($id){}

    public function update(Request $request, $id){
        return response()->json($this->comunicadoRepository->actualizar($request->all(), $id));
    }

    public function destroy($id){}

    public function eliminar($id){
        return $this->comunicadoRepository->eliminar($id);
    }

    public function api_estudiantes(Request $request)
    {
        return  $this->gruposAcademicosRepository->obtenerEstudiantePorGrupo($request);
    }

    public function mostrarComunicado(Request $request)
    {
        return $this->comunicadoRepository->getTimeLine($request->all());
    }

    public function indexAcudientes(){

        $id_usuario = auth()->user()->id;
        $matriiculas = Matricula::with('estudiante')
                        ->where('i_fk_id_user', $id_usuario)
                        ->where('i_estado', Estado::APROBADO)
                        ->where('deleted_at' , null)
                        ->get();
        $estudiantes = [];
        foreach ($matriiculas as $key => $matricula) {

            $estudiantes [$key] = $matricula->estudiante->id;
    
        }

        $grupos = User::with('grupo_estudiante')->whereIn('id',$estudiantes)->get();
        $estudiantes = $grupos->pluck('FullApellidos', 'id')->toArray();
        $vigencia = Matricula::where('i_fk_id_user', $id_usuario)->where('deleted_at' , null)->first();
        $vigencia = $vigencia->vc_year;
        
        $data =[
            'acudiente' => $id_usuario,
            'estudiantes' => $estudiantes,
            'vigencia'=> $vigencia,
            'remitente' => $id_usuario,
        ];

        return view("material.sections.comunicado.index_comunicado_acu", $data);
    }

    public function storeComunicado(Request $request){
    
        
        $messages = [
		    'estudiante.required'=> 'El campo :attribute se encuentra vacio.',
        ];

		$validator = Validator::make($request->all(),
		[
                'estudiante' => 'required',
        ],$messages);
        

        if ($validator->fails())
            return response()->json(array('status' => 'error', 'errors' => $validator->errors()));
        
        $modelo = $this->comunicadoRepository->crearAcudiente($request->all());

        return $this->comunicadoRepository->getTimeLine($request->all());

    }

    public function api_docentes(Request $request)
    {
        return  $this->usuarioRepository->obtenerPorTipoUsuario(Configuracion::TIPO_DOCENTE)->pluck('full_name','id')->toArray();
    }

    public function mis_comunicados(){

        $idUser = auth()->user()->id;
        $comunicadosData = $this->obtenerComunicadosUsuario($idUser);

        $todos = $comunicadosData['comunicados']
                    ->merge($comunicadosData['comunicadosSend'])
                    ->unique('i_pk_id')
                    ->sortByDesc('created_at');

        $data = [
            'adelantate'          => $todos->filter(function($c) { return $c->vc_tipo != 1; })->values(),
            'comunicados_normales' => $todos->filter(function($c) { return $c->vc_tipo == 1; })->values(),
            'permitirEdicionComunicado' => true,
        ];

        return view('material.sections.comunicado.form.mis_comunicados', $data);
    }

    protected function obtenerComunicadosUsuario($idUser)
    {
        $comunicados = Comunicado::with('estudiante.tiposPersona','docente.tiposPersona','acudiente.tiposPersona')
                            ->where('i_fk_id_estudiante',$idUser)
                            ->where('deleted_at' , null)
                            ->orderBy('created_at', 'desc')
                            ->take(20)
                            ->get();

        $comunicadosSend = Comunicado::with('estudiante.tiposPersona','docente.tiposPersona', 'acudiente.tiposPersona')
                            ->where('i_fk_id_docente',$idUser)
                            ->where('deleted_at' , null)
                            ->orderBy('created_at', 'desc')
                            ->take(20)
                            ->get();

        return [
            'comunicados' => $comunicados,
            'comunicadosSend' => $comunicadosSend,
        ];
    }

}