<?php

namespace App\Modulos\Sedimo\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use App\Modulos\Sedimo\Sedimo;
use educando\usuario\User;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Estado\Estado;
use educando\usuario\Repository\ParametroDetalleRepository;

class SedimoController extends Controller
{


    public function __construct(ParametroDetalleRepository $configuracion){
     $this->parametrosRepository=$configuracion;
    }

    public function inicio_sedimo_director()
    {

        $vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;
        $id_director=auth()->user()->id;

        $gruposDirector=GrupoAcademico::where('i_fk_id_user_director', $id_director)->where('vc_year', $vigenciaActual)->where('deleted_at' , null)->get();
        
        $data = [
            'grupos'=>$gruposDirector->unique()->pluck('vc_grupo' , 'i_pk_id')->toArray(),
            'modulos'=> $this->parametrosRepository->obtenerParametro(Estado::MODULOS)

        ]; 
        
        return view("material.sections.sedimo.inicio_sedimo_director",$data);
    }


    public function inicio_sedimo_acudiente()
    {
        $acudiente=auth()->user()->id;
                $aprobacionMatricula = Configuracion::APROBADOMATRICULA;
                $matriculasAcudiente = Matricula::where('i_fk_id_user',$acudiente)
                ->where('i_estado', $aprobacionMatricula)
                ->with('matriculaDatos')->get();

                $Estudiantes=collect([]);
                foreach ($matriculasAcudiente as $key => $matricula) {
                    $matricula->usuario =User::where('id' , $matricula->i_fk_user_estudiante)->first();
                    if($matricula->usuario != null){
                        $Estudiantes->push($matricula->usuario);
                    }
                }
                $idprimerEstudiante=0;
                foreach ($Estudiantes as $key => $estudiante) {
                    if($key === 0){
                        $idprimerEstudiante =$estudiante->id ;
                    }
                }
                $data=[
                    'estudiantes' =>$Estudiantes,
                    'idprimerEstudiante'=>$idprimerEstudiante
                ];

        return view("material.sections.sedimo.inicio_sedimo_acudiente",$data);
    }


    public function obtener_tabla_sedimo_director(Request $request) {
            
            $vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;
        	$director=auth()->user()->id;
			$estudiantes = DB::table('tbl_grupo_usuario')->where('i_fk_id_grupo' , $request['idGrupo'])->where('deleted_at',null)->get();
			foreach ($estudiantes as $key => $estudiante) {
			 $estudiante->usuario=User::where('id' , $estudiante->i_fk_id_usuario)->first();
			 $estudiante->fecha =$request->fecha;
			 $estudiante->sedimo = Sedimo::where('dt_fecha',$request->fecha)
                                            ->where('i_fk_id_estudiante' ,$estudiante->i_fk_id_usuario )
                                            ->where('i_fk_id_grupo' , $request->idGrupo)
                                            ->where('i_vigengia', $vigenciaActual)
                                            ->where('deleted_at', null)
                                            ->first();
			}
            
         return Datatables::of($estudiantes->sortBy('i_pk_id'))
            ->addColumn('fecha', function ($row ) {
                return isset($row->fecha)? $row->fecha
                :'Sin fecha';
            })
            ->addColumn('estudiante', function ($row) {
                return isset($row->usuario) ? $row->usuario->FullApellidos :'sin nombre';
            })
            ->addColumn('calificacion', function ($row) {

          $sedimo = isset($row->sedimo) ?$row->sedimo->tx_puntaje :'';

          	$calificacion='
          		
				'.$this->retornar_scores($row->usuario->id , $sedimo , 'enabled').'
				

				';
				return $calificacion;
		
                
            })
            ->addColumn('observacionDocente', function ($row) {
            	$tx_observacion=isset($row->sedimo) ? $row->sedimo->tx_observacion_docente : null;

            	    if($tx_observacion === null){
            		 $observacion ='
   						<div class="col-xs-12">
   						<textarea id="o'.$row->usuario->id.'" name="o'.$row->usuario->id.'" value="0"rows="3" cols="23"></textarea>
   						</div>
                	       
                        ';
                 return $observacion;
            	}else{
            		 $observacion ='
   							<div class="col-xs-12">
   							 <textarea id="o'.$row->usuario->id.'" name="o'.$row->usuario->id.'" value="'.$tx_observacion.'" rows="3" cols="23">'.$tx_observacion.'</textarea> 
   						</div>
                	     
                        ';
                 return $observacion;

            	}
                  
            }) ->addColumn('nota', function ($row) {
                return isset($row->sedimo) ? $row->sedimo->d_nota :'Sin nota asignada';
            })
              ->addColumn('firmado', function ($row) {
                $confirmacion=isset ($row->sedimo) ? $row->sedimo->i_confirmacion :0;
              	if($confirmacion === 1 ){
              		$firmado ='<span class="label label-success">Visualizado</span>';
              	}else{
              		$firmado ='<span class="label label-default">Sin visualizar</span>';
              	}

              	return $firmado;
            })->rawColumns(['observacionDocente', 'calificacion' , 'firmado'])->make(true);
        
    }


