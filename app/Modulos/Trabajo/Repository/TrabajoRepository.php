<?php

namespace App\Modulos\Trabajo\Repository;

use App\Modulos\Trabajo\Interfaces\TrabajoInterface;
use App\Modulos\Trabajo\Trabajo;
use Illuminate\Support\Facades\Cache;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Modulos\Parametrizable\ParametroDetalles;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use  App\Modulos\Nota\Nota;
use educando\usuario\User;

class TrabajoRepository implements TrabajoInterface
{
	public function __construct(){}

	public function crear($data)
	{
		$modulo = new Trabajo;
		return $this->procesar($modulo, $data);
	}

    public function crearGeneral($data)
	{
		$modulo = new Trabajo;
		return $this->procesarDatos($modulo, $data);
	}
    public function dataTable($relaciones=[])
    {

            foreach (Trabajo::cursor() as $modulo) {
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
        $modulo = Trabajo::find($id);
        
		return $this->procesar($modulo, $request);
	}

	public function obtener($id, $relaciones = [])
	{
        $modulo = Trabajo::find($id);

		if (count($relaciones))
            $modulo->load($relaciones);

		return $modulo;
    }

    public function obtenerVarios($ids, $relaciones = [])
	{
        $modulo = Trabajo::whereIn('i_pk_id',$ids)->get();

		if (count($relaciones))
            $modulo->load($relaciones);

		return $modulo;
    }
    
  

	public function eliminar($id)
	{
        $modulo = Trabajo::find($id);

        if(count($modulo->notas)==0){
            $modulo->delete();
            return "Ok";
        }
        else{
            return "Error";
        }
	}

	public function obtenerTodo( $relaciones = [])
	{
        $modulo = Trabajo::all();

		if (count($relaciones))
            $modulo->load($relaciones);

		return $modulo;
	}

	private function procesar($modelo, $request)
	{
		
        $modelo->i_fk_id_grupo = $request['form_id_grupo'];
        $modelo->i_fk_id_asignatura= $request['form_id_asignatura'];
        $modelo->i_fk_id_tema= $request['vc_tema'];
        $modelo->i_fk_id_usu_accion= Auth::id();
        $modelo->vc_tarea= $request['vc_titulo'];
        $modelo->tx_observacion= $request['tx_descripcion'];
        $modelo->dt_fecha_entrega= $request['dt_fecha_entrega'];
        $modelo->i_fk_id_tipo= $request['i_fk_id_tipo'];
        $modelo->i_fk_id_modulo= $request['i_modulo'];
        $modelo->i_evidencia = (isset($request['evidencia'])) ? 1 : 0;
        $modelo->i_estado = 1;
        $modelo->i_nivelacion=isset($request['nivelacion']) ? $request['nivelacion'] : 0;
        
        if(isset($request['nivelacion']) && $request['nivelacion'] == 1){
         $modelo->js_estudiantes_nivelacion =json_encode($request['estudiantes']);
        }

        if(isset($request['documento'])){
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20, $modelo->i_pk_id )."_tarea.".$file->clientExtension();
                
                $oldfileexists = \Storage::disk('trabajos')->exists($modelo->tx_documento);
            
                if($oldfileexists){
                    \Storage::disk('trabajos')->delete( $modelo->tx_documento );
                } 

	        $modelo->tx_documento=$nombre;
            \Storage::disk('trabajos')->put($nombre,  \File::get($file));
        }


		$modelo->save();


        if(isset($request['i_grupos_adicional'])){
        
            foreach ($request['i_grupos_adicional'] as $key => $grupo) {
                # code...
                    $modelo2 = new Trabajo;
                    $modelo2->i_fk_id_grupo = $grupo;
                    $modelo2->i_fk_id_asignatura= $request['form_id_asignatura'];
                    $modelo2->i_fk_id_tema= $request['vc_tema'];
                    $modelo2->i_fk_id_usu_accion= Auth::id();
                    $modelo2->vc_tarea= $request['vc_titulo'];
                    $modelo2->tx_observacion= $request['tx_descripcion'];
                    $modelo2->dt_fecha_entrega= $request['dt_fecha_entrega'];
                    $modelo2->i_fk_id_tipo= $request['i_fk_id_tipo'];
                    $modelo2->i_fk_id_modulo= $request['i_modulo'];
                    $modelo2->i_evidencia = (isset($request['evidencia'])) ? 1 : 0;
                    $modelo2->i_estado = 1;
                    $modelo2->i_nivelacion=isset($request['nivelacion']) ? $request['nivelacion'] : 0;
                    
                    if(isset($request['nivelacion']) && $request['nivelacion'] == 1){
                    $modelo2->js_estudiantes_nivelacion =json_encode($request['estudiantes']);
                    }

                    if(isset($request['documento'])){
                        $file = $request['documento'];
                        $nombre = $this->generateRandomString(20, $modelo2->i_pk_id )."_tarea.".$file->clientExtension();
                            
                            $oldfileexists = \Storage::disk('trabajos')->exists($modelo->tx_documento);
                        
                            if($oldfileexists){
                                \Storage::disk('trabajos')->delete( $modelo2->tx_documento );
                            } 

                        $modelo2->tx_documento=$nombre;
                        \Storage::disk('trabajos')->put($nombre,  \File::get($file));
                    }

                    $modelo2->save();

            }
        }
		            
        return $modelo;
    }
    private function procesarDatos($modelo, $request)
	{
		$i_fk_grado= $request['form_id_grado'];
        $grupos = GrupoAcademico::where('i_estado', 1)
        ->orderBy('vc_grupo')
        ->get(['i_pk_id', 'vc_grupo', 'i_fk_grado'])->toArray();
            ksort($grupos);
            $grupos_filtrados = [];
            foreach ($grupos as $grupo) {
                if ($grupo['i_fk_grado'] == $i_fk_grado) {
                    $grupos_filtrados[] = $grupo;
                
                }
            }
          foreach ($grupos_filtrados as $grupo_filtrado) {
            
            $modelo3 = new Trabajo(); 
                $modelo3->i_fk_id_grupo = $grupo_filtrado['i_pk_id'];

      //  $modelo->i_fk_id_grupo = $request['form_id_grupo'];
        $modelo3->i_fk_id_asignatura= $request['form_id_asignatura'];
        $modelo3->i_fk_id_tema= $request['vc_tema'];
        $modelo3->i_fk_id_usu_accion= Auth::id();
        $modelo3->vc_tarea= $request['vc_titulo'];
        $modelo3->tx_observacion= $request['tx_descripcion'];
        $modelo3->dt_fecha_entrega= $request['dt_fecha_entrega'];
        $modelo3->i_fk_id_tipo= $request['i_fk_id_tipo'];
        $modelo3->i_fk_id_modulo= $request['i_modulo'];
        $modelo3->i_evidencia = (isset($request['evidencia'])) ? 1 : 0;
        $modelo3->i_estado = 1;
        $modelo3->i_nivelacion=isset($request['nivelacion']) ? $request['nivelacion'] : 0;

       
        if(isset($request['nivelacion']) && $request['nivelacion'] == 1){
         $modelo3->js_estudiantes_nivelacion =json_encode($request['estudiantes']);
        }

        if(isset($request['documento'])){
	        $file = $request['documento'];
            $nombre = $this->generateRandomString(20, $modelo3->i_pk_id )."_tarea.".$file->clientExtension();
                
                $oldfileexists = \Storage::disk('trabajos')->exists($modelo3->tx_documento);
            
                if($oldfileexists){
                    \Storage::disk('trabajos')->delete( $modelo3->tx_documento );
                } 

	        $modelo3->tx_documento=$nombre;
            \Storage::disk('trabajos')->put($nombre,  \File::get($file));
        }
    
    
		$modelo3->save();
          }
        return $modelo;
    }
    public function misTrabajos($idGrupo, $idAsignatura, $id, $periodo)
	{
        
        $modulos = ParametroDetalles::where('i_fk_id_padre',$periodo)->get();
        $modulos = $modulos->pluck('i_pk_id')->toArray();

        $modulo = Trabajo::with(['notas' => function ($query) use ($id) {
            $query->where('i_fk_id_usu_estudiante',$id);
        },'modulo'])
        ->where('i_fk_id_grupo',$idGrupo)
        ->where('i_fk_id_asignatura',$idAsignatura)
        ->whereIn('i_fk_id_modulo',$modulos)
        ->orderBy('i_fk_id_grupo', 'ASC')->orderBy('i_fk_id_modulo', 'desc')->get();
     
		return $modulo;
	}

