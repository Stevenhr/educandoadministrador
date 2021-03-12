<?php

namespace App\Modulos\Insignia\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Modulos\Asignatura\Asignatura;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use educando\usuario\User;
use Yajra\DataTables\DataTables;
use educando\usuario\Parametro;
use App\Modulos\Insignia\Insignia;
use App\Modulos\Estado\Estado;
use educando\usuario\Repository\ParametroDetalleRepository;

class InsigniaController extends Controller
{


    public function __construct(ParametroDetalleRepository $configuracion){
        $this->parametrosRepository=$configuracion;

    }

    public function inicio_insignias_docente()
    {
        $id_docente=auth()->user()->id;
        $asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$id_docente)->where('deleted_at' , null)->get();
        $grupos =collect([]);

        foreach ($asignaturadocentegrupo as $key => $asignaturaGrupo) {
            $grupos->push(GrupoAcademico::where('i_pk_id' , $asignaturaGrupo->i_fk_id_grupo)->first());

        }
        $estudiantes =collect([]);
        $data = [

            'docente'=>$id_docente,
            'grupos'=>$grupos->unique()->pluck('vc_grupo' , 'i_pk_id')->toArray(),
            'asignaturas'=>[],
            'estudiantes'=>$estudiantes
        ]; 
        
        return view("material.sections.insignia.insignias_clase",$data);
    }


    public function inicio_insignias_estudiante()
    {
        $id_estudiante=auth()->user()->id;
        $insignias_asignadas=Insignia::where('i_fk_id_estudiante', $id_estudiante )->where('deleted_at', null)->get();
        $insignias= collect([]);
     	for ($i = 1; $i < 34; $i++) {
   			$insignias->push(new Insignia);

		}
		foreach ($insignias as $key => $insignia) {
			$contador=0;
			$actual =$key+1;
			if($insignias_asignadas === null){
				$insignia->count= 0;
			}else{
				foreach ($insignias_asignadas as $key => $insignia_asignada) {
					$array_asignadas=explode("," , $insignia_asignada->vc_insignias);
					foreach ($array_asignadas as $key => $asignada) {
						if($actual == $asignada){
							$contador =$contador +1;
						}
					}
				}

				$insignia->count= $contador;
			}
			
		}
     
        $data = [
            'estudiante'=>$id_estudiante,
         	'insignias'=>$insignias
        ]; 
        
        return view("material.sections.insignia.insignias_estudiante",$data);
    }





    public function obtener_tabla_estudiantes(Request $request) {
     	   $estudiantes =collect([]);


        	$grupousuarios=DB::table('tbl_grupo_usuario')->where('i_fk_id_grupo' , $request->idGrupo)->where('deleted_at', null)->get();
        	foreach ($grupousuarios as $key => $value) {
        	   $estudiante =User::where('id', $value->i_fk_id_usuario)->first();
        		$estudiantes->push($estudiante);
        	
        	}
        	foreach ($estudiantes as $key => $estudiante) {
        		$estudiante->grupo=$request->idGrupo;
        		$estudiante->asignatura=$request->idAsignatura;
                $estudiante->nombreAsignatura =Asignatura::where('i_pk_id',$request->idAsignatura )->first();
        		$estudiante->fecha=$request->fecha;
        		$insignia=Insignia::where('i_fk_id_estudiante', $estudiante->id)->where('i_fk_id_grupo',$estudiante->grupo)->where('i_fk_id_asignatura',$estudiante->asignatura)->where('dt_fecha_asignacion_insignia',$estudiante->fecha)->where('deleted_at', null)->first();
        		$estudiante->insignias =isset($insignia) ? $insignia->vc_insignias : '';


        	}
         return Datatables::of($estudiantes->sortBy('id'))
            ->addColumn('estudiantes', function ($row) {

                return $row->vc_primer_apellido . ' '. $row->name;

            })->addColumn('asignatura', function ($row) {

                return isset($row->nombreAsignatura) ? $row->nombreAsignatura->vc_nombre : 'Asignatura sin nombre';

            })->addColumn('asignar', function ($row) {

                $datos=[ $row->grupo , $row->asignatura , $row->fecha ,$row->id , $row->insignias];
                $datos_string = implode("/", $datos);
                $acciones = '
                <a role="button" href="" data-datos="' . $datos_string. '" class="btn btn-success fa fa-eye"  title="Asignar insignias" data-toggle="modal" data-target="#listar_estudiantes" >  <small>Asignar insignias<small></a>';
                return $acciones;

            })
			->rawColumns(['asignar' ])->make(true);
        
    }

    public function obtener_tabla_docentes(Request $request) {
       	$id_estudiante=auth()->user()->id;
       	$numero_insignia =$request['numeroInsignia'];
        $insignias_asignadas=Insignia::where('i_fk_id_estudiante', $id_estudiante )->where('deleted_at', null)->with('asignatura' , 'docente')->get();
				$insignias_tabla = collect([]);
				foreach ($insignias_asignadas as $key => $insignia_asignada) {
					$array_asignadas=explode("," , $insignia_asignada->vc_insignias);
					foreach ($array_asignadas as $key => $asignada) {
						if($numero_insignia == $asignada){
							$insignias_tabla->push($insignia_asignada);
						}
					}
				}

			
		
         return Datatables::of($insignias_tabla->sortBy('i_pk_id'))
            ->addColumn('docente', function ($row) {

                return  $row->docente->name. ' '. $row->docente->vc_primer_apellido;

            })->addColumn('asignatura', function ($row) {

                return $row->asignatura->vc_nombre ;

            })->addColumn('fecha', function ($row) {

                return $row->dt_fecha_asignacion_insignia;

            })->make(true);
        
    }


     public function asignar_insignias(Request $request){



        if($request['insignias'] === null){
            $mensajes = [
                'message'=>'No se puede realizar la operacion',
                'title'=>'No selecciono ninguna insignia  para asignar',
                'type'=>'error'
                     ];
           
        }else{
        	$insignia_existente=Insignia::where('i_fk_id_estudiante', $request['id_estudiante'])->where('i_fk_id_grupo',$request['id_grupo'])->where('i_fk_id_asignatura',$request['id_asignatura'])->where('dt_fecha_asignacion_insignia',$request['fecha_insignia'])->where('deleted_at', null)->first();

        	if($insignia_existente === null){
        			$insignia= new Insignia;
		        	$insignia->i_fk_id_grupo=$request['id_grupo'];
		        	$insignia->i_fk_id_asignatura=$request['id_asignatura'];
		        	$insignia->i_fk_id_estudiante=$request['id_estudiante'];
		        	$insignia->i_fk_id_docente=auth()->user()->id;
		        	$insignia->dt_fecha_asignacion_insignia=$request['fecha_insignia'];
		        	$insignia->vc_insignias=$request['insignias'] ;
		        	if($insignia->save()){
		        		$mensajes = [
		                'message'=>'Exito en la operacion',
		                'title'=>'Datos guardados correctamente',
		                'type'=>'success'
		                     ];
		        	}else{
		        		 $mensajes = [
		                'message'=>'No se puede realizar la operacion',
		                'title'=>'Ocurrio un error interno del servidor',
		                'type'=>'error'
		                     ];
		        	}
		        }else{

		        	$insignia_existente->vc_insignias=$request['insignias'] ;
		        	if($insignia_existente->save()){
		        		$mensajes = [
		                'message'=>'Exito en la operacion',
		                'title'=>'Datos Actualizados correctamente',
		                'type'=>'success'
		                     ];
		        	}else{
		        		 $mensajes = [
		                'message'=>'No se puede realizar la operacion',
		                'title'=>'Ocurrio un error interno del servidor',
		                'type'=>'error'
		                     ];
		        	}
		        }

        	


        }
        
		return $mensajes;
        
    }


        public function inicio_informe_insignias()
        {
                $data =[
                     'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
                     'grupos'=>null
                     ];
            return view("material.sections.insignia.informe_insignias.informe_insignias" , $data);
        }


      public function obtener_tabla_informe(Request $request) {
           $estudiantes =collect([]);


            $grupousuarios=DB::table('tbl_grupo_usuario')->where('i_fk_id_grupo' , $request->idGrupo)->where('deleted_at', null)->get();
            foreach ($grupousuarios as $key => $value) {
               $estudiante =User::where('id', $value->i_fk_id_usuario)->first();
                $estudiantes->push($estudiante);
            
            }

            foreach ($estudiantes as $key => $estudiante) {
                $estudiante->grupo=$request->idGrupo;
                $insignias=Insignia::where('i_fk_id_estudiante', $estudiante->id)->where('i_fk_id_grupo',$estudiante->grupo)->where('deleted_at', null)->get();

                
                $contador=0;
                foreach ($insignias as $key => $insignia) {
                   $insignia_asignadas =explode(",",$insignia->vc_insignias);
                   $contador=$contador+count($insignia_asignadas);

                }

                $estudiante->insignias =$contador;
            }

         return Datatables::of($estudiantes->sortBy('id'))
            ->addColumn('estudiantes', function ($row) {

                return $row->vc_primer_apellido . ' '. $row->name;

            })->addColumn('totalInsignias', function ($row) {
                $datos=[ $row->id ,$row->grupo ];

                $datos_string = implode(",", $datos);

                $acciones='<a role="button" href=""   data-datos="' . $datos_string. '" class="btn btn-circle blue-steel"  title="Visualizar " data-toggle="modal" data-target="#insignias_estudiante" > '.$row->insignias.'</a>';
                return $acciones;

            })->rawColumns(['totalInsignias'])->make(true);
        
    }


    public function obtener_tabla_insignias_informe(Request $request) {
    
            $estudiante =User::where('id', $request['idEstudiante'])->first();


            $insignias_asignadas =collect([]);
             $insignias=Insignia::where('i_fk_id_estudiante', $estudiante->id)->where('i_fk_id_grupo',$request['idGrupo'])->where('deleted_at', null)->with('docente' , 'asignatura')->get();
               
   
                foreach ($insignias as $key => $insignia) {
                   $insignia_asignadas =explode(",",$insignia->vc_insignias);
                   foreach ($insignia_asignadas as $key => $numero) {
                        $insignia_temp =new Insignia;
                        $insignia_temp->i_pk_id =$insignia->i_pk_id;
                        $insignia_temp->numeroInsignia =$numero;
                        $insignia_temp->docente =$insignia->docente;
                        $insignia_temp->asignatura =$insignia->asignatura;
                        $insignia_temp->dt_fecha_asignacion_insignia= $insignia->dt_fecha_asignacion_insignia;
                        $insignias_asignadas->push($insignia_temp);
                   }


                }

         return Datatables::of($insignias_asignadas->sortBy('i_pk_id'))
            ->addColumn('docente', function ($row) {

                return $row->docente->name . ' '.$row->docente->vc_primer_apellido ;

            }) ->addColumn('asignatura', function ($row) {

                return $row->asignatura->vc_nombre;

            })->addColumn('insignia', function ($row) {
                $insignia ='<span class="badge badge-primary">'.$this->retornar_nombre_insignia($row->numeroInsignia).'</span>';
                return $insignia ;

            })->addColumn('fecha', function ($row) {
   
                 return $row->dt_fecha_asignacion_insignia ;

            })->rawColumns(['insignia'])->make(true);
        
    }


    public function retornar_nombre_insignia($numeroInsignia) {

        $insignia='';
        switch ($numeroInsignia) {
            case '1':
                $insignia='#1 Respeto';
                break;
            case '2':
                $insignia='#2 Conocimiento';
                break;
            case '3':
                $insignia='#3 Honestidad';
                break;
            case '4':
                $insignia='#4 Autocontrol';
                break;
            case '5':
                $insignia='#5 Sinceridad';
                break;

            case '6':
                $insignia='#6 Voluntad';
                break;
            case '7':
                $insignia='#7 Sensatez';
                break;
            case '8':
                $insignia='#8 Amor al projimo';
                break;
            case '9':
                $insignia='#9 Responsabilidad';
                break;
            case '10':
                $insignia='#10 Solidaridad';
                break;
            case '11':
                $insignia='#11 Alegria';
                break;
            case '12':
                $insignia='#12 Alegria';
                break;
            case '13':
                $insignia='#13 Ciencias';
                break;
            case '14':
                $insignia='#14 Ciencias Sociales';
                break;
            case '15':
                $insignia='#15 Presentacion personal';
                break;
            case '16':
                $insignia='#16 Rendimiento academico';
                break;
            case '17':
                $insignia='#17 Tareas';
                break;

            case '18':
                $insignia='#18 Rendimiento academico';
                break;
            case '19':
                $insignia='#19 Respeto';
                break;
            case '20':
                $insignia='#20 Puntualidad';
                break;
            case '21':
                $insignia='#21 Investigacion';
                break;
            case '22':
                $insignia='#22 Ingles';
                break;
            case '23':
                $insignia='#23 Matematicas';
                break;
            case '24':
                $insignia='#24 ';
                break;
            case '25':
                $insignia='#25 EFIPRO';
                break;
            case '26':
                $insignia='#26 Quiet Rest';
                break;
            case '27':
                $insignia='#27 Colaboracion';
                break;
            case '28':
                $insignia='#28 French';
                break;
            case '29':
               $insignia='#29 Homework';
                break;

            case '30':
                $insignia='#30 Quiz';
                break;
            case '31':
                $insignia='#31 Exposition ';
                break;
            case '32':
                $insignia='#32 Good Work ';
                break;
            case '33':
                $insignia='#33 Tareas';
                break;
            
            default:
                $insignia='';
                break;
        }


        return $insignia;

    }

}
