<?php

namespace App\Modulos\Financiero\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Modulos\Financiero\ConceptosGastoInterface;
use App\Modulos\Financiero\ConceptosGasto;
use educando\usuario\ParametroDetalles;
use educando\usuario\Parametro;
class ConceptosGastoController extends Controller
{
    protected $conceptoRepository;

	public function __construct(ConceptosGastoInterface $conceptoRepository)
	{
		$this->conceptoRepository = $conceptoRepository;
	}

	public function inicio()
    {
        $conceptos = ConceptosGasto::with(['tipo', 'vigencia'])->get();
        $parametro=Parametro::where('vc_parametro','Tipos de Concepto gasto')->with('detalles')->first();
        $vigencia=Parametro::where('vc_parametro','Vigencia')->with('detalles')->first();
        $id_usuario=auth()->user()->id;
        
        $conceptos_pago=['Matricula','Mensualidad'];
        $dias=['1','2','3','4','5','6','7','8','9','10'];
        $descuento=['1%','2%','3%','4%','5%','6%','7%','8%','9%','10%'];

        $data = [
            'conceptos'=>$conceptos,
            'parametro'=>$parametro->detalles->pluck('vc_parametro_detalle', 'i_pk_id')->toArray(),
            'vigencia' => $vigencia->detalles->pluck('vc_parametro_detalle', 'i_pk_id')->toArray(),
            'conceptos_pago'=>$conceptos_pago,
            'dias'=>$dias,
            'usuario'=>$id_usuario,
            'descuento'=>$descuento

        ]; 


        return view('material.sections.financiero.gestorConceptos',$data);
    }

    public function data(Request $request)
    {
         return $this->conceptoRepository->dataTable();
    }

    public function actualizar(Request $request, $id)
    {
   
         if ($this->conceptoRepository->actualizar($request->all() , $id)) {
            $mensajes = [
                'message'=>'Datos actualizados correctamente.',
                'title'=>'¡Bien hecho!',
                'type'=>'success'
            ];
            return redirect('/financiero/gestion-de-conceptos')->with($mensajes);
        } else {
            $mensajes = [
                'message'=>'No se pudo completar tu solicitud.',
                'title'=>'Lo sentimos',
                'type'=>'error'
            ];
            return redirect('/financiero/gestion-de-conceptos')->with($mensajes)->withInput();
        }
    }

    public function crear(Request $request)
    {
   
        if ($this->conceptoRepository->crear($request->all())) {
            $mensajes = [
                'message'=>'Datos creados correctamente.',
                'title'=>'Éxito',
                'type'=>'success'
            ];

            return redirect('/financiero/gestion-de-conceptos')->with($mensajes);
        } else {
            $mensajes = [
                'message'=>'No se pudo completar tu solicitud.',
                'title'=>'Lo sentimos',
                'type'=>'error'
            ];

    


            return redirect('/financiero/gestion-de-conceptos')->with($mensajes)->withInput();
        }
    }
     public function editar($id)
    {
        $concepto = $this->conceptoRepository->obtener($id, []);
         $conceptos = ConceptosGasto::with(['tipo', 'vigencia'])->get();
        $parametro=Parametro::where('vc_parametro','Tipos de Concepto gasto')->with('detalles')->first();
        $vigencia=Parametro::where('vc_parametro','Vigencia')->with('detalles')->first();

        $conceptos_pago=['Matricula','Mensualidad'];
        $dias=['1','2','3','4','5','6','7','8','9','10'];
        $descuento=['1%','2%','3%','4%','5%','6%','7%','8%','9%','10%'];
        

        if($concepto->vc_concepto==='Matricula'){
            $concepto->vc_concepto='0';

        }else{
            $concepto->vc_concepto='1';
        }
        $concepto->i_dias_descuento=$concepto->i_dias_descuento-1;
        $concepto->i_descuento=$concepto->i_descuento-1;
        $id_usuario=auth()->user()->id;

        $data = [
            'concepto'=>$concepto,
            'conceptos'=>$conceptos,
            'parametro'=>$parametro->detalles->pluck('vc_parametro_detalle', 'i_pk_id')->toArray(),
            'vigencia' => $vigencia->detalles->pluck('vc_parametro_detalle', 'i_pk_id')->toArray(),
            'conceptos_pago'=>$conceptos_pago,
            'dias'=>$dias,
            'usuario'=>$id_usuario,
            'descuento'=>$descuento
        ]; 

        return view('material.sections.financiero.gestorConceptos',$data);
        
    }
    public function eliminar($id){

        if ($this->conceptoRepository->eliminar($id)) {
            $mensajes = [
                'message'=>'Datos eliminados correctamente.',
                'title'=>'¡Bien hecho!',
                'type'=>'success'
            ];

            return redirect('/financiero/gestion-de-conceptos')->with($mensajes);
         
            
        } else {
           
            $mensajes = [
                'message'=>'No se pudo completar tu solicitud.',
                'title'=>'Lo sentimos',
                'type'=>'error'
            ];



            return redirect('/financiero/gestion-de-conceptos')->with($mensajes)->withInput();
        }

        

     
    }
       
    
}
