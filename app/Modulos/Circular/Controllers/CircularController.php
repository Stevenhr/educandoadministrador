<?php

namespace App\Modulos\Circular\Controllers;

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
use Validator;
use App\Modulos\Circular\Interfaces\CircularInterface;
use Illuminate\Support\Facades\Auth;
use App\Modulos\Configuracion\Configuracion;

class CircularController extends Controller
{

    protected $circularRepository;
    
    public function __construct(
        CircularInterface $circularRepository
    ){
        $this->circularRepository = $circularRepository;
    }
    
    public function index(){

        $data =[
            'user' => Auth::id(),
        ];

        return view("material.sections.circular.index_circular", $data);
    }

    public function create(){}

    public function store(Request $request){
      
        $respuesta = $this->circularRepository->uploadCircular($request);
        
        return response()->json(['success'=>$respuesta]);

    }

    public function show(Request $request){}

    public function edit($id){
        $respuesta =$this->circularRepository->obtener($id);
        return $respuesta;
    }

    public function update(Request $request, $id){
    }

    public function destroy($id){}

    public function eliminar($id){
        $respuesta = $this->circularRepository->eliminar($id);   
        return $respuesta;

    }

    public function actualizar(Request $request){

        $respuesta = $this->circularRepository->updateCircular($request);
        
        return response()->json(['success'=>$respuesta]);
        
    }
    public function viewCirculares(Request $request){
		
        return $this->circularRepository->viewCirculares($request->all());

	}

    public function indexUsers(){

        $idUser = Auth::id();

        $tipoPersona = User::with('tiposPersona')->where('id', $idUser)->first();
        $tipoPersona = $tipoPersona->tiposPersona->first();   
        $tipoPersona = $tipoPersona->i_pk_id;   
        
        $circulares = $this->circularRepository->getCirculares($tipoPersona);
        
        $data =[
            'circulares' => $circulares,
        ];

        return view("material.sections.circular.form.cards_users", $data);
    }

}