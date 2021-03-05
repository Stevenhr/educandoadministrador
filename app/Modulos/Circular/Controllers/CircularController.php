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

class CircularController extends Controller
{

    public function __construct(){}
    
    public function index(){}

    public function create(){}

    public function store(Request $request){
        
        $messages = [
		    'grupo.required'      => 'El campo :attribute se encuentra vacio.',
		    'estudiante.required'      => 'El campo :attribute se encuentra vacio.',
        ];

		$validator = Validator::make($request->all(),
		[
                'grupo' => 'required',
                'estudiante' => 'required',
        ],$messages);
        

        if ($validator->fails())
            return response()->json(array('status' => 'error', 'errors' => $validator->errors()));
        
        $modelo = $this->comunicadoRepository->crear($request->all());

        return $this->comunicadoRepository->getTimeLine($request->all());

    }

    public function show(Request $request){}

    public function edit($id){}

    public function update(Request $request, $id){}

    public function destroy($id){}

    public function eliminar($id){}

}