    public function obtener_tabla_sedimo_acudiente(Request $request) {

        $vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;
        	    $acudiente=auth()->user()->id;
               // $sedimos=Sedimo::where('i_fk_id_estudiante' ,$request['estudiante'] )->where('deleted_at', null)->get();
                $sedimos=Sedimo::where('i_fk_id_estudiante' ,$request['estudiante'] )
                                        ->where('deleted_at', null)
                                        ->where('i_vigengia', $vigenciaActual)
                                        ->orderBy('dt_fecha', 'DESC')
            ->take(30)
            ->get();
            // dd($sedimos);
                foreach ($sedimos as $key => $sedimo) {
                    $sedimo->usuario=User::where('id' , $request['estudiante'])->first();
                }

			return Datatables::of($sedimos->sortBy('dt_fecha'))
            ->addColumn('fecha', function ($row ) {
                return isset($row->dt_fecha)? $row->dt_fecha
                :'Sin fecha';
            })
            ->addColumn('estudiante', function ($row) {

                return isset($row->usuario) ? $row->usuario->FullApellidos :'sin nombre';
            })
            ->addColumn('calificacion', function ($row) {

          $sedimo = $row->tx_puntaje;

            $calificacion='

                '.$this->retornar_scores($row->usuario->id , $sedimo , 'disabled').'


                ';
                return $calificacion;
        
                
            })
            ->addColumn('observacionDocente', function ($row) {
                $tx_observacion= $row->tx_observacion_docente;

                    if($tx_observacion === null){
                     $observacion ='
                        <div class="col-xs-12">
                        <textarea id="o'.$row->usuario->id.'" name="o'.$row->usuario->id.'" value="0"rows="3" cols="20" disabled></textarea>
                        </div>
                           
                        ';
                 return $observacion;
                }else{
                     $observacion ='
                            <div class="col-xs-12">
                             <textarea id="o'.$row->usuario->id.'" name="o'.$row->usuario->id.'" value="'.$tx_observacion.'" rows="3" cols="20" disabled>'.$tx_observacion.'</textarea> 
                        </div>
                         
                        ';
                 return $observacion;

                }
                  
            }) ->addColumn('nota', function ($row) {
                return $row->d_nota ;
            })
             ->addColumn('padreFamilia', function ($row) {
                $confirmacion=$row->i_confirmacion ;
                $fecha= $row->dt_fecha;
                $id=$row->i_pk_id ;
                $id_estudiante=$row->usuario->id;
                $data =[$fecha , $id ,$id_estudiante];
                $data_String= implode(',', $data);

                $estado=' <a role="button" href="" data-boton="' .$data_String. '" id="confirmacion-visualizacion' . $data_String. '" class = "btn green btn-outline btn-xs" data-target="#visualizacion_acudiente" title="Visualizado" ><i class="fa fa-eye"></i>Confirmar</a>';

                return $estado;
            })
              ->addColumn('firmado', function ($row) {
                $confirmacion= $row->i_confirmacion;
                if($confirmacion === 1 ){
                    $firmado ='<span class="label label-success">Visualizado</span>';
                }else{
                    $firmado ='<span class="label label-default">Sin visualizar</span>';
                }

                return $firmado;
            })->rawColumns(['observacionDocente', 'calificacion' , 'padreFamilia' , 'firmado'])->make(true);

        
    }



