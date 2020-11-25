<?php

namespace App\Modulos\Matricula\Repository;

use educando\usuario\ParametroDetalles;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Matricula\Repository\MatriculaInterface;
use Illuminate\Support\Facades\Cache;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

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
	
	public function obtenerMisMatriculas($id, $relaciones = [])
	{
        $matriculas = Matricula::where('i_fk_id_user',$id)->get();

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
		$modulo = new Matricula;
		return $this->procesarVinculacion($modulo, $data);
	}

	public function actualizarVinculacion($request, $id)
	{
		$modulo = Matricula::find($request['i_pk_id']);
		return $this->procesarVinculacion($modulo, $request);
	}

	private function procesarVinculacion($modulo, $request)
	{
		$modulo->i_fk_id_user = $request['i_usuario'];
        $modulo->vc_grado = $request['i_grados'];
		$modulo->vc_year = $request['i_year'];
		$modulo->i_id_user_action = Auth::user()->id;
		$modulo->vc_codigo_matricula = isset($modulo->vc_codigo_matricula) ? $modulo->vc_codigo_matricula : substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 10);
		$modulo->i_estado = $request['i_estado'];
		$modulo->save();

        return $modulo;
	}

	public function dataTableVin($relaciones=[])
    {	
		
		foreach (Matricula::cursor() as $matricula) {
                $actions = '<a href="javascript:;" data-id="'.$matricula->i_pk_id.'" data-idnombre="'.$matricula->i_fk_id_user.'" data-estado="'.$matricula->i_estado.'"  data-idgrado="'.$matricula->vc_grado.'" data-idcode="'.$matricula->vc_codigo_matricula.'" data-idyear="'.$matricula->vc_year.'"  data-to="false" class="btn btn-simple btn-warning btn-icon edit"><i class="icon-pencil"></i></a>';
				$table[] = [
                    'i_pk_id' => $matricula->i_pk_id,
					'i_fk_id_user' => $matricula->usuario->fullname,
					'vc_grado' => ParametroDetalles::find($matricula->vc_grado)->vc_parametro_detalle,
					'vc_year' => ParametroDetalles::find($matricula->vc_year)->vc_parametro_detalle,
					'vc_codigo_matricula' => $matricula->vc_codigo_matricula,
					'i_estado' => Configuracion::estado($matricula->i_estado),
					'link' => $actions
                ];
                $actions = null;
            }

        return Datatables::of($table)->addIndexColumn()->rawColumns(['link'])->make(true);
	}

	public function obtenerVinculacion($relaciones = [])
	{

		$vinculaciones = Matricula::all();
		$array  = $vinculaciones->pluck('i_fk_id_user')->toArray();
	
		$matriculas = 	Matricula::with($relaciones)
						->whereIn('i_fk_id_user',$array)
						->where('i_estado','>=',1)
						->get();
					
			foreach ($matriculas as $key => $matricula) {

				$actions = '<a href="javascript:;" data-id="'.$matricula->i_pk_id.'" data-idnombre="'.$matricula->i_fk_id_user.'" data-estado="'.$matricula->i_estado.'"  data-idgrado="'.$matricula->vc_grado.'" data-idcode="'.$matricula->vc_codigo_matricula.'" data-idyear="'.$matricula->vc_year.'"  data-to="false" class="btn btn-simple btn-warning btn-icon edit"><i class="icon-pencil"></i></a>';
				$table[] = [
					'i_pk_id' => $matricula->i_pk_id,
					'i_fk_id_user' => $matricula->usuario->fullname,
					'vc_grado' => ParametroDetalles::find($matricula->vc_grado)->vc_parametro_detalle,
					'vc_year' => ParametroDetalles::find($matricula->vc_year)->vc_parametro_detalle,
					'vc_codigo_matricula' => $matricula->vc_codigo_matricula,
					'i_estado' => Configuracion::estado($matricula->i_estado),
					'link' => $actions
				];
			}
			
			$actions = null;
		

		return Datatables::of($table)->addIndexColumn()->rawColumns(['link'])->make(true);
	}

