<?php

namespace App\Modulos\GruposAcademicos\Repository;

use App\Modulos\GruposAcademicos\Repository\GruposAcademicosInterface;
use DB;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use educando\usuario\ParametroDetalles;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use educando\usuario\User;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Matricula\MatriculaDatos;
use Illuminate\Support\Facades\Auth;

class GruposAcademicosRepository implements GruposAcademicosInterface{

 	public function crear($data){
		
        $modulo = new GrupoAcademico;
        return $this->procesar($modulo, $data);
        
    }
	public function actualizar($request, $id){
        $modulo = GrupoAcademico::with('usuarios')->find($request['i_pk_id']);
		return $this->procesar($modulo, $request);
    }
    public function obtener($id, $relaciones = []){}
    
	public function eliminar($id){

        $modulo = GrupoAcademico::with('usuarios')->find($id);
        if($modulo->usuarios->count() == 0){
            $modulo->delete();
            $mensajes = [
                'message'=>'¡Bien hecho!',
                'title'=>'Se ha eliminado el grupo correctamente',
                'type'=>'error'
            ];
            return $mensajes;
        }else{
            $mensajes = [
                'message'=>'No se puede realizar la operacion',
                'title'=>'El grupo ya tiene asignados estudiantes',
                'type'=>'error'
            ];
            return $mensajes;
        }
    }

	public function obtenerTodo($relaciones = []){

		$gruposAcademicos = GrupoAcademico::with($relaciones)
					    	->whereIn('i_fk_grado',$array)
						    ->where('i_estado','>=',1)
							->get();
		return $gruposAcademicos;
		
	}
    public function dataTable($relaciones = []){}

    public function procesar($modulo, $request){

		$modulo->vc_grupo = $request['vc_grupo'];
        $modulo->vc_descripcion = $request['vc_descripcion'];
		$modulo->i_fk_grado = $request['i_fk_grado'];
        $modulo->vc_year = $request['vc_year'];
        if($request['i_estado'] == 2 || $request['i_estado'] == 0){
            $modulo->i_estado = 1;
        }else{
            $modulo->i_estado = $request['i_estado'];
        }
        $modulo->i_fk_id_user_director = $request['i_fk_id_user'];
        $modulo->i_fk_sede = $request['i_fk_sede'];
        $modulo->i_fk_jornada = $request['i_fk_jornada'];
		$modulo->save();

        return $modulo;
    }
    
    public function obtenerDataGrupos($relaciones = [])
	{
    
		$grupos = GrupoAcademico::all();
		$array  = $grupos->pluck('i_fk_grado')->toArray();
        
		$gruposAcademicos = GrupoAcademico::with($relaciones)
					    	->whereIn('i_fk_grado',$array)
                            ->where('i_estado','>=',1)
                            ->where('deleted_at', null)
						    ->get();
            $table=[];
			foreach ($gruposAcademicos as $key => $grupoAcademico) {
                
                $actions = '<a href="javascript:;" data-id="'.$grupoAcademico->i_pk_id.'" data-vcgrupo="'.$grupoAcademico->vc_grupo.'" data-estado="'.$grupoAcademico->i_estado.'"  data-vcdescripcion="'.$grupoAcademico->vc_descripcion.'" data-idgrado="'.$grupoAcademico->i_fk_grado.'" data-idsede="'.$grupoAcademico->i_fk_sede.'" data-idjornada="'.$grupoAcademico->i_fk_jornada. '"data-idyear="'.$grupoAcademico->vc_year.'" data-iduser="'.$grupoAcademico->i_fk_id_user_director.'" data-to="false" class="btn btn-simple btn-warning btn-icon edit"><i class="icon-pencil"></i></a>';
                
                $table[] = [
                    'i_pk_id' => $grupoAcademico->i_pk_id,
                    'i_fk_sede' => $grupoAcademico->i_fk_sede ? ParametroDetalles::find($grupoAcademico->i_fk_sede)->vc_parametro_detalle:'No registra',
                    'i_fk_jornada'=> $grupoAcademico->i_fk_jornada ? ParametroDetalles::find($grupoAcademico->i_fk_jornada)->vc_parametro_detalle:'No registra',
					'vc_grupo' => $grupoAcademico->vc_grupo,
					'vc_descripcion' => $grupoAcademico->vc_descripcion,
					'i_fk_grado' => ParametroDetalles::find($grupoAcademico->i_fk_grado)->vc_parametro_detalle,
					'vc_year' => ParametroDetalles::find($grupoAcademico->vc_year)->vc_parametro_detalle,
					'i_estado' => Configuracion::estado($grupoAcademico->i_estado),
					'i_fk_id_user' => $grupoAcademico->i_fk_id_user_director ? User::find($grupoAcademico->i_fk_id_user_director)->fullname:'No registra',
					'link' => $actions
				];
            }
            
			$actions = null;
        
		return Datatables::of($table)->addIndexColumn()->rawColumns(['link'])->make(true);
	}

