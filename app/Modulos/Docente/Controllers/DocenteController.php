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
use App\Modulos\Nota\Nota;
use Illuminate\Support\Facades\Storage;
use App\Modulos\Docente\Desarrollo;
use App\Jobs\CalcularNotasAsignaturaJob;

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
          $grados = ParametroDetalles::has('grupo')->with(
            [
                'grupo' => function($query) use ($id) {
                    $query->whereHas('docentes', function ($query)  use ($id){ 
                        $query->with('asignaturas')->where('i_fk_id_docente', $id);
                    })->where('i_pk_id' ,'>' , 0)->where('vc_year' , Configuracion::VIGENCIA_ACTUAL_NEW);
                }
                /*'grupo.docentes' => function($query) use ($id) {
                    $query->with('asignaturas.trabajos')->where('i_fk_id_docente', $id);
                },'grupo.asignaturas'*/
            
            ])->where('i_fk_id_parametro',Estado::CODIGO_GRADOS)->get();

        $data = [];
    
        
        $mod = $this->parametrosRepository->obtenerParametro(Estado::MODULOS);
        ksort($mod);
        $tip = $this->parametrosRepository->obtenerParametro(Estado::TIPO_TRABAJO);
        ksort($tip);
        $data = [
            'grados'=>$grados,
            'modulos'=> $mod,
            'docente'=> $id,
            'tipo_trabajo'   =>   $tip,
        ];
        
        return view('material.sections.docente.index',$data);
    }


    public function data_asignaturas_grupo(Request $request )
    {

        $idPeriodo = Configuracion::getPeriodo($request->id_periodo);
        $periodo = ParametroDetalles::with('modulos')->find($idPeriodo);
    
        $modulos = $periodo->modulos->pluck('i_pk_id')->toArray();
        $trabajos =Trabajo::with('notas')
                    ->where('i_fk_id_grupo' , $request->id_grupo)
                    ->where('i_fk_id_asignatura' , $request->id_asignatura)
                    ->whereIn('i_fk_id_modulo' , $modulos)
                    ->orderBy('dt_fecha_entrega', 'ASC')
                    ->get();
        $grupo = GrupoAcademico::find($request->id_grupo);
        $num_est = count($grupo->usuarios);
        $mod_inhabi_subir_notas = Configuracion::MODULOS_INHABILITADO_SUBIR_NOTAS;

         return Datatables::of( $trabajos->sortBy('i_pk_id'))
            ->addColumn('id', function ($row) {
                $nivelacion = '';
                if($row->i_nivelacion==1)
                $nivelacion = '<br><br><span class="label label-sm label-warning">Nivelación</span>';

                return '<b>'.$row->i_pk_id.'</b>'.$nivelacion;
            })
            ->addColumn('tema', function ($row) {
                return '<div class="campoArea"><b>Tema: </b>'.$row->i_fk_id_tema.'<br><b>Subtema:</b>  '.$row->vc_tarea.' <br><b>Mecanismo:</b> '.$row->tx_observacion.'</div>';
            })    
           
            ->addColumn('tipo', function ($row) {
                return (isset($row->tipo))?$row->tipo->vc_parametro_detalle:'N.R';

            })
            ->addColumn('evidencia', function ($row) {
                return ( ($row->i_evidencia==1) ?'<span class="label label-success"> Si </span>':'<span class="label label-info"> No </span>');

            })
            ->addColumn('modulo', function ($row) {
                return (isset($row->tipo))?$row->modulo->vc_parametro_detalle:'N.R';

            })->addColumn('fecha_registro', function ($row) {
                return  $row->created_at->format('Y-m-d');

            })->addColumn('fecha_entrega', function ($row)  {
                return $row->dt_fecha_entrega;

            })->addColumn('documento', function ($row)  {
                $ihs='';
                if(isset($row['tx_documento']))
                $ihs=' <a role="button" id="div_formulario_inscripcion"  href="'. route('ver_archivo', [ 'archivo' => isset($row['tx_documento'])?$row['tx_documento']:'', 'disk' => 'trabajos' ]) .'" class="btn red-pink btn-xs" target="_blank">
                                <i class="fa fa-file-pdf-o"></i> 
                            </a>';
                return $ihs;

            })->addColumn('soluciones', function ($row) use ($num_est) {
                
                if($row->i_evidencia==0)
                return "";

                $evide = count($row->notas);

                return $evide." de ".$num_est;

            })->addColumn('menu', function ($row) use ($mod_inhabi_subir_notas)   {

                $grupo = "GRUPO: ".$row->grupo->vc_grupo;
                $asignatura = "ASIGNATURA: ".$row->asignatura->vc_nombre;

              //  $row->modulo->vc_parametro_detalle

                $inhabilitarSubirNotas="";

                if(in_array($row->modulo->i_pk_id, $mod_inhabi_subir_notas)){
                     $inhabilitarSubirNotas="disabled";
                }

                if($row->i_evidencia==1)
                    $ihs='<button role="button" href="" class="ver_tarea btn green fa fa-eye"  data-id="'.$row->i_pk_id.'" data-tarea="'.$row->vc_tarea.'" title="ver evidencia"  data-target="#ver_registros" '.$inhabilitarSubirNotas.' ></button>
                    <a role="button" href=""  class="editar_tarea btn btn-warning fa fa-edit"  title="Editar" data-target="#eliminar_asignatura" data-gruponame="'.$grupo.'" data-asignaturaname="'.$asignatura.'" data-id="'.$row->i_pk_id.'" data-grupo="'.$row->i_fk_id_grupo.'" data-asignatura="'.$row->i_fk_id_asignatura.'"></a>
                    <a role="button" href=""  class="eliminar_tarea btn red fa fa-trash-o"  title="eliminar" data-target="#eliminar_asignatura" data-id="'.$row->i_pk_id.'" data-grupo="'.$row->i_fk_id_grupo.'" data-asignatura="'.$row->i_fk_id_asignatura.'"></a>';
                else
                    $ihs='<button role="button" href="" class="ver_tarea_sin_evidencia btn green fa fa-eye"  data-id="'.$row->i_pk_id.'"  data-tarea="'.$row->vc_tarea.'" title="ver evidencia"  data-target="#ver_registros" '.$inhabilitarSubirNotas.' ></button>
                    <a role="button" href=""  class="editar_tarea btn btn-warning fa fa-edit"  title="Editar" data-target="#eliminar_asignatura" data-gruponame="'.$grupo.'" data-asignaturaname="'.$asignatura.'" data-id="'.$row->i_pk_id.'" data-grupo="'.$row->i_fk_id_grupo.'" data-asignatura="'.$row->i_fk_id_asignatura.'"></a>
                    <a role="button" href=""  class="eliminar_tarea btn red fa fa-trash-o"  title="eliminar" data-target="#eliminar_asignatura" data-id="'.$row->i_pk_id.'" data-grupo="'.$row->i_fk_id_grupo.'" data-asignatura="'.$row->i_fk_id_asignatura.'"></a>';

                return $ihs;

            })->rawColumns(['id','menu','documento','evidencia','tema','tarea','fecha_registro'])->make(true);

    }

    public function data_evidencia(Request $request )
    {
        $trabajo =Trabajo::with('notas')->find($request->id_trabajo);
        $grupo = GrupoAcademico::find($trabajo->i_fk_id_grupo);
        $evidencias = $trabajo->notas;
        $num_est = count($grupo->usuarios);
        
         return Datatables::of( $grupo->usuarios->sortBy('id'))
            ->addColumn('id', function ($row) {
                return $row->id;
            })->addColumn('estudiante', function ($row) {
                return $row->FullApellidos;
            })->addColumn('observacion', function ($row) use ($evidencias) {
                $evi = $evidencias->firstWhere('i_fk_id_usu_estudiante',$row->id);
                
                if($evi)
                    return '<div class="campoArea">'.$evi->tx_observacion.'</div>';
                else
                    return '';
            })->addColumn('fecha', function ($row) use ($evidencias, $trabajo) {
                $evi = $evidencias->firstWhere('i_fk_id_usu_estudiante',$row->id);
                
                if($evi){

                    if($trabajo->dt_fecha_entrega >= $evi->dt_fecha_entrega)
                        return $evi->dt_fecha_entrega ;
                    else
                        return '<span class="bg-red bg-font-red uppercase">'.$evi->dt_fecha_entrega.'</span>' ;
                
                }else{
                    return '';
                }
            })->addColumn('estado', function ($row) use ($evidencias)  {
                return "";
            })->addColumn('nota', function ($row) use ($evidencias , $trabajo)  {
                $evi = $evidencias->firstWhere('i_fk_id_usu_estudiante',$row->id);
                
                if($evi)
                    return '<input type="number"  style="width : 70px; " step="0.5" min="0" max="5" class="form-control califica_nota" value="'.$evi->i_calificacion.'" name="form_id_asignatura" id ="form_id_asignatura"  data-nota="'.$evi->i_pk_id.'" data-trabajo="0" ><span style="display:none" class="glyphicon glyphicon-ok font-green-jungle" id="'.$evi->i_pk_id.'_label"> </span> ';
                else
                    return '<input type="number"  style="width : 70px; background: antiquewhite;" step="0.5" min="0" max="5" class="form-control califica_nota" value="" name="form_id_asignatura" id ="form_id_asignatura" data-nota=""  data-estudiante="'.$row->id.'" data-trabajo="'.$trabajo->i_pk_id.'"><span style="display:none; " class="glyphicon glyphicon-ok font-green-jungle" id="'.$row->id.'_label"> </span> ';

            })->addColumn('observacion_docente', function ($row) use ($evidencias)  {
                $evi = $evidencias->firstWhere('i_fk_id_usu_estudiante',$row->id);
                
                if($evi)
                    return '<textarea  class="form-control observacion_nota"  name="form_id_asignatura" data-nota="'.$evi->i_pk_id.'"  > '.$evi->tx_observacion_docente.'</textarea> <span style="display:none" class="glyphicon glyphicon-ok font-green-jungle" id="'.$evi->i_pk_id.'_label_t"> </span> ';
                else
                    return '';
            })->addColumn('evidencia', function ($row) use ($evidencias)  {

                $evi = $evidencias->Where('i_fk_id_usu_estudiante',$row->id)->first();
                
                if($evi){

                    $url = "http://finlandesjp.educandoparaunfuturo.com/storage/assets/evidencia/".$evi->tx_evidencia;

                    return  ' <a role="button" href="'. route('ver_archivo', [ 'archivo' => isset($evi->tx_evidencia)?$evi->tx_evidencia:'', 'disk' => 'evidencia' ]) .'" class="btn blue btn-xs " target="_blank">
                    <i class="glyphicon glyphicon-circle-arrow-down"></i> </a>  <a role="button" href="" class="btn blue btn-xs visualizador-evidencia" data-url="'. $url .'" ><i class="fa fa-eye evidencia"></i> </a>
                    ';//</a>  <a role="button" href="" class="btn blue btn-xs visualizador-evidencia" data-url="'. $url .'" ><i class="fa fa-eye evidencia"></i> </a>
                }
                else{

                    return '';
                }

            })->addColumn('permiso', function ($row) use ($evidencias, $trabajo)  {
                    $estado_checkbox ='';
                    //$estado_checkbox ='checked';
                    $data = json_decode($trabajo->tx_permiso);
                    if(is_array($data) && count($data)>0)
                    if (in_array($row->id, $data)) {
                        $estado_checkbox ='checked';
                    }

                    return $checked ='<input type="checkbox" class="permiso_trabajo" '.$estado_checkbox.' data-target="#check" data-idEstu="'.$row->id.'"  data-idTrab="'.$trabajo->i_pk_id.'" ><span style="display:none" class="glyphicon glyphicon-ok font-green-jungle" id="'.$row->id.'_label_permiso"></span>';

            })->addColumn('notificacion', function ($row) use ($evidencias, $trabajo)  {
                $evi = $evidencias->firstWhere('i_fk_id_usu_estudiante',$row->id);
                $estado_checkbox ='';
                
                if (isset($evi->i_notificacion)) {
                    if($evi->i_notificacion != null){
                        $estado_checkbox ='checked';
                    }
                }

                return $checked ='<input type="checkbox" class="notificacion_trabajo" '.$estado_checkbox.' data-target="#check" data-idEstu="'.$row->id.'"  data-idTrab="'.$trabajo->i_pk_id.'" ><span style="display:none" class="glyphicon glyphicon-ok font-green-jungle" id="'.$row->id.'_label_permiso"></span>';

            })->rawColumns(['evidencia','observacion','nota','observacion_docente','fecha','permiso','notificacion'])->make(true);

    }

    public function guardar_nota(Request $request )
    {

        $nota = [];

            if($request->calificacion != ""){
            
                if($request->trabajo>0){
                
                    $nota = Nota::where('i_fk_id_trabajo', $request->trabajo)->where( 'i_fk_id_usu_estudiante', $request->estudiante)->first();
                    
                    if($nota==null)
                    $nota =  new Nota();


                    $nota->i_fk_id_trabajo = $request->trabajo;
                    $nota->i_fk_id_usu_estudiante = $request->estudiante;
                    $nota->i_calificacion = $request->calificacion;

                }else{
                    $nota = Nota::find($request->nota);
                    $nota->i_calificacion = $request->calificacion;
                }

                $nota->save();
                return $nota;

            }
            
            return $nota;
            
    }

    public function guardar_observacion(Request $request )
    {
            $nota = Nota::find($request->nota);
            $nota->tx_observacion_docente = $request->observacion;
            $nota->save();
            return $nota;
    }

   

    public function data_sin_evidencia(Request $request )
    {
        $trabajo =Trabajo::with('notas')->find($request->id_trabajo);
        $grupo = GrupoAcademico::find($trabajo->i_fk_id_grupo);
        $evidencias = $trabajo->notas;
        $num_est = count($grupo->usuarios);
    
         return Datatables::of( $grupo->usuarios->sortBy('id'))
            ->addColumn('id', function ($row) {
                return $row->id;
            })->addColumn('estudiante', function ($row) {
                return $row->FullApellidos;
            })->addColumn('observacion', function ($row)  {
                    return 'N/A';
            })->addColumn('fecha', function ($row) {
                    return 'N/A';
            })->addColumn('estado', function ($row)  {
                return "";
            })->addColumn('nota', function ($row) use ($request,$evidencias)  {
                $evi = $evidencias->firstWhere('i_fk_id_usu_estudiante',$row->id);
                
                if($evi)
                    return '<input type="number"  style="width : 70px; " step="0.5" min="0" max="5" class="form-control califica_nota_sin_evidencia" value="'.$evi->i_calificacion.'" name="form_id_asignatura" id ="form_id_asignatura" data-trabajo="'.$request->id_trabajo.'"  data-estudiante="'.$row->id.'" ><span style="display:none" class="glyphicon glyphicon-ok font-green-jungle" id="'.$row->id.'_label"> </span> ';
                else
                    return '<input type="number"  style="width : 70px; " step="0.5" min="0" max="5" class="form-control califica_nota_sin_evidencia" value="" name="form_id_asignatura" id ="form_id_asignatura" data-trabajo="'.$request->id_trabajo.'"  data-estudiante="'.$row->id.'" ><span style="display:none" class="glyphicon glyphicon-ok font-green-jungle" id="'.$row->id.'_label"> </span> ';
                    
            })->addColumn('observacion_docente', function ($row) use ($request,$evidencias)  {
                $evi = $evidencias->firstWhere('i_fk_id_usu_estudiante',$row->id);
                
                if($evi)
                    return '<textarea  class="form-control observacion_nota_sin_evidencia"  name="form_id_asignatura" data-trabajo="'.$request->id_trabajo.'"  data-estudiante="'.$row->id.'" > '.$evi->tx_observacion_docente.'</textarea> <span style="display:none" class="glyphicon glyphicon-ok font-green-jungle" id="'.$evi->i_pk_id.'_label_t"> </span> ';
                else
                    return '<textarea  class="form-control observacion_nota_sin_evidencia"  name="form_id_asignatura" data-trabajo="'.$request->id_trabajo.'"  data-estudiante="'.$row->id.'" > </textarea> <span style="display:none" class="glyphicon glyphicon-ok font-green-jungle" > </span> ';

            })->addColumn('evidencia', function ($row)  {
                    return 'N/A';

            })->addColumn('permiso', function ($row) use ($evidencias, $trabajo)  {
                return 'N/A';
            })->addColumn('notificacion', function ($row) use ($trabajo, $evidencias)  {
                $evi = $evidencias->firstWhere('i_fk_id_usu_estudiante',$row->id);
                $estado_checkbox ='';
        
                if (isset($evi->i_notificacion)) {
                    if($evi->i_notificacion != null){
                        $estado_checkbox ='checked';
                    }
                }

                return $checked ='<input type="checkbox" class="notificacion_trabajo" '.$estado_checkbox.' data-target="#check" data-idEstu="'.$row->id.'"  data-idTrab="'.$trabajo->i_pk_id.'" ><span style="display:none" class="glyphicon glyphicon-ok font-green-jungle" id="'.$row->id.'_label_permiso"></span>';

            })->rawColumns(['evidencia','observacion','nota','observacion_docente','notificacion'])->make(true);

    }


    public function guardar_nota_sin_evidencia(Request $request )
    {
            $nota = Nota::where('i_fk_id_trabajo', $request->trabajo)->where( 'i_fk_id_usu_estudiante', $request->estudiante)->first();

            if($nota)
            {
                $nota->i_calificacion = $request->calificacion;
            }else{
                
                $nota =  new Nota();
                $nota->i_fk_id_trabajo = $request->trabajo;
                $nota->i_fk_id_usu_estudiante = $request->estudiante;
                $nota->i_calificacion = $request->calificacion;
           
            }
            
            $nota->save();
            
            return $nota;
    }

    public function guardarNotasBulk(Request $request)
    {
        $notas = $request->input('notas');
        $trabajoId = $notas[0]['trabajo'];

        foreach ($notas as $nota) {
            Nota::updateOrCreate(
                [
                    'i_fk_id_trabajo' => $nota['trabajo'],
                    'i_fk_id_usu_estudiante' => $nota['estudiante']
                ],
                ['i_calificacion' => $nota['calificacion']]
            );
        }

        // 🔥 Obtener contexto desde el trabajo
        $trabajo = Trabajo::with('modulo')->findOrFail($trabajoId);
        
        CalcularNotasAsignaturaJob::dispatch(
            $trabajo->modulo->i_fk_id_padre, //periodo
            $trabajo->i_fk_id_grupo,
            $trabajo->i_fk_id_asignatura
        )->delay(now()->addSeconds(2));

        return response()->json(['message' => 'Notas guardadas correctamente']);
    }


    public function guardar_observacion_sin_evidencia(Request $request )
    {

            $nota = Nota::where('i_fk_id_trabajo', $request->trabajo)->where( 'i_fk_id_usu_estudiante', $request->estudiante)->first();

            if($nota)
            {
                $nota->tx_observacion_docente = $request->observacion;
            }else{
                
                $nota =  new Nota();
                $nota->i_fk_id_trabajo = $request->trabajo;
                $nota->i_fk_id_usu_estudiante = $request->estudiante;
                $nota->tx_observacion_docente = $request->observacion;
           
            }
            
            $nota->save();
            return $nota;

    }

   public function desarrolloAcademico()
{
    $idDocente=auth()->user()->id;
    $vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;

    if ($idDocente == 4095) {
        $gruposQuery = GrupoAcademico::where('vc_year', $vigenciaActual)
            ->whereNull('deleted_at')
            ->get();

        $grupos = [];
        foreach ($gruposQuery as $grupo) {
            $grupos[$grupo->i_pk_id] = $grupo->vc_grupo;
        }
        $data = [
            'docente'=>$idDocente,
            'grupos'=>$grupos
        ];
        return view('material.sections.docente.indexDesarrolloAcademico', $data);
    }
    // Obtener los grupos del docente
    $docenteGrupos = User::with(['grupos' => function ($query) use ($vigenciaActual) {
        $query->where('vc_year', $vigenciaActual);
    }])->where('id', $idDocente)->whereNull('deleted_at')->first();
    $grupos = [];
    if ($docenteGrupos && $docenteGrupos->grupos) {
        foreach ($docenteGrupos->grupos->unique() as $grupo) {
            $grupos[$grupo->i_pk_id] = $grupo->vc_grupo;
        }
    }
    $data = [
        'docente' => $idDocente,
        'grupos' => $grupos
    ];
    return view('material.sections.docente.indexDesarrolloAcademico', $data);
}

    public function createDesarrolloAcademico(Request $request)
    {
        
        $desarrollo = new Desarrollo();

        if ($request->hasFile('evidencia')) {

            $nombre = $this->generateRandomString(20,$request['grupo'] ).".".$request->file('evidencia')->clientExtension();
			\Storage::disk('desarrolloActividades')->put($nombre, \File::get($request->file('evidencia')));

            // $url = Storage::disk('public')->put('/desarrolloActividades',$request->file('evidencia'));
            
            $desarrollo->dt_fecha = $request->fecha;
            $desarrollo->i_fk_id_grupo = $request->grupo;
            $desarrollo->vc_descripcion = $request->descripcion;
            $desarrollo->vc_evidencia = $nombre;
            $desarrollo->i_fk_id_docente = $request->id_docente;
            $desarrollo->save();

            return ($desarrollo);
            
        }else{

            $mensajes = [
				'message'=>'Error',
				'title'=>'No se ha podido crear el registro',
				'type'=>'error'
			];
	
			return $mensajes;
        }
        
    }

    public function obtenerRegistros(Request $request){

        $contenidos = Desarrollo::where('i_fk_id_docente', $request->idUser)->get();
        
        return Datatables::of($contenidos->sortByDesc('i_pk_id'))
        ->addColumn('id', function ($row) {
            return $row->i_pk_id;
        })->addColumn('fecha', function ($row) {
            return $row->dt_fecha;
        })->addColumn('descripcion', function ($row) {
            return $row->vc_descripcion;
        })->addColumn('usuario', function ($row) {
            return $row->usuario->full_name;
        })->addColumn('contenido', function ($row) {
            // $contenido = '<a role="button" href="" data-gram="' . $row->i_pk_id . '"  class="edit-modal btn btn-danger btn-xs fa fa-file"  title="Editar" data-toggle="modal" data-target="#editar_observacion_bol" ></a>';

            // //$url = "http://finlandesjp.educandoparaunfuturo.com/storage/".$row->vc_evidencia;
            // $ruta = route('ver_archivo',['archivo'=>(isset($row->vc_evidencia)) ? $row->vc_evidencia: '' , 'disk' => 'desarrolloActividades']);

            // return  ' <a role="button" href="'. $ruta .'" class="btn blue btn-xs " target="_blank">
            // <i class="glyphicon glyphicon-circle-arrow-down"></i> </a>  ';

            $evidencia =$row->vc_evidencia;
            $path = url('storage/assets/desarrolloActividades/'.$evidencia);

            $acciones=' <a role="button" href="'.$path.'" data-boton="' .$path . '" id="evidencia" class = "btn blue btn-xs" data-target="#visualizacion_acudiente" title="Visualizado" target="_blank" ><i class="glyphicon glyphicon-circle-arrow-down"></i></a>';

            return $evidencia == null ? 'Sin evidencia' : $acciones;

        })->addColumn('editar', function ($row) {
            $acciones = '
            <a role="button" href="" data-gram="' . $row->i_pk_id . '" data-user="' . $row->usuario->id . '"  class="edit-modal btn btn-info fa fa-pencil"  title="Editar" data-toggle="modal" data-target="#editar_registro" ></a>';
            return $acciones;
        })->addColumn('eliminar', function ($row) {
            $acciones = '
            <a role="button" href="" data-gram="' . $row->i_pk_id . '" data-user="' . $row->usuario->id . '" class="delete btn btn-danger fa fa-trash"  title="Eliminar" data-toggle="modal" data-target="#eliminar_registro" ></a>';
            return $acciones;
        })
        ->rawColumns(['contenido','editar','eliminar'])->make(true);
    }

    public function eliminarRegistros($idRegistro){

        $contenidos = Desarrollo::find($idRegistro);

        if($contenidos != null){
           if($contenidos->delete())
           {
                $mensajes = [
                'message'=>'Exito en la operacion',
                    'title'=>'Registro eliminado correctamente',
                    'type'=>'success'
                ];

                return $mensajes;

           }else{
            $mensajes = [
                'message'=>'Ocurrio un problema al eliminar el registro',
                'title'=>'Lo sentimos',
                'type'=>'error'
            ];
            
            return $mensajes;

           }
        }else{
            $mensajes = [
                'message'=>'No se puede eliminar el registro.',
                'title'=>'Lo sentimos',
                'type'=>'error'
            ];
                
            return $mensajes;
        }

    }

    public function editarRegistros($idRegistro){

        $contenidos = Desarrollo::find($idRegistro);
		return $contenidos;
        
    }

    public function generateRandomString($length = 10, $id) { 
	    return $id."_".substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length); 
    } 

}