    public function generateRandomString($length = 10, $id) { 
	    return $id."_".substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length); 
    } 

    public function obtenerPorGrupoAsignatura2($asignatura, $grupo, $estudiante, $periodo, $vigencia, $relaciones = []){
        
        $year = Configuracion::get_anio_vigencia($vigencia);
        $modulos = ParametroDetalles::where('i_fk_id_padre',$periodo)->get();
        $modulos = $modulos->pluck('i_pk_id')->toArray();
        //dd($estudiante);
        $trabajo = Trabajo::with(['tipo','notas'=>function($query) use($estudiante){
            $query->where('i_fk_id_usu_estudiante',$estudiante);
        }])
            ->where('i_fk_id_grupo',$grupo)
            ->where('i_fk_id_asignatura',$asignatura)
            ->whereIn('i_fk_id_modulo',$modulos)
            ->whereYear('created_at',$year)
            ->whereHas('notas',function($query) use($estudiante){
                $query->where('i_fk_id_usu_estudiante',$estudiante);
            })->orderBy('i_fk_id_tipo')->get();
        
        //dd($trabajo->toArray());
        
		return $trabajo;
	}

    public function obtenerPorGrupoAsignatura( $grupo, $asignatura, $relaciones = []){
		$trabajo = Trabajo::with($relaciones)->where('i_fk_id_grupo',$grupo)->where('i_fk_id_asignatura',$asignatura)->get();
		return $trabajo;
	}

    public function obtenerPorGrupoAsignaturaModulo( $grupo, $asignatura, $mod,  $relaciones = []){
		$trabajo = Trabajo::with($relaciones)->where('i_fk_id_grupo',$grupo)->where('i_fk_id_asignatura',$asignatura)->where('i_fk_id_modulo',$mod)->get();
		return $trabajo;
	}


    public function guardar_permiso_trabajo($request)
	{

        $modelo = Trabajo::find($request->idTrab);
		
        if($modelo->tx_permiso==""){
            $data = [];
            array_push($data, $request->idEstu);
            $modelo->tx_permiso =  json_encode($data);
        }else{
            $data = json_decode($modelo->tx_permiso);
            
            array_push($data, $request->idEstu);
            $modelo->tx_permiso = json_encode($data);
        }

		$modelo->save();
		            
        return $request->idEstu;
    }


    public function eliminar_permiso_trabajo($request)
	{

        $modelo = Trabajo::find($request->idTrab);
		

            $data = json_decode($modelo->tx_permiso);
            $data2 = [];
            foreach ($data as $key => $valor) {
                # code...
                if($request->idEstu!=$valor)
                array_push($data2, $valor);
            }

            $modelo->tx_permiso = json_encode($data2);

		$modelo->save();
		            
        return $request->idEstu;
    }

    public function obtenerGrupos($request){
        return response()->json([
            'grupos' => GrupoAcademico::where('i_fk_grado',$request['grado'])->where('vc_year', $request['vigencia'])->get()
        ]);
    }


    public function obtenerTablaGestorArchivos($request){
          if($request['tipoTarea'] == 0){
            $trabajos = DB::table('tbl_trabajos')->where('i_fk_id_grupo' , $request['idGrupo'])->where('deleted_at','!=',null)->get();

          }else{
            $trabajos=Trabajo::where('i_fk_id_grupo' , $request['idGrupo'])->where('deleted_at',null)->get();
          }

         return Datatables::of($this->obtenerRegistrosNotasTrabajos($trabajos)->sortBy('i_pk_id'))
            ->addColumn('id', function ($row ) {
                return $row->i_pk_id;
            })
            ->addColumn('estudiante', function ($row) {
                $estudiante =User::where('id' , $row->i_fk_id_usu_estudiante)->first();

                return isset($estudiante)?$estudiante->vc_primer_apellido . ' '. $estudiante->name :'Estudiante sin nombre';
            })
            ->addColumn('trabajo', function ($row) {
                $trabajo =  DB::table('tbl_trabajos')->where('i_pk_id' , $row->i_fk_id_trabajo)->first();

                return isset($trabajo) ?  $trabajo->vc_tarea :'Trabajo no existente';

            })
            ->addColumn('archivo', function ($row) {
               return $row->tx_evidencia;
                  
            }) ->addColumn('accion', function ($row) {
                
                $check ='
                          <label class="mt-checkbox"> 
                           <input type="checkbox" id="'.$row->i_pk_id.'" value="'.$row->i_pk_id.'" name="'.$row->i_pk_id.'"    data-target="#check" data-rel="'.$row->i_pk_id.'">
                                <span></span>
                           </label>    
                             
                        ';

              return $check;

            })->rawColumns(['accion'])->make(true);
    }


    public function obtenerRegistrosNotasTrabajos($trabajos){
        $Notas = collect([]);

        foreach ($trabajos as $key => $trabajo) {
            $NotaTemp = Nota::where('i_fk_id_trabajo' , $trabajo->i_pk_id)->where('tx_evidencia' ,'!=' , null)->get();
           
            if($NotaTemp->count() >0){
                 foreach ($NotaTemp as $key => $nota) {
                    $Notas->push($nota);
                
                 }
            }
           
            
        }


        return $Notas;

    }


    public function obtener_trabajos_vigencia($vigencia, $relaciones = [])
	{
        $year = Configuracion::get_vigencia($vigencia);
        $modulos = ParametroDetalles::where('i_fk_id_parametro',30)->get();
        
        $modulos = $modulos->pluck('i_pk_id')->toArray();
        
            $trabajo = Trabajo::with(['tipo','grupo','asignatura','modulo'])
            ->whereIn('i_fk_id_modulo',$modulos)
            ->whereYear('created_at',$vigencia)
            ->orderBy('i_fk_id_tipo')->get();

        return response()->json($trabajo);    
    }




   

}
