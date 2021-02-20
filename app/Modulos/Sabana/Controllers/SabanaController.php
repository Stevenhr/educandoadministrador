<?php

namespace App\Modulos\Sabana\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Modulos\Modulo\Requests\UpdateModuloRequest;
use App\Modulos\Modulo\Requests\SaveModuloRequest;
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\Usuario\User;
use Validator;
use educando\usuario\Repository\UsuarioInterface;
use App\Modulos\Estado\Estado;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Sabana\Interfaces\SabanaInterface;
use App\Modulos\GruposAcademicos\Repository\GruposAcademicosInterface;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use App\Modulos\Nota\Interfaces\NotaInterface;
use App\Modulos\Trabajo\Interfaces\TrabajoInterface;


class SabanaController  extends Controller {

    protected $parametrosRepository;
    protected $gruposAcademicosRepository;
    protected $notaRepository;
    protected $trabajoRepository;

    public function __construct(ParametroDetalleRepository $configuracion, SabanaInterface $sabanaRepository, GruposAcademicosInterface $gruposAcademicosRepository, NotaInterface $notaRepository, TrabajoInterface $trabajoRepository){
        $this->parametrosRepository=$configuracion;
        $this->sabanaRepository=$sabanaRepository;
        $this->gruposAcademicosRepository = $gruposAcademicosRepository;
        $this->notaRepository = $notaRepository;
        $this->trabajoRepository = $trabajoRepository;
    }  


	public function index(){

        $data = [
            'years'    =>  $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'grados'   =>  $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'periodos' =>  $this->parametrosRepository->obtenerParametro(Configuracion::PERIODO),
        ]; 

        return view('material.sections.sabana.index_sabana', $data);
    }

    public function store(Request $request){

        $messages = [
		    'vigencia.required'      => 'El campo :attribute se encuentra vacio.',
		    'grado.required'      => 'El campo :attribute se encuentra vacio.',
		    'periodo.required'      => 'El campo :attribute se encuentra vacio.',
        ];

		$validator = Validator::make($request->all(),
		    [
                'vigencia' => 'required',
                'grado' => 'required',
                'periodo' => 'required',

        	],$messages);
        
        if ($validator->fails())
            return response()->json(array('status' => 'error', 'errors' => $validator->errors()));

        $asignaturas = $this->gruposAcademicosRepository->obtenerGrupoAsignatura($request->grupo);
        
        $titulos = [];

        $titulos [] = [
            "title"=> 'Estudiante', 
            "targets"=> 0
        ];

        if($asignaturas){      
            foreach ($asignaturas->asignaturas as $key => $asignatura) {
                $titulos [] = [
                    "title"=> ''.$asignatura->vc_nombre,
                    "targets"=> $key+1
                ];
            }
        }
                $columnas = [];
                foreach ($titulos as $key => $titulo) {
                    $columnas  [] = [
                        "data" => "".$titulo['title'],
                    ];
                        
                }
                
            $grupo = GrupoAcademico::with('usuarios')->find($request->grupo);
            $estdiantes = [];
            
                foreach ($grupo->usuarios->sortBy('id') as $key => $estudiante) {
            
                    foreach ($titulos as $key => $titulo) {
                        foreach ($asignaturas->asignaturas as $key => $asig) {
                            if($key>0){
                                $trabajo = $this->trabajoRepository->obtenerPorGrupoAsignatura($asig->i_pk_id, $request->grupo, $estudiante->id, $request->periodo, $request->vigencia, ['notas','tipo']);
                                //$estdian[''.$id['title']]= ($nota)?$nota->i_calificacion:'';
                            }
                            else{
                                $estdian [''.$titulo['title']] = ''.$estudiante->FullApellidos;
                            } 
                        }
                    }
                    $estdiantes [] =$estdian;
                }
               
                $data = [
                    'titulos'=> $titulos,
                    'datos'=> $estdiantes,
                    'columnas'=> $columnas,

                ];
    
              
        return response()->json($data) ;
    }

    public function data(Request $request){
    
    }
    public function editar($id){}
    public function actualizar(UpdateModuloRequest $request){}
    public function crear(SaveModuloRequest $request){}
    public function show(){}

    public function eliminar($id)
    {
       
    }
   
}
