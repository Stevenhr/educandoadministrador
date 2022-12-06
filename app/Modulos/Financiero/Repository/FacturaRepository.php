<?php

namespace App\Modulos\Financiero\Repository;

use App\Modulos\Presupuesto\Fuente\Fuente;
use App\Modulos\Financiero\Interfaces\FacturaInterface;
use Illuminate\Support\Facades\Cache;
use App\Modulos\Configuracion\Configuracion;
use Yajra\DataTables\DataTables;
use App\Modulos\Financiero\Facturas;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Financiero\ConceptosGasto;
use Illuminate\Support\Carbon;

class FacturaRepository implements FacturaInterface
{
	public function __construct(){}

	public function crear($data)
	{
		$factura = new Facturas;
		return $this->procesar($factura, $data);
	}

    public function dataTable( $relaciones=[])
    {
    		/*$table=[];
            foreach (Fuente::with('plan')->cursor() as $fuente) {

                if(isset($fuente->plan)){

                    $anios = [];
                    $actual = date('Y');
                    $inicio=date('Y',strtotime($fuente->plan->d_fecha_inicio));
                    $fin=date('Y',strtotime($fuente->plan->d_fecha_fin));
                    $anio = 1;
                    for($i=$inicio;$i<=$fin;$i++){
                        $anios[$anio]=$i;
                        $anio++;
                    }

                }

                $actions = '<a href="javascript:;" data-id="'.$fuente->i_pk_id.'" data-nombre="'.$fuente->vc_nombre.'" data-estado="'.$fuente->i_estado.'"  data-codigo="'.$fuente->vc_codigo.'" data-valor="'.$fuente->bg_valor.'" data-plan="'.$fuente->i_fk_id_plan_desarrollo.'" data-vigencia="'.$fuente->i_vigencia.'" data-to="false" class="btn btn-simple btn-warning btn-icon edit"><i class="icon-pencil"></i></a>';
                $table[] = [
                    'i_pk_id'                   => $fuente->i_pk_id,
                    'vc_nombre'                 => $fuente->vc_nombre,
                    'vc_codigo'    		        => $fuente->vc_codigo,
                    'bg_valor'                  => number_format($fuente->bg_valor,2),
                    'vc_estado'                 => Configuracion::estado($fuente->i_estado),
                    'link'                      => $actions,
                    'i_fk_id_plan_desarrollo'   => (isset($fuente->plan))?$fuente->plan->vc_nombre:'',
                    'i_vigencia'                => (($fuente->i_vigencia!=0))?$anios[$fuente->i_vigencia]:'',
                ];
                $actions = null;
            }

        return Datatables::of($table)->addIndexColumn()->rawColumns(['link'])->make(true);*/
	}

	public function actualizar($data, $id)
	{
      
	}

	public function obtener($id, $relaciones = [])
	{
        $factura = Facturas::with($relaciones)->find($id);
        return $factura;
	}

	public function eliminar($id)
	{
        $factura = Facturas::find($id);
        $factura->delete();
		return $factura;
	}

	public function obtenerTodo($relaciones = [])
	{
       
	}

