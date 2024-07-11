<?php

namespace App\Modulos\Trabajo\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Modulos\Trabajo\Interfaces\TrabajoInterface;
use App\Modulos\Nota\Interfaces\NotaInterface;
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
use Validator;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use App\Modulos\Asignatura\Asignatura;

class TrabajoController  extends Controller {

	protected $trabajoRepository;
    protected $matriculaDatosRepository;
    protected $usuarioRepository;
    protected $parametrosRepositoryparametrosRepository;
    protected $notaRepository;

    public function __construct(TrabajoInterface $trabajoRepository,MatriculaDatosInterface $matriculaDatosRepository, ParametroDetalleRepository $configuracion, UsuarioInterface $usuarioRepository  , NotaInterface $notaRepository){
        $this->trabajoRepository=$trabajoRepository;
        $this->matriculaDatosRepository=$matriculaDatosRepository;
        $this->parametrosRepository=$configuracion;
        $this->usuarioRepository=$usuarioRepository;
        $this->notaRepository=$notaRepository;
    }  


	public function index()
    {
         $id =Auth::id();
          $grados = ParametroDetalles::has('grupo')->with(
            [
                'grupo' => function($query) use ($id) {
                    $query->whereHas('docentes', function ($query)  use ($id){ 
                        $query->with('asignaturas')->where('i_fk_id_docente', $id);
                    })->where('i_pk_id' ,'>' , 0)->where('vc_year' , Configuracion::VIGENCIA_ACTUAL);
                }
                /*'grupo.docentes' => function($query) use ($id) {
                    $query->with('asignaturas.trabajos')->where('i_fk_id_docente', $id);
                },'grupo.asignaturas'*/
            
            ])->where('i_fk_id_parametro',Estado::CODIGO_GRADOS)->get();

        $data = [];
     $modu=ParametroDetalles::whereHas('modulos', function($query) {
            $query->where('i_fk_id_parametro', 30);
        })->pluck('vc_parametro_detalle')->toArray();
        $gra = $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS);
                ksort($gra);
        $mod = $this->parametrosRepository->obtenerParametro(Estado::MODULOS);
        ksort($mod);
        $tip = $this->parametrosRepository->obtenerParametro(Estado::TIPO_TRABAJO);
        ksort($tip);
        $asignaturas = Asignatura::where('i_estado', 1)->pluck('vc_nombre')->toArray();
        sort($asignaturas);

