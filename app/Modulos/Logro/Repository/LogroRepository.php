<?php

namespace App\Modulos\Logro\Repository;

use App\Modulos\Logro\Interfaces\LogroInterface;
use DB;
use Yajra\DataTables\DataTables;
use educando\usuario\User;
use Illuminate\Support\Facades\Auth;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Estado\Estado;
use educando\usuario\ParametroDetalles as ParametroDetalle;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use App\Modulos\Logro\Logro;
use App\Modulos\Asignatura\Asignatura;
class LogroRepository implements LogroInterface{

 	public function crear($data){}

 	public function crearLogro($request)
	{
		
		$logro = new Logro;
		$logro->i_fk_id_grado =$request['grado'];
		$logro->i_fk_id_asignatura =$request['asignatura'];
		$logro->i_fk_id_modulo =$request['modulo'];
		$logro->i_fk_id_vigencia =$request['vigencia'];
		$logro->i_fk_id_user_accion =auth()->user()->id;
		$logro->tx_logro =$request['logro'];
        $logro->i_tipo = $request['tipo'];

		 if ($logro->save()) {
              $mensajes = [
                     'message'=>'Exito en la operacion',
                        'title'=>'Datos creados correctamente',
                        'type'=>'success'
                             ];

                    return $mensajes;
            
             } else {
                    $mensajes = [
                    'message'=>'Ocurrio un problema al crear los datos ',
                    'title'=>'Lo sentimos',
                    'type'=>'error'
                     ];
                   return $mensajes;
           
             }
        
        return $mensajes;
    }

	public function actualizar($request, $id){}

    public function obtener($id, $relaciones = []){
    	return response()->json(Logro::find($id));
    }
    
	public function eliminar($id){

		$logro = Logro::find($id);
            if ($logro->delete()) {
              $mensajes = [
                     'message'=>'Exito en la operacion',
                        'title'=>'Datos eliminados correctamente',
                        'type'=>'success'
                             ];

                    return $mensajes;
            
             } else {
                    $mensajes = [
                    'message'=>'Ocurrio un problema al eliminar los datos ',
                    'title'=>'Lo sentimos',
                    'type'=>'error'
                     ];
                   return $mensajes;
           
             }
	}



	public function getGradosUsuario($id){

		$tipoPersona = User::with('tiposPersona')->where('id', $id)->first();
        $tipoPersona = $tipoPersona->tiposPersona->first();
        $idTipo = $tipoPersona->i_pk_id;  
        
        if($id != 440 && $id != 1660){
            if($idTipo == Configuracion::TIPO_DOCENTE){
              
                $asignaturadocentegrupo=DB::table('tbl_asignatura_docente_grupo')->where('i_fk_id_docente',$id)->where('deleted_at' , null)->get();
                $gradosTemp =collect([]);
  
                foreach ($asignaturadocentegrupo as $key => $asignaturaGrupo) {
                    $grupo =GrupoAcademico::where('i_pk_id' , $asignaturaGrupo->i_fk_id_grupo)->with('Grado')->first();
                    $gradosTemp->push($grupo->Grado);
    
                }
         
                $grados =$gradosTemp->unique()->where('i_estado',1)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray();	
          }else{
		    $grados = ParametroDetalle::where('i_fk_id_parametro',Estado::CODIGO_GRADOS) 
                ->where('i_estado',1)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray();	
		    }
        }
        else{
		    $grados = ParametroDetalle::where('i_fk_id_parametro',Estado::CODIGO_GRADOS) 
                ->where('i_estado',1)->pluck('vc_parametro_detalle', 'i_pk_id')->toArray();	
		}

        return $grados;
	}