	private function procesar($facturas, $request)
	{
        
        if ($request['i_conceptos'] != null) {
            
            $data = [
                'id_matricula' => $request['id_matricula'],
                'dt_fecha' => isset($request['dt_fecha']) ? $request['dt_fecha'] : Carbon::now(),
                'i_valor' => trim(str_replace(array(',','.'), '', $request['i_valor'])),
                'tx_observaciones' => $request['tx_observaciones'],
                'dt_referencia' => isset($request['dt_referencia']) ? $request['dt_referencia'] : null,
                'i_tipo_pago' => $request['i_tipo_pago'],
                'i_estado' => isset($request['i_estado']) ? $request['i_estado'] : '1',
                'i_modo' => $request['i_modo']
            ];
            
            $factura = $this->saveFactura($data);
            $factura->conceptofacturaPivot()->attach($request['i_conceptos'],  ['i_valor_aplicado' => intval(trim(str_replace(array(',','.'), '', $request['i_valor'])))]);
            return $factura;

        }

        if ($request['i_conceptos_1'] != null) {

            $data = [
                'id_matricula' => $request['id_matricula'],
                'dt_fecha' => isset($request['dt_fecha_1']) ? $request['dt_fecha_1'] : Carbon::now(),
                'i_valor' => trim(str_replace(array(',','.'), '', $request['i_valor_1'])),
                'tx_observaciones' => $request['tx_observaciones'],
                'dt_referencia' => isset($request['dt_referencia']) ? $request['dt_referencia'] : null,
                'i_tipo_pago' => $request['i_tipo_pago_1'],
                'i_estado' => isset($request['i_estado']) ? $request['i_estado'] : '1',
                'i_modo' => $request['i_modo_1']
            ];

            $factura = $this->saveFactura($data);
            $factura->conceptofacturaPivot()->attach($request['i_conceptos_1'],  ['i_valor_aplicado' => intval(trim(str_replace(array(',','.'), '', $request['i_valor_1'])))]);
            return $factura;

        }

        if ($request['i_conceptos_2'] != null) {

            $data = [
                'id_matricula' => $request['id_matricula'],
                'dt_fecha' => isset($request['dt_fecha_2']) ? $request['dt_fecha_2'] : Carbon::now(),
                'i_valor' => trim(str_replace(array(',','.'), '', $request['i_valor_2'])),
                'tx_observaciones' => $request['tx_observaciones'],
                'dt_referencia' => isset($request['dt_referencia']) ? $request['dt_referencia'] : null,
                'i_tipo_pago' => $request['i_tipo_pago_2'],
                'i_estado' => isset($request['i_estado']) ? $request['i_estado'] : '1',
                'i_modo' => $request['i_modo_2']
            ];

            $factura = $this->saveFactura($request);
            $factura->conceptofacturaPivot()->attach($request['i_conceptos_2'],  ['i_valor_aplicado' => intval(trim(str_replace(array(',','.'), '', $request['i_valor_2'])))]);
            return $factura;

        }

        if ($request['i_conceptos_3'] != null) {

            $data = [
                'id_matricula' => $request['id_matricula'],
                'dt_fecha' => isset($request['dt_fecha_3']) ? $request['dt_fecha_3'] : Carbon::now(),
                'i_valor' => trim(str_replace(array(',','.'), '', $request['i_valor_3'])),
                'tx_observaciones' => $request['tx_observaciones'],
                'dt_referencia' => isset($request['dt_referencia']) ? $request['dt_referencia'] : null,
                'i_tipo_pago' => $request['i_tipo_pago_3'],
                'i_estado' => isset($request['i_estado']) ? $request['i_estado'] : '1',
                'i_modo' => $request['i_modo_3']
            ];

            $factura = $this->saveFactura($request);
            $factura->conceptofacturaPivot()->attach($request['i_conceptos_3'],  ['i_valor_aplicado' => intval(trim(str_replace(array(',','.'), '', $request['i_valor_3'])))]);
            return $factura;

        }
            
            // foreach ($request['i_conceptos'] as $key => $concepto) {
            //     # code...
            //     $json =json_decode($request['i_valor_agregado']);
            //     $valor= 0;
            //     foreach ($json as $item) {
            //         if ($item->id == $concepto) {
            //             $valor = $item->valor;
            //         }
            //     }
            //     $factura->conceptofacturaPivot()->attach($concepto,  ['i_valor_aplicado' => intval($valor)]);
            // }

    }


    public function cambiarEstado($id, $estado)
	{
		$factura = Facturas::find($id);
        $factura->i_estado =$estado;
        $factura->tt_fecha_registro= now();
        $factura->save();
		return $factura;
	}

