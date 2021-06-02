<?php

namespace App\Modulos\Evaluacion\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use App\Modulos\Asignatura\Asignatura;
use Illuminate\Support\Facades\DB;
use App\Modulos\Trabajo\Trabajo;
use educando\usuario\Repository\ParametroDetalleRepository;
use App\Modulos\Configuracion\Configuracion;
use educando\usuario\Parametro;
use educando\usuario\ParametroDetalles;
use App\Modulos\Evaluacion\Evaluacion;
use App\Modulos\Evaluacion\Pregunta;
use App\Modulos\Evaluacion\OpcionPregunta;
class EvalucionController extends Controller
{


	protected $parametroRepository;

    public function __construct( ParametroDetalleRepository $configuracion ){
        $this->parametrosRepository=$configuracion;

    }
    public function inicio_evaluacion()
    {  
    	$id_docente=auth()->user()->id;
        $asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$id_docente)->where('deleted_at' , null)->get();
        $grupos =collect([]);

        foreach ($asignaturadocentegrupo as $key => $asignaturaGrupo) {
            $grupos->push(GrupoAcademico::where('i_pk_id' , $asignaturaGrupo->i_fk_id_grupo)->first());

        } 
 
        $data = [
        	'docente'=>$id_docente,
            'grupos'=>$grupos->unique()->sortBy('vc_grupo')->pluck('vc_grupo' , 'i_pk_id')->toArray(),
            'tiposPregunta'=> $this->parametrosRepository->obtenerParametro(Configuracion::TIPO_PREGUNTA),
        ]; 
        return view("material.sections.gestor-evaluacion.gestor-evaluaciones", $data);
    }



    public function obtenerAsignaturasGrupo(Request $request)
    {

    	$grupo=GrupoAcademico::where('i_pk_id',$request['grupo'])->first();

    	$asignaturasGrupoDocente=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente', $request['docente'])->where('i_fk_id_grupo',$grupo->i_pk_id)->where('deleted_at' , null)->get();
    	$asignaturas = collect([]);
    	foreach ($asignaturasGrupoDocente as $key => $asignaturaGrupo) {
    		$asignaturas->push(Asignatura::where('i_pk_id' ,$asignaturaGrupo->i_fk_id_asignatura )->first());
    	}

        return response()->json([
            'asignaturas' => $asignaturas
        ]);
    }


    public function obtenerTrabajos(Request $request)
    {

    	$trabajos =Trabajo::where('i_fk_id_grupo' , $request['grupo'])->where('i_fk_id_asignatura' , $request['asignatura'])->get();
        return response()->json([
            'trabajos' => $trabajos
        ]);
    }

    public function obtenerTrabajoEspecifico(Request $request)
    {
    	$trabajo =Trabajo::find($request['trabajo']);
        return response()->json([
            'trabajo' => $trabajo
        ]);
    }

    public function obtenerTiposPregunta(Request $request)
    {

    	$tiposPregunta= ParametroDetalles::where('i_fk_id_parametro',Configuracion::TIPO_PREGUNTA) 
                ->where('i_estado',1)->get();
    	return response()->json($tiposPregunta);

    }


    	public function crearEvaluacion(Request $request)
	{
		
		$evaluacion = new Evaluacion;
		$evaluacion->i_fk_id_trabajo =$request['idTrabajo'];
		$evaluacion->tx_descripcion =$request['descripcion'];
		$evaluacion->dt_fecha =$request['fecha'];
		$evaluacion->t_hora_inicio =$request['hora_inicio'];
		$evaluacion->t_hora_fin =$request['hora_fin'];
		$evaluacion->i_user_accion=auth()->user()->id;

		 if($evaluacion->save()){
		  	  	$bandera=true;
		  	  }else{
		  	  	$bandera=false;
		  	  }
		$evaluaciones= Evaluacion::all();
		$evaluacionCreada=$evaluaciones->last();
		$bandera=true;
		for ($i=1; $i <= $request['contadorPreguntas'] ; $i++) { 
          if($request['descripcionPregunta-'.$i]){
            $preguntaTemp=new Pregunta();
          $preguntaTemp->i_fk_id_evaluacion =$evaluacionCreada->i_pk_id;
          $preguntaTemp->tx_pregunta =$request['descripcionPregunta-'.$i];
          //$preguntaTemp->tx_descripcion =$request['descripcionPregunta-'.$i];
          //$preguntaTemp->i_fk_id_tipo =$request['tipoPregunta-'.$i];
          $preguntaTemp->i_estado =1;
          if($preguntaTemp->save()){
                $bandera=true;
              }else{
                $bandera=false;
              }
          $preguntas= Pregunta::all();
          $preguntaCreada=$preguntas->last();
          for ($j=1; $j <= $request['contadorOpciones']  ; $j++) { 

            if($request['opcion-'.$i.'#'.$j]){
              $opcionTemp=new OpcionPregunta();
              $opcionTemp->i_fk_id_pregunta=$preguntaCreada->i_pk_id;
              if($request['opcion-'.$i.'#'.$j] == '.'){
                $opcionTemp->tx_descripcion=null;
              }else{
                $opcionTemp->tx_descripcion=isset($request['opcion-'.$i.'#'.$j]) ? $request['opcion-'.$i.'#'.$j] : null;
              }
              
              if($request['radioMulti-'.$i]){
                $opcionTemp->i_clasificacion= $this->comparacionRadioMultiple($request['radioMulti-'.$i] , $j);
              }else{
                 $opcionTemp->i_clasificacion=$request['radio-'.$i.'#'.$j];
              }
             
              $opcionTemp->i_estado=1;  
              if($opcionTemp->save()){
                $bandera=true;
              }else{
                $bandera=false;
              }
            }


          } 
          }
		 

		}



		if ($bandera == true) {
              $mensajes = [
                     'message'=>'Exito en la operacion',
                        'title'=>'Datos creados correctamente',
                        'type'=>'success'
                             ];

                   
            
             } else {
                    $mensajes = [
                    'message'=>'Ocurrio un problema al crear los datos ',
                    'title'=>'Lo sentimos',
                    'type'=>'error'
                     ];
                  
           
             }
  
        return $mensajes;
    }
    public function comparacionRadioMultiple($radio  , $opcion){
        if(intval($radio) == $opcion ){
            return 1;
        }else{
            return 0;
        }
    }

}
