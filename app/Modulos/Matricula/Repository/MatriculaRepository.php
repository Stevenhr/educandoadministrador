<?php

namespace App\Modulos\Matricula\Repository;

use App\Modulos\Matricula\Matricula;
use App\Modulos\Matricula\Repository\MatriculaInterface;
use Illuminate\Support\Facades\Cache;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;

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
}
