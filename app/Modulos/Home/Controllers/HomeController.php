<?php

namespace App\Modulos\Home\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Modulos\Usuario\Tipo;
use App\Modulos\Modulo\Modulo;
use App\Modulos\Modulo\Actividad;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Modulos\Usuario\User;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Parametro\Repository\ParametroRepository;
use educando\usuario\ParametroDetalles;

class HomeController extends Controller {

	protected $parametrosRepository;
	public function __construct(ParametroRepository $configuracion){
		$this->parametrosRepository=$configuracion;

	}

	public function inicio()
	{
		

		$user = Auth::user();

		$dataUser = User::with('tiposPersona.actividades.modulo')->find($user->id);
		
		$arrayActividade = array();
		foreach ($dataUser->tiposPersona as $tipoPersona) {
			foreach ($tipoPersona->actividades as $actividad) {
				# code...
				$arrayActividade[]=$actividad->i_pk_id;
			}
		}
		
		$actividades = Actividad::with(['modulo','padre'])
					   ->whereIn('i_pk_id',array_unique($arrayActividade))
					   ->get();

		$modulosActivos = Modulo::whereIn('i_pk_id',$actividades->pluck('i_fk_id_modulo')->toArray())
						  ->where('i_estado',1)
						  ->get();

		$modulosSinPermisos = Modulo::whereNotIn('i_pk_id',$modulosActivos->pluck('i_pk_id')->toArray())
						  ->where('i_estado',1)
						  ->get();
		
		$actividades = serialize($actividades->toArray());
		$actividades = urlencode($actividades);	

		$id = serialize($user->id);
		$id = urlencode($id);		

		$data=[
			'modulos_activos'=>$modulosActivos,
			'modulos_sin_permisos'=>$modulosSinPermisos,
			'id'=> $id,
			'actividades'=>$actividades
		];

		$vector = $actividades;
		$vector = urldecode($vector);
		$user_array = unserialize($vector);
		$permissions_array = $user_array;
		$permisos =array_pluck($permissions_array, 'i_pk_id');
		$permissions_array = array_filter($permissions_array, function ($var) {
		    return ($var['i_estado']==1 && $var['i_fk_id_modulo']==1);
		});

		$actividades = $permissions_array;
					
		$menu = $this->obtenerMenu($actividades);	
		//dd($menu);	
		$_SESSION['Usuario'] = $user_array;
		$_SESSION['Usuario']['Permisos'] = $permisos;
	    return view('material.sample',$data);
	}



	public function welcome()
	{
		$user = Auth::user();

		if (!isset($user))
			return redirect()->away('http://finlandesjp.educandoparaunfuturo.com/');

		$dataUser = User::with('grupo_estudiante.asignaturas.trabajos.notas')->find($user->id);
		$asignaturas = null;
		
		if(count($dataUser->grupo_estudiante)>0){
			$asignaturas = $dataUser->grupo_estudiante->first()->asignaturas;
			$idgrupo = $dataUser->grupo_estudiante->first()->i_pk_id;
		}


		$periodos = $this->parametrosRepository->obtenerPorParametro(Configuracion::PERIODO);
		
		$dataInfo = [];
		if($asignaturas){
			foreach ($asignaturas as $key => $asignatura) {
				# code...

				foreach ($periodos as $key => $periodo) {
					# code...
					$modperiodos = ParametroDetalles::where('i_fk_id_padre',$periodo->i_pk_id)->get()->pluck('i_pk_id')->toArray();
					$trabajos = $asignatura->trabajos->where('i_fk_id_grupo',$idgrupo)->whereIn('i_fk_id_modulo',$modperiodos);
					
					$sumnota=0;
					$cont=0;
					foreach ($trabajos as $key => $trabajo) {
						# code...
						if(count($trabajo->notas->where('i_fk_id_usu_estudiante',$user->id))>0){
							if(empty($trabajo->notas->where('i_fk_id_usu_estudiante',$user->id)->first()->i_calificacion))
							$cont--;
							else
							$sumnota += $trabajo->notas->where('i_fk_id_usu_estudiante',$user->id)->first()->i_calificacion;
						}
						$cont++;
					}
	
					$dataInfo [] = [
						'asignatura' => $asignatura->vc_nombre,
						'promedio' => ($cont>0)?$sumnota/$cont:0,
						'periodo' => $periodo->vc_parametro_detalle,
					];

				}

			}
		}

		$dataColec =collect($dataInfo)->groupBy('periodo');

		$data = [
			'asignaturas' => $dataColec,
		];

		
	    return view('material.inicio',$data);
	}


