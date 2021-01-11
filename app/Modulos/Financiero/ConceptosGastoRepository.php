<?php

namespace App\Modulos\Financiero;

use App\Modulos\Financiero\ConceptosGasto;
use App\Modulos\Financiero\ConceptosGastoInterface;
use Illuminate\Support\Facades\Cache;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;

class ConceptosGastoRepository implements ConceptosGastoInterface
{
	public function __construct(){}

	public function crear(array $data)
	{
		$conceptosGasto = new ConceptosGasto;
		return $this->procesar($conceptosGasto, $data);
	}

    public function dataTable(array $relaciones=[])
    {

            foreach (ConceptosGasto::cursor() as $concepto) {
                $actions = '<a href="javascript:;" data-id="'.$concepto->i_pk_id.'" data-concepto="'.$concepto->vc_concepto.'
                " data-tipo="'.$concepto->i_fk_id_tipo .'" data-valor="'.$concepto->i_valor.'" data-descuento="'.$concepto->i_descuento.'" data-dias="'.$concepto->i_dias_descuento .'" data-vigencia="'.$concepto->i_vigencia.'" data-estado="'.$concepto->i_estado.'" data-to="false" class="btn btn-simple btn-warning btn-icon edit"><i class="icon-pencil"></i></a>'.'" data-to="false" class="btn btn-simple btn-warning btn-icon delete"><i class="icon-trash"></i></a>';
                $table[] = [
                    'i_pk_id'           => $concepto->i_pk_id,
                    'vc_concepto'         => $concepto->vc_modulo,
                    'i_fk_id_tipo'    => $concepto->vc_redireccion,
                    'i_valor'         => $concepto->vc_imagen,
                    'i_descuento'         => $concepto->vc_imagen,
                    'i_valor_descuento'         => $concepto->vc_imagen,
                    'i_dias_descuento'         => $concepto->vc_imagen,
                    'i_vigencia'         => $concepto->vc_imagen,
                    'i_estado'         => Configuracion::estado($modulo->i_estado),
                    'link'              => $actions
                ];
                $actions = null;
            }

        return Datatables::of($table)->addIndexColumn()->rawColumns(['link'])->make(true);
	}

	public function actualizar(array $request, $id)
	{
        $conceptosGasto = ConceptosGasto::find($request['i_pk_id']);

		return $this->procesar($conceptosGasto, $request);
	}

	public function obtener($id, array $relaciones = [])
	{
        $conceptosGasto = ConceptosGasto::find($id);

		if (count($relaciones))
            $conceptosGasto->load($relaciones);

		return $conceptosGasto;
	}

	public function eliminar($id)
	{
        $conceptosGasto = ConceptosGasto::find($id);

		return $conceptosGasto->delete();
	}

	public function obtenerTodo(array $relaciones = [])
	{
        $conceptosGasto = ConceptosGasto::all();

		if (count($relaciones))
            $conceptosGasto->load($relaciones);

		return $conceptosGasto;
	}

	private function procesar($conceptosGasto, $request)
	{
        //dd($request);
        

         if($request['vc_concepto'] === '0'){
            $request['vc_concepto']='Matricula';
        }else{
           $request['vc_concepto']='Mensualidad'; 
        }
        $request['i_dias_descuento']=intval($request['i_dias_descuento'])+1;
        $request['i_descuento']=intval($request['i_descuento'])+1;
        $request['i_estado']=(isset($request['i_estado']) ? 1 : 0);
        if($request['i_dias_descuento']<=5){
            $request['i_valor_descuento']=(intval($request['i_valor'])-(intval($request['i_valor'])*((intval($request['i_descuento']))/100)));
             $request['i_valor_descuento']=intval($request['i_valor_descuento']);
         
        }
       // dd( $request['i_valor_descuento']);
        if($request['i_pk_id'] === '0'){

             $enviar=collect($request)->except(['i_pk_id','_token'])->toArray();
             //dd($enviar);
           $conceptosGasto= ConceptosGasto::Create($enviar);


        }else{
             $enviar=collect($request)->except(['_token'])->toArray();
           $conceptosGasto= ConceptosGasto::findOrFail($request['i_pk_id'])->update($enviar);
          
        }

       
       /* $conceptosGasto->vc_concepto = $request['vc_concepto'];
        $conceptosGasto->i_fk_id_tipo = $request['i_fk_id_tipo'];
        $conceptosGasto->i_valor = $request['i_valor'];
        $conceptosGasto->i_descuento = 0;
        $conceptosGasto->i_valor_descuento = $request['i_valor_descuento'];
        $conceptosGasto->i_dias_descuento = intval($request['i_dias_descuento'])+1;
        $conceptosGasto->i_vigencia = $request['i_vigencia'];
        $conceptosGasto->i_fk_id_user= $request['i_fk_id_user'];
        $conceptosGasto->i_estado = (isset($request['i_estado']) ? 1 : 0);
         dd($conceptosGasto);
        $conceptosGasto->save();*/

        return $conceptosGasto;
	}
}
