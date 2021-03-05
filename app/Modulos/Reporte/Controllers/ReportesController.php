<?php

namespace App\Modulos\Reporte\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Modulos\Estado\Estado;


class ReporteController extends Controller {


    public function __construct(){
      
    }  


	
	public function index()
	{
        $data = [
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
        ];
	    return view('material.sections.repotes.notas.index',$data);
	}

	public function data()
    {
        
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

  

}