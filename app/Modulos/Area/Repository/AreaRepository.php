<?php

namespace App\Modulos\Area\Repository;

use App\Modulos\Area\Repository\AreaInterface;
use DB;
use educando\usuario\ParametroDetalles;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use educando\usuario\User;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Area\Area;
use App\Modulos\GruposAcademicos\GrupoAcademico;
use Illuminate\Support\Facades\Auth;

class AreaRepository implements AreaInterface{

    public function crear($request){
        
        $modulo = new Area;
        
        $modulo->vc_nombre = $request['vc_nombre'];
        $modulo->vc_descripcion = $request['vc_descripcion'];
        if (isset($request['i_estado'])) {
            $modulo->i_estado = 1;
        }else{
            $modulo->i_estado = 0;
        }
        $modulo->i_vigencia = $request['i_vigencia'];
        $modulo->save();
                
        return $modulo;
            
    }

    public function actualizar($request, $id){

        $modulo = Area::find($id);
        
        $modulo->vc_nombre = $request['vc_nombre'];
        $modulo->vc_descripcion = $request['vc_descripcion'];
        if (isset($request['i_estado'])) {
            $modulo->i_estado = 1;
        }else{
            $modulo->i_estado = 0;
        }
        $modulo->i_vigencia = $request['i_vigencia'];
        $modulo->save();
                
        return $modulo;

    }

    
	public function eliminar($id){
        $area = Area::find($id);
        
		return $area->delete();
    }


    public function procesar($areas, $request){
        
    }
    

    
    public function obtenerTablaAreas($request){

    	//dd($request->idGrado);
    	//$asignaturas=Asignatura::where('deleted_at','2020-07-09')->get();
        $areas=Area::where("i_vigencia","<>",2470)->get();
    	// $coleccion=collect([]);
        // $listado = collect([]);
        // dd($asignaturas);
         return Datatables::of($areas->sortBy('i_pk_id'))
                ->addColumn('i_pk_id', function ($row) {
                    return $row->i_pk_id;
                })
                ->addColumn('area', function ($row) {
                    return $row->vc_nombre;
                })
                ->addColumn('descripcion', function ($row) {
                    return $row->vc_descripcion;
                })
                ->addColumn('vigencia', function ($row) {
                    $vigencia='';
                    if($row->i_vigencia === 2471){
                        $vigencia= '2022';
                    }else{
                        $vigencia='N/A'; 
                    }
                    return $vigencia;
                })
                ->addColumn('editar', function ($row) {
                    $acciones = '
                    <a class="edit-modal btn btn-info fa fa-pencil"href=""data-gra="' . $row->i_pk_id . '" data-target="#editar_area"></a>';
                    return $acciones;
                })
                ->addColumn('eliminar', function ($row) {
                    $acciones = '
                    <a role="button" href=""data-gram="' . $row->i_pk_id . '" class="delete btn btn-danger fa fa-trash"  title="Eliminar" data-toggle="modal" data-target="#eliminar_area" ></a>';
                    return $acciones;
                })
                ->addColumn('i_estado', function ($row) {
                    $estado='';
                    if($row->i_estado === 1){
                        $estado='<span class="label label-success">Activo</span>';
                    

                    }
                    if($row->i_estado === 0){
                    $estado='<span class="label label-danger">Inactivo</span>'; 

                    }
                    return $estado;
                })->rawColumns(['i_estado','editar', 'eliminar'])->make(true);


    }
    public function obtenerTodo($relaciones = []){}
    
    public function obtener($id, $relaciones = [])
	{
        $area = Area::find($id);

		if (count($relaciones))
            $area->load($relaciones);

		return $area;
	}
    
    public function dataTable($relaciones = []){}
            
}