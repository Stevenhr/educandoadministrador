<?php

namespace App\Modulos\GruposAcademicos\Repository;

use App\Modulos\GruposAcademicos\Repository\GruposAcademicosInterface;
use DB;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use educando\usuario\ParametroDetalles;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use educando\usuario\User;

class GruposAcademicosRepository implements GruposAcademicosInterface{

 	public function crear($data){
		
        $modulo = new GrupoAcademico;
        return $this->procesar($modulo, $data);
        
    }
	public function actualizar($request, $id){

        $modulo = GrupoAcademico::find($request['i_pk_id']);
		return $this->procesar($modulo, $request);
    }
	public function obtener($id, $relaciones = []){}
	public function eliminar($id){}
	public function obtenerTodo($relaciones = []){

		$gruposAcademicos = GrupoAcademico::with($relaciones)
					    	->whereIn('i_fk_grado',$array)
						    ->where('i_estado','>=',1)
							->get();
		return $gruposAcademicos;
		
	}
    public function dataTable($relaciones = []){}

    public function procesar($modulo, $request){

        if($request['i_estado']==2){
			$modulo->delete();
			return $modulo;
        }
        
		$modulo->vc_grupo = $request['vc_grupo'];
        $modulo->vc_descripcion = $request['vc_descripcion'];
		$modulo->i_fk_grado = $request['i_fk_grado'];
		$modulo->vc_year = $request['vc_year'];
		$modulo->i_estado = $request['i_estado'];
		$modulo->i_fk_id_user = $request['i_fk_id_user'];
		$modulo->save();

        return $modulo;
    }
    
    public function obtenerDataGrupos($relaciones = [])
	{
    
		$grupos = GrupoAcademico::all();
		$array  = $grupos->pluck('i_fk_grado')->toArray();
        
		$gruposAcademicos = GrupoAcademico::with($relaciones)
					    	->whereIn('i_fk_grado',$array)
						    ->where('i_estado','>=',1)
						    ->get();
		
			foreach ($gruposAcademicos as $key => $grupoAcademico) {
               
                $actions = '<a href="javascript:;" data-id="'.$grupoAcademico->i_pk_id.'" data-vcgrupo="'.$grupoAcademico->vc_grupo.'" data-estado="'.$grupoAcademico->i_estado.'"  data-vcdescripcion="'.$grupoAcademico->vc_descripcion.'" data-idgrado="'.$grupoAcademico->i_fk_grado.'" data-idyear="'.$grupoAcademico->vc_year.'" data-iduser="'.$grupoAcademico->i_fk_id_user.'" data-to="false" class="btn btn-simple btn-warning btn-icon edit"><i class="icon-pencil"></i></a>';
                
                $table[] = [
					'i_pk_id' => $grupoAcademico->i_pk_id,
					'vc_grupo' => $grupoAcademico->vc_grupo,
					'vc_descripcion' => $grupoAcademico->vc_descripcion,
					'i_fk_grado' => ParametroDetalles::find($grupoAcademico->i_fk_grado)->vc_parametro_detalle,
					'vc_year' => ParametroDetalles::find($grupoAcademico->vc_year)->vc_parametro_detalle,
					'i_estado' => Configuracion::estado($grupoAcademico->i_estado),
					'i_fk_id_user' => $grupoAcademico->i_fk_id_user ? User::find($grupoAcademico->i_fk_id_user)->fullname:'No registra',
					'link' => $actions
				];
			}
		
			$actions = null;
        
		return Datatables::of($table)->addIndexColumn()->rawColumns(['link'])->make(true);
	}

	public function obtenerGrupo($request, $relaciones = []){

		//dd($request->all());
		$data = GrupoAcademico::with($relaciones)
			->where('i_fk_grado',$request->val_grado)
			->where('vc_year',$request->val_vigencia)
			->where('i_estado','>=',1)
			->get();
		
        $select = [];
        if ( !empty( $data ) ) {
            
            foreach ($data as $registro) {
				$select[] = [
						'id'    => $registro->i_pk_id,
						'text'  => $registro->vc_grupo
					];	
					
			}
			$result = array_unique($select, SORT_REGULAR);
		}
        return $result;
	}


}