    public function saveFactura($request){

        $factura = new Facturas;
        
        $factura->i_fk_id_matricula = $request['id_matricula'];
        $factura->tt_fecha = isset($request['dt_fecha']) ? $request['dt_fecha'] : Carbon::now();
        $factura->tt_fecha_registro= now();
        $factura->i_valor = $request['i_valor'];
        $factura->tx_observacion  =  $request['tx_observaciones'];
        $factura->tx_referencia =  isset($request['dt_referencia']) ? $request['dt_referencia'] : null;
        $factura->i_usuario =  Auth::id();
        $factura->i_fk_id_tipo =  $request['i_tipo_pago'];
        $factura->i_estado =  isset($request['i_estado']) ? $request['i_estado'] : '1';
        $factura->i_fk_id_modo = isset($request['i_modo']) ? $request['i_modo'] : null;

        $factura->save();

        return $factura;

    }

    public function insertarDatosMasivo()
	{

        //$path = asset('assets/documentos/CONSOLIDADO PAGOS.xlsx');
        $arrayNoIngresados = [];
        Excel::load('public/assets/documentos/CONSOLIDADO_28_06.xlsx', function ($reader) {
            $results = $reader->get();
            $mnj ="";
            foreach ($results as $key => $data) 
            {
                //dd($data);
                $bandera = false;
                if(is_numeric($data['valor'])  && intval ($data['valor'])>0){
                    $matricula = Matricula::where('vc_codigo_matricula',$data['codigo_matricula'])->first();
                    
                    if($matricula){
                        $conceptosGrado = ConceptosGasto::where('i_grado',$matricula->vc_grado)->get();
                        
                        $banderaNoConcidencias = true;
                        foreach ($conceptosGrado as $key => $value) {
                            # code...
                            
                            $pos = strpos($value->vc_concepto, $data['concepto']);
                            if ($pos !== false) {

                                $valorExcel = intval ($data['valor']);
                                $valorConcepto = intval ($value->i_valor);
                                $valorConceptoDesc = intval ($value->i_valor_descuento);
                                $valor_ingresar=0;
                                if($valorExcel==$valorConcepto){
                                    $valor_ingresar=$valorConcepto;
                                }else{
                                    $valor_ingresar=$valorConceptoDesc;
                                }

                                       $varTipoPago= 0;
                                        switch ($data['tipo']) {
                                            case 'EFECTIVO':
                                                # code...
                                                $varTipoPago= 2601;
                                                break;
                                            case 'PSE':
                                                $varTipoPago= 2602;
                                                break;
                                            case 'CONSIGNACION':
                                                $varTipoPago= 2603;
                                                break;
                                            case 'ICETEX':
                                                $varTipoPago= 2605;
                                                break;
                                            
                                            default:
                                            $varTipoPago= 2601;
                                                break;
                                        }
                               
                                        $factura = new Facturas;
                                        $factura->i_fk_id_matricula = $matricula->i_pk_id;
                                        $factura->tt_fecha =   $data['fecha_pago'];
                                        $factura->tt_fecha_registro= now();
                                        $factura->i_valor=  $valor_ingresar;
                                        $factura->i_usuario=  Auth::id();
                                        $factura->i_fk_id_tipo =  $varTipoPago;
                                        $factura->i_estado=  1;
                                        $factura->save();

                                        $factura->conceptofacturaPivot()->attach($value->i_pk_id,  ['i_valor_aplicado' => intval($valor_ingresar)]);
                                        $banderaNoConcidencias = false;
                                        
                            } 
                        }

                        if( $banderaNoConcidencias){
                            $bandera = true;
                            $mnj ="Concepto no encontrado";
                        }


                    }else{
                        $bandera = true;
                        $mnj ="Cod. matricula no encontrado";
                    }

                }else{
                    $bandera = true;
                    $mnj ="Valor en cero";
                }

               // dd($data['concepto']);  21,79,259,321,432,437,486,616,655,677,688,752,788,797,884,886,889,1021,1079,1259,1432,1486,1616,1677,1688,1752,1797,1884,1886,1889,2079,2259,2486,2677,2688,2797,2889,3259,3486,3677,3889,4259,4486,4677


                if($bandera){
                    $arrayNoIngresados[intval ($data['orden'])]=$mnj;
                }

               
            }

            dd($arrayNoIngresados);
        });
	}
    
    
}
