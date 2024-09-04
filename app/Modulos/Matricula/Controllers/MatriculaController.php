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
use App\Modulos\Parametro\Repository\ParametroRepository;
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

    public function __construct(MatriculaInterface $matriculaRepository,MatriculaDatosInterface $matriculaDatosRepository, ParametroRepository $configuracion, UsuarioInterface $usuarioRepository ){
        $this->matriculaRepository=$matriculaRepository;
        $this->matriculaDatosRepository=$matriculaDatosRepository;
        $this->parametrosRepository=$configuracion;
        $this->usuarioRepository=$usuarioRepository;
    }  


	public function inicio($cod_metricula2)
    {
        
        $cod_metricula =1;
        if( $cod_metricula2 &&  is_string($cod_metricula2)  &&  $cod_metricula2!='1' ){

            

            $cod_metricula = $this->matriculaRepository->obtenerMisMatriculaCodigo($cod_metricula2);
           
        }
        $matricula = ($cod_metricula>=1)?$this->matriculaRepository->obtener($cod_metricula):null;
        

        $id =Auth::id();
        $datosMatricula = $this->matriculaDatosRepository->obtenerPorMatricula($cod_metricula);
        $matriculaDatosAcademicos = $this->matriculaDatosRepository->obtenerPorMatriculaAcademica($cod_metricula,['grados']);
        $matriculaDatosAdicional  = $this->matriculaDatosRepository->obtenerPorMatriculaAdicional($cod_metricula,[]);

        $datosMatriculaPasda = null;
        $matriculaDatosAcademicosPasada = null;
        $matriculaDatosAdicionalPasada = null;
        $municipio_resi    =  null;
        $municipio_naci    =  null;
        $municipio_expul   =  null;
        $municipio_expedi  =  null;
        $municipio_exp_1   =  [];
        $municipio_exp_2  =  [];
        
        if(!$datosMatricula   && $matricula){

            $matriculasPasadas = $this->matriculaRepository->obtenerMisMatriculas($id)->where('vc_numero_documento',$matricula->vc_numero_documento)->firstWhere('i_pk_id', '!=', $cod_metricula);
            if($matriculasPasadas){
                $datosMatriculaPasda = $this->matriculaDatosRepository->obtenerPorMatricula($matriculasPasadas->i_pk_id);
            }

                $municipio_resi    =  ($datosMatriculaPasda)? $this->parametrosRepository->obtenerPorPadre( $datosMatriculaPasda->i_fk_departamento_resi)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray():[];
                $municipio_naci    =  ($datosMatriculaPasda)? $this->parametrosRepository->obtenerPorPadre( $datosMatriculaPasda->i_fk_departamento_naci)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray():[];
                $municipio_expul   =  ($datosMatriculaPasda)? $this->parametrosRepository->obtenerPorPadre( $datosMatriculaPasda->i_fk_departamento_expul)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray():[];
                $municipio_expedi  =  ($datosMatriculaPasda)? $this->parametrosRepository->obtenerPorPadre( $datosMatriculaPasda->i_fk_departamento)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray():[];  
        }

        
        if(count($matriculaDatosAcademicos)==0   && $matricula){

            $matriculasPasadas = $this->matriculaRepository->obtenerMisMatriculas($id)->where('vc_numero_documento',$matricula->vc_numero_documento)->firstWhere('i_pk_id', '!=', $cod_metricula);
            if($matriculasPasadas){
                $matriculaDatosAcademicosPasada =  $this->matriculaDatosRepository->obtenerPorMatriculaAcademica($matriculasPasadas->i_pk_id,['grados']) ;
            }

        }

        if(!$matriculaDatosAdicional   &&  $matricula){

            $matriculasPasadas = $this->matriculaRepository->obtenerMisMatriculas($id)->where('vc_numero_documento',$matricula->vc_numero_documento)->firstWhere('i_pk_id', '!=', $cod_metricula);
            if($matriculasPasadas){
                $matriculaDatosAdicionalPasada =  $this->matriculaDatosRepository->obtenerPorMatriculaAdicional($matriculasPasadas->i_pk_id) ;
                $municipio_exp_1    =  ($matriculaDatosAdicionalPasada)? $this->parametrosRepository->obtenerPorPadre( $matriculaDatosAdicionalPasada->i_fk_departamento_f1)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray():[];
                $municipio_exp_2    =  ($matriculaDatosAdicionalPasada)? $this->parametrosRepository->obtenerPorPadre( $matriculaDatosAdicionalPasada->i_fk_departamento_f2)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray():[];
                
            }

        }

        if($datosMatricula){
            
            $municipio_resi   = $datosMatricula->i_fk_departamento_resi ? 
            $this->parametrosRepository->obtenerPorPadre($datosMatricula->i_fk_departamento_resi)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray() : [];
        $municipio_naci   = $datosMatricula->i_fk_departamento_naci ? 
            $this->parametrosRepository->obtenerPorPadre($datosMatricula->i_fk_departamento_naci)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray() : [];
        $municipio_expul  = $datosMatricula->i_fk_departamento_expul ? 
            $this->parametrosRepository->obtenerPorPadre($datosMatricula->i_fk_departamento_expul)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray() : [];
        $municipio_expedi = $datosMatricula->i_fk_departamento ? 
            $this->parametrosRepository->obtenerPorPadre($datosMatricula->i_fk_departamento)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray() : [];
          
        }
      
        
        if($matriculaDatosAdicional){
            $municipio_exp_1    =  ($matriculaDatosAdicional)? $this->parametrosRepository->obtenerPorPadre( $matriculaDatosAdicional->i_fk_municipio_f1)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray():[];
            $municipio_exp_2    =  ($matriculaDatosAdicional)? $this->parametrosRepository->obtenerPorPadre( $matriculaDatosAdicional->i_fk_municipio_f2)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray():[];
        }
       
        $data = [
            'matriculas'=>$this->matriculaRepository->obtenerMisMatriculas($id),
            'matricula'=>$matricula,
            'matriculaDatos'=>($datosMatricula)?$datosMatricula:null,
            'matriculaDatosPasada'=>($datosMatriculaPasda)?$datosMatriculaPasda:null,
            'matriculaDatosAcademicos'=>$matriculaDatosAcademicos,
            'matriculaDatosAcademicosPasada'=>$matriculaDatosAcademicosPasada,
            'matriculaDatosAdicional'=>$matriculaDatosAdicional,
            'matriculaDatosAdicionalPasada'=>$matriculaDatosAdicionalPasada,
            'matriculaDatosDocumentos'=>($cod_metricula>1)?$this->matriculaDatosRepository->obtenerPorMatriculaDocumentos($cod_metricula,[]):null,
            'areas'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_AREAS),
            'tipoDocumentos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_TIPO_DOCUMENTO),
            'ciudades'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_CIUDAD),
            'generos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GENERO),
            'etnias'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_ETNIA),
            'eps'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_EPS),
            'departamentos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_DEPARTAMENTO),
            'municipio_resi' =>  $municipio_resi,
            'municipio_naci' =>  $municipio_naci,
            'municipio_expul' =>  $municipio_expul,
            'municipio_expedi' =>  $municipio_expedi,
            'municipio_exp_1' =>  $municipio_exp_1,
            'municipio_exp_2' =>  $municipio_exp_2,
            'tipo_sangre'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_TIPO_SANGRE),
            'tipo_institucion'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_TIPO_INSTITUCION),
            'limitaciones'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_LIMITACIONES),
            'capacidades'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_CAPACIDADES),
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'situacion_academica'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_SITUACION_ACADEMICA),
            'revision'=>false
            
        ];


        return view('material.sections.matricula.index',$data);
    }


    public function inicio_consulta($cod_metricula2)
    {
        
        $cod_metricula =1;
        $matriculaDatosAdicional = null;
        $matriculaDatosAcademicosPasada = null;
        $municipio_exp_1   =  [];
        $municipio_exp_2  =  [];
        $municipio_resi    =  null;
        $municipio_naci    =  null;
        $municipio_expul   = [];
        $municipio_expedi  =  [];
       
       

    

        if($cod_metricula2 && is_string($cod_metricula2) ){
            $cod_metricula = $this->matriculaRepository->obtenerMisMatriculaCodigo($cod_metricula2);
            $matriculaDatosAdicional  = $this->matriculaDatosRepository->obtenerPorMatriculaAdicional($cod_metricula,[]);
        }


        if($matriculaDatosAdicional){
            $municipio_exp_1    =  ($matriculaDatosAdicional)? $this->parametrosRepository->obtenerPorPadre( $matriculaDatosAdicional->i_fk_municipio_f1)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray():[];
            $municipio_exp_2    =  ($matriculaDatosAdicional)? $this->parametrosRepository->obtenerPorPadre( $matriculaDatosAdicional->i_fk_municipio_f2)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray():[];
        }
        
        $id =Auth::id();
        $datosMatricula = $this->matriculaDatosRepository->obtenerPorMatricula($cod_metricula);
        $data = [
            'matriculas'=>$this->matriculaRepository->obtenerMisMatriculas($id),
            'matricula'=>($cod_metricula>1)?$this->matriculaRepository->obtener($cod_metricula):null,
            'matriculaDatos'=>($cod_metricula>1)?$this->matriculaDatosRepository->obtenerPorMatricula($cod_metricula):null,
            'matriculaDatosAcademicos'=>($cod_metricula>1)?$this->matriculaDatosRepository->obtenerPorMatriculaAcademica($cod_metricula,['grados']):null,
            'matriculaDatosAdicional'=>($cod_metricula>1)?$this->matriculaDatosRepository->obtenerPorMatriculaAdicional($cod_metricula,[]):null,
            'matriculaDatosDocumentos'=>($cod_metricula>1)?$this->matriculaDatosRepository->obtenerPorMatriculaDocumentos($cod_metricula,[]):null,
            'matriculaDatosAcademicosPasada'=>$matriculaDatosAcademicosPasada,
            'areas'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_AREAS),
            'tipoDocumentos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_TIPO_DOCUMENTO),
            'ciudades'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_CIUDAD),
            'generos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GENERO),
            'etnias'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_ETNIA),
            'eps'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_EPS),
            'departamentos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_DEPARTAMENTO),
            'municipio_resi' =>  ($datosMatricula)? $this->parametrosRepository->obtenerPorPadre( $datosMatricula->i_fk_departamento_resi)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray():[],
            'municipio_naci' =>  ($datosMatricula)? $this->parametrosRepository->obtenerPorPadre( $datosMatricula->i_fk_departamento_naci)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray():[],
            'municipio_expul' =>  ($datosMatricula)? $this->parametrosRepository->obtenerPorPadre( $datosMatricula->i_fk_departamento_expul)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray():[],
            'municipio_expedi' =>  ($datosMatricula)? $this->parametrosRepository->obtenerPorPadre( $datosMatricula->i_fk_departamento)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray():[],
            'municipio_exp_1' =>  $municipio_exp_1,
            'municipio_exp_2' =>  $municipio_exp_2,
            'tipo_sangre'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_TIPO_SANGRE),
            'tipo_institucion'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_TIPO_INSTITUCION),
            'limitaciones'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_LIMITACIONES),
            'capacidades'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_CAPACIDADES),
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'situacion_academica'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_SITUACION_ACADEMICA),
            'revision'=>true,
            
        ];
        // dd($data);
    
        return view('material.sections.matricula.index',$data);
    }

    public function vincularMatricula()
    {   
        //$usuarios = User::where('i_fk_area',Configuracion::ACUDIENTE)->get();
        
        $data =[
            'usuarios'=>$this->usuarioRepository->obtenerPorTipoUsuario(Configuracion::TIPO_ACUDIENTE)->pluck('full_name','id')->toArray(),
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'tipoDocumentos'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_TIPO_DOCUMENTO),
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
                ], 200);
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
                    'message'   => 'No se pudo Eliminar, ya que la matricula tiene datos registrados',
                ], 200);
            }
        }
    }

    public function obtenerVinculacion(Request $request, $anualizacion)
    {
        $anualizacion = $this->parametrosRepository->obtenerPorParametro(14)->where('vc_parametro_detalle',$anualizacion)->first();
        if($anualizacion)
        return $this->matriculaRepository->obtenerVinculacion($anualizacion->i_pk_id, ['usuario']); 
        else
        return [];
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
            'id_estado' =>null
        ];
       
        return view('material.sections.matricula.aprobacionMatricula',$data);
    }

    public function api_verificar_estado(Request $request,$id)
    {
       
            $matricula = $this->matriculaRepository->obtener($id);

            $matriculaDatos=($matricula)?$this->matriculaDatosRepository->obtenerPorMatricula($id):null;
            $matriculaDatosAdicional=($matricula)?$this->matriculaDatosRepository->obtenerPorMatriculaAdicional($id,[]):null;
            $matriculaDatosDocumentos=($matricula)?$this->matriculaDatosRepository->obtenerPorMatriculaDocumentos($id,[]):null;
        
            if($matriculaDatosDocumentos && isset($matriculaDatos->vc_num_documento) && $matriculaDatosAdicional) 
            return response()->json(array('status' => 'ok'));
            else
            return response()->json(array('status' => 'error'));

    }

    public function aprobarMatricula(Request $request)
    {
        // dd($request->all());
        $id = auth()->user()->id;
        $dataUser = User::with('tiposPersona')->find($id);
        $tipo_Persona = $dataUser->tiposPersona->where('i_fk_id_modulo',Configuracion::MODULO_ADMINISTRADOR)->pluck('vc_tipo', 'i_pk_id')->toArray();

        $registros  =  $this->matriculaRepository->obtenerMatriculasAprobacion($request['i_fk_grado'],$request['i_fk_years'],$request['i_fk_estado'],['usuario','grados','vigencia','usuarioAccion','matriculaDatos','matriculaDatosAcademicos','matriculaDatosAdicionales','matriculaDatosDocumentos','entrevista']);
       
        $data=[  
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'registros' => $registros,
            'tipo_persona' =>$tipo_Persona,
            'id_grado' =>$request['i_fk_grado'],
            'id_vigencia' =>$request['i_fk_years'],
            'id_estado' =>$request['i_fk_estado']
                
        ];
        return view('material.sections.matricula.aprobacionMatricula',$data);
    }

    public function registro_aprobacion_matricula(Request $request)
    {
        
        $id = auth()->user()->id;
        $dataUser = User::with('tiposPersona')->find($id);
        $tipo_Persona = $dataUser->tiposPersona->where('i_fk_id_modulo',Configuracion::MODULO_ADMINISTRADOR)->pluck('vc_tipo', 'i_pk_id')->toArray(); 
        $proceso = $this->matriculaRepository->registro_aprobacion_matricula($request->all(),[]);
        $obser='';
        
        if (!is_null($proceso)) {
            $porcionesObservaciones = explode("\n", $proceso->tx_observacion);
            foreach($porcionesObservaciones as $observacion){
                $obser=$obser.'<li> '.$observacion.'</li>';
            }
        }

        $data=[  
            'grados'       =>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'years'        =>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'tipo_persona' =>$tipo_Persona,
            'id_grado'     =>$request['i_fk_grado'],
            'id_vigencia'  =>$request['i_fk_years'],
            'id_estado' =>$request['i_fk_estado'],
            'proceso'      => $proceso,
            'mensaje_aprobacion' =>$obser,   
                
        ];
        
        return $data;
    }

    public function envioRevision(Request $request, $id)
    {
        return $this->matriculaRepository->envioRevision($id); 
    }

    public function pdf_matricula(Request $request){
        
            $datos=$this->matriculaRepository->obtener($request['id_matricula_revision'],['matriculaDatos.departamento', 'matriculaDatos.etnia','matriculaDatosAcademicos','matriculaDatosAdicionales']); 
            $datosComple = [
                'capacidades'=>($datos->matriculaDatosAdicionales->i_capacidades)?Configuracion::obtenerParametros(json_decode($datos->matriculaDatosAdicionales->i_capacidades)):'',
                'limitaciones'=>($datos->matriculaDatosAdicionales->i_limitaciones)?Configuracion::obtenerParametros(json_decode($datos->matriculaDatosAdicionales->i_limitaciones)):'',
            ];
            $view =  view('material.sections.matricula.pdf.matricula',['data'=>$datos, 'datosComple'=>$datosComple])->render();
            //dd($datos);
            //return $view;
            //exit();
            $pdf = PDF::loadHTML($view);
            return $pdf->download($datos->vc_codigo_matricula.".pdf");

    }

    public function entrevistas()
    {   
        return view('material.sections.matricula.indexEntrevistas');
    }

    public function dataEntrevistas(Request $request)
    {   
        return $this->matriculaRepository->dataEntrevistas($request->all());
    }

    public function crearEntrevista(Request $request)
    {   
        
        if ($request['idEntrevista'] != 0) {
            return $this->matriculaRepository->actualizarEntrevista($request->all(),$request['idEntrevista']);
        }else{
            return $this->matriculaRepository->crearEntrevista($request->all());
        }
        
    }

    public function entrevistas_estado()
    {   

        $id =Auth::id();
        $data = [
            'matriculas'=>$this->matriculaRepository->obtenerMisMatriculas($id)->where('i_entrevista','>',0),            
        ];
        
        return view('material.sections.matricula.indexEstadoEntrevistas',$data);
    }

    public function getEntrevista(Request $request)
    {   
        return $this->matriculaRepository->getEntrevista($request->all());
    }


}
