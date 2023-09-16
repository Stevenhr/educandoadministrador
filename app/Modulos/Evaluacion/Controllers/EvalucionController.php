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
use Illuminate\Support\Carbon;
use App\Modulos\Nota\Nota;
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

        $vigenciaActual = Configuracion::VIGENCIA_ACTUAL;

        foreach ($asignaturadocentegrupo as $key => $asignaturaGrupo) {
            $grupos->push(GrupoAcademico::where('i_pk_id' , $asignaturaGrupo->i_fk_id_grupo)->where('vc_year',$vigenciaActual)->first());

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

    	$trabajos = Trabajo::with('tipo')->where('i_fk_id_grupo' , $request['grupo'])
                    ->where('i_fk_id_asignatura' , $request['asignatura'])
                    ->wherehas('tipo',function($query)  {
                        $query->where('vc_codigo_interno','SSa'); 
                    })
                    ->get();

        return response()->json([
            'trabajos' => $trabajos
        ]);
    }

    public function obtenerTrabajoEspecifico(Request $request)
    {
    	$trabajo =Trabajo::with('asignatura','grupo')->find($request['trabajo']);
        $evaluacionTemp = Evaluacion::where('i_fk_id_trabajo' , $trabajo->i_pk_id)->orderBy('i_pk_id', 'desc')->with('trabajo')->first();
        if($evaluacionTemp){
            $evaluacionTemp->preguntas = Pregunta::where('i_fk_id_evaluacion' , $evaluacionTemp->i_pk_id)->get();
            if($evaluacionTemp->preguntas != null){
             foreach ($evaluacionTemp->preguntas as $key => $pregunta) {
                 $pregunta->opciones = OpcionPregunta:: where('i_fk_id_pregunta' , $pregunta->i_pk_id)->get();
             }
            }
        }
         
        return response()->json([
            'trabajo' => $trabajo,
            'evaluacion' => $evaluacionTemp,
        ]);
    }

    public function eliminarPreguntaEspecifico(Request $request)
    {
    	
            $pregunta = Pregunta::find($request['idpregunta']);
            $pregunta->delete();     
         
        return response()->json([
            'pregunta' => $pregunta,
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
		if($request['idEvaluacion'] == 0)
		$evaluacion = new Evaluacion;
        else
		$evaluacion = Evaluacion::find($request['idEvaluacion']);

		$evaluacion->i_fk_id_trabajo =$request['idTrabajo'];
		$evaluacion->tx_descripcion =  preg_replace('/[^a-zA-Z0-9\s+*-<>%]/', '', $request['descripcion'] );
		$evaluacion->dt_fecha =$request['fecha'];
		$evaluacion->t_hora_inicio =$request['hora_inicio'];
		$evaluacion->t_hora_fin =$request['hora_fin'];
		$evaluacion->i_user_accion=auth()->user()->id;

		    if($evaluacion->save()){
		  	  	$bandera=true;
		  	  }else{
		  	  	$bandera=false;
		  	  }
		//$evaluaciones= Evaluacion::all();
		$evaluacionCreada=$evaluacion;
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

        foreach ($evaluacion->preguntas as $key => $pregunta) {
            # code...
            if($request['radio-'.$key]){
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

    public function inicio_evaluacion_estudiante()
    {  
        $id_estudiante=auth()->user()->id;
        $grupo = DB::table('tbl_grupo_usuario')->where('i_fk_id_usuario' ,$id_estudiante)->
        where('deleted_at' , null)->first(['i_fk_id_grupo']);
        //dd($grupo->i_fk_id_grupo);
        $trabajos = Trabajo::where('i_fk_id_grupo' ,$grupo->i_fk_id_grupo)->with('asignatura')->get(['i_pk_id']);
        //sdd($trabajos);
        $evaluaciones = collect([]);
        foreach ($trabajos as $key => $trabajo) {
            $evaluacionTemp = Evaluacion::where('i_fk_id_trabajo' , $trabajo->i_pk_id)->with('trabajo')->get();
            if($evaluacionTemp != null){

                foreach ($evaluacionTemp as $key => $evaluacion) {
                    setlocale(LC_TIME,'es_ES');

                    $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
                    $dias = array("Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo");
                    $fecha = Carbon::parse($evaluacion->dt_fecha);
                    $mes = $meses[($fecha->format('n')) - 1];
                    $dia = $dias[($fecha->format('N')) - 1];
    
                   $evaluacion->fecha = $dia.' '.$fecha->format('d') . ' de ' . $mes . ' de ' . $fecha->format('Y');
                   $evaluacionRespondida= DB::table('tbl_calificacion_evaluaciones')->where('i_fk_id_evaluacion' , $evaluacion->i_pk_id)->where('i_fk_id_estudiante' ,$id_estudiante )->where('deleted_at' , null)->first();

                     if($evaluacionRespondida != null){
                        $nota = Nota::where('i_pk_id' , $evaluacionRespondida->i_fk_id_nota)->first(['i_calificacion']);
                        $evaluacion->estado = 'Respondida' ;
                        $evaluacion->nota =$nota->i_calificacion;
                     }else{
                        $evaluacion->estado = 'No respondida' ;
                        $evaluacion->nota =0;

                     }
                    

                    $evaluaciones->push($evaluacion);
                }
            }
        }
       
        foreach ($evaluaciones as $key => $evaluacion) {
           $evaluacion->preguntas = Pregunta::where('i_fk_id_evaluacion' , $evaluacion->i_pk_id)->get();
           if($evaluacion->preguntas != null){
            foreach ($evaluacion->preguntas as $key => $pregunta) {
                $pregunta->opciones = OpcionPregunta:: where('i_fk_id_pregunta' , $pregunta->i_pk_id)->get();
            }
           }
        }

       
        $data = [
            'estudiante'=>$id_estudiante,
            'evaluaciones'=>$evaluaciones->sortByDesc('dt_fecha'),
            
        ]; 

        dd($data);
        return view("material.sections.gestor-evaluacion.gestor-evaluacion-estudiantes" , $data);
    }


        public function guardarEvaluacionEstudiante(Request $request){
        
        $evaluacion = Evaluacion::find($request['id_evaluacion']);
        $calificacion =0.0;
        $contador = 0.0;
        $respuestas = '';
        $bandera=true;
        $recuentoCalificacion =0.0;


        $preguntas = Pregunta::where('i_fk_id_evaluacion' ,$request['id_evaluacion'] )->get();
        foreach ($preguntas as $key => $pregunta) {
            $contador = $contador +1;
            $opciones = OpcionPregunta:: where('i_fk_id_pregunta' , $pregunta->i_pk_id)->get();
            foreach ($opciones as $key => $opcion) {
                 if($request['radioMulti-'.$pregunta->i_pk_id]){
                    
                    if($opcion->i_pk_id ==  $request['radioMulti-'.$pregunta->i_pk_id] ){

                        if($opcion->i_clasificacion == 1){
                             $calificacion = $calificacion +1;
                             if($respuestas === ''){
                            $respuestas = 'Correcta'.',';
                            }else{
                            $respuestas = $respuestas.'Correcta'.',';
                        
                        
                            }

                        }else{
                            if($respuestas === ''){
                            $respuestas = 'Incorrecta'.',';
                            }else{
                            $respuestas = $respuestas.'Incorrecta'.',';
                        
                        
                            }

                        }


                        
                        
                    }

                    
                }else{

                    if($opcion->i_clasificacion == $request['radio-'.$pregunta->i_pk_id.'#'.$opcion->i_pk_id] ){

                        $calificacion = $calificacion +1;
                        if($respuestas === ''){
                            $respuestas = 'Correcta'.',';
                        }else{
                            $respuestas = $respuestas.'Correcta'.',';
                        
                        
                        }
                        
                    }else{
                        if($respuestas === ''){
                            $respuestas = 'Incorrecta'.',';
                        }else{
                            $respuestas = $respuestas.'Incorrecta'.',';
                        
                        
                        }

                    }

                    
                         
                 }
             
            }
            
        }

        if($calificacion == 0.0 && $contador >1){

           $calificacion = 1; 
        }
       
        $recuentoCalificacion =$calificacion * 5 / $contador;
        
        
        $nota = new Nota() ;
        $nota->i_fk_id_usu_estudiante = auth()->user()->id;
        $nota->i_fk_id_trabajo =$evaluacion->i_fk_id_trabajo;
        $nota->i_calificacion = $recuentoCalificacion;

        if($nota->save()){
                $bandera=true;
              }else{
                $bandera=false;
              }

        DB::table('tbl_calificacion_evaluaciones')->insert(
            ['i_fk_id_evaluacion' => $request['id_evaluacion'], 'i_fk_id_estudiante' => auth()->user()->id , 'tx_respuestas_estudiante' => $respuestas , 'i_fk_id_nota'=>$nota->i_pk_id]
        );
      
        if ($bandera == true) {
              $mensajes = [
                     'message'=>'Exito en la operacion',
                        'title'=>'La  nota de la evaluacion es :'.$recuentoCalificacion.' , acertaste '. $calificacion. ' de '.$contador.' preguntas .',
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


    public function registroImg(Request $request)
    {
        $path = $request->file('photo');
		$type = pathinfo($path, PATHINFO_EXTENSION);
		$datImg = file_get_contents($path);
		$base64 = 'data:image/' . $type . ';base64,' . base64_encode($datImg);
		
		$pregunta = Pregunta::find($request['id_pregunta']);
		if($pregunta){

            $pregunta['vc_imagen_foto'] = $base64;
			$pregunta->save();

		}
        
        return response()->json(['success'=>$pregunta]); 
    }


}
