<?php

namespace App\Modulos\Horario\Repository;

use App\Modulos\Horario\Interfaces\HorarioInterface;
use App\Modulos\Horario\Horario;
use Illuminate\Support\Facades\Cache;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Modulos\Usuario\User;
use App\Modulos\GruposAcademicos\GrupoAcademico;

class HorarioRepository implements HorarioInterface
{
	public function __construct(){}

	public function crear($data){

		$horario = new Horario;
		return $this->procesar($horario, $data);

	}

	public function dataTable($relaciones=[]){}
	public function show($relaciones=[]){}

	public function actualizar($request, $id){
		$horario = Horario::find($id);
		return $this->procesar($horario, $request);
	}

	public function obtener($id, $relaciones = []){

		$horario = Horario::find($id);

		if (count($relaciones))
            $horario->load($relaciones);

		return $horario;

	}
    
	public function eliminar($id){
		$horario = Horario::find($id);
		return $horario->delete();
	}

	public function obtenerTodo( $relaciones = []){}

	private function procesar($horario, $request){
		
		$horario->i_fk_id_grupo = $request['id_grupo'];
        $horario->i_fk_id_asignatura_lun = $request['i_fk_id_asiLunes'];
		$horario->i_fk_id_asignatura_mar = $request['i_fk_id_asiMartes'];
		$horario->i_fk_id_asignatura_mier= $request['i_fk_id_asiMierco'];
		$horario->i_fk_id_asignatura_jue= $request['i_fk_id_asiJueves'];
		$horario->i_fk_id_asignatura_vie= $request['i_fk_id_asiViernes'];
		$horario->i_fk_id_asignatura_day6= $request['i_fk_id_day6'];
		$horario->i_fk_id_hora_ini= null; //$request['i_fk_id_horaIni'];
		$horario->i_fk_id_hora_fin= null; //$request['i_fk_id_horaFin'];
		$horario->i_vigencia = $request['id_vigencia'];
        if (isset($request['i_estado'])) {
            $horario->i_estado = 1;
        }else{
            $horario->i_estado = 0;
        }
		$horario->save();

		if($horario->i_pk_id != 0){

			$mensajes = [
				'message'=>'Exito en la operacion',
				'title'=>'Horario creado o editado correctamente',
				'type'=>'success'
			];
			return $mensajes;
		}else{
			$mensajes = [
				'message'=>'No se puede realizar la operacion',
				'title'=>'No se puede realizar la operacion de creación o edición',
				'type'=>'error'
			];
								
			return $mensajes;
		}

       // return $horario;
	}

	public function obtenerTabla($request){
		
        $grupo =GrupoAcademico::find($request->idGrupo);
		$horarios = Horario::where('i_fk_id_grupo',$request->idGrupo)->where('i_vigencia',$grupo->vc_year)->with(['grupo','asiglunes','asigmart','asigmier','asigjuev','asigvier'])->get();
        
		return Datatables::of($horarios->sortBy('i_pk_id'))
			/*->addColumn('i_pk_id', function ($row) {
				return $row->i_pk_id;
            })*/
            ->addColumn('grupo', function ($row) {
                return $row->grupo[0]->vc_grupo;
            })
            // ->addColumn('i_fk_id_horaIni', function ($row) {
            //     return $row->horaIni->vc_parametro_detalle;
            // })
            // ->addColumn('i_fk_id_horaFin', function ($row) {
            //     return $row->horaFin->vc_parametro_detalle;
            // })
            ->addColumn('i_fk_id_asiLunes', function ($row) {
                return $row->asiglunes->vc_nombre;
            })
            ->addColumn('i_fk_id_asiMartes', function ($row) {
                return $row->asigmart->vc_nombre;
            })
            ->addColumn('i_fk_id_asiMierco', function ($row) {
                return $row->asigmier->vc_nombre;
            })
            ->addColumn('i_fk_id_asiJueves', function ($row) {
                return $row->asigjuev->vc_nombre;   
            })
            ->addColumn('i_fk_id_asiViernes', function ($row) {
                return $row->asigvier->vc_nombre;
            })
            ->addColumn('i_fk_id_asignatura_day6', function ($row) {
                return isset($row->asigday6->vc_nombre)
                ? $row->asigday6->vc_nombre
                : '';
            })
            ->addColumn('eliminar', function ($row) {
                $acciones = '
                <a role="button" href="" data-gram="' . $row->i_pk_id . '"  data-grupo="' . $row->i_fk_id_grupo . '"  class="delete btn btn-danger fa fa-trash"  title="Eliminar" data-toggle="modal" data-target="#eliminar_horario" ></a>';
                return $acciones;
            })
             ->addColumn('editar', function ($row) {
                $acciones = '
                <a role="button" href="" data-gram="' . $row->i_pk_id . '"  data-grupo="' . $row->i_fk_id_grupo . '"  class="edit-modal btn btn-info fa fa-pencil"  title="Editar" data-toggle="modal" data-target="#editar_horario" ></a>';
                return $acciones;
            })->rawColumns(['editar', 'eliminar'])->make(true);

	}