	public function obtenerGrupo($request, $relaciones = []){

        $data = GrupoAcademico::with($relaciones)
			->where('i_fk_grado',$request->val_grado)
            ->where('vc_year',$request->val_vigencia)
            ->where('deleted_at', null)
			->where('i_estado','>=',1)
			->get();
		
        $select = [];
        if ( !empty( $data ) ) {
            
            foreach ($data as $registro) {
				$select[] = [
						'id'    => $registro->i_pk_id,
						'text'  => $registro->vc_grupo
					];	
					
			}
			$result = array_unique($select, SORT_REGULAR);
		}
        return $result;
	}
	public function obtenerTabla($request, $relaciones = []){
			 $aprobacionMatricula = Configuracion::APROBADOMATRICULA;
                $matriculas = Matricula::with('matriculaDatos')->where('vc_grado',$request->idGrado)
                ->where('vc_year',$request->idVigencia)
                ->where('i_estado', $aprobacionMatricula)
                ->with('matriculaDatos' , 'matriculaDatosAdicionales')->get();
               
                $coleccion=collect([]);
                $listado = collect([]);
                
                foreach ($matriculas as $key => $matricula) {
                    $matricula->tipoDocumento =ParametroDetalles::find($matricula->i_fk_tipo_documento);
                    $matricula->grado =ParametroDetalles::find(intval($matricula->vc_grado));

                   /* $matricula->estudiante = User::where('i_fk_grupo',$request->idGrupo)->where('id',$matricula->i_fk_user_estudiante)->first();*/
                    $matricula->estudiante = User::where('id',$matricula->i_fk_user_estudiante)->first();
                    if($matricula->estudiante != null){

                     $grupousuarios=DB::table('tbl_grupo_usuario')->where('i_fk_id_usuario' , $matricula->estudiante->id)->where('i_fk_id_grupo' , $request->idGrupo)->where('deleted_at' , null)->first();
                     	if($grupousuarios!= null ){
                            
                            $matricula->grupo=GrupoAcademico::where('i_pk_id',$grupousuarios->i_fk_id_grupo)->first();
                            $listado=$coleccion->push($matricula);
		                     $listado->all();
                   		}
                    }

                    
                }
        
         return Datatables::of($listado->sortBy('i_pk_id'))
            ->addColumn('nombre_estudiante', function ($row) {
                return isset($row->estudiante->name)? $row->estudiante->name.' '.$row->estudiante->vc_primer_apellido
                :'estudiante sin nombre ';
            })
            ->addColumn('foto_estudiante', function ($row) {
                if(isset($row->matriculaDatos->i_pk_id)){
                    $ruta = route('descargarImg',$row->matriculaDatos->i_pk_id);
                    return isset($row->matriculaDatos->i_pk_id)?'<img src="'.$row->matriculaDatos->vc_imagen_foto.'" alt="Sin foto" width="70" height="100"/><br><a href="'.$ruta.'" target="_blank">Descargar</a>':'Sin Foto';
                }else{
                    return 'Sin Foto';
                }
                    
            })
            ->addColumn('tipo_documento', function ($row) {
                return isset($row->tipoDocumento) ?$row->tipoDocumento->vc_parametro_detalle :'sin tipo de documento';
            })
            ->addColumn('codigo_matricula', function ($row) {
                return $row->vc_codigo_matricula;
            })
            ->addColumn('nombre_acudiente', function ($row) {
            	$acudiente = User::where('id',$row->i_fk_id_user)->first();
                return isset($row->matriculaDatosAdicionales) ? $row->matriculaDatosAdicionales->name_f1.' '.$row->matriculaDatosAdicionales->vc_primer_apellido_f1 : isset($acudiente) ? $acudiente->name.' '.$acudiente->vc_primer_apellido : 'sin nombre de acudiente' ;
            })
            ->addColumn('n_celular', function ($row) {
            	$acudiente = User::where('id',$row->i_fk_id_user)->first();
                return isset($row->matriculaDatosAdicionales)?$row->matriculaDatosAdicionales->vc_celular_f1 
                :isset($acudiente) ?$acudiente->vc_celular:'sin celular';
            })
            ->addColumn('email', function ($row) {
            	$acudiente = User::where('id',$row->i_fk_id_user)->first();
                return isset($acudiente)?$acudiente->email:'sin email';
            })
            ->addColumn('estudiante', function ($row) {
                return '<b>'.$row->estudiante->email.'</b>';
            })
            ->addColumn('documento', function ($row) {
            	return '<b>'.$row->estudiante->i_cedula.'</b>';
            })
            ->addColumn('grado', function ($row) {
                return isset($row->grado) ?$row->grado->vc_parametro_detalle :'sin nombre de grado';
            })
            ->addColumn('grupo', function ($row) {
                return isset($row->grupo) ?$row->grupo->vc_grupo:'sin nombre grupo';
            })

            ->addColumn('eliminar', function ($row) {
                $id_usuario=auth()->user()->id;

                $acciones = '';
                if($id_usuario!=1420){//catnet
                    $datos=[ $row->grado->i_pk_id  ,$row->grupo->i_pk_id , intval($row->vc_year) , $row->estudiante->id];
                    $datos_string = implode(",", $datos);
                    $url = url('/usuarios/'.$row->estudiante->id.'/edit');
                    $acciones = '
                    <a role="button" href="" data-gram="' . $datos_string. '" class="delete btn btn-danger fa fa-trash"  title="Eliminar" data-toggle="modal" data-target="#eliminar_estudiante" ></a>
                    <a class="btn blue fa fa-pencil" href="'.$url.'" target="blank"></a>
                    <button class="btn green reset-password fa fa-key" data-id="'.$row->estudiante->id.'" data-toggle="tooltip" title="Resetear Contraseña"></button> 
                    ';
                }
            	
                return $acciones;
            })->rawColumns(['eliminar','foto_estudiante','estudiante','documento'])->make(true);
    }
    
