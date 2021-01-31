<?php

namespace App\Modulos\Trabajo\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Modulos\Trabajo\Interfaces\TrabajoInterface;
use App\Modulos\Matricula\Repository\MatriculaDatosInterface;
use App\Modulos\Modulo\Requests\UpdateModuloRequest;
use App\Modulos\Modulo\Requests\SaveModuloRequest;
use educando\usuario\Repository\ParametroDetalleRepository;
use educando\usuario\Repository\UsuarioInterface;
use App\Modulos\Usuario\User;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Parametrizable\ParametroDetalles;
use App\Modulos\Estado\Estado;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use  App\Modulos\Trabajo\Trabajo;

class TrabajoController  extends Controller {

	protected $trabajoRepository;
    protected $matriculaDatosRepository;
    protected $usuarioRepository;
    protected $parametrosRepositoryparametrosRepository;

    public function __construct(TrabajoInterface $trabajoRepository,MatriculaDatosInterface $matriculaDatosRepository, ParametroDetalleRepository $configuracion, UsuarioInterface $usuarioRepository ){
        $this->trabajoRepository=$trabajoRepository;
        $this->matriculaDatosRepository=$matriculaDatosRepository;
        $this->parametrosRepository=$configuracion;
        $this->usuarioRepository=$usuarioRepository;
    }  


	public function index()
    {
    }
    
    public function guardar_trabajo(Request $request )
    {

        if($request['i_id_trabajo']==0){
            if ($this->trabajoRepository->crear($request->all()))
            {
                return response()->json([
                    'title'     => '¡Bien hecho!',
                    'message'   => 'Datos creados correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'title'     => 'Lo sentimos',
                    'message'   => 'No se pudo completar tu solicitud.',
                ], 200);
            }
        }else{
            //dd($request->all());
            if ($this->trabajoRepository->actualizar($request->all()))
            {
                return response()->json([
                    'title'     => '¡Bien hecho!',
                    'message'   => 'Datos actualizados correctamente.',
                ], 200);
            } else {
                
                return response()->json([
                    'title'     => 'Lo sentimos',
                    'message'   => 'No se pudo Eliminar, ya que la matricula tiene datos registrados',
                ], 200);
            }
        }
    }

    public function delete_trabajo(Request $request, $id)
    {

        return $this->trabajoRepository->eliminar($id);
    }

}