    public function retornar_scores($usuarioId ,$sedimo ,$estado_checkbox){
    	$scores ='';
    	if($sedimo !== ''){
    		$sedimo_dividido=explode(',' , $sedimo);

    		for($i=1 ;$i<13;$i++){
    			$bandera=0;
    			foreach ($sedimo_dividido as $key => $sedimo_comparar) {

	    			if(intval($sedimo_comparar) === $i){
	    				$bandera=$bandera+1;
	    				
	    				
	    			}
    			}


    			if($bandera >0){
    				$checked ='<input type="checkbox"  checked="checked" id="'.$i.'.'.$usuarioId.'" value="'.$this->valorScore($i).'_'.$usuarioId.'/'.$i.'" name="'.$i.'.'.$usuarioId.'" '.$estado_checkbox.'  data-target="#check" data-rel="'.$usuarioId.'" >';
    			}else{
    				$checked ='<input type="checkbox" id="'.$i.'.'.$usuarioId.'" value="'.$this->valorScore($i).'_'.$usuarioId.'/'.$i.'" name="'.$i.'.'.$usuarioId.'"  '.$estado_checkbox.' data-target="#check" data-rel="'.$usuarioId.'" >';
    			}

    		$scoreTemp ='	<div class="col-md-3  col-sm-4 col-xs-6 ">
											 <div class="mt-element-card">
				                                
				                                  
				                             
				                                 
				                                <div class="mt-card-item" style="width: 3.7rem; height:5rem">
  
				                                            <div class="mt-card-avatar" >
				                                                <img class="card-img-top img-fluid" width="35px"  height="40px" src="'.  asset('images/img_sedimo/SEDIMO_'.$i.'.png') .'"  alt="Imagen " />  
				                                             <div class="mt-card-item" style="width: 4.7rem; height:2rem">
				                                              <p>


				                                               &nbsp<small>'.$this->valorScore($i).'</small>
										                           		'.$checked.'
										                                <span></span>								                           
										                         </p>
										                         
				                                              
				                                             </div>



				                                            </div>

				                                </div>
				                             </div>
				                   
								</div>';

			$scores=$scores.''.$scoreTemp;



    	}
    		

    	}else{

    		for($i=1 ;$i<13;$i++){
    		$scoreTemp ='	<div class="col-md-3  col-sm-4 col-xs-6">
											 <div class="mt-element-card">
				                                <div class="mt-card-item" style="width: 3.7rem; height:5rem">
  
				                                            <div class="mt-card-avatar" >
				                                                <img class="card-img-top img-fluid" width="35px"  height="40px" src="'.  asset('images/img_sedimo/SEDIMO_'.$i.'.png') .'" alt="Imagen" />  
				                                             <div class="mt-card-item" style="width: 4.7rem; height:2rem">
				                                              <p>


				                                               &nbsp<small>'.$this->valorScore($i).'</small>
										                           		 <input type="checkbox" id="'.$i.'.'.$usuarioId.'" value="'.$this->valorScore($i).'_'.$usuarioId.'/'.$i.'" name="'.$i.'.'.$usuarioId.'" '.$estado_checkbox.'  data-target="#check" data-rel="'.$usuarioId.'" >
										                                <span></span>
										                          
										                           
										                         </p>   
				                                              
				                                             </div>
				                                            </div>

				                                </div>
				                             </div>
				                   
								</div>';

			$scores=$scores.''.$scoreTemp;

    	}

    	}
    	return $scores;
    }