    public function descargarImg($id){  

        $dato =  MatriculaDatos::find($id);

        if($dato->vc_imagen_foto){
            $img = $this->getB64Image($dato->vc_imagen_foto);
            $img_extension = $this->getB64Extension($dato->vc_imagen_foto);
            $img_name = 'user_avatar'. time() . '.' . $img_extension;   
            \Storage::disk('images_base64')->put($img_name, $img);

            
            $exists = \Storage::disk('images_base64')->exists($img_name);
        

            //verificamos si el archivo existe y lo retornamos
            if ($exists)
            {
                return \Storage::disk('images_base64')->download($img_name);
               
            }
            abort(404);

        }else{
            return false; 
        }
    }

    public function getB64Image($base64_image){  
        $image_service_str = substr($base64_image, strpos($base64_image, ",")+1);
        $image = base64_decode($image_service_str);   
        return $image; 
    }

    public function getB64Extension($base64_image, $full=null){ 
        return $extension = explode('/', mime_content_type($base64_image))[1];  
    }

    public function obtenerEstudiantePorGrupo($request){
        return GrupoAcademico::with('usuarios')->find($request['val_grupo']);
	}

    public function obtenerGrupoAsignatura($grupo){
        return GrupoAcademico::with(['asignaturas' => function ($query)  {
            $query->wherePivot('i_estado_temp',0);
        }])->find($grupo);
	}

}