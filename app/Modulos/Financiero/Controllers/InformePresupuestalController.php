<?php

namespace App\Modulos\Financiero\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Financiero\ConceptosFacturas;
use App\Modulos\Financiero\ConceptosGasto;
use App\Modulos\Financiero\Facturas;
use Illuminate\Support\Arr;
class InformePresupuestalController extends Controller
{
    public function inicio()
    {
    	$id_usuario=auth()->user()->id;

    	$matriculas =Matricula::where('i_fk_id_user',$id_usuario)->get();


        foreach ($matriculas as $key => $matricula) {

            $coleccion=collect([]);
            $union = collect([]);
            $matricula->facturas=Facturas::where('i_fk_id_matricula',$matricula->i_pk_id)->with('tipo' , 'conceptofactura')->get();
            foreach ($matricula->facturas as $key => $factura) {
          
                $matricula->valor_total_factura= $matricula->valor_total_factura+$factura->i_valor; 
                $matricula->conceptofactura=ConceptosFacturas::where('i_fk_id_factura', $factura->i_pk_id)->with('conceptoGasto')->get();
    
                foreach ($matricula->conceptofactura as $key => $concepto) {
                     $union=$coleccion->push($concepto);
                     $union->all();
                       
                    if($concepto->conceptoGasto->i_valor_descuento === 0){
                        $concepto->conceptoGasto->i_valor_descuento = $concepto->conceptoGasto->i_valor;
                      }
                if($concepto->conceptoGasto->i_estado === 1){
                    $concepto->conceptoGasto->i_estado ='Pagado';
                    $matricula->valor_Pagado=$matricula->valor_Pagado+$concepto->conceptoGasto->i_valor_descuento;

                }else if($concepto->conceptoGasto->i_estado === 0){
                    $concepto->conceptoGasto->i_estado ='Pendiente';
                    $matricula->valor_Pendiente=$matricula->valor_Pendiente+$concepto->conceptoGasto->i_valor_descuento;
                }

                $matricula->valor_total=$matricula->valor_Pagado+$matricula->valor_Pendiente;
                }

            }
            $matricula->conceptofactura=$union;
        }
        
    	$data=[
    		'matriculas'=>$matriculas,
    	];

        return view('material.sections.financiero.informePresupuestal' , $data);
    }
}
