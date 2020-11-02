<?php

namespace App\Modulos\Matricula\Repository;

use App\Modulos\Matricula\MatriculaDatos;
use App\Modulos\Matricula\Repository\MatriculaDatosInterface;
use Illuminate\Support\Facades\Cache;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class MatriculaDatosRepository implements MatriculaDatosInterface
{
	public function __construct(){}

	public function crear($data)
	{
		$modulo = new MatriculaDatos;
		return $this->procesar($modulo, $data);
	}

    public function dataTable($relaciones=[])
    {

            foreach (MatriculaDatos::cursor() as $modulo) {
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
        $modulo = MatriculaDatos::find($request['i_pk_id']);

		return $this->procesar($modulo, $request);
	}

	public function obtener($id, $relaciones = [])
	{
        $modulo = MatriculaDatos::find($id);

		if (count($relaciones))
            $modulo->load($relaciones);

		return $modulo;
    }
    
    public function obtenerPorMatricula($id, $relaciones = [])
	{
        $modulo = MatriculaDatos::where('i_fk_id_matricula',$id)->first();

		if (count($relaciones))
            $modulo->load($relaciones);

		return $modulo;
	}

	public function eliminar($id)
	{
        $modulo = MatriculaDatos::find($id);

		return $modulo->delete();
	}

	public function obtenerTodo( $relaciones = [])
	{
        $modulo = MatriculaDatos::all();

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


	public function crearRegistroImg($data)
	{
		
		$file = $data->file('photo');
		$extension = $file->getClientOriginalExtension();
		$nombre = $this->generateRandomString(20).".".$extension;
		\Storage::disk('perfilMatricula')->put($nombre,  \File::get($file));
		
		$matricula = $this->obtenerPorMatricula($data['id_matricula']);
		if($matricula){

			\Storage::disk('perfilMatricula')->delete($matricula['vc_imagen_foto']);
            $matricula['vc_imagen_foto'] = $nombre;
            $matricula['i_fk_id_user'] = Auth::id();
			$matricula->save();

		}else
		{
			$matricula = new MatriculaDatos;
            $matricula['i_fk_id_matricula'] = $data['id_matricula'];
            $matricula['vc_imagen_foto'] = $nombre;
            $matricula['i_fk_id_user'] = Auth::id();
			$matricula->save();
        }
        
        return true;
	
	}


	public function generateRandomString($length = 10) { 
	    return substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length); 
    } 

    


}
