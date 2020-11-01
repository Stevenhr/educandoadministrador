<?php

namespace App\Modulos\Matricula\Repository;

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

	public function actualizarVinculacion()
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
		$modulo->vc_codigo_matricula = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 10);
		$modulo->save();

        return $modulo;
	}

	public function dataTableVin($relaciones=[])
    {	

		foreach (Matricula::cursor() as $matricula) {
                $actions = '<a href="javascript:;" data-id="'.$matricula->i_pk_id.'" data-nombre="'.$matricula->i_fk_id_user.'" data-estado="'.$matricula->i_estado.'"  data-grado="'.$matricula->vc_grado.'" data-imagen="'.$matricula->vc_codigo_matricula.'"  data-to="false" class="btn btn-simple btn-warning btn-icon edit"><i class="icon-pencil"></i></a>';
                $table[] = [
                    'i_pk_id' => $matricula->i_pk_id,
                    'i_fk_id_user' => $matricula->i_fk_id_user,
                    'vc_grado' => $matricula->vc_grado,
					'vc_year' => $matricula->vc_year,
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
		/*$vinculaciones = Matricula::all();
		$array  = $vinculaciones->pluck('i_fk_id_user')->toArray();
		
		$matriculas = 	Matricula::with($relaciones)
						->whereIn('i_fk_id_user',$array)
						->where('i_estado','>=',1)
						->get();
        //dd($matriculas);         
		 $table=[];
            foreach ($matriculas as $matricula) {
				//dd($matricula->usuario);
				foreach ($matricula->usuario as $value) {
					dd($value);
					$table[] = [
                        'i_pk_id'               => $matricula->i_pk_id,
                        //'i_fk_id_user'          => $value->full_name,
                        'vc_grado'              => $matricula->vc_grado,
						'vc_year'               => $matricula->vc_year,
						'vc_codigo_matricula'   => $matricula->vc_codigo_matricula,
                        //'link'                  => $actions
					];
					
				}
				dd($table);
                $actions = null;
            }
            
		return Datatables::of($table)->addIndexColumn()->rawColumns(['link'])->make(true);*/
		$vinculaciones = Matricula::all();
		$array  = $vinculaciones->pluck('i_fk_id_user')->toArray();
		
		$matriculas = 	Matricula::with($relaciones)
						->whereIn('i_fk_id_user',$array)
						->where('i_estado','>=',1)
						->get();

			foreach ($matriculas as $key => $matricula) {
				dd($matricula);
				$actions = '<a href="javascript:;" data-id="'.$matricula->i_pk_id.'" data-nombre="'.$matricula->i_fk_id_user.'" data-estado="'.$matricula->i_estado.'"  data-grado="'.$matricula->vc_grado.'" data-imagen="'.$matricula->vc_codigo_matricula.'"  data-to="false" class="btn btn-simple btn-warning btn-icon edit"><i class="icon-pencil"></i></a>';
				$table[] = [
					'i_pk_id' => $matricula->i_pk_id,
					'i_fk_id_user' => $matricula->usuario->fullname,
					'vc_grado' => $matricula->vc_grado,
					'vc_year' => $matricula->vc_year,
					'vc_codigo_matricula' => $matricula->vc_codigo_matricula,
					'i_estado' => Configuracion::estado($matricula->i_estado),
					'link' => $actions
				];
			}
			
			$actions = null;
		

		return Datatables::of($table)->addIndexColumn()->rawColumns(['link'])->make(true);
	}

    


}
