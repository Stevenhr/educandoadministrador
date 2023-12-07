<?php

namespace App\Modulos\Financiero\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Financiero\ConceptosFacturas;
use App\Modulos\Financiero\ConceptosGasto;
use App\Modulos\Financiero\Facturas;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Estado\Estado;

class InformePresupuestalController extends Controller
{
    public function inicio()
    {
    	$id_usuario=auth()->user()->id;

    	$matriculas = Matricula::where('vc_year',Configuracion::VIGENCIA_ACTUAL_NEW)->where('i_fk_id_user',$id_usuario)->get();
        
        foreach ($matriculas as $key => $matricula) {

            $conceptosGrados = ConceptosGasto::where('i_grado', $matricula->vc_grado)->where('i_vigencia', Configuracion::VIGENCIA_POSTERIOR)->where('i_reporte', Estado::ACTIVO)->get();
            $conceptos= collect([]);
            
            $matricula->facturas=Facturas::has('conceptofactura.conceptoGastoFis')->with('tipo')->where('i_fk_id_matricula',$matricula->i_pk_id)->get();
            
                if($matricula->facturas->count() > 0){
                    
                    foreach ($matricula->facturas as $key => $factura) {

                           ($factura->i_estado == 1) ? $matricula->valor_total_factura= $matricula->valor_total_factura+$factura->i_valor:
                           $matricula->valor_total_factura= $matricula->valor_total_factura+0; 
                            
                            $matricula->conceptofactura=ConceptosFacturas::where('i_fk_id_factura', $factura->i_pk_id)->with('conceptoGasto')->get();
                
                        foreach ($matricula->conceptofactura as $key => $concepto) {

                               
                            if($concepto->conceptoGasto->i_valor_descuento === 0){
                                $concepto->conceptoGasto->i_valor_descuento = $concepto->conceptoGasto->i_valor;
                              }
                            if($factura->i_estado === 1){

                                $concepto->conceptoGasto->i_estado ='Pagado';
                                $matricula->valor_Pagado=$matricula->valor_Pagado+$concepto->conceptoGasto->i_valor_descuento;

                            }else if($factura->i_estado === 0){
                                $concepto->conceptoGasto->i_estado ='Pendiente';
                                $matricula->valor_Pendiente=$matricula->valor_Pendiente+$concepto->conceptoGasto->i_valor_descuento;
                            }

                            $concepto->conceptoGasto->i_fk_id_factura =$concepto->i_fk_id_factura ;
                            $conceptos->push($concepto->conceptoGasto);
                            
                        }

                    }

                    $conceptosPendientes = $conceptosGrados->diff($conceptos);

                        foreach ($conceptosPendientes as $key => $conceptog) {
                            $conceptog->i_fk_id_factura = 'Concepto pendiente de factura';
                            $conceptos->push($conceptog);
                            $matricula->valor_Pendiente=$matricula->valor_Pendiente+$conceptog->i_valor_descuento;
                            
                    }
                
                }else{
                    foreach ($conceptosGrados as $key => $conceptog) {
                        $conceptog->i_fk_id_factura = 'Concepto pendiente de factura';
                        $conceptos->push($conceptog);
                        $matricula->valor_Pendiente=$matricula->valor_Pendiente+$conceptog->i_valor_descuento;
                    }
                }
               
            $matricula->valor_total=$matricula->valor_Pagado+$matricula->valor_Pendiente;
            $matricula->conceptofactura=$conceptos;

        }
        
    	$data=[
    		'matriculas'=>$matriculas,
    	];

        return view('material.sections.financiero.informePresupuestal' , $data);
    }
}
