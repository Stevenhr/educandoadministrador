<?php

namespace App\Modulos\Matricula\Repository;

use educando\usuario\ParametroDetalles;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Matricula\MatriculaDatos;
use App\Modulos\Matricula\Repository\MatriculaInterface;
use Illuminate\Support\Facades\Cache;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use App\Modulos\Usuario\User;
use Illuminate\Support\Facades\DB;
use App\Modulos\Matricula\Entrevista;
use App\Modulos\GruposAcademicos\GrupoAcademico;

class MatriculaRepository implements MatriculaInterface
{
	public function __construct(){}

	public function crear($data)
	{
		$modulo = new Matricula;
		return $this->procesar($modulo, $data);
	}

    public function dataTable($relaciones=[])
    {

            foreach (Modulo::cursor() as $modulo) {
                $actions = '<a href="javascript:;" data-id="'.$modulo->i_pk_id.'" data-nombre="'.$modulo->vc_modulo.'" data-estado="'.$modulo->i_estado.'"  data-direccion="'.$modulo->vc_redireccion.'" data-imagen="'.$modulo->vc_imagen.'"  data-to="false" class="btn btn-simple btn-warning btn-icon edit"><i class="icon-pencil"></i></a>';
                $table[] = [
                    'i_pk_id'           => $modulo->i_pk_id,
                    'vc_nombre'         => $modulo->vc_modulo,
                    'vc_redireccion'    => $modulo->vc_redireccion,
                    'vc_imagen'         => $modulo->vc_imagen,
                    'vc_estado'         => Configuracion::estado($modulo->i_estado),
                    'link'              => $actions
                ];
                $actions = null;
            }

        return Datatables::of($table)->addIndexColumn()->rawColumns(['link'])->make(true);
	}

	public function actualizar($request, $id)
	{
        $modulo = Matricula::find($request['i_pk_id']);
	
		return $this->procesar($modulo, $request);
	}

	public function obtener($id, $relaciones = [])
	{
        $modulo = Matricula::find($id);

		if (count($relaciones))
            $modulo->load($relaciones);

		return $modulo;
	}
	
	public function obtenerMisMatriculasVigencia($id, $vigencia , $relaciones = [])
	{
		$matriculas = Matricula::with('grados','entrevista')
					  ->where('i_fk_id_user_acud_financiero',$id)
					  ->where('vc_year',$vigencia)
					  ->orderBy('i_pk_id', 'DESC')
					  ->get();

		if (count($relaciones))
            $matriculas->load($relaciones);

		return $matriculas;
	}

	public function obtenerMisMatriculas($id, $relaciones = [])
	{
		$matriculas = Matricula::with('grados','entrevista')
					  ->where('i_fk_id_user',$id)
					  ->where('vc_year',Configuracion::VIGENCIA_POSTERIOR)
					  ->orderBy('i_pk_id', 'DESC')
					  ->get();

		if (count($relaciones))
            $matriculas->load($relaciones);

		return $matriculas;
	}

	public function obtenerMiUltimaMatriculas($matricula_id, $vc_numero_documento, $relaciones = [])
	{
		$matriculas = Matricula::with('grados','entrevista')
					  ->where('i_pk_id','<>',$matricula_id)
					  ->where('vc_numero_documento',$vc_numero_documento)
					  ->orderBy('i_pk_id', 'DESC')
					  ->first();

		if (count($relaciones))
            $matriculas->load($relaciones);

		return $matriculas;
	}

	public function obtenerMisMatriculaCodigo($id, $relaciones = [])
	{
		$matriculas = Matricula::where('vc_codigo_matricula',$id)->first();
		
		if (count($relaciones))
            $matriculas->load($relaciones);

		return $matriculas->i_pk_id;
	}

	public function eliminar($id)
	{
        $modulo = Matricula::find($id);

		return $modulo->delete();
	}

