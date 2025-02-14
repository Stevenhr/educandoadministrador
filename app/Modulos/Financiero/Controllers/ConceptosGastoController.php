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
use educando\usuario\Repository\ParametroDetalleRepository;
use Yajra\DataTables\DataTables;
use App\Modulos\Financiero\ConceptosFacturas;
use App\Modulos\Estado\Estado;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Financiero\Producto;

class ConceptosGastoController extends Controller
{
    protected $conceptoRepository;
    protected $parametrosRepository;
	public function __construct(ParametroDetalleRepository $configuracion, ConceptosGastoInterface $conceptoRepository)
	{
        $this->conceptoRepository = $conceptoRepository;
        $this->parametrosRepository=$configuracion;
	}

	public function inicio()
    {
        $id_usuario=auth()->user()->id;
        //$conceptos = ConceptosGasto::with(['tipo', 'vigencia'])->get();
        $conceptos = ConceptosGasto::where('i_fk_id_user',$id_usuario)->with(['tipo', 'vigencia'])->get();
        $id_usuario=auth()->user()->id;
        $dias=['0','1','2','3','4','5','6','7','8','9','10'];
        $descuento=['0','1%','2%','3%','4%','5%','6%','7%','8%','9%','10%'];

        $data = [
            'conceptos'=>$conceptos,
            'parametro'=>   $this->parametrosRepository->obtenerParametro(Estado::TIPO_CONCEPTO),
            'vigencia' =>   $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'grados'   =>   $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'dias'=>$dias,
            'usuario'=>$id_usuario,
            'descuento'=>$descuento

        ]; 
        //dd($data);

        return view('material.sections.financiero.gestorConceptos',$data);
    }

    public function inicioProductoRelacion(){

        $data = [
            'vigencia' => $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'grados'   => $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'tallas'   => $this->parametrosRepository->obtenerParametro(Estado::CODIGO_TALLAS),
            'productos'=> Producto::where('i_estado', Estado::ACTIVO)->WhereNull('deleted_at')->pluck('vc_concepto', 'i_pk_id')->toArray()
        ]; 
        
        return view('material.sections.financiero.gestorRelacionProductoValor',$data);
    }

    public function inicioProducto(){

        $data = [
            'vigencia' => $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'grados'   => $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'tipos'    => $this->parametrosRepository->obtenerParametro(Estado::TIPO_CONCEPTO)
        ]; 

        return view('material.sections.financiero.gestorConceptos2023',$data);
    }

    public function data(Request $request)
    {
       
        return $this->conceptoRepository->obtenerTabla($request);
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
    
    public function crearProducto(Request $request)
    {
        if($request['i_pk_id'] == 0){
            return $this->conceptoRepository->crearProducto($request->all());
        }else{
            return $this->conceptoRepository->actualizarProducto($request->all(), $request['i_pk_id']);
        }
    }

    public function relacionarProducto(Request $request)
    {
        if($request['i_pk_id'] == 0){
            return $this->conceptoRepository->relacionarProducto($request->all());
        }else{
            return $this->conceptoRepository->relacionarActulizarProducto($request->all(), $request['i_pk_id']);
        }
    }

    public function editar($id)
    {
        $concepto = $this->conceptoRepository->obtener($id, []);
        $conceptos = ConceptosGasto::with(['tipo', 'vigencia'])->get();
        $parametro=Parametro::where('vc_parametro','Tipos de Concepto gasto')->with('detalles')->first();
        $vigencia=Parametro::where('vc_parametro','Vigencia')->with('detalles')->first();

        $dias=['1','2','3','4','5','6','7','8','9','10'];
        $descuento=['1%','2%','3%','4%','5%','6%','7%','8%','9%','10%'];
        $id_usuario=auth()->user()->id;

        $data = [
            'concepto'=>$concepto,
            'conceptos'=>$conceptos,
            'parametro'=>   $this->parametrosRepository->obtenerParametro(Estado::TIPO_CONCEPTO),
            'vigencia' =>   $this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
            'grados'   =>   $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'dias'=>$dias,
            'usuario'=>$id_usuario,
            'descuento'=>$descuento

        ];

        return view('material.sections.financiero.gestorConceptos',$data);
        
    }
    public function eliminar($id){

        $conceptosFactura=ConceptosFacturas::where('i_fk_id_concepto',$id)->get();
        if($conceptosFactura->count()){
          return response()->json(["mensaje" => "Lo sentimos no se puede eliminar el siguiente concepto ya que tiene pagos enlazados a el"], 200);
        }else{
            if ($this->conceptoRepository->eliminar($id)) {
            //return response()->json(["mensaje" => "Datos eliminados correctamente "], 200);
              $mensajes = [
                     'message'=>'Exito en la operacion',
                        'title'=>'Datos eliminados correctamente',
                        'type'=>'success'
                             ];

                    return $mensajes;
            
             } else {
                    $mensajes = [
                    'message'=>'Ocurrio un problema al eliminar los datos ',
                    'title'=>'Lo sentimos',
                    'type'=>'error'
                     ];
                    return $mensajes;

             // return response()->json(["mensaje" => "Ocurrio un problema al eliminar los datos "], 200);

           
             }
        }

    }

    public function dataTablePro(Request $request){
        return $this->conceptoRepository->dataTablePro($request->all());
    }

    public function obtenerTablaProductosRelacion(Request $request){
        return $this->conceptoRepository->obtenerTablaProductosRelacion($request->all());
    }

    public function eliminarProducto($id){
    	$respuesta = $this->conceptoRepository->eliminarProducto($id);   
        return $respuesta;
    }

    public function obtenerProducto($id){
    	$respuesta = $this->conceptoRepository->obtenerProducto($id);   
        return $respuesta;
    }

    public function obtenerProductoVigencia(Request $request){
        return $this->conceptoRepository->obtenerProductoVigencia($request['vigencia']);   
    }

    public function obtenerProductoVigenciaSiigo(Request $request){
        return $this->conceptoRepository->obtenerProductoVigenciaSiigo($request['vigencia']);   
    }

    public function obtenerProductoVigenciaUnif(Request $request){
        return $this->conceptoRepository->obtenerProductoVigenciaUnif($request['vigencia']);   
    }

    public function indexInventarioConcepto()
    {

        $data=[
			'years'=>Configuracion::VIGENCIAS,
    	];

        return view('material.sections.financiero.indexInventarioConcep', $data);
    }

    public function crearInventarioConcepto(Request $request)
    {
        return $this->conceptoRepository->crearInventarioConcepto($request->all());
    } 
    
    public function dataTableInvConcep(Request $request){
        return $this->conceptoRepository->dataTableInvConcep();
    }
    
}
