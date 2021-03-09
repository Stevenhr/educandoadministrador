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

class InsigniaController extends Controller
{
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

}