	public function permiso(Request $request)
	{
		$fake_permissions="";
		

		$user = Auth::user();

		$dataUser = User::with('tiposPersona.actividades.modulo')->find($user->id);
		
		$arrayActividade = array();
		foreach ($dataUser->tiposPersona as $tipoPersona) {
			foreach ($tipoPersona->actividades as $actividad) {
				# code...
				$arrayActividade[]=$actividad->i_pk_id;
			}
		}
		
		$actividades = Actividad::with(['modulo','padre'])
					   ->whereIn('i_pk_id',array_unique($arrayActividade))
					   ->get();

		$modulosActivos = Modulo::whereIn('i_pk_id',$actividades->pluck('i_fk_id_modulo')->toArray())
						  ->where('i_estado',1)
						  ->get();

		$modulosSinPermisos = Modulo::whereNotIn('i_pk_id',$modulosActivos->pluck('i_pk_id')->toArray())
						  ->where('i_estado',1)
						  ->get();
		
		$actividades = serialize($actividades->toArray());
		$actividades = urlencode($actividades);	

		$id = serialize($user->id);
		$id = urlencode($id);		

		$data=[
			'modulos_activos'=>$modulosActivos,
			'modulos_sin_permisos'=>$modulosSinPermisos,
			'id'=> $id,
			'actividades'=>$actividades
		];
		
		
		if ($actividades )
		{
			//dd($request->has('actividades'));

			$vector = $actividades ? urldecode($actividades) : $fake_permissions;
			$vector = urldecode($vector);
			$user_array = unserialize($vector);
			$permissions_array = $user_array;
	
			$id_modulo = 1;
			$userData = User::find($user->id);
			
			
			//dd(Auth::user()->roles);

			$permissions_array = array_filter($permissions_array, function ($var) use ($id_modulo) {
			    return ($var['i_estado']==1);
			});

			$permisos =array_pluck($permissions_array, 'i_pk_id');

			$_SESSION['Usuario'] = $user_array;
			$_SESSION['Usuario']['Permisos'] = $permisos;

		
			asort($permissions_array);

			$actividades = array_filter($permissions_array, function ($var) use ($id_modulo) {
				return ($var['i_estado']==1 && $var['i_fk_id_modulo']==$id_modulo);
			});			
			
			$menu = $this->obtenerMenu($actividades);				
			
			if(!isset($_SESSION['menu'])){
				$_SESSION['menu'] = [];
			}
			$_SESSION['menu'][$id_modulo] = $menu;    
			//dd($_SESSION['menu']);

            //$persona = $this->repositorio_personas->obtener($_SESSION['Usuario'][0]);
            //$configuraciones = ConfiguracionPersona::where('i_fk_id_persona', $_SESSION['Usuario'][0])->get();

			/*$_SESSION['Usuario']['Persona'] = $persona;
			$_SESSION['Usuario']['Permisos'] = $permisos;
			$_SESSION['Usuario']['Roles'] = $configuraciones;
			$_SESSION['Nombre']=$persona["Primer_Apellido"]." ".$persona["Segundo_Apellido"]." ".$persona["Primer_Nombre"]." ".$persona["Segundo_Nombre"];
			$this->Usuario = $_SESSION['Usuario'];*/

		}else {
			if (!isset($_SESSION['Usuario']))
				$_SESSION['Usuario'] = '';
		}
 
		if ($_SESSION['Usuario'] == '')
			return redirect()->away('http://finlandesjp.educandoparaunfuturo.com/');

		return redirect('/welcome');
	}



	public function obtenerMenu($actividades){
		$menu=[];
		//inicia con los padres
		foreach ($actividades as $actividad) {
			if($actividad['i_fk_id_padre']==null){
				
				$menu[$actividad['i_pk_id'].'-'.$actividad['vc_actividad']]['submenu'] = $this->obtenerDescendencia($actividad,$actividades);
				$menu[$actividad['i_pk_id'].'-'.$actividad['vc_actividad']]['title'] =  $actividad['vc_actividad'];
				$menu[$actividad['i_pk_id'].'-'.$actividad['vc_actividad']]['i_pk_id'] =  $actividad['i_pk_id'];
				$menu[$actividad['i_pk_id'].'-'.$actividad['vc_actividad']]['icon'] = $actividad['vc_imagen'];
				$menu[$actividad['i_pk_id'].'-'.$actividad['vc_actividad']]['access'] = true;
				//$menu[$actividad['i_pk_id'].'-'.$actividad['vc_actividad']]['secure']='true';
				$menu[$actividad['i_pk_id'].'-'.$actividad['vc_actividad']]['url'] = $actividad['vc_redireccion']; 				
			}
		}
	
		
		return $menu;
	}
	public function obtenerDescendencia($actividadActual,$actividades){
		$array = [];
		foreach ($actividades as $actividad) {
			if($actividad['i_fk_id_padre']==$actividadActual['i_pk_id']){
				$subMenu = $this->obtenerDescendencia($actividad,$actividades);
				if($subMenu!=[]){
					$actividadTemp['submenu'] = $subMenu ;
				}
				$actividadTemp['title'] =  $actividad['vc_actividad'];
				$actividadTemp['icon'] = $actividad['vc_imagen'];
				$actividadTemp['access'] = true;
				//$actividadTemp['secure']='true';
				$actividadTemp['url'] = $actividad['vc_redireccion']; 
				//array_push($array,$actividadTemp);
				$array[$actividad['i_pk_id'].'-'.$actividad['vc_actividad']] = $actividadTemp;


			}
		}
		return $array;		
	}	
}