	public function obtenerAsignaturas($idGrado , $idVigencia){

        //where don create se de año actuañl
		$asignaturasGrado=DB::table('tbl_grados_asignatura')->where('i_fk_id_grado',$idGrado)->whereYear('created_at', date('Y'))->where('deleted_at' , null)->get();
    	$asignaturas = collect([]);
    	foreach ($asignaturasGrado as $key => $asignaturaGrado) {
    		$asignaturas->push(Asignatura::where('i_pk_id' ,$asignaturaGrado->i_fk_id_asignatura )->where('i_vigencia',$idVigencia)->first());
    	}

    	return $asignaturas;
	}



	public function obtenerTodo($relaciones = []){}

    public function dataTable($relaciones = []){}

    public function obtenerdataTable($request){

            
            $logros =Logro::where('deleted_at' , null)->where('i_fk_id_grado' , $request['idGrado'])->where('i_fk_id_asignatura' , $request['idAsignatura'])->with('grado','asignatura' , 'modulo' , 'vigencia')->get();
            
            return Datatables::of($logros->sortBy('i_pk_id'))
            ->addColumn('grado', function ($row ) {
                return isset($row->grado) ? $row->grado->vc_parametro_detalle :'Grado sin nombre ';
            })
            ->addColumn('asignatura', function ($row) {

                 return isset($row->asignatura) ? $row->asignatura->vc_nombre :'Asignatura sin nombre ';
            })
            ->addColumn('modulo', function ($row) {

     
                 return isset($row->modulo) ? $row->modulo->vc_parametro_detalle :'Modulo sin nombre ';
        
                
            })->addColumn('logro', function ($row) {

     
                 return $row->tx_logro;
        
                
            })->addColumn('vigencia', function ($row) {
                 return isset($row->vigencia) ? $row->vigencia->vc_parametro_detalle :'Sin vigencia ';

                  
            })->addColumn('tipo', function ($row) {


               
                if($row->i_tipo === null){
                 $tipo ='Sin tipo asignado';   
                }

                if($row->i_tipo === 0){
                    $tipo = 'Inclusión';
                }

                if($row->i_tipo === 1){
                    $tipo = 'No inclusión';
                }
                
                return  $tipo ;

                  
            })->addColumn('acciones', function ($row) {
              
                 $data =[$row->i_pk_id ,$row->grado->i_pk_id  , $row->asignatura->i_pk_id];
                $data_String= implode(',', $data);
      
                $estado=' <a role="button" href="" data-accion="' . $row->i_pk_id . '" class="edit-modal btn btn-info fa fa-pencil"  title="Editar" data-toggle="modal" data-target="#editar_logro" ></a>

                <a role="button" href="" data-accion="' . $data_String . '" class="delete btn btn-danger fa fa-trash"  title="Eliminar" data-toggle="modal" data-target="#eliminar_logro" ></a>';

                return $estado;
            })->rawColumns(['acciones'])->make(true);
    }

    public function procesar($comunicado, $data){}

    public function updateLogro($request){


        $logro = Logro::find($request['id']);
		$logro->i_fk_id_grado =$request['grado'];
		$logro->i_fk_id_asignatura =$request['asignatura'];
		$logro->i_fk_id_modulo =$request['modulo'];
		$logro->i_fk_id_vigencia =$request['vigencia'];
		$logro->i_fk_id_user_accion =auth()->user()->id;
		$logro->tx_logro =$request['logro'];
        $logro->i_tipo = $request['tipo'];


		 if ($logro->save()) {
              $mensajes = [
                     'message'=>'Exito en la operacion',
                        'title'=>'Datos actualizados correctamente',
                        'type'=>'success',
                        'grado'=>$logro->i_fk_id_grado,
                        'asignatura'=>$logro->i_fk_id_asignatura
                             ];

                    return $mensajes;
            
             } else {
                    $mensajes = [
                    'message'=>'Ocurrio un problema al actualizar los datos ',
                    'title'=>'Lo sentimos',
                    'type'=>'error',
                    'grado'=>$logro->i_fk_id_grado,
                    'asignatura'=>$logro->i_fk_id_asignatura
                     ];
                   return $mensajes;
           
             }
        
        return $mensajes;

	}

	


    
}