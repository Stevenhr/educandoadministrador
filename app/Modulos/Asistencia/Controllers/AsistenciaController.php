<?php

namespace App\Modulos\Asistencia\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Modulos\Asignatura\Asignatura;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use App\Modulos\Horario\Horario;
use educando\usuario\User;
use Yajra\DataTables\DataTables;
use App\Modulos\Asistencia\Asistencia;
class AsistenciaController extends Controller
{
    public function inicio_asistencia_clase()
    {
        $id_docente=auth()->user()->id;
        $asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$id_docente)->where('deleted_at' , null)->get();
        $grupos =collect([]);

        foreach ($asignaturadocentegrupo as $key => $asignaturaGrupo) {
            $grupos->push(GrupoAcademico::where('i_pk_id' , $asignaturaGrupo->i_fk_id_grupo)->first());

        }
        //$date='2021-02-18';
        //$date_act=date('l', strtotime($date));
        //dd($date_act);
        $data = [

            'docente'=>$id_docente,
            'grupos'=>$grupos->unique()->pluck('vc_grupo' , 'i_pk_id')->toArray(),
            'asignaturas'=>[]
        ]; 
        
        return view("material.sections.asistencia.asistencia_clase",$data);
    }

    public function obtener_asignaturas_por_grupo($idGrupo, $idDocente){
    	$asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$idDocente)->where('i_fk_id_grupo',$idGrupo)->where('deleted_at' , null)->get();
    	 $asignaturas = collect([]);
    	foreach ($asignaturadocentegrupo as $key => $asignaturaGrupo) {
    		$asignaturas->push(Asignatura::where('i_pk_id' ,$asignaturaGrupo->i_fk_id_asignatura )->first());
    	}
    	return response()->json($asignaturas);
    }

    public function obtener_tabla(Request $request) {
        	$docente=auth()->user()->id;
        	$date_act=date('l', strtotime($request->fecha));
        	$listado = $this->busqueda_por_dia($date_act , $docente , $request->idGrupo , $request->idAsignatura);
        	foreach ($listado as $key => $elemento) {
        		$elemento->grupo=GrupoAcademico::where('i_pk_id' , $elemento->i_fk_id_grupo)->first();
        		$elemento->asignatura =Asignatura::where('i_pk_id' ,$elemento->i_fk_id_asignatura )->first();
        		$elemento->docente = User::where('id',$elemento->i_fk_id_docente)->first();
        		$elemento->fecha =$request->fecha;
        	}

         return Datatables::of($listado->sortBy('i_pk_id'))
            ->addColumn('grupo', function ($row) {
                return isset($row->grupo)? $row->grupo->vc_grupo
                :'Grupo sin nombre';
            })
            ->addColumn('asignatura', function ($row) {

                return isset($row->asignatura)? $row->asignatura->vc_nombre
                :'Asignatura sin nombre';
            })
            ->addColumn('fecha', function ($row) {
                return isset($row->fecha) ? $row->fecha :'sin fecha';
            })
            ->addColumn('docente', function ($row) {
                  return isset($row->docente->name)? $row->docente->name.' '.$row->docente->vc_primer_apellido
                :'docente sin nombre ';
            })->addColumn('listado', function ($row) {
            	$datos=[ $row->grupo->i_pk_id ,$row->asignatura->i_pk_id , $row->fecha , $row->grupo->vc_grupo];

                $datos_string = implode(",", $datos);
                $acciones = '
                <a role="button" href="" data-gram="' . $datos_string. '" class="btn btn-primary fa fa-eye"  title="listado" data-toggle="modal" data-target="#listar_estudiantes" ></a>';
                return $acciones;
            })->rawColumns(['listado'])->make(true);
        
    }
     public function obtener_tabla_estudiantes(Request $request) {
     	   $estudiantes =collect([]);


        	$grupousuarios=DB::table('tbl_grupo_usuario')->where('i_fk_id_grupo' , $request->idGrupo)->where('deleted_at', null)->get();
        	foreach ($grupousuarios as $key => $value) {

        		$inasistencias= Asistencia::where('i_fk_id_grupo' ,$request->idGrupo)->where('i_fk_id_asignatura' ,$request->idAsignatura)->where('dt_fecha_inasistencia', $request->fecha)->where('i_fk_id_docente', auth()->user()->id)->where('i_fk_id_estudiante',$value->i_fk_id_usuario)->where('deleted_at' , null)->first();
        	   $estudiante =User::where('id', $value->i_fk_id_usuario)->first();
        		
        		if($inasistencias === null){
        			$estudiante->inasistencia= 1;
        		}else{
        			$estudiante->inasistencia= 0;
        		}
        		$estudiantes->push($estudiante);
        	
        	}



         return Datatables::of($estudiantes->sortBy('id'))
            ->addColumn('estudiante', function ($row) {
                return $row->name . ' '. $row->vc_primer_apellido;
            })
            ->addColumn('check', function ($row) {
            	$estado ='';
            	     if($row->inasistencia === 1){
            	     	$check ='
                          <label class="mt-checkbox"> 
                           <input type="checkbox" id="check #'.$row->id.'" value="'.$row->id.'" name="check #'.$row->id.'" '.$estado.'   data-target="#check" data-rel="'.$row->i_pk_id.'">
                                <span></span>
                           </label>    
                             
                        ';
            	     }else{
            	     	$check ='
                          <label class="mt-checkbox"> 
                           <input type="checkbox" checked="checked" id="check #'.$row->id.'" value="'.$row->id.'" name="check #'.$row->id.'" '.$estado.'   data-target="#check" data-rel="'.$row->i_pk_id.'" disabled>
                                <span></span>
                           </label>    
                             
                        ';
            	     }
         			 
         		
               
                return $check;
           
            })->rawColumns(['check'])->make(true);
        
    }
    public function busqueda_por_dia($date , $docente , $grupo , $asignatura){


    	switch($date){
    		case "Monday" :
    		 $asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$docente)->where('i_fk_id_grupo', $grupo)->where('i_fk_id_asignatura' ,$asignatura)->where('deleted_at' , null)->get();
    		 $Horario = Horario::where('i_fk_id_grupo' , $asignaturadocentegrupo->first()->i_fk_id_grupo)->where('i_fk_id_asignatura_lun' , $asignaturadocentegrupo->first()->i_fk_id_asignatura )->first();

    		 if($Horario != null){

    		 	return $asignaturadocentegrupo;
    		 }else{

    		 	$lista = collect([]);
    		 return $lista;
    		 	
    		 }
    		 break;
    		case "Tuesday":

    		$asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$docente)->where('i_fk_id_grupo', $grupo)->where('i_fk_id_asignatura' ,$asignatura)->where('deleted_at' , null)->get();
    		 $Horario = Horario::where('i_fk_id_grupo' , $asignaturadocentegrupo->first()->i_fk_id_grupo)->where('i_fk_id_asignatura_mar' , $asignaturadocentegrupo->first()->i_fk_id_asignatura )->first();
    		 if($Horario != null){
    		 	return $asignaturadocentegrupo;
    		 }else{
    		 	$lista = collect([]);
    		 return $lista;
    		 	
    		 }
    		 break;
    		case "Wednesday":
    		$asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$docente)->where('i_fk_id_grupo', $grupo)->where('i_fk_id_asignatura' ,$asignatura)->where('deleted_at' , null)->get();
    		 $Horario = Horario::where('i_fk_id_grupo' , $asignaturadocentegrupo->first()->i_fk_id_grupo)->where('i_fk_id_asignatura_mier' , $asignaturadocentegrupo->first()->i_fk_id_asignatura )->first();
    		 if($Horario!= null){
    		 	return $asignaturadocentegrupo;
    		 }else{
    		 	$lista = collect([]);
    		 return $lista;
    		 	
    		 }
    		 break;
    		case "Thursday":
    		$asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$docente)->where('i_fk_id_grupo', $grupo)->where('i_fk_id_asignatura' ,$asignatura)->where('deleted_at' , null)->get();
    		 $Horario = Horario::where('i_fk_id_grupo' , $asignaturadocentegrupo->first()->i_fk_id_grupo)->where('i_fk_id_asignatura_jue' , $asignaturadocentegrupo->first()->i_fk_id_asignatura )->first();
    		 if($Horario!= null){
    		 	return $asignaturadocentegrupo;
    		 }else{
    		 	$lista = collect([]);
    		 return $lista;
    		 	
    		 }
    		 break;
    		case "Friday":
    		$asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$docente)->where('i_fk_id_grupo', $grupo)->where('i_fk_id_asignatura' ,$asignatura)->where('deleted_at' , null)->get();
    		 $Horario = Horario::where('i_fk_id_grupo' , $asignaturadocentegrupo->first()->i_fk_id_grupo)->where('i_fk_id_asignatura_vie' , $asignaturadocentegrupo->first()->i_fk_id_asignatura )->first();
    		 if($Horario!= null){
    		 	return $asignaturadocentegrupo;
    		 }else{
    		 	$lista = collect([]);
    		 return $lista;

    		 }
    		 break;
    		case "Saturday":
    		 $lista = collect([]);
    		 return $lista; 
    		 break;
    		case "Sunday":
    		 $lista = collect([]);
    		 return $lista; 
    		 break;
    	}
    }


    public function asignar_inasistencia(Request $request){
    	$now = new \DateTime();
        $estudiantes_id = explode(",", $request['id_estudiantes']);
        if($request['id_estudiantes'] === null){
            $mensajes = [
                'message'=>'No se puede realizar la operacion',
                'title'=>'No selecciono ningun estudiante para registrar la inasistencia',
                'type'=>'error'
                     ];
            return $mensajes;
        }else{
        foreach ($estudiantes_id as $key => $id) {
        	    $inasistencias= Asistencia::where('i_fk_id_grupo' ,$request['id_grupo'])->where('i_fk_id_asignatura' ,$request['id_asignatura'])->where('dt_fecha_inasistencia',$request['fecha_inasistencia'])->where('i_fk_id_docente', auth()->user()->id)->where('i_fk_id_estudiante',$id)->where('deleted_at' , null)->first();

               if($inasistencias === null){
               	     $inasistencia= new Asistencia;
               		 $inasistencia->i_fk_id_grupo =intval($request['id_grupo']);
                	 $inasistencia->i_fk_id_asignatura =intval($request['id_asignatura']);
                     $inasistencia->i_fk_id_estudiante =$id;
                     $inasistencia->i_fk_id_docente =auth()->user()->id;
                     $inasistencia->dt_fecha_inasistencia =$request['fecha_inasistencia'];
                     $inasistencia->created_at =$now;
                     $inasistencia->updated_at =$now;
                     $inasistencia->save();
                     $mensajes = [
                		'message'=>'Exito en la operacion',
                		'title'=>'Inasistencias registradas con Exito',
                		'type'=>'success'
                     ];
               }else{
               	$mensajes = [
                		'message'=>'Exito en la operacion',
                		'title'=>'Algunas inasistencias no fueron registradas puesto que ya se existen',
                		'type'=>'warning'
                     ];

               }
           

         }
         

            return $mensajes;
        }
    }
}
