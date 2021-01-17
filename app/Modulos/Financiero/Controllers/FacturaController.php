<?php

namespace App\Modulos\Financiero\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Modulos\Financiero\Interfaces\FacturaInterface;
use App\Modulos\Estado\Estado;
use educando\usuario\Repository\ParametroDetalleRepository;
use educando\usuario\Repository\UsuarioInterface;

class FacturaController extends Controller {

    protected $parametrosRepository;
    protected $usuarioRepository;

    public function __construct(ParametroDetalleRepository $configuracion,  UsuarioInterface $usuarioRepository ){
        $this->parametrosRepository=$configuracion;
        $this->usuarioRepository=$usuarioRepository;
    }  


	
	public function index()
	{
        $data = [
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
        ];
	    return view('material.sections.financiero.factura.index',$data);
	}

	public function data()
    {
         return $this->facturaRepository->dataTable();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
    
    	/*if($request['i_pk_id']==0){
            if ($this->fuenteRepository->crear($request->all()))
            {
                return response()->json([
                    'title'     => '¡Bien hecho!',
                    'message'   => 'Datos creados correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'title'     => 'Lo sentimos',
                    'message'   => 'No se pudo completar tu solicitud.',
                ], 422);
            }
        }else{
            if ($this->fuenteRepository->actualizar($request->all(),$request['i_pk_id']))
            {
                return response()->json([
                    'title'     => '¡Bien hecho!',
                    'message'   => 'Datos actualizados correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'title'     => 'Lo sentimos',
                    'message'   => 'No se pudo completar tu solicitud.',
                ], 422);
            }
        }*/
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    public function busquedaEstudiante(Request $request)
    {
        $estudiante = null;

        $estudiante = $this->usuarioRepository->obtenerUsuarioPorCedula($request->i_num_estudiante);
        
        $data = [];
        if($estudiante){
            $data [] = [
                'id'=>$estudiante->id,
                'full_name'=>$estudiante->full_name,
                'i_cedula'=>$estudiante->i_cedula,
            ];
        }

        return $data;
        
    }

}