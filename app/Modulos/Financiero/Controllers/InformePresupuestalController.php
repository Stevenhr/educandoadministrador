<?php

namespace App\Modulos\Financiero\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Financiero\ConceptosFacturas;
use App\Modulos\Financiero\ConceptosGasto;
use App\Modulos\Financiero\Facturas;

class InformePresupuestalController extends Controller
{
    public function inicio()
    {
    	$id_usuario=auth()->user()->id;
    	$facturas=Facturas::where('i_usuario',$id_usuario)->with('tipo')->get();
    	$conceptosGasto=ConceptosGasto::where('i_fk_id_user',$id_usuario)->with('conceptofactura')->get();

    	//dd($facturas);
    	//dd($id_usuario);
    	//dd($conceptosGasto->first()->conceptofactura->first()->i_fk_id_factura);
    	$valor_Pagado=0;
    	$valor_Pendiente=0;
    	$valor_total=0;
    	$valor_total_factura=0;
    	$matriculas =Matricula::where('i_fk_id_user',$id_usuario)->get();
    	foreach ($conceptosGasto as $concepto) {
    		if($concepto->i_valor_descuento === 0){
    			$concepto->i_valor_descuento = $concepto->i_valor;
    		}
    		if($concepto->i_estado === 1){
    			$concepto->i_estado ='Pagado';
    			$valor_Pagado=$valor_Pagado+$concepto->i_valor_descuento;

    		}else if($concepto->i_estado === 0){
    			$concepto->i_estado ='Pendiente';
    			$valor_Pendiente=$valor_Pendiente+$concepto->i_valor_descuento;
    		}
    	}
    	$valor_total=$valor_Pagado+$valor_Pendiente;
    	foreach($facturas as $factura){
    		$valor_total_factura=$valor_total_factura+$factura->i_valor;

    	}
    	//dd($valor_total);
    	$data=[
    		'matriculas'=>$matriculas,
    		'conceptosGasto'=>$conceptosGasto,
    		'facturas'=>$facturas,
    		'valor_Pagado'=>$valor_Pagado,
    		'valor_Pendiente'=>$valor_Pendiente,
    		'valor_total'=>$valor_total,
    		'valor_total_factura'=>$valor_total_factura
    	];
    	//dd($matriculas);
        return view('material.sections.financiero.informePresupuestal' , $data);
    }
}