    public function valorScore($numeroScore){

    	$numero='';
    	switch ($numeroScore) {
    		case 1:
    			$numero='5.0';
    			break;
    		case 2:
    			$numero='4.5';
    			break;
    		case 3:
    			$numero='4.0';
    			break;
    		case 4:
    			$numero='3.5';
    			break;

    		case 5:
    			$numero='3.0';
    			break;
    		case 6:
    			$numero='2.5';
    			break;
    		case 7:
    			$numero='-1.0';
    			break;
    		case 8:
    			$numero='-0.5';
    			break;

    		case 9:
    			$numero='-2.0';
    			break;
    		case 10:
    			$numero='-1.0';
    			break;
    		case 11:
    			$numero='-1.0';
    			break;
    		case 12:
    			$numero='-2.0';
    			break;
    		
    		default:
    			$numero='';
    			break;
    	}


    	return $numero;


    }


    public function guardar_calificaciones_estudiantes(Request $request){
        
        $vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;
        $id_modulo = $this->parametrosRepository->obtenerModulo($request['fecha_calificacion']);
        
        if($id_modulo === null){
            $mensajes = [
                'message'=>'No se puede realizar la operacion',
                'title'=>'La fecha seleccionada no se encuentra dentro de ningún módulo',
                'type'=>'error'
                     ];
            return $mensajes;
        }
        
        if($request['estudiantes'] === null){
            $mensajes = [
                'message'=>'No se puede realizar la operacion',
                'title'=>'No asigno la calificacion a ningun estudiante',
                'type'=>'error'
                     ];
            return $mensajes;
        }else{
            
        	$estudiantes_id = explode(",", $request['estudiantes']);
        	$observaciones=explode("," ,$request['observaciones']);
        	$calificaciones =explode("," ,$request['calificaciones']);
        
         //   dd($observaciones);
       
        	foreach ($estudiantes_id as $key => $id) {
        		 	$calificacionParcial=0.0;
        			$contador=0.0;
        			$puntaje='';
        			$calificacionEnd =0.0;
        			$observacionEnviar='';
        		foreach ($calificaciones as $key => $calificacion) {
        			$calificacionTemp=explode("_",$calificacion);
        			$calificacionTemp_2=explode("/",$calificacionTemp[1]);
        			if($calificacionTemp_2[0] === $id){

        				$calificacionParcial=$calificacionParcial+doubleval($calificacionTemp[0]);
        				if(doubleval($calificacionTemp[0])>0){
        				$contador=$contador+1;
        				}
        				
        				if($puntaje === ''){
        					$puntaje = $calificacionTemp_2[1].',';
        				}else{
        					$puntaje = $puntaje.$calificacionTemp_2[1].',';
        				
        				
        				}
        			}

        		}
        		foreach ($observaciones as $key => $observacion) {
        			$observacionTemp=explode("#*",$observacion);
                    
        			if($observacionTemp[1] === $id){
        				$observacionEnviar=$observacionTemp[0];
        			}
        		}
        		 $calificacionEnd= $contador > 0 ? $calificacionParcial/$contador : $calificacionParcial;
        		$sedimos= Sedimo::where('dt_fecha' , $request['fecha_calificacion'])
                                    ->where('i_fk_id_estudiante' , $id)
                                    ->where('i_fk_id_grupo',$request['idGrupo'])
                                    ->where('i_vigengia', $vigenciaActual)
                                    ->where('deleted_at', null)
                                    ->first();
                
        		if($sedimos === null){
                    $sedimo= new Sedimo;
                    $sedimo->i_fk_id_user_accion = auth()->user()->id;
                    $sedimo->i_fk_id_estudiante =$id;
                    $sedimo->dt_fecha=$request['fecha_calificacion'];
                    $sedimo->i_fk_id_grupo=$request['idGrupo'];
                    $sedimo->tx_puntaje=$puntaje;
                    $sedimo->d_nota=$calificacionEnd;
                    $sedimo->tx_observacion_docente=$observacionEnviar;
                    $sedimo->i_fk_id_modulo = $id_modulo;
                    $sedimo->i_vigengia = $vigenciaActual;
                    $sedimo->save();
        		}else{
                    $sedimos->i_fk_id_user_accion = auth()->user()->id;
                    $sedimos->i_fk_id_estudiante =$id;
                    $sedimos->dt_fecha=$request['fecha_calificacion'];
                    $sedimos->i_fk_id_grupo=$request['idGrupo'];
                    $sedimos->tx_puntaje=$puntaje;
                    $sedimos->d_nota=$calificacionEnd;
                    $sedimos->tx_observacion_docente=$observacionEnviar;
                    $sedimos->i_fk_id_modulo = $id_modulo;
                    $sedimos->i_vigengia = $vigenciaActual;
                    $sedimos->save();
        		}
        	   
        		$mensajes = [
                'message'=>'Exito en la operacion',
                'title'=>'Datos guardados correctamente',
                'type'=>'success'
                     ];

       		 }
   	 	    return $mensajes;
   	 	}
	}