        $data = [
            'gradosm'=>$gra,
            'grados'=>$grados,
            'modulos'=> $modu,
            'docente'=> $id,
            'asignaturas'=>$asignaturas,
            'tipo_trabajo'   =>   $tip,
        ];
        return view("material.sections.trabajos _general.creacionTrabajosForm",$data);
}
            public function obtener_Parametros()
            {
                $id = Auth::id();
                

                $grupos=GrupoAcademico::where('i_estado', 1)->pluck('vc_grupo','i_pk_id')->toArray();
                ksort($grupos);
                $gra = $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS);
                ksort($gra);
                $mod = $this->parametrosRepository->obtenerParametro(Estado::MODULOS);
                ksort($mod);
                $tip = $this->parametrosRepository->obtenerParametro(Estado::TIPO_TRABAJO);
                ksort($tip);
                $asignaturas = Asignatura::where('i_estado', 1)->pluck('vc_nombre')->toArray();
                ksort($asignaturas);

                $data = [
                    'grados' => $gra,
                    'modulos' => $mod,
                    'docente' => $id,
                    'asignaturas' => $asignaturas,
                    'tipo_trabajo' => $tip,
                    'grupos' => $grupos,
                ];

                return response()->json($data);
            }
    public function guardar_trabajo(Request $request )
    {
        $messages = [
		    
		    'vc_tema.required'      => 'El campo tema se encuentra vacio.',
		    'i_modulo.required'      => 'El campo modulo se encuentra vacio.',
		    'vc_titulo.required'      => 'El campo titulo se encuentra vacio.',
		    'tx_descripcion.required'      => 'El campo descripción se encuentra vacio.',
		    'i_fk_id_tipo.required'      => 'El campo tipo se encuentra vacio.',
		    'dt_fecha_entrega.required'      => 'El campo fecha se encuentra vacio.',
		];

		$validator = Validator::make($request->all(),
		    [
			
				'vc_tema' => 'required',
				'i_modulo' => 'required',
				'vc_titulo' => 'required',
				'tx_descripcion' => 'required',
				'i_fk_id_tipo' => 'required',
				'dt_fecha_entrega' => 'required',
        	],$messages);
            dd($request->all());

        if ($validator->fails())
            return response()->json(array('status' => 'error', 'errors' => $validator->errors()));
        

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
            if ($this->trabajoRepository->actualizar($request->all(), $request->i_id_trabajo))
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
    public function guardarTrabajoPorGrupoYGrado(Request $request)
    {
        // Definir mensajes de validación personalizados
        $messages = [
            'vc_tema.required' => 'El campo tema es obligatorio.',
            'vc_titulo.required' => 'El campo título es obligatorio.',
            'tx_descripcion.required' => 'El campo descripción es obligatorio.',
            'i_fk_id_tipo.required' => 'El campo tipo es obligatorio.',
            'dt_fecha_entrega.required' => 'El campo fecha de entrega es obligatorio.',
            'grados.required' => 'Debe seleccionar al menos un grado.',
            'grupos.required' => 'Debe seleccionar al menos un grupo.',
        ];

        // Validar los datos recibidos del formulario
        $validator = Validator::make($request->all(), [
            'vc_tema' => 'required',
            'vc_titulo' => 'required',
            'tx_descripcion' => 'required',
            'i_fk_id_tipo' => 'required',
            'dt_fecha_entrega' => 'required',
            'grados' => 'required|array',
            'grupos' => 'required|array',
        ], $messages);

        // Si la validación falla, retornar los errores
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 400);
        }

        // Recorrer los grados y grupos seleccionados para guardar el trabajo
        foreach ($request->grados as $grado_id) {
            foreach ($request->grupos as $grupo_id) {
                // Crear una nueva instancia de Trabajo con los datos del formulario
                $trabajo = new Trabajo();
                $trabajo->fill([
                    'vc_tema' => $request->vc_tema,
                    'vc_titulo' => $request->vc_titulo,
                    'tx_descripcion' => $request->tx_descripcion,
                    'i_fk_id_tipo' => $request->i_fk_id_tipo,
                    'dt_fecha_entrega' => $request->dt_fecha_entrega,
                    'grado_id' => $grado_id,
                    'grupo_id' => $grupo_id,
                ]);
                
                // Guardar el trabajo en la base de datos
                $trabajo->save();
            }
        }

        // Respuesta JSON indicando éxito
        return response()->json([
            'title' => '¡Datos guardados!',
            'message' => 'Los datos se han guardado correctamente en todos los grupos y grados seleccionados.',
        ]);
    }

    public function delete_trabajo(Request $request, $id)
    {

        return $this->trabajoRepository->eliminar($id);
    }

    public function guardar_permiso_trabajo(Request $request)
    {
        if($request->permiso =='1')
            return $this->trabajoRepository->guardar_permiso_trabajo($request);
        if($request->permiso =='0')
            return $this->trabajoRepository->eliminar_permiso_trabajo($request);

    }

    public function info_trabajo(Request $request, $id)
    {
        return $this->trabajoRepository->obtener($id);
    }

    public function info_trabajo_editar(Request $request, $id)
    {
        $infoTrabajo = $this->trabajoRepository->obtener($id);
        $idEstudiantes = [];
        $estudiantesEnviar = null;

        $estudiantes =GrupoAcademico::where('i_pk_id',$infoTrabajo->i_fk_id_grupo)->with('usuarios')->first();

        $estudiantesEnviar = collect([]);
        foreach ($estudiantes->usuarios->sortBy('vc_primer_apellido') as $key => $estudiante) {
            $estudiantesEnviar->push($estudiante);
        }

        if($infoTrabajo->js_estudiantes_nivelacion){
            $idEstudiantes = json_decode($infoTrabajo->js_estudiantes_nivelacion);
            
        }


        return response()->json([
            'trabajo' => $infoTrabajo,
            'estudiantes' => $estudiantesEnviar,
            'estudiantesid' => $idEstudiantes
        ]);
    }

    public function inicio_gestor_archivos()
    {
        $data =[
                 'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
                 'vigencias'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
                 'tiposTarea'=>['Eliminada' , 'No Eliminada']
                     ];

        return view("material.sections.gestor-archivos.gestor_archivos", $data);
        
    }

    public function obtener_grupos(Request $request)
    {
        return $this->trabajoRepository->obtenerGrupos($request);
    }

    public function obtener_tabla_gestor_archivos(Request $request)
    {
        return $this->trabajoRepository->obtenerTablaGestorArchivos($request);
    }

    public function eliminar_archivos_notas(Request $request)
    {
        return $this->notaRepository->eliminarEvidenciasNotas($request);
    }

    public function obtenerEstudiantes(Request $request)
    {

      $estudiantes =GrupoAcademico::where('i_pk_id',$request['grupo'])->with('usuarios')->first();
      //dd($estudiantes->usuarios->sortBy('vc_primer_apellido'));

      $estudiantesEnviar = collect([]);
      foreach ($estudiantes->usuarios->sortBy('vc_primer_apellido') as $key => $estudiante) {
         $estudiantesEnviar->push($estudiante);
      }
        return response()->json([
            'estudiantes' => $estudiantesEnviar
        ]);
    }

    public function guardar_notificacion_trabajo(Request $request)
    {
        return $this->notaRepository->guardar_notificacion_trabajo($request);

    }


    public function grupos_adicionales(Request $request )
    {
        $vigenciaActual = Configuracion::VIGENCIA_ACTUAL;
        $grupo = GrupoAcademico::find($request['grupo']);
        $grupoCompletos = GrupoAcademico::where('i_fk_grado',$grupo->i_fk_grado)->where('i_pk_id','<>',$grupo->i_pk_id)->where('vc_year',$vigenciaActual)->get();

        return $grupoCompletos->pluck('vc_grupo','i_pk_id')->toArray();

    }



}