<<<<<<< HEAD
	public function obtenerMatriculasAprobacion($grado, $vigencia, $relaciones = [])
	{
		
		$data = Matricula::where('vc_grado',$grado)
		->where('vc_year',$vigencia)
		->get();

		if (count($relaciones))
            $data->load($relaciones);

		return $data;
	}

	public function registro_aprobacion_matricula($request, $relaciones = [])
    {
        
		$ids = explode(",", $request['paas']);
        $data =null;
    
		$mensaje ="";
		$mensaje_final ="";
		
        foreach ($ids as $id) {
            
			$data = Matricula::find($id);
				
				if(in_array($request['i_estado_aprobacion_registrar'], [2,3])){  //Devuelto y cancelado 
                    
                    if(in_array(Configuracion::ORDENADOR_GASTO, $array_tipo_persona)){
                        if(in_array($data->i_estado_aprobacion,[0,2]) ){
                            $data->i_estado_aprobacion_ordenador  = $request['i_estado_aprobacion_registrar'];
                        }else{
                            $data=[
                                'mensaje'=>'Requiere devolución del usuario: '.Configuracion::tipoUsuario(Configuracion::JEFE_PLANEACION).' o '.Configuracion::tipoUsuario(Configuracion::PROFESIONAL_PRESUPUESTO),
                            ];
                            return $data;
                        }
                    }elseif(in_array(Configuracion::COORDINADOR_GERENTE, $array_tipo_persona)){
                        if(in_array($data->i_estado_lider_administrativo,[0,2]) &&  in_array($data->i_estado_aprobacion_ordenador,[0,2])  &&  in_array($data->i_estado_aprobacion,[0,2]) ){
                            $data->i_estado_aprobacion_apoyo_ordenador  = $request['i_estado_aprobacion_registrar'];
                        }else{
                            $data=[
                                'mensaje'=>'Requiere devolución del usuario:'.Configuracion::tipoUsuario(Configuracion::LIDER_ADMINISTRATIVO).' , '.Configuracion::tipoUsuario(Configuracion::ORDENADOR_GASTO).' , '.Configuracion::tipoUsuario(Configuracion::JEFE_PLANEACION).' o '.Configuracion::tipoUsuario(Configuracion::PROFESIONAL_PRESUPUESTO),
                            ];
                            return $data;
                        }
					}
					
					if(in_array(Configuracion::PROFESIONAL_JURIDICA, $array_tipo_persona)){
                        if(in_array($data->i_estado_aprobacion,[0,2]) ){
                            $data->i_estado_aprobacion_juridica  = $request['i_estado_aprobacion_registrar'];
                        }else{
                            $data=[
                                'mensaje'=>'Requiere devolución del usuario: '.Configuracion::tipoUsuario(Configuracion::JEFE_PLANEACION).' o '.Configuracion::tipoUsuario(Configuracion::PROFESIONAL_PRESUPUESTO),
                            ];
                            return $data;
                        }
					}
					
                }else{

                    if(in_array(Configuracion::COORDINADOR_GERENTE, $array_tipo_persona))
                    $data->i_estado_aprobacion_apoyo_ordenador  = $request['i_estado_aprobacion_registrar'];
    
                    if(in_array(Configuracion::ORDENADOR_GASTO, $array_tipo_persona))
                    $data->i_estado_aprobacion_ordenador  = $request['i_estado_aprobacion_registrar'];
    				
					if(in_array(Configuracion::PROFESIONAL_JURIDICA, $array_tipo_persona))
					$data->i_estado_aprobacion_juridica  = $request['i_estado_aprobacion_registrar'];

				}
				
			$data->save();
			
			$mensaje_final = $mensaje_final."".$mensaje;
			
			foreach ($array_tipo_persona as $key => $value) {
				$aprobacion = new Aprobacion();
					$aprobacion->i_fk_id_aprobacion_paa=$data->i_pk_id;
					$aprobacion->vc_observacion = 'Plan Anual: '.$request['tx_observacion_estado_aprobacion'];
					$aprobacion->i_usuario = Auth()->user()->id;
					$aprobacion->i_tipo_estado = $request['i_estado_aprobacion_registrar'];
					$aprobacion->i_fk_id_tipo_usuario = $value;
				$aprobacion->save();
			}
			

            $data_obs = new Observacion(); 
                $data_obs->tx_observacion  = count($array_tipo_persona)." ".Configuracion::estado_aprobacion_plan_anual($request['i_estado_aprobacion_registrar']);
                $data_obs->i_fk_id_tablas  = $data->i_pk_id;
                $data_obs->i_tipo_tabla    = Configuracion::PLAN_ANUAL;
                $data_obs->i_estado = 0;
                $data_obs->i_fk_id_usuario =  Auth::user()->id;
            $data_obs->save();

        }
        
        return $data;
=======
	public function envioRevision($id)
	{
		$modulo = Matricula::find($id);
		$modulo->i_estado=2;
		$modulo->save();

		return $modulo;
>>>>>>> 0806389a3fef67be4ff38d055abff8e09fc63a6d
	}

}