	public function confirmarVisualizacionAcudiente($idSedimo){
		$sedimoConfirmar =Sedimo::find($idSedimo);
		if($sedimoConfirmar != null){
			if($sedimoConfirmar->i_confirmacion === 1){
				$mensajes = [
                'message'=>'No se puede realizar la operacion',
                'title'=>'La visualizacion ya fue confirmada',
                'type'=>'info'
                     ];
			}else{
				$sedimoConfirmar->i_confirmacion = 1;
			if($sedimoConfirmar->save()){
				$mensajes = [
                'message'=>'Exito en la operacion',
                'title'=>'Datos guardados correctamente',
                'type'=>'success'
                     ];
			}else{
				$mensajes = [
                'message'=>'No se puede realizar la operacion',
                'title'=>'Lo sentimos ocurrio un error ',
                'type'=>'error'
                     ];
			}

			}
			


		}else{
			$mensajes = [
                'message'=>'No se puede realizar la operacion',
                'title'=>'El sedimo que intenta verificar no existe',
                'type'=>'error'
                     ];

		}

		return $mensajes;
	}



    public function inicio_informe_sedimo()
    {
        $data =[
                 'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
                 'grupos'=>null,
                 'modulos'=> $this->parametrosRepository->obtenerParametro(Estado::MODULOS)
                 ];
        
        return view("material.sections.sedimo.informe_sedimo.informe_sedimo" , $data);
    }




    public function obtener_tabla_informe(Request $request) {
            
            $estudiantes =collect([]);


            $grupousuarios=DB::table('tbl_grupo_usuario')->where('i_fk_id_grupo' , $request->idGrupo)->where('deleted_at', null)->get();
            
            foreach ($grupousuarios as $key => $value) {
               $estudiante =User::where('id', $value->i_fk_id_usuario)->first();
                $estudiantes->push($estudiante);
            
            }
            
            foreach ($estudiantes as $key => $estudiante) {
                
                $vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;
                $estudiante->grupo=$request->idGrupo;
                $sedimos=Sedimo::where('i_fk_id_estudiante', $estudiante->id)
                                 ->where('i_fk_id_grupo',$estudiante->grupo)
                                 ->where('i_fk_id_modulo',$request->idModulo)
                                 ->where('i_vigengia', $vigenciaActual)
                                 ->where('deleted_at', null)
                                 ->get();
                
                $suma = 0.0;
                foreach ($sedimos as $key => $sedimo) {
                    $suma = $suma+doubleval($sedimo->d_nota);

                }
                $estudiante->promedio =$suma>0 ? sprintf('%.2f', $suma/doubleval($sedimos->count())) : 0;
                $estudiante->calificaciones =$sedimos->count();
            }
            
         return Datatables::of($estudiantes->sortBy('id'))
            ->addColumn('estudiantes', function ($row) {
                
                return $row->FullApellidos;

            })->addColumn('totalCalificaciones', function ($row) use ($request) {
                
                $datos=[ $row->id ,$row->grupo ,$request->idModulo ];

                $datos_string = implode(",", $datos);

                $acciones='<a role="button" href=""   data-datos="' . $datos_string. '" class="btn btn-circle blue-steel"  title="Visualizar " data-toggle="modal" data-target="#sedimos_estudiante" > '.$row->calificaciones.'</a>';
                return $acciones;

            })->addColumn('promedio', function ($row) {
    
                $resultado = $row->promedio <= 3.5 ?  '<span style="font-size:14px;" class="label label-danger">'.$row->promedio.'</span>' : '<span style="font-size:14px;" class="label label-success">'.$row->promedio.'</span>';
                return $resultado;

            })->rawColumns(['totalCalificaciones','promedio'])->make(true);
        
    }



