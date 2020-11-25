<?php

namespace App\Modulos\Matricula\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Modulos\Matricula\Repository\MatriculaInterface;
use App\Modulos\Matricula\Repository\MatriculaDatosInterface;
use App\Modulos\Modulo\Requests\UpdateModuloRequest;
use App\Modulos\Modulo\Requests\SaveModuloRequest;
use educando\usuario\Repository\ParametroDetalleRepository;
use educando\usuario\Repository\UsuarioInterface;
use educando\usuario\Requests\ActualizarUsuarioRequest; 
use App\Modulos\Estado\Estado;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Usuario\User;
use App\Modulos\Configuracion\Configuracion;
use PDF; 

class MatriculaController  extends Controller {

	protected $matriculaRepository;
    protected $matriculaDatosRepository;
    protected $usuarioRepository;
    protected $parametrosRepository;

    public function __construct(MatriculaInterface $matriculaRepository,MatriculaDatosInterface $matriculaDatosRepository, ParametroDetalleRepository $configuracion, UsuarioInterface $usuarioRepository ){
        $this->matriculaRepository=$matriculaRepository;
        $this->matriculaDatosRepository=$matriculaDatosRepository;
        $this->parametrosRepository=$configuracion;
        $this->usuarioRepository=$usuarioRepository;
    }  


	public function inicio($cod_metricula2)
    {
        $cod_metricula =1;
        if($cod_metricula2 && $cod_metricula2!=1)        
        $cod_metricula = $this->matriculaRepository->obtenerMisMatriculaCodigo($cod_metricula2);


        $id =Auth::id();
        $data = [
            'matriculas'=>$this->matriculaRepository->obtenerMisMatriculas($id),
            'matricula'=>($cod_metricula>1)?$this->matriculaRepository->obtener($cod_metricula):null,
            'matriculaDatos'=>($cod_metricula>1)?$this->matriculaDatosRepository->obtenerPorMatricula($cod_metricula):null,
            'matriculaDatosAcademicos'=>($cod_metricula>1)?$this->matriculaDatosRepository->obtenerPorMatriculaAcademica($cod_metricula,['grados']):null,
            'matriculaDatosAdicional'=>($cod_metricula>1)?$this->matriculaDatosRepository->obtenerPorMatriculaAdicional($cod_metricula,[]):null,
            'matriculaDatosDocumentos'=>($cod_metricula>1)?$this->matriculaDatosRepository->obtenerPorMatriculaDocumentos($cod_metricula,[]):null,
            'areas'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_AREAS),
            'tipoDocumentos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_TIPO_DOCUMENTO),
            'ciudades'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_CIUDAD),
            'generos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GENERO),
            'etnias'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_ETNIA),
            'eps'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_EPS),
            'departamentos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_DEPARTAMENTO),
            'tipo_sangre'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_TIPO_SANGRE),
            'tipo_institucion'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_TIPO_INSTITUCION),
            'limitaciones'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_LIMITACIONES),
            'capacidades'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_CAPACIDADES),
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'situacion_academica'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_SITUACION_ACADEMICA),
            
        ];

        return view('material.sections.matricula.index',$data);
    }

    public function vincularMatricula()
    {   
        $usuarios = User::where('i_fk_area',Configuracion::ACUDIENTE)->get();
        
        $data =[
            'usuarios'=>$usuarios->pluck('full_name','id')->toArray(),
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
        ];

        return view('material.sections.matricula.vincularMatricula',$data);
    }

    public function data()
    {
        return $this->matriculaRepository->dataTableVin();
    }

    public function actualizar(UpdateModuloRequest $request)
    {
       
    }

    public function crear(SaveModuloRequest $request)
    {
       
    }

    
    public function crearVincularMatricula(Request $request)
    {
        if($request['i_pk_id']==0){
            if ($this->matriculaRepository->crearVinculacion($request->all()))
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
            //dd($request->all());
            if ($this->matriculaRepository->actualizarVinculacion($request->all(),$request['i_pk_id']))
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
        }
    }

    public function obtenerVinculacion()
    {
        return $this->matriculaRepository->obtenerVinculacion(['usuario']); 
    }
    
    public function index_aprobacion_matricula()
    {
        
        $id = auth()->user()->id;
        $dataUser = User::with('tiposPersona')->find($id);
        $tipo_Persona = $dataUser->tiposPersona->where('i_fk_id_modulo',Configuracion::MODULO_ADMINISTRADOR)->pluck('vc_tipo', 'i_pk_id')->toArray();

        $data=[
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'registros' =>  [],
            'tipo_persona' =>$tipo_Persona,
            'id_grado' =>null,
            'id_vigencia' =>null,
        ];
       
        return view('material.sections.matricula.aprobacionMatricula',$data);
    }

    public function aprobarMatricula(Request $request)
    {

        $id = auth()->user()->id;
        $dataUser = User::with('tiposPersona')->find($id);
        $tipo_Persona = $dataUser->tiposPersona->where('i_fk_id_modulo',Configuracion::MODULO_ADMINISTRADOR)->pluck('vc_tipo', 'i_pk_id')->toArray();

        $registros  =  $this->matriculaRepository->obtenerMatriculasAprobacion($request['i_fk_grado'],$request['i_fk_years'],['usuario','grados','vigencia','usuarioAccion']);
       
        $data=[  
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'registros' => $registros,
            'tipo_persona' =>$tipo_Persona,
            'id_grado' =>$request['i_fk_grado'],
            'id_vigencia' =>$request['i_fk_years'],    
                
        ];
        return view('material.sections.matricula.aprobacionMatricula',$data);
    }

    public function registro_aprobacion_matricula(Request $request)
    {
        
        $id = auth()->user()->id;
        $dataUser = User::with('tiposPersona')->find($id);
        $tipo_Persona = $dataUser->tiposPersona->where('i_fk_id_modulo',Configuracion::MODULO_ADMINISTRADOR)->pluck('vc_tipo', 'i_pk_id')->toArray();
     
        $proceso = $this->matriculaRepository->registro_aprobacion_matricula($request->all(),[]);
        $registros  =  $this->matriculaRepository->obtenerMatriculasAprobacion($request['i_fk_grado'],$request['i_fk_years'],['usuario','grados','vigencia','usuarioAccion']);

        $data=[  
            'grados'       =>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'years'        =>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'registros'    => $registros,
            'tipo_persona' =>$tipo_Persona,
            'id_grado'     =>$request['i_fk_grado'],
            'id_vigencia'  =>$request['i_fk_years'],
            'proceso'      => $proceso,
            'mensaje_aprobacion' =>Configuracion::estado_aprobacion_string($request['i_estado_aprobacion_registrar'])." - ".Auth()->user()->full_name." - Plan Anual: ".$request['tx_observacion_estado_aprobacion']." ".date("Y-m-d H:i:s"),   
                
        ];
        
        return $data;
    }

    public function envioRevision(Request $request, $id)
    {
        return $this->matriculaRepository->envioRevision($id); 
    }

    public function pdf_matricula(Request $request){
        
            $datos=$this->matriculaRepository->obtener($request['id_matricula_revision']); 
            $view =  view('material.sections.matricula.pdf.matricula',$datos)->render();
            //return $view;
            //exit();
            //dd($datos->vc_codigo_matricula);
            $pdf = PDF::loadHTML($view);
            return $pdf->setPaper('folio', 'portrait')->download($datos->vc_codigo_matricula.".pdf");

    }


}
