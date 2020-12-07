<?php

namespace App\Modulos\GruposAcademicos\Repository;

use App\Modulos\GruposAcademicos\Repository\GruposAcademicosInterface;
use DB;
use App\Modulos\GruposAcademicos\GrupoAcademico;

class GruposAcademicosRepository implements GruposAcademicosInterface{

 	public function crear($request){}
	public function actualizar($request, $id){}
	public function obtener($id, $relaciones = []){}
	public function eliminar($id){}
	public function obtenerTodo($relaciones = []){}
    public function dataTable($relaciones = []){}
    
    public function obtenerDataGrupos($relaciones = [])
	{
    
		$grupos = GrupoAcademico::all();
		$array  = $grupos->pluck('i_fk_grado')->toArray();
        
		$gruposAcademicos = 	GrupoAcademico::with($relaciones)
						->whereIn('i_fk_grado',$array)
						->where('i_estado','>=',1)
						->get();
		
			foreach ($gruposAcademicos as $key => $grupoAcademico) {
			
				$actions = '<a href="javascript:;" data-id="'.$matricula->i_pk_id.'" data-idnombre="'.$matricula->i_fk_id_user.'" data-estado="'.$matricula->i_estado.'"  data-idgrado="'.$matricula->vc_grado.'" data-idcode="'.$matricula->vc_codigo_matricula.'" data-idyear="'.$matricula->vc_year.'" data-idname="'.$matricula->vc_nombre_estudiante.'"data-idtipo="'.$matricula->i_fk_tipo_documento.'"data-idnumber="'.$matricula->vc_numero_documento.'"  data-to="false" class="btn btn-simple btn-warning btn-icon edit"><i class="icon-pencil"></i></a>';
				$table[] = [
					'i_pk_id' => $matricula->i_pk_id,
					'i_fk_id_user' => $matricula->usuario->fullname,
					'i_fk_tipo_documento_acu' => ParametroDetalles::find($matricula->usuario->i_fk_tipo_documento)->vc_parametro_detalle,//Tipo documento Acudiente
					'i_cedula' => $matricula->usuario->i_cedula,  //Numero de documento acudiente
					'vc_celular' => $matricula->usuario->vc_celular, //Numero de celular acudiente
					'vc_grado' => ParametroDetalles::find($matricula->vc_grado)->vc_parametro_detalle,
					'vc_year' => ParametroDetalles::find($matricula->vc_year)->vc_parametro_detalle,
					'vc_codigo_matricula' => $matricula->vc_codigo_matricula,
					'i_estado' => Configuracion::estado($matricula->i_estado),
					'vc_nombre_estudiante' => $matricula->vc_nombre_estudiante ? $matricula->vc_nombre_estudiante :'No Registra',
					'i_fk_tipo_documento' => $matricula->i_fk_tipo_documento ? ParametroDetalles::find($matricula->i_fk_tipo_documento)->vc_parametro_detalle :'No Registra',
					'vc_numero_documento' => $matricula->vc_numero_documento ? $matricula->vc_numero_documento :'No Registra',
					'link' => $actions
				];
			}
			
			$actions = null;
		

		return Datatables::of($table)->addIndexColumn()->rawColumns(['link'])->make(true);
	}


}