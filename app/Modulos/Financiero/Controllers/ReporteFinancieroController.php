<?php

namespace App\Modulos\Financiero\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Financiero\ConceptosFacturas;
use App\Modulos\Financiero\ConceptosGasto;
use App\Modulos\Financiero\Facturas;
use educando\usuario\Parametro;
use App\Modulos\Configuracion\Configuracion;

class ReporteFinancieroController extends Controller
{
     public function inicio()
    {
    	//$data = Visitas::whereBetween('dt_fecha', [$request->fecha_inicio, $request->fecha_fin])->where('i_fk_id_interventor',$id);
    	 $tipoPago=Parametro::with('detalles')->find(Configuracion::TIPO_PAGO);
    	  $facturas=collect([]);
    	 //dd($tipoPago->detalles->pluck('vc_parametro_detalle', 'i_pk_id'));
    	$data=[
    		'tipoPago' => $tipoPago->detalles->pluck('vc_parametro_detalle', 'i_pk_id')->toArray(),
    		'facturas'=>$facturas,

    	];
         return view('material.sections.financiero.reporteFinanciero', $data );
    }

        public function busqueda(Request $request)
    {
    	//dd($request);
    	$facturas=Facturas::whereIn('i_fk_id_tipo' , $request['tipos_pago'])->whereBetween('tt_fecha', [$request['fecha_inicio'], $request['fecha_fin']])->with( 'matricula', 'tipo')->get();
    	//dd($data);

    	foreach ($facturas as $key => $factura) {
    		 $factura->conceptofactura=ConceptosFacturas::where('i_fk_id_factura', $factura->i_pk_id)->with('conceptoGasto')->get();
    		 $factura->matricula=Matricula::where('i_pk_id' , $factura->i_fk_id_matricula)->with('matriculaDatos', 'matriculaDatosAdicionales' ,'usuario')->first();

    		foreach ($factura->conceptofactura as $key => $concepto) {
    			if($factura->conceptofactura->count() === 1){
    				$factura->concepto=$concepto->conceptoGasto->vc_concepto;

    			}else{
    				$factura->concepto=$factura->concepto.$concepto->conceptoGasto->vc_concepto . " , ";
    			}
    			
    		}
    	}

    	//$data = Visitas::whereBetween('dt_fecha', [$request->fecha_inicio, $request->fecha_fin])->where('i_fk_id_interventor',$id);
    	 $tipoPago=Parametro::where('vc_parametro','Tipo de Pago')->with('detalles')->first();
    	 //dd($tipoPago->detalles->pluck('vc_parametro_detalle', 'i_pk_id'));
    	$data=[
    		'tipoPago' => $tipoPago->detalles->pluck('vc_parametro_detalle', 'i_pk_id')->toArray(),
    		'facturas' => $facturas

    	];    	

    	//dd($facturas);
        return view('material.sections.financiero.reporteFinanciero', $data );
    }
}