    public function obtener_tabla_sedimos_informe(Request $request) {

            $vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;
            $estudiante =User::where('id', $request['idEstudiante'])->first();
            $grupo=GrupoAcademico::where('i_pk_id',$request['idGrupo'])->where('deleted_at',null)->first();
            $director=User::where('id', $grupo->i_fk_id_user_director)->first();


            $sedimos=Sedimo::where('i_fk_id_estudiante', $request['idEstudiante'])
                             ->where('i_fk_id_grupo',$request['idGrupo'])
                             ->where('i_fk_id_modulo',$request['idModulo'])
                             ->where('i_vigengia', $vigenciaActual)
                             ->where('deleted_at', null)
                             ->get();
            foreach ($sedimos as $key => $sedimo) {
                $sedimo->director =$director;
            }


         return Datatables::of($sedimos->sortBy('i_pk_id'))
            ->addColumn('director', function ($row) {

                return $row->director->name . ' '.$row->director->vc_primer_apellido ;

            }) ->addColumn('nota', function ($row) {

                $resultado = $row->d_nota <= 3.5 ?  '<span style="font-size:12px;" class="label label-danger">'.$row->d_nota.'</span>' : '<span style="font-size:12px;" class="label label-success">'.$row->d_nota.'</span>';
                return $resultado;

            })->addColumn('fecha', function ($row) {
   
                 return $row->dt_fecha ;

            })->rawColumns(['nota'])->make(true);
        
    }



    public function inicio_sedimo_estudiante()
    {
        return view("material.sections.sedimo.inicio_sedimo_estudiante" );
    }



    public function obtener_tabla_sedimo_estudiante(Request $request) {
           
            $vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;
            $sedimosEstudiante=Sedimo::where('i_fk_id_estudiante' ,auth()->user()->id )->where('i_vigengia', $vigenciaActual)->where('deleted_at', null)->orderBy('dt_fecha', 'DESC')
            ->take(30)
            ->get();
   
         return Datatables::of($sedimosEstudiante->sortBy('dt_fecha'))
            ->addColumn('fecha', function ($row ) {
                return isset($row->dt_fecha)? $row->dt_fecha
                :'Sin fecha';
            })
            ->addColumn('estudiante', function ($row) {
                $estudiante =User::where('id' , auth()->user()->id)->first();

                return isset($estudiante) ?$estudiante->FullApellidos :'sin nombre';
            })
            ->addColumn('calificacion', function ($row) {

            $sedimo = $row->tx_puntaje;

            $calificacion='

                '.$this->retornar_scores(auth()->user()->id , $sedimo , 'disabled').'


                ';
                return $calificacion;
        
                
            })
            ->addColumn('observacionDocente', function ($row) {
                $tx_observacion=isset($row->tx_observacion_docente) ? $row->tx_observacion_docente : null;

                if($tx_observacion === null){
                     $observacion ='
                        <div class="col-xs-12">
                        <textarea id="o'.auth()->user()->id.'" name="o'.auth()->user()->id.'" value="0"rows="3" cols="20" disabled></textarea>
                        </div>
                           
                        ';
                 return $observacion;
                }else{
                     $observacion ='
                            <div class="col-xs-12">
                             <textarea id="o'.auth()->user()->id.'" name="o'.auth()->user()->id.'" value="'.$tx_observacion.'" rows="3" cols="20" disabled>'.$tx_observacion.'</textarea> 
                        </div>
                         
                        ';
                 return $observacion;

                }
                  
            }) ->addColumn('nota', function ($row) {
                return $row->d_nota ;
            }) ->addColumn('firmado', function ($row) {
                $confirmacion= $row->i_confirmacion ;
                if($confirmacion === 1 ){
                    $firmado ='<span class="label label-success">Visualizado</span>';
                }else{
                    $firmado ='<span class="label label-default">Sin visualizar</span>';
                }

                return $firmado;
            })->rawColumns(['observacionDocente', 'calificacion'  , 'firmado'])->make(true);
        
    }

}