	public function obtenerTablaMiHorario(){
        
        $id_usuario = auth()->user()->id;
        $vigenciaActual = Configuracion::VIGENCIA_ACTUAL_NEW;
		$estudiante = User::where('id',$id_usuario)->with('grupo_estudiante')->first();
        
        $horarios = ($estudiante->grupo_estudiante->isEmpty() ? $horarios = collect([]) : Horario::where('i_fk_id_grupo',$estudiante->grupo_estudiante()->wherePivot('i_vigengia', $vigenciaActual)->first()->i_pk_id)->with(['grupo','asiglunes','asigmart','asigmier','asigjuev','asigvier'])->where('i_vigencia',$vigenciaActual )->get());

        return Datatables::of($horarios->sortBy('i_pk_id'))
                // ->addColumn('i_fk_id_horaIni', function ($row) {
                //     return $row->horaIni->vc_parametro_detalle;
                // })
                // ->addColumn('i_fk_id_horaFin', function ($row) {
                //     return $row->horaFin->vc_parametro_detalle;
                // })
                ->addColumn('i_fk_id_asiLunes', function ($row) {
                    $lunes ='<span style="color:'.$row->asiglunes->vc_color.'">'. $row->asiglunes->vc_nombre.'</span>';
                    return $lunes;
                })
                ->addColumn('i_fk_id_asiMartes', function ($row) {
                    $martes ='<span style="color:'.$row->asigmart->vc_color.'">'. $row->asigmart->vc_nombre.'</span>';
                    return $martes;
                })
                ->addColumn('i_fk_id_asiMierco', function ($row) {
                    $miercoles = '<span style="color:'.$row->asigmier->vc_color.'">'. $row->asigmier->vc_nombre.'</span>';
                    return $miercoles;
                })
                ->addColumn('i_fk_id_asiJueves', function ($row) {
                    $jueves = '<span style="color:'.$row->asigjuev->vc_color.'">'. $row->asigjuev->vc_nombre.'</span>';
                    return $jueves;   
                })
                ->addColumn('i_fk_id_asiViernes', function ($row) {
                    $viernes = '<span style="color:'.$row->asigvier->vc_color.'">'. $row->asigvier->vc_nombre.'</span>';
                    return $viernes;
                })
                ->addColumn('i_fk_id_asignatura_day6', function ($row) {
                    $dia6 = '<span style="color:'.$row->asigday6->vc_color.'">'. $row->asigday6->vc_nombre.'</span>';
                    return $dia6;
                })
                ->rawColumns(['i_fk_id_asiLunes','i_fk_id_asiMartes','i_fk_id_asiMierco','i_fk_id_asiJueves','i_fk_id_asiViernes','i_fk_id_asignatura_day6'])->make(true);
	}


    public function obtenerTablaMiHorarioGrupo($request){

        $horarios = Horario::where('i_fk_id_grupo',$request->idGrupo)->with(['grupo','asiglunes','asigmart','asigmier','asigjuev','asigvier','horaIni','horaFin'])->get();
		
		return Datatables::of($horarios->sortBy('i_pk_id'))
            ->addColumn('i_fk_id_horaIni', function ($row) {
                return $row->horaIni->vc_parametro_detalle;
            })
            ->addColumn('i_fk_id_horaFin', function ($row) {
                return $row->horaFin->vc_parametro_detalle;
            })
            ->addColumn('i_fk_id_asiLunes', function ($row) {
                $lunes ='<span style="color:'.$row->asiglunes->vc_color.'">'. $row->asiglunes->vc_nombre.'</span>';
                return $lunes;
            })
            ->addColumn('i_fk_id_asiMartes', function ($row) {
                $martes ='<span style="color:'.$row->asigmart->vc_color.'">'. $row->asigmart->vc_nombre.'</span>';
                return $martes;
            })
            ->addColumn('i_fk_id_asiMierco', function ($row) {
                $miercoles = '<span style="color:'.$row->asigmier->vc_color.'">'. $row->asigmier->vc_nombre.'</span>';
                return $miercoles;
            })
            ->addColumn('i_fk_id_asiJueves', function ($row) {
                $jueves = '<span style="color:'.$row->asigjuev->vc_color.'">'. $row->asigjuev->vc_nombre.'</span>';
                return $jueves;   
            })
            ->addColumn('i_fk_id_asiViernes', function ($row) {
                $viernes = '<span style="color:'.$row->asigvier->vc_color.'">'. $row->asigvier->vc_nombre.'</span>';
                return $viernes;
            })->rawColumns(['i_fk_id_asiLunes','i_fk_id_asiMartes','i_fk_id_asiMierco','i_fk_id_asiJueves','i_fk_id_asiViernes'])->make(true);

	}

    public function editar($id){
		$horario = Horario::find($id);
		return $horario;
	}

}
