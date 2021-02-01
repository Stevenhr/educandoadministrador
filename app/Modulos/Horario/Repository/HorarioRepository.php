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

	public function obtener($id, $relaciones = []){}
    
	public function eliminar($id){}

	public function obtenerTodo( $relaciones = []){}

	private function procesar($horario, $request){
		
		$horario->i_fk_id_grupo = $request['i_fk_id_grupo'];
        $horario->i_fk_id_asignatura_lun = $request['i_fk_id_asiLunes'];
		$horario->i_fk_id_asignatura_mar = $request['i_fk_id_asiMartes'];
		$horario->i_fk_id_asignatura_mier= $request['i_fk_id_asiMierco'];
		$horario->i_fk_id_asignatura_jue= $request['i_fk_id_asiJueves'];
		$horario->i_fk_id_asignatura_vie= $request['i_fk_id_asiViernes'];
		$horario->i_fk_id_hora_ini= $request['i_fk_id_horaIni'];
		$horario->i_fk_id_hora_fin= $request['i_fk_id_horaFin'];
		$horario->i_vigencia = $request['i_vigencia'];
        if (isset($request['i_estado'])) {
            $horario->i_estado = 1;
        }else{
            $horario->i_estado = 0;
        }
        $horario->save();

        return $horario;
	}

	public function obtenerTabla($request){
		dd($request->all());
		$conceptos = ConceptosGasto::where('i_fk_id_user',$request->i_fk_id_user)->with(['tipo', 'vigencia'])->get();

        return Datatables::of($conceptos->sortBy('i_pk_id'))
            ->addColumn('i_pk_id', function ($row) {
                return $row->i_pk_id;
            })
            ->addColumn('vc_concepto', function ($row) {
                return $row->vc_concepto;
            })
            ->addColumn('vc_parametro_detalle', function ($row) {
                return isset($row->i_fk_id_tipo) ? $row->tipo->vc_parametro_detalle : '';
            })
            ->addColumn('vc_parametro_detalle_grado', function ($row) {
                return isset($row->i_grado) ? $row->grado->vc_parametro_detalle : '';
            })
            ->addColumn('i_valor', function ($row) {
                return number_format($row->i_valor);
            })
            ->addColumn('i_descuento', function ($row) {
                return $row->i_descuento.'%';
            })
            ->addColumn('i_valor_descuento', function ($row) {
                return number_format($row->i_valor_descuento);
            })
            ->addColumn('i_dias_descuento', function ($row) {
                return $row->i_dias_descuento;
            })
            ->addColumn('vc_parametro_detalle_2', function ($row) {
                return isset($row->vigencia) ? $row->vigencia->vc_parametro_detalle : '';
            })
            ->addColumn('editar', function ($row) {
                $acciones = '
                 <a class="edit-modal btn btn-info fa fa-pencil" href="'.url('/financiero/obtenerGestionConceptos/'.$row->i_pk_id) .'"></a>';
                return $acciones;
            })
            ->addColumn('eliminar', function ($row) {
                $acciones = '
                <a role="button" href="" data-gram="' . $row->i_pk_id . '" class="delete btn btn-danger fa fa-trash"  title="Eliminar" data-toggle="modal" data-target="#eliminar_concepto" ></a>';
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
