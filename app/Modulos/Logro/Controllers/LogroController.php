<?php

namespace App\Modulos\Logro\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\Estado\Estado;
use App\Modulos\Logro\Interfaces\LogroInterface;
use App\Modulos\Usuario\User;
use App\Modulos\Asignatura\Asignatura;
use DB;
class LogroController extends Controller
{

	protected $logroRepository;
	public function __construct(ParametroDetalleRepository $configuracion, LogroInterface $logroRepository){
        $this->parametrosRepository=$configuracion;
        $this->logroRepository = $logroRepository;

    }
    public function index(){

        $data =[
            'user' => Auth::id(),
        ];

        return view("material.sections.circular.index_circular", $data);
    }

    public function create(){}

    public function store(Request $request){
      
        $respuesta = $this->logroRepository->crearLogro($request);   
        return $respuesta;

    }

    public function show(Request $request){}

    public function edit($id){

    	 $respuesta =$this->logroRepository->obtener($id);
        return $respuesta;
    }

    public function update(Request $request, $id){
    }

    public function destroy($id){}

    public function eliminar($id){
    	$respuesta = $this->logroRepository->eliminar($id);   
        return $respuesta;

    }

    public function actualizar(Request $request){
        $respuesta = $this->logroRepository->updateLogro($request);   
        return $respuesta;
    }

    
      public function inicio_logros()
    {
    	$idUser = auth()->user()->id;  
     	$grados =$this->logroRepository->getGradosUsuario($idUser);
       
        $data =[
                 'grados'=>$grados,
                 'modulos'=>$this->parametrosRepository->obtenerParametro(Estado::MODULOS),
                 'vigencias'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR)
                     ];

        return view("material.sections.logro.gestion_logros", $data);
    }

    public function obtener_asignaturas_por_grado($idGrado, $idVigencia){
    	$asignaturas = $this->logroRepository->obtenerAsignaturas($idGrado, $idVigencia);
    	return response()->json($asignaturas);
    }

    public function obtener_tabla_logros(Request $request){
    	$tabla_logros = $this->logroRepository->dataTable();
    	return $tabla_logros;
    }

}