	public function obtenerTodo( $relaciones = [])
	{
        $modulo = Matricula::all();

		if (count($relaciones))
            $modulo->load($relaciones);

		return $modulo;
	}

	private function procesar($modulo, $request)
	{
        $modulo->vc_modulo = $request['vc_nombre'];
        $modulo->vc_redireccion = $request['vc_redireccion'];
        $modulo->vc_imagen = $request['vc_imagen'];
        $modulo->i_estado = $request['vc_estado'];
        $modulo->save();

        return $modulo;
	}

	public function crearVinculacion($data)
	{

		// Validación previa
		$matriculaExistente = Matricula::where('i_fk_id_user', $data['i_usuario'])
        ->where('vc_year', $data['i_year'])
        ->where('vc_grado', $data['i_grados'])
        ->where('vc_numero_documento', $data['i_number'])
        ->first();

		if ($matriculaExistente) {
			return response()->json([
				'status' => false,
				'message' => 'El estudiante ya tiene una matrícula registrada en este grado y año.'
			], 400);
		}

		$modulo = new Matricula;
		$identificar = 1;
		return $this->procesarVinculacion($modulo, $data, $identificar);
	}

	public function actualizarVinculacion($request, $id)
	{
		
		$modulo = Matricula::with('matriculaDatos')->find($request['i_pk_id']);
		$identificar = 0;
		return $this->procesarVinculacion($modulo, $request, $identificar);
	}

	private function procesarVinculacion($modulo, $request, $identificar)
	{
		//dd($request);
		if($modulo->matriculaDatos == NULL && $request['i_estado']==2)
		{
			$modulo->delete();
			return $modulo;
		}
		if($modulo->matriculaDatos != NULL && $request['i_estado']==1)
		{
			
			$modulo->i_fk_id_user = $request['i_usuario'];
			$modulo->i_fk_id_user_acud_financiero = $request['i_usuario'];
			$modulo->vc_grado = $request['i_grados'];
			$modulo->vc_year = $request['i_year'];
			$modulo->i_id_user_action = Auth::user()->id;
			$modulo->vc_codigo_matricula = isset($modulo->vc_codigo_matricula) ? $modulo->vc_codigo_matricula : substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 10);
			//$modulo->i_estado = $request['i_estado'];
			$modulo->vc_nombre_estudiante = $request['i_name'];
			$modulo->i_fk_tipo_documento = $request['i_tipo'];
			$modulo->vc_numero_documento = $request['i_number'];
			$modulo->save();
		
        	return $modulo;
		}
		if($modulo->matriculaDatos != NULL && $request['i_estado']==2)
		{
			return false;
		}
		
		if ($identificar == 1) { //Creacion de vinculacion de matricula
			
			$modulo->i_fk_id_user = $request['i_usuario'];
			$modulo->i_fk_id_user_acud_financiero = $request['i_usuario'];
			$modulo->vc_grado = $request['i_grados'];
			$modulo->vc_year = $request['i_year'];
			$modulo->i_id_user_action = Auth::user()->id;
			$modulo->vc_codigo_matricula = isset($modulo->vc_codigo_matricula) ? $modulo->vc_codigo_matricula : substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 10);
			$modulo->i_estado = $request['i_estado'];
			$modulo->vc_nombre_estudiante = $request['i_name'];
			$modulo->i_fk_tipo_documento = $request['i_tipo'];
			$modulo->vc_numero_documento = $request['i_number'];
			$modulo->i_entrevista = $request['i_entrevista'];
			
			$modulo->save();
		
