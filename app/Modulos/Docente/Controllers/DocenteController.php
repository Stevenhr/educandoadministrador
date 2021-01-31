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
use App\Modulos\GruposAcademicos\GrupoAcademico;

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
            $query->with('asignaturas.trabajos')->where('i_fk_id_docente', $id);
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
        $trabajos =Trabajo::with('notas')
                    ->where('i_fk_id_grupo' , $request->id_grupo)
                    ->where('i_fk_id_asignatura' , $request->id_asignatura)
                    ->orderBy('dt_fecha_entrega', 'ASC')
                    ->get();
        $grupo = GrupoAcademico::find($request->id_grupo);
        $num_est = count($grupo->usuarios);
  
         return Datatables::of( $trabajos->sortBy('i_pk_id'))
            ->addColumn('tema', function ($row) {
                return $row->i_fk_id_tema;
            })    
            ->addColumn('tarea', function ($row)  {
                return $row->vc_tarea;
            })
            ->addColumn('descripcion', function ($row) {
                return '<div class="campoArea">'.$row->tx_observacion.'</div>';
            })
            ->addColumn('tipo', function ($row) {
                return (isset($row->tipo))?$row->tipo->vc_parametro_detalle:'N.R';

            })->addColumn('fecha_registro', function ($row) {
                return $row->dt_fecha_entrega;

            })->addColumn('fecha_entrega', function ($row)  {
                return $row->dt_fecha_entrega;

            })->addColumn('documento', function ($row)  {
                $ihs=' <a role="button" id="div_formulario_inscripcion"  href="'. route('ver_archivo', [ 'archivo' => isset($row['tx_documento'])?$row['tx_documento']:'', 'disk' => 'trabajos' ]) .'" class="btn green btn-xs" target="_blank">
                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                            </a>';
                return $ihs;

            })->addColumn('soluciones', function ($row) use ($num_est) {
                $evide = count($row->notas);

                return $evide." de ".$num_est;

            })->addColumn('menu', function ($row)  {
                $ihs='<a role="button" href="" class="ver_tarea btn purple fa fa-eye"  title="ver evidencia"  data-target="#ver_registros" ></a>
                <a role="button" href=""  class="eliminar_tarea btn red fa fa-trash-o"  title="eliminar" data-target="#eliminar_asignatura" data-id="'.$row->i_pk_id.'" data-grupo="'.$row->i_fk_id_grupo.'" data-asignatura="'.$row->i_fk_id_asignatura.'"></a>';
                return $ihs;

            })->rawColumns(['menu','documento','descripcion'])->make(true);

    }

}
