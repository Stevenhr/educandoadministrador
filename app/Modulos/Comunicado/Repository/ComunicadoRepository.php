<?php

namespace App\Modulos\Comunicado\Repository;

use App\Modulos\Comunicado\Interfaces\ComunicadoInterface;
use DB;
use educando\usuario\ParametroDetalles;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use educando\usuario\User;
use Illuminate\Support\Facades\Auth;
use App\Modulos\Comunicado\Comunicado;
use App\Modulos\Matricula\Matricula;

class ComunicadoRepository implements ComunicadoInterface{

 	public function crear($data){
		$comunicado = new Comunicado;
		return $this->procesar($comunicado, $data);
	}

	public function actualizar($request, $id){}

    public function obtener($id, $relaciones = []){}
    
	public function eliminar($id){}

	public function obtenerTodo($relaciones = []){}

    public function dataTable($relaciones = []){}

    public function procesar($comunicado, $data){
		
		$comunicado->i_fk_id_docente = $data['docente'];
		$comunicado->i_fk_id_estudiante = $data['estudiante'];
		if($data['estudiante']){
			$acudiente = Matricula::where('i_fk_user_estudiante',$data['estudiante'])->first();
			$acudiente = $acudiente->i_fk_id_user;
		}		
		$comunicado->i_fk_id_acudiente = $acudiente;
		$comunicado->i_fk_id_grupo = $data['grupo'];
		$comunicado->vc_comunicado = $data['comunicado'];
		$comunicado->i_vigencia = $data['vigencia'];
		$comunicado->i_remitente = Auth::user()->id;

		$comunicado->save();

		return ($comunicado);

	}

	public function getTimeLine($request){

		$comunicados = Comunicado::where('i_fk_id_docente', $request['docente'])
							->where('i_fk_id_estudiante', $request['estudiante'])
							->where('i_fk_id_grupo', $request['grupo'])
							->orderBy('created_at', 'ASC')
							->get();
		$data = [];
		foreach ($comunicados as $key => $comunicado) {

			$data[] = [
				'user_action' => User::find($comunicado->i_remitente)->fullname,
				'comunicado' => $comunicado->vc_comunicado,
				'picture' => User::find($comunicado->i_remitente)->vc_perfil_pic,
				'date' => $comunicado->created_at,
			];

		}

		$dat = [
			'info' =>$data
		];
	
        $returnHTML = "";
        $returnHTML = view('material.sections.comunicado.form.time_line',$dat)->render();
        return response()->json(['success' => true, 'html'=>$returnHTML]);

	}
    
}