        	return $modulo;
		}
		//Editar la vinculacion de matricula
		$modulo->i_fk_id_user = $request['i_usuario'];
		$modulo->i_fk_id_user_acud_financiero = $request['i_usuario'];
        $modulo->vc_grado = $request['i_grados'];
		$modulo->vc_year = $request['i_year'];
		$modulo->i_id_user_action = Auth::user()->id;
		$modulo->vc_codigo_matricula = isset($modulo->vc_codigo_matricula) ? $modulo->vc_codigo_matricula : substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 10);
		//$modulo->i_estado = $request['i_estado'];
		$modulo->vc_nombre_estudiante = $request['i_name'];
		$modulo->i_fk_tipo_documento = $request['i_tipo'];
		$modulo->vc_numero_documento = $request['i_number'];
		$modulo->i_entrevista = $request['i_entrevista'];

		$modulo->save();
		

        return $modulo;
	}

	public function dataTableVin($relaciones=[])
    {	
		
		foreach (Matricula::cursor() as $matricula) {
				
                $actions = '<a href="javascript:;" data-id="'.$matricula->i_pk_id.'" data-idnombre="'.$matricula->i_fk_id_user.'"  data-idnombrefinan="'.$matricula->i_fk_id_user_acud_financiero.'" data-estado="'.$matricula->i_estado.'"  data-idgrado="'.$matricula->vc_grado.'" data-idcode="'.$matricula->vc_codigo_matricula.'" data-idyear="'.$matricula->vc_year.'" data-idname="'.$matricula->vc_nombre_estudiante.'"data-idtipo="'.$matricula->i_fk_tipo_documento.'"data-idnumber="'.$matricula->vc_numero_documento.'"data-identre="'.$matricula->i_entrevista.'" data-to="false" class="btn btn-simple btn-warning btn-icon edit"><i class="icon-pencil"></i></a>';
				
				$table[] = [
                    'i_pk_id' => $matricula->i_pk_id,
					'i_fk_id_user' => $matricula->usuario->fullname,
					'i_fk_id_user_acud_financiero' => $matricula->usuario_financiero->fullname,
					'i_fk_tipo_documento_acu' => ParametroDetalles::find($matricula->usuario->i_fk_tipo_documento)->vc_parametro_detalle,//Tipo documento Acudiente
					'i_cedula' => $matricula->usuario->i_cedula,  //Numero de documento acudiente
					'vc_celular' => $matricula->usuario->vc_celular, //Numero de celular acudiente
					'vc_grado' => ParametroDetalles::find($matricula->vc_grado)->vc_parametro_detalle,
					'vc_year' => ParametroDetalles::find($matricula->vc_year)->vc_parametro_detalle,
					'vc_codigo_matricula' => $matricula->vc_codigo_matricula,
					'i_estado' => Configuracion::estado($matricula->i_estado),
					'vc_nombre_estudiante' => strtoupper($matricula->vc_nombre_estudiante ? $matricula->vc_nombre_estudiante :'No Registra'),
					'i_fk_tipo_documento' => $matricula->i_fk_tipo_documento ? ParametroDetalles::find($matricula->i_fk_tipo_documento)->vc_parametro_detalle :'No Registra',
					'vc_numero_documento' => $matricula->vc_numero_documento ? $matricula->vc_numero_documento :'No Registra',

					'link' => $actions
                ];
                $actions = null;
            }

        return Datatables::of($table)->addIndexColumn()->rawColumns(['link'])->make(true);
	}

	public function obtenerVinculacion($anualizacion, $relaciones = [])
	{

		$vinculaciones = Matricula::all();
		$array  = $vinculaciones->pluck('i_fk_id_user')->toArray();
	
		$matriculas = 	Matricula::with($relaciones)
						->whereIn('i_fk_id_user',$array)
						->where('i_estado','>=',1)
						->where('vc_year', $anualizacion)
						->where('deleted_at', null)
						->get();
					
			$table = [];
			if($matriculas) {
				foreach ($matriculas as $key => $matricula) {
					//dd($matricula->i_entrevista);
					$actions = '<a href="javascript:;" data-id="'.$matricula->i_pk_id.'" data-idnombre="'.$matricula->i_fk_id_user.'"  data-idnombrefinan="'.$matricula->i_fk_id_user_acud_financiero.'" data-estado="'.$matricula->i_estado.'"  data-idgrado="'.$matricula->vc_grado.'" data-idcode="'.$matricula->vc_codigo_matricula.'" data-idyear="'.$matricula->vc_year.'" data-idname="'.$matricula->vc_nombre_estudiante.'"data-idtipo="'.$matricula->i_fk_tipo_documento.'"data-idnumber="'.$matricula->vc_numero_documento.'"data-identre="'.$matricula->i_entrevista.'"  data-to="false" class="btn btn-simple btn-warning btn-icon edit"><i class="icon-pencil"></i></a>';
					$table[] = [
						'i_pk_id' => $matricula->i_pk_id,
						'i_fk_id_user' => $matricula->usuario->fullname,
						'i_fk_id_user_acud_financiero' => ($matricula->usuario_financiero ) ? $matricula->usuario_financiero->fullname : '',
						'i_fk_tipo_documento_acu' => ParametroDetalles::find($matricula->usuario->i_fk_tipo_documento)->vc_parametro_detalle,//Tipo documento Acudiente
						'i_cedula' => $matricula->usuario->i_cedula,  //Numero de documento acudiente
						'vc_celular' => $matricula->usuario->vc_celular, //Numero de celular acudiente
						'vc_grado' => ParametroDetalles::find($matricula->vc_grado)->vc_parametro_detalle,
						'email' => $matricula->usuario->email,//email acudiente
						'vc_year' => ParametroDetalles::find($matricula->vc_year)->vc_parametro_detalle,
						'vc_codigo_matricula' => $matricula->vc_codigo_matricula,
						//'i_estado' => Configuracion::estado($matricula->i_estado),
						'vc_nombre_estudiante' => strtoupper($matricula->vc_nombre_estudiante ? $matricula->vc_nombre_estudiante :'No Registra'),
						'i_fk_tipo_documento' => $matricula->i_fk_tipo_documento ? ParametroDetalles::find($matricula->i_fk_tipo_documento)->vc_parametro_detalle :'No Registra',
						'vc_numero_documento' => $matricula->vc_numero_documento ? $matricula->vc_numero_documento :'No Registra',
						'i_entrevista' => ($matricula->i_entrevista == NULL) ? ($matricula->i_entrevista == 0) ? 'No' : 'No Registro' : 'Si',
						'link' => $actions
					];
				}
			}
			
			$actions = null;
		

		return Datatables::of($table)->addIndexColumn()->rawColumns(['link'])->make(true);
	}

	public function obtenerMatriculasAprobacion($grado, $vigencia, $estado, $relaciones = [])
	{
		
		if($estado != 6){
			$data = Matricula::whereIn('vc_grado', $grado)
				->where('vc_year', $vigencia)
				->where('i_estado', $estado)
				->get();
		}else{
			$data = Matricula::whereIn('vc_grado', $grado)
				->where('vc_year', $vigencia)
				->get();
		}
		

		if (count($relaciones))
            $data->load($relaciones);
		
		return $data;
	}

	public function registro_aprobacion_matricula($request, $relaciones = [])
    {
        
		//dd($request);
		$ids = explode(",", $request['paas']);
        $data =null;
    
		$mensaje ="";
		$mensaje_final ="";
		
        foreach ($ids as $id) {
            
			$data = Matricula::with('matriculaDatos','matriculaDatosAdicionales','matriculaDatosDocumentos')->find($id);
			
				if(in_array($request['i_estado_aprobacion_registrar'], [3,2,4]))  //Devuelto y cancelado
				{
					$data->i_estado  = $request['i_estado_aprobacion_registrar'];
					$data->tx_observacion = $data->tx_observacion."\n".$request['tx_observacion_estado_aprobacion'];

					$data->save();

				}else{
					// elseif (!is_null($data->matriculaDatos) && !is_null($data->matriculaDatosAdicionales) && !is_null($data->matriculaDatosDocumentos))
					$data->i_estado  = $request['i_estado_aprobacion_registrar'];
					$data->tx_observacion = $data->tx_observacion."\n".$request['tx_observacion_estado_aprobacion'];
					
					if($request['i_estado_aprobacion_registrar']==5  && empty($data->i_fk_user_estudiante)){
						
						try {
						
				
							$valida = User::where('i_cedula',$data->matriculaDatos->vc_num_documento)->first();
								
									if($valida){
										$user = $valida;
									}else{
										$user = new User;
											$user->i_fk_tipo_documento = $data->matriculaDatos->i_fk_tipo_documento; 
											$user->i_cedula = $data->matriculaDatos->vc_num_documento; 
											$user->name = $data->matriculaDatos->name; 
											$user->vc_segundo_nombre = $data->matriculaDatos->vc_segundo_nombre; 
											$user->vc_primer_apellido = $data->matriculaDatos->vc_primer_apellido; 
											$user->vc_segundo_apellido = $data->matriculaDatos->vc_segundo_apellido; 
											$user->dt_fecha_nacimiento = $data->matriculaDatos->dt_fecha_nacimiento; 
											$user->email = strtolower (substr($data->matriculaDatos->name, 0, 1)."".substr($data->matriculaDatos->vc_segundo_nombre, 0, 1).".".$data->matriculaDatos->vc_primer_apellido."@colegiofinlandes.com");
											$user->i_fk_ciudad = $data->matriculaDatos->i_fk_municipio_naci; 
											$user->i_fk_genero = $data->matriculaDatos->i_fk_genero; 
											$user->i_fk_eps = $data->matriculaDatos->i_fk_id_eps; 
											$user->i_fk_area = Configuracion::AREA_ESTUDIANTE; 
											$user->vc_telefono = $data->matriculaDatos->vc_telefono; 
											$user->vc_torre = $data->matriculaDatos->vc_torre; 
											$user->vc_apartamento = $data->matriculaDatos->vc_apartamento; 
											$user->vc_celular = $data->matriculaDatos->vc_telefono; 
											$user->vc_direccion = $data->matriculaDatos->vc_direccion; 
											$user->password = bcrypt($data->matriculaDatos->vc_num_documento); 
											$user->vc_estado = 1;
											$user->vc_perfil_pic =  $data->matriculaDatos->vc_imagen_foto;
											$user->save();
										}
										
								$user->tiposPersona()->attach(Configuracion::TIPO_ESTUDIANTE,['i_estado' => 1]);								
								$data->i_fk_user_estudiante = $user->id;


						} catch (Throwable $e) {
						
						}
						
						}
					$data->save();
				}//else {
				// 	$data = null;
				// }
        }
        return $data;
	}


	public function envioRevision($id)
	{
		$modulo = Matricula::find($id);
		$modulo->i_estado=5;
		$modulo->save();

		return $modulo;
	}

	public function obtenerEstudianteMatricula($vigencia, $grado, $relaciones = [])
	{
		// dd($vigencia);
		$aprobacionMatricula = Configuracion::APROBADOMATRICULA;
		$data = Matricula::where('vc_grado',$grado)
				->where('vc_year',$vigencia)
				->where('i_estado', $aprobacionMatricula)
				->with('matriculaDatos')->get();
		
		// $vigenciaLit = ParametroDetalles::find($vigencia)->vc_parameQrCodeServiceProvidertro_detalle;

		if (count($relaciones))
            $data->load($relaciones);
		$select =[];
		
		foreach ($data as $key => $matricula) {

			$student= User::where('id',$matricula->i_fk_user_estudiante)->first();
			
			if($student!=null){
				$grupousuarios=DB::table('tbl_grupo_usuario')
							   ->where('i_fk_id_usuario' , $student->id)
							   ->where('deleted_at', null)
							   ->where('i_vigengia', $vigencia)  
							   ->first();
							//dd($grupousuarios);   
					if(  $grupousuarios === null){
						
						$select[] = [

							'id'   =>  $student['id'],
							'name' =>  $student['FullApellidos'],
							'grupo'=>  $student['i_fk_grupo']

			        	];
					}
			}
			

		}
		//dd($select);
		return $select;
	}

	public function dataEntrevistas($request)
    {
		
        $idYear = ParametroDetalles::where('vc_parametro_detalle', $request['idVigencia'])->first();
		
        $matriculas = Matricula::with('tipoDocumento','usuario','usuario_financiero','entrevista')->where('vc_year', $idYear->i_pk_id)->where('i_entrevista', Configuracion::ID_ENTREVISTA)->get();
		
        return Datatables::of($matriculas->sortBy('i_pk_id'))
            ->addColumn('idMatricula', function ($row) {
                return '<b>'.$row->i_pk_id.'</b>';
            })
            ->addColumn('tipoDoc', function ($row) {
                return $row->tipoDocumento->vc_parametro_detalle;
            })    
            ->addColumn('numDoc', function ($row) {
                return $row->vc_numero_documento;
            })
            ->addColumn('estudiante', function ($row) {
                return $row->vc_nombre_estudiante;
            })
			->addColumn('grado', function ($row) {
                return ParametroDetalles::find($row->vc_grado)->vc_parametro_detalle;
            })
            ->addColumn('acudiente', function ($row) {
                return ParametroDetalles::find($row->usuario->i_fk_tipo_documento)->vc_parametro_detalle;;
            })
			->addColumn('celAcu', function ($row) {
                return  $row->usuario->vc_celular;
            })
			->addColumn('acudienteF', function ($row)  {
                return ($row->usuario_financiero) ? $row->usuario_financiero->fullname : '';
            })
			->addColumn('celAcuF', function ($row)  {
                return ($row->usuario_financiero) ? $row->usuario_financiero->vc_celular : '';
            })
			->addColumn('codigo', function ($row){
                return $row->vc_codigo_matricula;
            })
			->addColumn('year', function ($row){
				return ParametroDetalles::find($row->vc_year)->vc_parametro_detalle;
            })
			->addColumn('estado', function ($row){
				
				if ($row->entrevista == null) {
					$estado='<span class="label label-default" id="'.$row->i_pk_id.'_id_label_reg">Sin Registrar</span>';	
				}
				if($row->entrevista != null){
					if($row->entrevista->i_estado === 0){
						$estado='<span class="label label-danger" id="'.$row->i_pk_id.'_id_label_re">No Aprobado</span>';	
					}else if($row->entrevista->i_estado === 1){
						$estado ='<span class="label label-success" id="'.$row->i_pk_id.'_id_label_apro">Aprobada</span>';
					}else if($row->entrevista->i_estado === 3){
						$estado ='<span class="label label-default" id="'.$row->i_pk_id.'_id_label_pen">Pendiente</span>';
					}
				}
			
				return $estado;
            })
			->addColumn('accion', function ($row){
				$idEntre = ($row->entrevista == null) ? 0 : $row->entrevista->i_pk_id;
				$acciones = '
					<a role="button" href="" data-gram="' . $row->i_pk_id .'" data-id="'.$row->i_pk_id.'" data-identre="'.$idEntre.'" class="btn btn-primary crearEntrevista"  title="Registrar" data-toggle="modal" data-target="" ><i class="fa fa-file"></i></a>
					';
			   	return $acciones;
            })
			->rawColumns(['idMatricula','estado','accion'])->make(true);

    }

	public function crearEntrevista($request){
		$entrevista = new Entrevista;
		return $this->procesarEntrevista($entrevista, $request);
	}

	public function actualizarEntrevista($request, $id){
		$entrevista = Entrevista::find($id);
		return $this->procesarEntrevista($entrevista, $request);
	}

	public function procesarEntrevista($entrevista, $request){
		
		$entrevista->i_fk_id_matricula = $request['idMatricula'];
		$entrevista->d_fecha_entrevista = $request['d_fecha_entrevista'];
		$entrevista->d_hora_entrevista = $request['d_hora_entrevista'];

		if(isset($request['pdfEntrevista'])){

			$file = $request['pdfEntrevista'];
            $nombre = $this->generateRandomString(20, $entrevista->i_pk_id )."_entrevista.".$file->clientExtension();

			$ext = strtolower($file->clientExtension());
				
			if($ext!="pdf"){
				$mensajes = [
					'message'=>'Debe ser un PDF',
					'title'=>'No puede cargar el archivo, debe ser en PDF.',
					'type'=>'error',
				];
									
				return $mensajes;
			}

			$oldfileexists = \Storage::disk('entrevistasDocumentos')->exists($entrevista->vc_form_documento_entrevista);
		
			if($oldfileexists){
				\Storage::disk('entrevistasDocumentos')->delete($entrevista->vc_form_documento_entrevista );
			} 

	        $entrevista->vc_form_documento_entrevista = $nombre;
            \Storage::disk('entrevistasDocumentos')->put($nombre,  \File::get($file));
			
		}else{
			$mensajes = [
				'message'=>'No se puede realizar la operacion',
				'title'=>'No se ha selecionado ningun archivo. ',
                'type'=>'error',
			];
								
			return $mensajes;
		}
		
		$entrevista->tx_observacion = $request['i_obser'];
		$entrevista->i_estado = $request['i_estado'];

		$entrevista->save();

		if($entrevista->i_pk_id != 0){

			$mensajes = [
				'message'=>'Exito en la operacion',
				'title'=>'Entrevista guardada correctamente',
                'type'=>'success',
			];
			return $mensajes;
		}else{
			$mensajes = [
				'message'=>'No se puede realizar la operacion',
				'title'=>'No se ha podido cargar la solución',
                'type'=>'error',
			];
								
			return $mensajes;
		}

	}

	public function generateRandomString($length = 10, $id) { 
	    return $id."_".substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length); 
    }

	public function getEntrevista($request)
    {   
		$entrevista = Entrevista::where('i_pk_id', $request['idEntrevista'])->first();
		return $entrevista;
    }

	public function obtenerEstudianteConGrupo($vigencia, $grado, $relaciones = [])
	{
		// dd($vigencia);
		$aprobacionMatricula = Configuracion::APROBADOMATRICULA;
		$data = Matricula::where('vc_grado',$grado)
				->where('vc_year',$vigencia)
				->where('i_estado', $aprobacionMatricula)
				->with('matriculaDatos')->get();
		
		// $vigenciaLit = ParametroDetalles::find($vigencia)->vc_parametro_detalle;

		if (count($relaciones))
            $data->load($relaciones);
		$select =[];
		
		foreach ($data as $key => $matricula) {

			$student= User::where('id',$matricula->i_fk_user_estudiante)->first();
			
			if($student!=null){
				$grupousuarios=DB::table('tbl_grupo_usuario')
							   ->where('i_fk_id_usuario' , $student->id)
							   ->where('deleted_at', null)
							   ->where('i_vigengia', $vigencia)  
							   ->first();
							   
					if(  $grupousuarios != null){
						$grupo = GrupoAcademico::find($grupousuarios->i_fk_id_grupo);
						
						$select[] = [

							'id'   =>  $student['id'],
							'name' =>  $student['FullApellidos'],
							'grupo'=>  $grupousuarios->i_fk_id_grupo,
							'vc_grupo'=>  $grupo->vc_grupo
							

			        	];
					}else{
						$select[] = [

							'id'   =>  $student['id'],
							'name' =>  $student['FullApellidos'],
							'grupo'=>  null,
							'vc_grupo'=>  'No registra'
							

			        	];
					}
			}
			
		}

		$sortedSelect = collect($select)->sortByDesc('grupo')->values()->all();
		
		return $sortedSelect;
	}
	
}
