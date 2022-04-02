<?php

namespace App\Modulos\Boletin\Repository;

use App\Modulos\Boletin\Interfaces\BoletinInterface;
use DB;
use Yajra\DataTables\DataTables;
use educando\usuario\User;
use Illuminate\Support\Facades\Auth;
use App\Modulos\Boletin\Boletin;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Boletin\ObservacionBoletin;
use App\Modulos\GruposAcademicos\GrupoAcademico;

class BoletinRepository implements BoletinInterface{

 	public function crear($data){
		$boletinObservacion = new ObservacionBoletin;
		return $this->procesar($boletinObservacion, $data);
	 }

	public function actualizar($request, $id){}

    public function obtener($id, $relaciones = []){}
    
	public function eliminar($id){}

	public function obtenerTodo($relaciones = []){}

    public function dataTable($relaciones = []){}

    public function procesar($boletinObservacion, $data){

		$tipo = ($data['tx_observaciones']) ? 2 : 1 ;
		
		$observaciones =collect([]);

		if($tipo==1)
		$observaciones = ObservacionBoletin::whereIn('i_fk_id_estudiante',$data['estudiante'])
												->where('i_observacion', $data['observacion'])
												->where('i_fk_id_periodo', $data['periodo'])
												->get();
	
		if ($observaciones->count() > 0) {

			$mensajes = [
				'message'=>'Error',
				'title'=>'La observación ya se encuentra registrada, para el estudiante seleccionado',
				'type'=>'error'
			];
	
			return $mensajes;

		}else {

			$grado = GrupoAcademico::with('grado')->where('i_pk_id',$data['grupo'])->first();
		
			if($data['estudiante']){
				foreach ($data['estudiante'] as $key => $estudiante) {

					$boletinObservacion = new ObservacionBoletin;
						$boletinObservacion->i_fk_id_estudiante = $estudiante;
						$boletinObservacion->i_fk_id_grado = $grado->grado->i_pk_id;
						$boletinObservacion->i_fk_id_grupo = $data['grupo'];
						$boletinObservacion->vc_year = $data['vigencia'];
						$boletinObservacion->tx_observacion = $data['tx_observaciones'];
						$boletinObservacion->i_tipo = ($data['tx_observaciones']) ? 2 : 1 ;
						$boletinObservacion->i_observacion = $data['observacion'];
						$boletinObservacion->i_fk_id_periodo = $data['periodo'];
					$boletinObservacion->save();
					
				}

				return ($boletinObservacion);	
			}
		}
		
	}


    
}