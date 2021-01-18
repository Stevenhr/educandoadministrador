<?php

namespace App\Modulos\Financiero\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Modulos\Financiero\Interfaces\FacturaInterface;
use App\Modulos\Estado\Estado;
use educando\usuario\Repository\ParametroDetalleRepository;
use educando\usuario\Repository\UsuarioInterface;
use App\Modulos\Matricula\Repository\MatriculaDatosInterface;
use App\Modulos\Matricula\Repository\MatriculaInterface;

class FacturaController extends Controller {

    protected $parametrosRepository;
    protected $usuarioRepository;
    protected $matriculaRepository;
    protected $matriculaDatosRepository;

    public function __construct(MatriculaInterface $matriculaRepository,MatriculaDatosInterface $matriculaDatosRepository,ParametroDetalleRepository $configuracion,  UsuarioInterface $usuarioRepository ){
        $this->parametrosRepository=$configuracion;
        $this->usuarioRepository=$usuarioRepository;
        $this->matriculaRepository=$matriculaRepository;
        $this->matriculaDatosRepository=$matriculaDatosRepository;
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
        $usuarios = null;

        if(isset($request->i_num_acudiente) && !empty($request->i_num_acudiente))
        $usuarios = [$this->usuarioRepository->obtenerUsuarioPorCedula($request->i_num_acudiente)];

        
        if(isset($request->vc_nombre_acudiente) && !empty($request->vc_nombre_acudiente))
        $usuarios = $this->usuarioRepository->obtenerUsuarioPorNombre(strtoupper($request->vc_nombre_acudiente));
        
        if(isset($request->i_num_estudiante) && !empty($request->i_num_estudiante)){
            $estudiante = $this->matriculaDatosRepository->obtenerEstudiantePorDocumento($request->i_num_estudiante,['matricula']);
            $idAcudiente = $estudiante->matricula->usuario->i_cedula;
            $usuarios = [$this->usuarioRepository->obtenerUsuarioPorCedula($idAcudiente)];
        }

        if(isset($request->vc_nombre_estudiante) && !empty($request->vc_nombre_estudiante)){
            $estudiantess = $this->matriculaDatosRepository->obtenerEstudiantePorNombre(strtoupper($request->vc_nombre_estudiante),['matricula']);
            $idsAcudientes = [];
            foreach ($estudiantess as $key => $estudi) {
                //dd($estudi->matricula);
                # code...
                //dd($estudi->matricula->usuario->i_cedula);
                //dd($estudi->matricula);
                if(isset($estudi->matricula) && isset($estudi->matricula->usuario))
                $idsAcudientes[] = $estudi->matricula->usuario->i_cedula;

            }

            //dd($idsAcudientes);
            
            
            $usuarios = $this->usuarioRepository->obtenerUsuarioPorCedulas($idsAcudientes);
        }

        
        
        $data = [];
        if($usuarios){
            foreach ($usuarios as $key => $estudiante) {
                # code...
                
                $matriculas = $this->matriculaRepository->obtenerMisMatriculas($estudiante->id);
                foreach ($matriculas as $key => $matricula) {
                    # code...
                    $data [] = [
                        'id'=>$estudiante->id,
                        'full_name'=>$estudiante->name." ".$estudiante->vc_segundo_nombre." ".$estudiante->vc_primer_apellido." ".$estudiante->vc_segundo_apellido,
                        'i_cedula'=>$estudiante->i_cedula,
                        'codigo'=>$matricula->vc_codigo_matricula,
                        'estudiante'=>($matricula->matriculaDatos)? $matricula->matriculaDatos->name." ".$matricula->matriculaDatos->vc_segundo_nombre." ".$matricula->matriculaDatos->vc_primer_apellido : "N.R",
                        'grado'=>$matricula->grados->vc_parametro_detalle,
                        'doc_estudiante'=> ($matricula->matriculaDatos)? $matricula->matriculaDatos->vc_num_documento  : "N.R",
                    ];
                }
            }
        }
        
        return $data;
        
    }

}