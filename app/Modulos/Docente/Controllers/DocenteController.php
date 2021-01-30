<?php

namespace App\Modulos\Docente\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Modulos\Matricula\Repository\MatriculaInterface;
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

class DocenteController  extends Controller {

	protected $matriculaRepository;
    protected $matriculaDatosRepository;
    protected $usuarioRepository;
    protected $parametrosRepositoryparametrosRepository;

    public function __construct(MatriculaInterface $matriculaRepository,MatriculaDatosInterface $matriculaDatosRepository, ParametroDetalleRepository $configuracion, UsuarioInterface $usuarioRepository ){
        $this->matriculaRepository=$matriculaRepository;
        $this->matriculaDatosRepository=$matriculaDatosRepository;
        $this->parametrosRepository=$configuracion;
        $this->usuarioRepository=$usuarioRepository;
    }  


	public function index()
    {

          $id =Auth::id();
          $grados = ParametroDetalles::with(['grupo.docentes' => function($query) use ($id) {
            $query->with('asignaturas')->where('i_fk_id_docente', $id);
          },'grupo.asignaturas'])->whereHas('grupo')->where('i_fk_id_parametro',Estado::CODIGO_GRADOS)->get();

        
        //$docente = User::with('grupos.grado')->find($id);
        $data = [];
    
        
       
        $data = [
            'grados'=>$grados,
            'tipo_trabajo'   =>   $this->parametrosRepository->obtenerParametro(Estado::TIPO_TRABAJO),
        ];

        return view('material.sections.docente.index',$data);
    }


    public function data_asignaturas_grupo(Request $request )
    {
        $trabajos =Trabajo::where('i_fk_id_grupo' , $request->id_grupo)->where('i_fk_id_asignatura' , $request->id_asignatura)->get();

  
         return Datatables::of( $trabajos->sortBy('i_pk_id'))
            ->addColumn('tema', function ($row) {
                return $row->i_fk_id_tema;
            })    
            ->addColumn('tarea', function ($row)  {
                return $row->vc_tarea;
            })
            ->addColumn('descripcion', function ($row) {
                return $row->tx_observacion;
            })
            ->addColumn('tipo', function ($row) {
                return $row->tipo->vc_parametro_detalle;

            })->addColumn('fecha_registro', function ($row) {
                return $row->dt_fecha_entrega;

            })->addColumn('fecha_entrega', function ($row)  {
                return $row->dt_fecha_entrega;

            })->addColumn('documento', function ($row)  {
                $ihs='<a role="button" href="" data-g="" class="delete btn blue fa fa-file-pdf-o"  title="ver" data-toggle="modal" data-target="#eliminar_asignatura" ></a>';
                return $ihs;

            })->addColumn('soluciones', function ($row)  {
                $ihs='14 de 25';
                return $ihs;

            })->addColumn('menu', function ($row)  {
                $ihs='<a role="button" href="" data-g="" class="delete btn purple fa fa-eye"  title="ver" data-toggle="modal" data-target="#eliminar_asignatura" ></a>
                <a role="button" href="" data-g="" class="delete btn green fa fa-edit"  title="ver" data-toggle="modal" data-target="#eliminar_asignatura" ></a>';
                return $ihs;

            })->rawColumns(['menu','documento'])->make(true);

    }

}
