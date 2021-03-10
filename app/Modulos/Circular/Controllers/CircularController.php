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

class CircularController extends Controller
{

    protected $circularRepository;
    
    public function __construct(
        CircularInterface $circularRepository
    ){
        $this->circularRepository = $circularRepository;
    }
    
    public function index(){
        return view("material.sections.circular.index_circular");
    }

    public function create(){}

    public function store(Request $request){
      
        $respuesta = $this->circularRepository->uploadCircular($request);
        
        return response()->json(['success'=>$respuesta]);

    }

    public function show(Request $request){}

    public function edit($id){}

    public function update(Request $request, $id){}

    public function destroy($id){}

    public function eliminar($id){}

}