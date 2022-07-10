<?php

namespace App\Modulos\Logro\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\Parametro\Repository\ParametroRepository;
use App\Modulos\Estado\Estado;
use App\Modulos\Logro\Interfaces\LogroInterface;
use App\Modulos\Usuario\User;
use App\Modulos\Asignatura\Asignatura;
use DB;
class LogroController extends Controller
{

	protected $logroRepository;
	protected $parametrosRepository;
	protected $parametrosRepository2;
	public function __construct(ParametroRepository $configuracion2, ParametroDetalleRepository $configuracion, LogroInterface $logroRepository){
        $this->parametrosRepository=$configuracion;
        $this->parametrosRepository2=$configuracion2;
        $this->logroRepository = $logroRepository;

    }
    public function index(){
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
       
        $data = [
                 'grados'=>$grados,
                 'modulos'=>$this->parametrosRepository2->obtenerParametroSinEstado(Estado::MODULOS),
                 'vigencias'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
                 'tipos'=>['Inclusión' ,'No inclusión']
                ];

        return view("material.sections.logro.gestion_logros", $data);
    }

    public function obtener_asignaturas_por_grado($idGrado, $idVigencia){
    	$asignaturas = $this->logroRepository->obtenerAsignaturas($idGrado, $idVigencia);
    	return response()->json($asignaturas);
    }

    public function obtener_tabla_logros(Request $request){
    	$tabla_logros = $this->logroRepository->obtenerdataTable($request);
    	return $tabla_logros;
    }

}
