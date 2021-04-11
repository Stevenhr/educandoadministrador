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

	private function procesar($factura, $request)
	{
        
            $factura->i_fk_id_matricula = $request['id_matricula'];
            $factura->tt_fecha =   $request['dt_fecha'];
            $factura->tt_fecha_registro= now();
            $factura->i_valor=  $request['i_valor'];
            $factura->i_usuario=  Auth::id();
            $factura->i_fk_id_tipo=  $request['i_tipo_pago'];
            $factura->i_estado=  $request['i_estado'];
            $factura->save();

            foreach ($request['i_conceptos'] as $key => $concepto) {
                # code...
                $json =json_decode($request['i_valor_agregado']);
                $valor= 0;
                foreach ($json as $item) {
                    if ($item->id == $concepto) {
                        $valor = $item->valor;
                    }
                }
                $factura->conceptofacturaPivot()->attach($concepto,  ['i_valor_aplicado' => intval($valor)]);
            }


        return $factura;
    }


    public function cambiarEstado($id, $estado)
	{
		$factura = Facturas::find($id);
        $factura->i_estado =$estado;
        $factura->tt_fecha_registro= now();
        $factura->save();
		return $factura;
	}

    public function insertarDatosMasivo()
	{

        //$path = asset('assets/documentos/CONSOLIDADO PAGOS.xlsx');
        
        Excel::load('public/assets/documentos/CONSOLIDADO PAGOS.xlsx', function ($reader) {
            $results = $reader->get();
            foreach ($results as $key => $data) 
            {
                dd($data);
                if(
                    $data['fecha'] &&
                    $data['contrato'] &&
                    $data['clasificacion'] &&
                    $data['tipo'] &&
                    $data['modalidad'] &&
                    $data['suministrori_rps_riju'] &&
                    $data['dane']
                ) {
                    $sede = Headquarter::where('vc_codigo_dane', $data['dane'])->first();
                    if($sede)
                    {
                        $hallazgo = new Hallazgo;

                        $hallazgo->dt_fecha = $data['fecha']->toDateString();
                        $hallazgo->i_fk_id_contrato = $data['contrato'];
                        $hallazgo->i_fk_id_jornada = $data['modalidad'];
                        $hallazgo->i_fk_tipo_hallazgo = $data['tipo'];
                        $hallazgo->i_fk_clasificacion_hallazgo = $data['clasificacion'];
                        $hallazgo->vc_acta = $data['acta'];
                        $hallazgo->suministro = $data['suministrori_rps_riju'];
                        $hallazgo->vc_irc = $data['irc'];
                        $hallazgo->vc_detalles = $data['detalles'];
                        $hallazgo->i_fk_id_sede = $sede['i_pk_id'];
                        $hallazgo->save();
                    }
                }
            }
        });
	}
    
    
}
