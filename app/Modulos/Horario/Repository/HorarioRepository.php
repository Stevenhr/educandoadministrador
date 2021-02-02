<?php

namespace App\Modulos\Horario\Repository;

use App\Modulos\Horario\Interfaces\HorarioInterface;
use App\Modulos\Horario\Horario;
use Illuminate\Support\Facades\Cache;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

		$horario = Horario::find($request['i_pk_id']);
		return $this->procesar($horario, $data);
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
		//dd($horario);
		$horario->i_fk_id_grupo = $request['id_grupo'];
        $horario->i_fk_id_asignatura_lun = $request['i_fk_id_asiLunes'];
		$horario->i_fk_id_asignatura_mar = $request['i_fk_id_asiMartes'];
		$horario->i_fk_id_asignatura_mier= $request['i_fk_id_asiMierco'];
		$horario->i_fk_id_asignatura_jue= $request['i_fk_id_asiJueves'];
		$horario->i_fk_id_asignatura_vie= $request['i_fk_id_asiViernes'];
		$horario->i_fk_id_hora_ini= $request['i_fk_id_horaIni'];
		$horario->i_fk_id_hora_fin= $request['i_fk_id_horaFin'];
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
				'title'=>'Asignaturas asignadas correctamente',
				'type'=>'success'
			];
			return $mensajes;
		}else{
			$mensajes = [
				'message'=>'No se puede realizar la operacion',
				'title'=>'No selecciono ninguna asignatura para asignar al grado',
				'type'=>'error'
			];
								
			return $mensajes;
		}

       // return $horario;
	}

	public function obtenerTabla($request){
		
		
		$horarios = Horario::where('i_fk_id_grupo',$request->idGrupo)->with(['grupo','asiglunes','asigmart','asigmier','asigjuev','asigvier','horaIni','horaFin'])->get();
		
		return Datatables::of($horarios->sortBy('i_pk_id'))
			->addColumn('i_pk_id', function ($row) {
				return $row->i_pk_id;
            })
            ->addColumn('grupo', function ($row) {
                return $row->grupo[0]->vc_grupo;
            })
            ->addColumn('i_fk_id_horaIni', function ($row) {
                return $row->horaIni->vc_parametro_detalle;
            })
            ->addColumn('i_fk_id_horaFin', function ($row) {
                return $row->horaFin->vc_parametro_detalle;
            })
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
            ->addColumn('eliminar', function ($row) {
                $acciones = '
                <a role="button" href="" data-gram="' . $row->i_pk_id . '" class="delete btn btn-danger fa fa-trash"  title="Eliminar" data-toggle="modal" data-target="#eliminar_horario" ></a>';
                return $acciones;
            })
             ->addColumn('i_estado', function ($row) {
                $estado='';
                if($row->i_estado === 1){
                     $estado='<span class="label label-success">Activo</span>';
                }else{
                   $estado='<span class="label label-danger">Inactivo</span>'; 
                }
                return $estado;
            })->rawColumns(['i_estado','editar', 'eliminar'])->make(true);

	}

	public function obtenerTablaMiHorario($request){
		
		
		$horarios = Horario::where('i_fk_id_grupo',$request->idGrupo)->with(['grupo','asiglunes','asigmart','asigmier','asigjuev','asigvier','horaIni','horaFin'])->get();
		
		return Datatables::of($horarios->sortBy('i_pk_id'))
			->addColumn('i_pk_id', function ($row) {
				return $row->i_pk_id;
            })
            ->addColumn('grupo', function ($row) {
                return $row->grupo[0]->vc_grupo;
            })
            ->addColumn('i_fk_id_horaIni', function ($row) {
                return $row->horaIni->vc_parametro_detalle;
            })
            ->addColumn('i_fk_id_horaFin', function ($row) {
                return $row->horaFin->vc_parametro_detalle;
            })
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
            ->addColumn('eliminar', function ($row) {
                $acciones = '
                <a role="button" href="" data-gram="' . $row->i_pk_id . '" class="delete btn btn-danger fa fa-trash"  title="Eliminar" data-toggle="modal" data-target="#eliminar_horario" ></a>';
                return $acciones;
            })
             ->addColumn('i_estado', function ($row) {
                $estado='';
                if($row->i_estado === 1){
                     $estado='<span class="label label-success">Activo</span>';
                }else{
                   $estado='<span class="label label-danger">Inactivo</span>'; 
                }
                return $estado;
            })->rawColumns(['i_estado','editar', 'eliminar'])->make(true);

	}

}
