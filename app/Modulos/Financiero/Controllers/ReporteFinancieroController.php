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
use App\Modulos\Estado\Estado;
use educando\usuario\Repository\ParametroDetalleRepository;
use Yajra\DataTables\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Carbon;
use App\Modulos\Financiero\ConceptosGastoInterface;
use educando\usuario\ParametroDetalles as ParametroDetalle;
use App\Modulos\Parametrizable\ParametroDetalles;

class ReporteFinancieroController extends Controller
{
    
	protected $parametrosRepository;
	protected $conceptoRepository;

	public function __construct(ParametroDetalleRepository $configuracion, ConceptosGastoInterface $conceptoRepository){
        $this->parametrosRepository = $configuracion;
		$this->conceptoRepository = $conceptoRepository;
    }  
	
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
		
    	$facturas=Facturas::whereIn('i_fk_id_tipo' , $request['tipos_pago'])->whereBetween('tt_fecha', [$request['fecha_inicio'], $request['fecha_fin']])->with( 'matricula', 'tipo')->get();
    	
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
    		'facturas' => $factura
    	];    	

    	//dd($facturas);
        return view('material.sections.financiero.reporteFinanciero', $data );
    }

	public function indexCierreContable(){

		$data=[
    		'tipo_pago'=>$this->parametrosRepository->obtenerParametro(Estado::TIPO_PAGO),
    	];  

        return view('material.sections.financiero.indexCierre', $data);

    }

	public function dataTable(Request $request){

		if ($request->fechaIni === $request->fechaFin) {
			$facturas = Facturas::with('matricula.usuario_financiero','matricula.estudiante','matricula.grados','tipo','conceptofacturaPivot')
					->whereDate('tt_fecha', $request->fechaIni)
					->where('i_fk_id_tipo', $request->tipo)
					->get();
		}else{
			$facturas = Facturas::with('matricula.usuario_financiero','matricula.estudiante','matricula.grados','tipo','conceptofacturaPivot')
					->whereBetween('tt_fecha', [$request->fechaIni, $request->fechaFin])
					->where('i_fk_id_tipo', $request->tipo)
					->get();
		}

		return Datatables::of($facturas->sortBy('i_pk_id'))
		->addColumn('id', function ($row) {
			return '<h3>'.'<b>'.$row->i_pk_id.'</b>'.'</h3>';
		})
		->addColumn('estudiante', function ($row){
			return ($row->matricula->estudiante) ? $row->matricula->estudiante->full_name : 'N/R';
		})
		->addColumn('identificacion', function ($row){
			return ($row->matricula->estudiante) ? $row->matricula->estudiante->i_cedula : 'N/R';
		})
		->addColumn('grado', function ($row){
			return $row->matricula->grados->vc_parametro_detalle;
		})
		->addColumn('acudiente', function ($row){
			return ($row->matricula->usuario_financiero) ? $row->matricula->usuario_financiero->full_name : 'N/R';
		})
		->addColumn('cedula', function ($row){
			return ($row->matricula->usuario_financiero) ? $row->matricula->usuario_financiero->i_cedula : 'N/R';
		})
		->addColumn('concepto', function ($row){
			$concepto='';
			foreach($row->conceptofacturaPivot as $value){
				$concepto = $concepto.'<li>'.$value->vc_concepto.'</li>';
			}
			
			return $concepto;
		})
		->addColumn('tipo', function ($row){
			return $row->tipo->vc_parametro_detalle;
		})
		->addColumn('ingreso', function ($row){
			return '$'.number_format($row->i_valor);
		})
		->rawColumns(['concepto','id'])->make(true);

	}

	public function excel_cierre_countable(Request $request)
    {
		
		if ($request['fecha_ini'] === $request['fecha_fin']) {
			$facturas = Facturas::with('matricula.usuario_financiero','matricula.estudiante','matricula.grados','tipo','conceptofacturaPivot')
					->whereDate('tt_fecha', $request['fecha_ini'])
					->where('i_fk_id_tipo', $request['i_tipo'])
					->where('deleted_at', null)
					->get();
			$fecha = $request['fecha_ini'];
		}else{
			$facturas = Facturas::with('matricula.usuario_financiero','matricula.estudiante','matricula.grados','tipo','conceptofacturaPivot')
					->whereBetween('tt_fecha', [$request['fecha_ini'], $request['fecha_fin']])
					->where('deleted_at', null)
					->where('i_fk_id_tipo', $request['i_tipo'])
					->get();
			$fecha = $request['fecha_ini'].' - '.$request['fecha_fin'];
		}

        $doc = public_path('assets/documentos/formatoCierreDeCaja.xlsx');
		$tipo = ParametroDetalle::where('i_pk_id',$request['i_tipo'])->first()->vc_parametro_detalle;
		
        Excel::load($doc, function($file) use ($facturas, $request, $tipo, $fecha) {

			$incremantal = 11;
			$item = 1;

			foreach($facturas as $factura){
				
				$file->sheet(0, function ($sheet) use ($factura, $incremantal, $item, $request, $tipo, $fecha) {

					$sheet->cell('E'.'8', function($cell) use ($factura) {
						$cell->setValue(auth()->user()->FullApellidos);
					});
					$sheet->cell('H'.'8', function($cell) use ($fecha) {
						$cell->setValue('Fecha: '.$fecha);
					});
					$sheet->cell('L'.'2', function($cell) use ($tipo, $request) {
						$cell->setValue($tipo);
					}); 

					$sheet->cell('B'.$incremantal, function($cell) use ($factura) {
						$cell->setValue($factura->i_pk_id);
					}); 
					$sheet->cell('C'.$incremantal, function($cell) use ($item) {
						$cell->setValue($item);
					}); 
					$sheet->cell('D'.$incremantal, function($cell) use ($factura) {
						$cell->setValue(($factura->matricula->estudiante) ? $factura->matricula->estudiante->FullApellidos : 'N/R');
					});
					$sheet->cell('F'.$incremantal, function($cell) use ($factura) {
						$cell->setValue($factura->matricula->grados->vc_parametro_detalle);
					});
					$sheet->cell('G'.$incremantal, function($cell) use ($factura) {
						$cell->setValue(($factura->matricula->estudiante) ? $factura->matricula->estudiante->i_cedula : 'N/R');
					});
					$sheet->cell('H'.$incremantal, function($cell) use ($factura) {
						$cell->setValue(($factura->matricula->usuario_financiero) ? $factura->matricula->usuario_financiero->FullApellidos : 'N/R');
					});
					$sheet->cell('I'.$incremantal, function($cell) use ($factura) {
						$cell->setValue(($factura->matricula->usuario_financiero) ? $factura->matricula->usuario_financiero->i_cedula : 'N/R');
					});
					$sheet->cell('J'.$incremantal, function($cell) use ($factura) {
						$concepto='';
						foreach($factura->conceptofacturaPivot as $value){
							$concepto = $concepto.'-'.$value->vc_concepto;
						}
						$cell->setValue($concepto);
					});
					$sheet->cell('K'.$incremantal, function($cell) use ($factura) {
						$cell->setValue($factura->i_valor);
					});
					$sheet->cell('M'.$incremantal, function($cell) use ($factura) {
						$cell->setValue($factura->tx_observacion);
					});
				});
				$item++;
				$incremantal++;

			}

        })->export('xlsx');
	}

	public function indexMasivoSigoo(){

		$data=[
    		'tipo_pago'=>$this->parametrosRepository->obtenerParametro(Estado::TIPO_PAGO),
			'years'=>Configuracion::VIGENCIAS,
			'filter'=>Configuracion::FILTER,
			'meses'=>Configuracion::MESES
    	];  

        return view('material.sections.financiero.indexSigoo', $data);

    }

	public function excelSiigo(Request $request)
	{
		
		if ($request->tipoInfo === '1') {
			
			$query = Facturas::with('matricula.usuario_financiero','matricula.estudiante','matricula.grados','tipo','conceptofacturaPivot')
						->whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('i_reporte', Estado::ACTIVO)->where('vc_concepto','like', '%'.'Formulario'.'%')->orWhere('vc_concepto','like', '%'.'Matricula'.'%');
						})
						->where('i_vigencia', $request['vigencia'])
						->where('deleted_at', null);

			$query->when($request['i_option'] == Estado::ACTIVO, function ($q) use($request) {
				return $q->whereBetween('tt_fecha_registro', [$request['fecha_ini'], $request['fecha_fin']]);
			});
			$query->when($request['i_option'] != Estado::ACTIVO, function ($q) use($request) {
				return $q->whereBetween('tt_fecha', [$request['fecha_ini'], $request['fecha_fin']]);
			});
			
			$facturas = $query->get();

			$docVarios = public_path('assets/documentos/formatoInformeVarios.xlsx');

			Excel::load($docVarios, function($file) use ($facturas, $request) {

				$incremantal = 2;

				foreach($facturas as $factura){
					
					$file->sheet(0, function ($sheet) use ($factura, $incremantal, $request) {

						$sheet->cell('A'.$incremantal, function($cell) use ($factura) { //Cedula User Financiero
							$cell->setValue(($factura->matricula->usuario_financiero) ? $factura->matricula->usuario_financiero->i_cedula : 'N/R');
						});
						$sheet->cell('B'.$incremantal, function($cell) use ($factura) { // Nombre User Financiero
							$cell->setValue(($factura->matricula->usuario_financiero) ? $factura->matricula->usuario_financiero->FullApellidos : 'N/R');
						});
						$sheet->cell('C'.$incremantal, function($cell) use ($factura) { //Concepto
							$desConcepto='';
							foreach($factura->conceptofacturaPivot as $value){
								$desConcepto = $value->vc_concepto;
							}
							$cell->setValue($desConcepto);
						});
						$sheet->cell('D'.$incremantal, function($cell) use ($factura) { //valor
							$cell->setValue($factura->i_valor);
						});
						$sheet->cell('E'.$incremantal, function($cell) use ($factura) { // Estudiante
							$cell->setValue((($factura->matricula->estudiante) ? $factura->matricula->estudiante->FullApellidos : 'N/R'));
						});
						$sheet->cell('F'.$incremantal, function($cell) use ($factura) { //Id Factura
							$cell->setValue($factura->i_pk_id);
						});

					});
					
					$incremantal++;

				}

			})->export('xlsx');

		}else if($request->tipoInfo === '2'){

			$matriculas = Matricula::with('estudiante','usuario_financiero','grados','vigencia')
			->where('vc_year', Configuracion::get_vigencia($request['vigencia']))
			->where('i_estado', Estado::APROBADO)
			->where('deleted_at' , null)
			->get();

			$docMatriculas = public_path('assets/documentos/formatoMatriculas.xlsx');

			Excel::load($docMatriculas, function($file) use ($matriculas, $request) {

				$incremantal = 2;

				foreach($matriculas as $matricula){
					
					$file->sheet(0, function ($sheet) use ($matricula, $incremantal, $request) {

						$sheet->cell('A'.$incremantal, function($cell) use ($matricula) { //Identificacion estudiante
							$cell->setValue(($matricula->estudiante) ? $matricula->estudiante->i_cedula : 'N/R');
						});
						$sheet->cell('B'.$incremantal, function($cell) use ($matricula) { // Nombre estudiante
							$cell->setValue(($matricula->estudiante) ? $matricula->estudiante->FullApellidos : 'N/R');
						});
						$sheet->cell('C'.$incremantal, function($cell) use ($matricula) { //Grado
							$cell->setValue(($matricula->grados) ? $matricula->grados->vc_parametro_detalle : 'N/R');
						});
						$sheet->cell('D'.$incremantal, function($cell) use ($matricula) { //Identificacion Acudiente Financiero
							$cell->setValue(($matricula->usuario_financiero) ? $matricula->usuario_financiero->i_cedula : 'N/R');
						});
						$sheet->cell('E'.$incremantal, function($cell) use ($matricula) { //Nombre Acudiente Financiero
							$cell->setValue(($matricula->usuario_financiero) ? $matricula->usuario_financiero->FullApellidos : 'N/R');
						});
						$sheet->cell('F'.$incremantal, function($cell) use ($matricula) { //Vigencia
							$cell->setValue(($matricula->vigencia) ? $matricula->vigencia->vc_parametro_detalle : 'N/R');
						});
						$sheet->cell('G'.$incremantal, function($cell) use ($matricula) { //Vigencia
							$cell->setValue($matricula->i_pk_id);
						});

					});
					
					$incremantal++;

				}

			})->export('xlsx');

		}else if($request->tipoInfo === '3'){
			
			$matriculas = Matricula::with('facturas.conceptofactura.conceptoGasto', 'usuario_financiero')
					->where('vc_year',Configuracion::get_vigencia($request['vigencia']))
					->where('i_estado', Estado::APROBADO)
					->whereNull('deleted_at')
					->get();
			
			
			foreach ($matriculas as $key => $matricula) {
				foreach ($matricula->facturas as $key => $factura) {
					foreach ($factura->conceptofactura as $key => $concepto) {
						if($concepto->conceptoGasto->i_grado != 1){
							$arrayData[] = [
								'idMatricula' => $matricula->i_pk_id,
								'acudienteFinan' => $matricula->usuario_financiero->FullApellidos,
								'identificacionFinan' => $matricula->usuario_financiero->i_cedula,
								'estudiante' => $matricula->estudiante->FullApellidos,
								'identificacionEstudiante' => $matricula->estudiante->i_cedula,
								'concepto' => $concepto->conceptoGasto->vc_concepto,
								'fechaPago' => $factura->tt_fecha,
								'valorPagado' => $factura->i_valor,
								'colecConcepto' => $concepto->conceptoGasto
							];
						}
						
					}
				}
			}
			
			$result = array();
			foreach($arrayData as $data) {
			
				$repeat = false;
				
				for($i=0;$i<count($result);$i++)
				{
					if($result[$i]['concepto']==$data['concepto'] && $result[$i]['idMatricula'] == $data['idMatricula'])
					{
						$result[$i]['valorPagado'] += $data['valorPagado'];
						$result[$i]['fechaPago'] = $data['fechaPago'];
						$repeat=true;
						break;
					}
				}
				if($repeat==false)
					$result[] = array(
						'idMatricula' => $data['idMatricula'],
						'acudienteFinan' => $data['acudienteFinan'],
						'identificacionFinan' => $data['identificacionFinan'],
						'estudiante' => $data['estudiante'],
						'identificacionEstudiante' => $data['identificacionEstudiante'],
						'concepto' => $data['concepto'],
						'fechaPago' => $data['fechaPago'],
						'valorPagado' => $data['valorPagado'],
						'colecConcepto' => $data['colecConcepto']
					);
			}
			
			$collect = collect([]);
			$valorPendiente = 0;
			foreach($result as $dataCollect) {
				
				$fechaCorte = Configuracion::fechasCorte($dataCollect['concepto']);
				
				if(is_array($fechaCorte)){
					if ($fechaCorte["inicial"] == null) {
						if ($fechaCorte["final"] == null) {
							//Formulario
							$valorPendiente = 0;
						}else{
							//Pensiones
							if ($dataCollect['fechaPago'] <= $fechaCorte["final"]) {
								if($dataCollect['valorPagado'] == $dataCollect['colecConcepto']->i_valor_descuento){
									$valorPendiente = $dataCollect['valorPagado'] - $dataCollect['colecConcepto']->i_valor_descuento;
								}else{
									$valorPendiente = $dataCollect['valorPagado'] - $dataCollect['colecConcepto']->i_valor;
								}
							}else{
								$valorPendiente = $dataCollect['valorPagado'] - $dataCollect['colecConcepto']->i_valor;
							}
						}
					}else{
						if ($dataCollect['fechaPago'] >= $fechaCorte["inicial"] && $dataCollect['fechaPago'] <= $fechaCorte["final"]) {
							$valorPendiente = $dataCollect['valorPagado'] - $dataCollect['colecConcepto']->i_valor_descuento;
						}else{
							$valorPendiente = $dataCollect['valorPagado'] - $dataCollect['colecConcepto']->i_valor;
						}
					}
				}
				$collect[] = [
					'idMatricula' => $dataCollect['idMatricula'],
					'acudienteFinan' => $dataCollect['acudienteFinan'],
					'identificacionFinan' => $dataCollect['identificacionFinan'],
					'estudiante' => $dataCollect['estudiante'],
					'identificacionEstudiante' => $dataCollect['identificacionEstudiante'],
					'concepto' => $dataCollect['concepto'],
					'fechaPago' => $dataCollect['fechaPago'],
					'valorPagado' => $dataCollect['valorPagado'],
					'valorPendiente' => $valorPendiente,
					
				];

			}
			
			$doc = public_path('assets/documentos/carteraPendientes.xlsx');

			Excel::load($doc, function($file) use ($collect, $request) {

				$incremantal = 2;

				foreach($collect as $value){
					
					$file->sheet(0, function ($sheet) use ($value, $incremantal, $request) {

						$sheet->cell('A'.$incremantal, function($cell) use ($value) {
							$cell->setValue($value['idMatricula']);
						});
						$sheet->cell('B'.$incremantal, function($cell) use ($value) {
							$cell->setValue($value['acudienteFinan']);
						});
						$sheet->cell('C'.$incremantal, function($cell) use ($value) {
							$cell->setValue($value['identificacionFinan']);
						});
						$sheet->cell('D'.$incremantal, function($cell) use ($value) {
							$cell->setValue($value['estudiante']);
						});
						$sheet->cell('E'.$incremantal, function($cell) use ($value) {
							$cell->setValue($value['identificacionEstudiante']);
						});
						$sheet->cell('F'.$incremantal, function($cell) use ($value) {
							$cell->setValue($value['concepto']);
						});
						$sheet->cell('G'.$incremantal, function($cell) use ($value) {
							$cell->setValue($value['fechaPago']);
						});
						$sheet->cell('H'.$incremantal, function($cell) use ($value) {
							$cell->setValue($value['valorPagado']);
						});
						$sheet->cell('I'.$incremantal, function($cell) use ($value) {
							$cell->setValue($value['valorPendiente']);
						});

					});
					
					$incremantal++;

				}

			})->export('xlsx');

		}else{
		
			$query = Facturas::with('matricula.usuario_financiero','matricula.estudiante','matricula.grados','tipo','conceptofacturaPivot')
						->whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('i_reporte', Estado::ACTIVO)->where('vc_concepto','like', '%'.$request['concepto'].'%');
						})
						->where('i_vigencia', $request['vigencia'])
						->where('deleted_at', null);

			$query->when($request['i_option'] == Estado::ACTIVO, function ($q) use($request) {
				return $q->whereBetween('tt_fecha_registro', [$request['fecha_ini'], $request['fecha_fin']]);
			});
			$query->when($request['i_option'] != Estado::ACTIVO, function ($q) use($request) {
				return $q->whereBetween('tt_fecha', [$request['fecha_ini'], $request['fecha_fin']]);
			});
			
			$facturas = $query->get();
			
			$doc = public_path('assets/documentos/formatoMasivoSigoo.xlsx');

			Excel::load($doc, function($file) use ($facturas, $request) {

				$incremantal = 2;
				$item = $request['i_consecutivo'];
				$fecha = Carbon::now();

				foreach($facturas as $factura){
					
					$file->sheet(0, function ($sheet) use ($factura, $incremantal, $item, $request, $fecha) {

						$sheet->cell('A'.$incremantal, function($cell) use ($factura) {
							$cell->setValue(2);
						});
						$sheet->cell('B'.$incremantal, function($cell) use ($item) {
							$cell->setValue($item);
						});
						$sheet->cell('C'.$incremantal, function($cell) use ($factura) {
							$cell->setValue(($factura->matricula->usuario_financiero) ? $factura->matricula->usuario_financiero->i_cedula : 'N/R');
						});
						$sheet->cell('F'.$incremantal, function($cell) use ($fecha) {
							$cell->setValue($fecha->format('d/m/Y'));
						});
						$sheet->cell('N'.$incremantal, function($cell) use ($factura) { //Codigo Producto
							$concepto='';
							foreach($factura->conceptofacturaPivot as $value){
								switch ($value->vc_concepto) {
									case 'Formulario':
										$concepto = 5;
									break;
									case 'Matricula':
										$concepto = 4;
									break;
									case 'Pensión Febrero' || 'Pensión Marzo' || 'Pensión Abril' || 'Pensión Mayo' || 'Pensión Junio' || 'Pensión Julio' || 'Pensión Agosto' || 'Pensión Septiembre' || 'Pensión Octubre' || 'Pensión Noviembre':
										$concepto = 3;
									break;
									default:
										$concepto = 0;
									break;
								}
							}
							$cell->setValue($concepto);
						});
						$sheet->cell('O'.$incremantal, function($cell) use ($factura) { // Descripcion Concepto
							$desConcepto='';
							foreach($factura->conceptofacturaPivot as $value){
								$desConcepto = $value->vc_concepto;
							}
							$cell->setValue($desConcepto);
						});
						$sheet->cell('P'.$incremantal, function($cell) use ($fecha) {
							$cell->setValue(901613037);
						});
						$sheet->cell('R'.$incremantal, function($cell) use ($fecha) { // Cantidad
							$cell->setValue(1);
						});
						$sheet->cell('S'.$incremantal, function($cell) use ($factura) { // Valor
							$cell->setValue($factura->i_valor);
						});
						$sheet->cell('AB'.$incremantal, function($cell) use ($factura) { // Codigo forma de pago
							switch ($factura->tipo->vc_parametro_detalle) {
								case 'Banco':
									$tipoPago = 17;
								break;
								case 'Efectivo':
									$tipoPago = 1;
								break;
								default:
									$tipoPago = 0;
								break;
							}
							$cell->setValue($tipoPago);
						});
						$sheet->cell('AC'.$incremantal, function($cell) use ($factura) { // Valor
							$cell->setValue($factura->i_valor);
						});
						$sheet->cell('AE'.$incremantal, function($cell) use ($factura) { // Observaciones
							$cell->setValue((($factura->matricula->estudiante) ? $factura->matricula->estudiante->FullApellidos : 'N/R'));
						});
						$sheet->cell('AF'.$incremantal, function($cell) use ($factura) {
							$cell->setValue($factura->tipo->vc_parametro_detalle);
						});
						$sheet->cell('AG'.$incremantal, function($cell) use ($factura) {
							$cell->setValue($factura->i_pk_id);
						});

					});
					$item++;
					$incremantal++;

				}

			})->export('xlsx');
			
		}

	}

	public function indexReporteGeneral()
	{
		$vigencias = [
			'2023' => 2023,
			'2024' => 2024,
			'2025' => 2025,
		];

		$data=[
			'years'=>$vigencias
    	];  

        return view('material.sections.financiero.indexReporGeneral', $data);
	}

	public function excel_general(Request $request)
	{
		
		if ($request->concepto === Configuracion::REPORTE) {
			
			$facturas = Facturas::with('matricula.usuario_financiero','matricula.estudiante','matricula.grados','tipo','conceptofacturaPivot')
					->whereBetween('tt_fecha', [$request['fecha_ini'], $request['fecha_fin']])
					->where('i_vigencia', $request['vigencia'])
					->where('deleted_at', null)
					->get();
			
			$arrayConceptos = [];
			foreach ($facturas as $key => $factura) {
				foreach ($factura->conceptofacturaPivot as $key => $concepto) {
					array_push($arrayConceptos, $concepto->vc_concepto);
					$arrayConceptos = array_unique($arrayConceptos, SORT_REGULAR);
				}
			}
			$data = collect();
			foreach ($arrayConceptos as $key => $concepto) {
				
				$facturasConcepto = Facturas::with('matricula.usuario_financiero','matricula.estudiante','matricula.grados','tipo','conceptofacturaPivot')
					->whereHas('conceptofacturaPivot', function($model) use ($request, $concepto){
						$model->where('vc_concepto','like', '%'.$concepto.'%');
					})
					->whereBetween('tt_fecha', [$request['fecha_ini'], $request['fecha_fin']])
					->where('i_vigencia', $request['vigencia'])
					->where('deleted_at', null)
					->get();
				$suma = 0;
				foreach ($facturasConcepto as $key => $value) {
					$data[] = [
						'concepto' => $concepto,
						'valor' => $value->i_valor
					];
				}	
			}

			$result = array();
			foreach($data as $t) {
				$repeat = false;
				for($i=0;$i<count($result);$i++)
				{
					if($result[$i]['concepto']==$t['concepto'])
					{
						$result[$i]['valor']+=$t['valor'];
						$repeat=true;
						break;
					}
				}
				if($repeat==false)
					$result[] = array('concepto' => $t['concepto'], 'valor' => $t['valor']);
			}
		
			$doc = public_path('assets/documentos/reporteGeneralConsolidado.xlsx');

			Excel::load($doc, function($file) use ($result, $request) {

				$incremantal = 11;
				$item = 1;

				foreach($result as $factura){

					$file->sheet(0, function ($sheet) use ($factura, $incremantal, $item, $request) {
						
						$sheet->cell('E'.'8', function($cell) use ($request) {
							$cell->setValue($request['fecha_ini'].'-'.$request['fecha_fin']);
						}); 
						$sheet->cell('B'.$incremantal, function($cell) use ($item) {
							$cell->setValue($item);
						});
						$sheet->cell('C'.$incremantal, function($cell) use ($factura) {
							$cell->setValue($factura['concepto']);
						});
						$sheet->cell('F'.$incremantal, function($cell) use ($factura) {
							$cell->setValue($factura['valor']);
						});
						
	
					});
					$item++;
					$incremantal++;
				}


			})->export('xlsx');

		}else{

			$facturas = Facturas::with('matricula.usuario_financiero','matricula.estudiante','matricula.grados','tipo','conceptofacturaPivot')
					->whereHas('conceptofacturaPivot', function($model) use ($request){
						$model->where('vc_concepto','like', '%'.$request['concepto'].'%');
					})
					->whereBetween('tt_fecha', [$request['fecha_ini'], $request['fecha_fin']])
					->where('i_vigencia', $request['vigencia'])
					->where('deleted_at', null)
					->orderBy('tt_fecha','ASC')
					->get();
					
			$fecha = $request['fecha_ini'].' - '.$request['fecha_fin'];
			
			$doc = public_path('assets/documentos/reporteGeneral.xlsx');

			Excel::load($doc, function($file) use ($facturas, $request, $fecha) {
	
				$incremantal = 11;
				$item = 1;
	
				foreach($facturas as $factura){
					
					$file->sheet(0, function ($sheet) use ($factura, $incremantal, $item, $request, $fecha) {
	
						$sheet->cell('F'.'8', function($cell) use ($fecha) {
							$cell->setValue($fecha);
						}); 
						$sheet->cell('B'.$incremantal, function($cell) use ($item) {
							$cell->setValue($item);
						});
						$sheet->cell('C'.$incremantal, function($cell) use ($factura) {
							$cell->setValue($factura->i_pk_id);
						});
						$sheet->cell('D'.$incremantal, function($cell) use ($factura) { //Fecha Pago
							$cell->setValue($factura->tt_fecha);
						});
						$sheet->cell('E'.$incremantal, function($cell) use ($factura) {
							$cell->setValue((($factura->matricula->estudiante) ? $factura->matricula->estudiante->FullApellidos : 'N/R'));
						});
						$sheet->cell('G'.$incremantal, function($cell) use ($factura) {
							$cell->setValue($factura->matricula->grados->vc_parametro_detalle);
						});
						$sheet->cell('H'.$incremantal, function($cell) use ($factura) { // Valor
							
							// $cell->setValue(($factura->matricula->estudiante) ? $factura->matricula->estudiante->i_cedula : 'N/R');
							$cell->setValue($factura->matricula->vc_numero_documento);
						});
						$sheet->cell('I'.$incremantal, function($cell) use ($factura) {
							$cell->setValue(($factura->matricula->usuario_financiero) ? $factura->matricula->usuario_financiero->FullApellidos : 'N/R');
						});
						$sheet->cell('J'.$incremantal, function($cell) use ($factura) {
							$cell->setValue(($factura->matricula->usuario_financiero) ? $factura->matricula->usuario_financiero->i_cedula : 'N/R');
						});
						$sheet->cell('K'.$incremantal, function($cell) use ($factura) {
							$concepto='';
							foreach($factura->conceptofacturaPivot as $value){
								$concepto = $concepto.'-'.$value->vc_concepto;
							}
							$cell->setValue($concepto);
						});
						$sheet->cell('L'.$incremantal, function($cell) use ($factura) {
							$cell->setValue($factura->tx_observacion);
						});
						$sheet->cell('M'.$incremantal, function($cell) use ($factura) {
							$cell->setValue($factura->i_valor);
						});
	
					});
					$item++;
					$incremantal++;
	
				}
				// dd($factura);
	
			})->export('xlsx');
			
		}

	}

	public function indexCarteraGeneral(){

		$data = [
			'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
			'grados' => $this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS)
		]; 

    	return view('material.sections.financiero.indexCarteraGeneral', $data);
    }

	public function dataTableCartera(Request $request){

		$matriculas = Matricula::with('facturas.conceptofactura', 'usuario_financiero')
					->where('vc_year',$request->vigencia)
					->where('vc_grado',$request->grado)
					->whereNull('deleted_at')
					->get();
		
		return Datatables::of($matriculas->sortBy('i_pk_id'))
		
		->addColumn('cedula', function ($row) {
			return '<h5>'.'<b>'.$row->usuario_financiero->i_cedula.'</b>'.'</h3>';
		})
		->addColumn('nombre', function ($row){
			return '<h5>'.'<b>'.$row->usuario_financiero->FullApellidos.'</b>'.'</h3>';;
		})
		->addColumn('formulario', function ($row) use($request) {

			$sumaValor = 0;

			$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
				$model->where('vc_concepto','like', '%'.'Formulario'.'%');
			})->where('i_fk_id_matricula', $row->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request->vigencia))->where('deleted_at', null)->get();
			
			if ($facturas->count() > 0) {
				foreach ($facturas as $key => $factura) {
					$sumaValor += $factura->i_valor;
				}
			}else {
				$sumaValor = 0;
			}
			
			return '$'.number_format($sumaValor);
			
		})
		->addColumn('matricula', function ($row) use($request){
			
			$sumaValor = 0;

			$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
				$model->where('vc_concepto','like', '%'.'Matricula'.'%');
			})->where('i_fk_id_matricula', $row->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request->vigencia))->where('deleted_at', null)->get();
			
			if ($facturas->count() > 0) {
				foreach ($facturas as $key => $factura) {
					$sumaValor += $factura->i_valor;
				}
			}else {
				$sumaValor = 0;
			}
			
			return '$'.number_format($sumaValor);
		})
		->addColumn('febrero', function ($row) use($request){
			
			$sumaValor = 0;

			$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
				$model->where('vc_concepto','like', '%'.'Pensión Febrero'.'%');
			})->where('i_fk_id_matricula', $row->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request->vigencia))->where('deleted_at', null)->get();
			
			if ($facturas->count() > 0) {
				foreach ($facturas as $key => $factura) {
					$sumaValor += $factura->i_valor;
				}
			}else {
				$sumaValor = 0;
			}
			
			return '$'.number_format($sumaValor);
		})
		->addColumn('marzo', function ($row) use($request){
	
			$sumaValor = 0;

			$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
				$model->where('vc_concepto','like', '%'.'Pensión Marzo'.'%');
			})->where('i_fk_id_matricula', $row->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request->vigencia))->where('deleted_at', null)->get();
			
			if ($facturas->count() > 0) {
				foreach ($facturas as $key => $factura) {
					$sumaValor += $factura->i_valor;
				}
			}else {
				$sumaValor = 0;
			}
			
			return '$'.number_format($sumaValor);
		})
		->addColumn('abril', function ($row) use($request){
		
			$sumaValor = 0;

			$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
				$model->where('vc_concepto','like', '%'.'Pensión Abril'.'%');
			})->where('i_fk_id_matricula', $row->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request->vigencia))->where('deleted_at', null)->get();
			
			if ($facturas->count() > 0) {
				foreach ($facturas as $key => $factura) {
					$sumaValor += $factura->i_valor;
				}
			}else {
				$sumaValor = 0;
			}

			return '$'.number_format($sumaValor);

		})
		->addColumn('mayo', function ($row) use($request){
			
			$sumaValor = 0;

			$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
				$model->where('vc_concepto','like', '%'.'Pensión Mayo'.'%');
			})->where('i_fk_id_matricula', $row->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request->vigencia))->where('deleted_at', null)->get();
			
			if ($facturas->count() > 0) {
				foreach ($facturas as $key => $factura) {
					$sumaValor += $factura->i_valor;
				}
			}else {
				$sumaValor = 0;
			}

			return '$'.number_format($sumaValor);

		})
		->addColumn('junio', function ($row) use($request){

			$sumaValor = 0;

			$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
				$model->where('vc_concepto','like', '%'.'Pensión Junio'.'%');
			})->where('i_fk_id_matricula', $row->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request->vigencia))->where('deleted_at', null)->get();
			
			if ($facturas->count() > 0) {
				foreach ($facturas as $key => $factura) {
					$sumaValor += $factura->i_valor;
				}
			}else {
				$sumaValor = 0;
			}

			return '$'.number_format($sumaValor);

		})
		->addColumn('julio', function ($row) use($request){
			
			$sumaValor = 0;

			$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
				$model->where('vc_concepto','like', '%'.'Pensión Julio'.'%');
			})->where('i_fk_id_matricula', $row->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request->vigencia))->where('deleted_at', null)->get();
			
			if ($facturas->count() > 0) {
				foreach ($facturas as $key => $factura) {
					$sumaValor += $factura->i_valor;
				}
			}else {
				$sumaValor = 0;
			}

			return '$'.number_format($sumaValor);

		})
		->addColumn('agosto', function ($row) use($request){
			
			$sumaValor = 0;

			$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
				$model->where('vc_concepto','like', '%'.'Pensión Agosto'.'%');
			})->where('i_fk_id_matricula', $row->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request->vigencia))->where('deleted_at', null)->get();
			
			if ($facturas->count() > 0) {
				foreach ($facturas as $key => $factura) {
					$sumaValor += $factura->i_valor;
				}
			}else {
				$sumaValor = 0;
			}

			return '$'.number_format($sumaValor);

		})
		->addColumn('septiembre', function ($row) use($request){
			
			$sumaValor = 0;

			$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
				$model->where('vc_concepto','like', '%'.'Pensión Septiembre'.'%');
			})->where('i_fk_id_matricula', $row->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request->vigencia))->where('deleted_at', null)->get();
			
			if ($facturas->count() > 0) {
				foreach ($facturas as $key => $factura) {
					$sumaValor += $factura->i_valor;
				}
			}else {
				$sumaValor = 0;
			}

			return '$'.number_format($sumaValor);

		})
		->addColumn('octubre', function ($row) use($request){
			
			$sumaValor = 0;

			$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
				$model->where('vc_concepto','like', '%'.'Pensión Octubre'.'%');
			})->where('i_fk_id_matricula', $row->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request->vigencia))->where('deleted_at', null)->get();
			
			if ($facturas->count() > 0) {
				foreach ($facturas as $key => $factura) {
					$sumaValor += $factura->i_valor;
				}
			}else {
				$sumaValor = 0;
			}

			return '$'.number_format($sumaValor);

		})
		->addColumn('noviembre', function ($row) use($request){
			
			$sumaValor = 0;

			$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
				$model->where('vc_concepto','like', '%'.'Pensión Noviembre'.'%');
			})->where('i_fk_id_matricula', $row->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request->vigencia))->where('deleted_at', null)->get();
			
			if ($facturas->count() > 0) {
				foreach ($facturas as $key => $factura) {
					$sumaValor += $factura->i_valor;
				}
			}else {
				$sumaValor = 0;
			}

			return '$'.number_format($sumaValor);

		})
		->rawColumns(['cedula', 'nombre'])->make(true);

	}

	public function excel_cartera_general(Request $request){
		
		$matriculas = Matricula::with('facturas.conceptofactura', 'usuario_financiero', 'estudiante')
					->where('vc_year',$request['vigencia'])
					// ->where('vc_grado',$request['grado'])
					->whereNull('deleted_at')
					->where('i_estado', Estado::APROBADO)
					->get();
		
		$doc = public_path('assets/documentos/carteraGeneral2023.xlsx');

		Excel::load($doc, function($file) use ($matriculas, $request) {

			$incremantal = 3;

			foreach($matriculas as $matricula){

				$file->sheet(0, function ($sheet) use ($matricula, $incremantal, $request) {
					
					$sheet->cell('B'.'1', function($cell) use ($request) {
						// $cell->setValue(ParametroDetalles::find($request['grado'])->vc_parametro_detalle);
						$cell->setValue("Todos");
					}); 
					$sheet->cell('D'.'1', function($cell) use ($request) {
						$cell->setValue(Configuracion::get_anio_vigencia($request['vigencia']));
					}); 
					$sheet->cell('F'.'1', function($cell) use ($request) {
						$cell->setValue(Carbon::now());
					}); 
					$sheet->cell('A'.$incremantal, function($cell) use ($matricula) {
						$cell->setValue($matricula->usuario_financiero->i_cedula);
					});
					$sheet->cell('B'.$incremantal, function($cell) use ($matricula) {
						$cell->setValue($matricula->usuario_financiero->FullApellidos);
					});
					$sheet->cell('C'.$incremantal, function($cell) use ($matricula) {
						$cell->setValue(($matricula->estudiante != null) ? $matricula->estudiante->i_cedula : $matricula->vc_numero_documento);
					});
					$sheet->cell('D'.$incremantal, function($cell) use ($matricula) {
						$cell->setValue(($matricula->estudiante != null) ? $matricula->estudiante->FullApellidos : $matricula->vc_nombre_estudiante);
					});
					$sheet->cell('E'.$incremantal, function($cell) use ($matricula, $request) {

						$sumaValor = 0;

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Formulario'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						if ($facturas->count() > 0) {
							foreach ($facturas as $key => $factura) {
								$sumaValor += $factura->i_valor;
							}
						}else {
							$sumaValor = 0;
						}
						$cell->setValue($sumaValor);
					});
					$sheet->cell('F'.$incremantal, function($cell) use ($matricula, $request) {

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Formulario'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						$observacion='';
						foreach($facturas as $key => $factura){
							$observacion = $observacion.'-'.$factura->tx_observacion.'-';
						}
					
						$cell->setValue($observacion);

					});
					$sheet->cell('G'.$incremantal, function($cell) use ($matricula, $request) {

						$sumaValor = 0;

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Matricula'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						if ($facturas->count() > 0) {
							foreach ($facturas as $key => $factura) {
								$sumaValor += $factura->i_valor;
							}
						}else {
							$sumaValor = 0;
						}
						$cell->setValue($sumaValor);
					});
					$sheet->cell('H'.$incremantal, function($cell) use ($matricula, $request) {

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Matricula'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						$observacion='';
						foreach($facturas as $key => $factura){
							$observacion = $observacion.'-'.$factura->tx_observacion.'-';
						}
					
						$cell->setValue($observacion);

					});
					//
					$sheet->cell('I'.$incremantal, function($cell) use ($matricula, $request) {

						$sumaValor = 0;

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Febrero'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						if ($facturas->count() > 0) {
							foreach ($facturas as $key => $factura) {
								$sumaValor += $factura->i_valor;
							}
						}else {
							$sumaValor = 0;
						}
						$cell->setValue($sumaValor);
					});
					$sheet->cell('J'.$incremantal, function($cell) use ($matricula, $request) {

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Febrero'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						$observacion='';
						foreach($facturas as $key => $factura){
							$observacion = $observacion.'-'.$factura->tx_observacion.'-';
						}
					
						$cell->setValue($observacion);

					});
					$sheet->cell('K'.$incremantal, function($cell) use ($matricula, $request) {

						$sumaValor = 0;

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Marzo'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						if ($facturas->count() > 0) {
							foreach ($facturas as $key => $factura) {
								$sumaValor += $factura->i_valor;
							}
						}else {
							$sumaValor = 0;
						}
						$cell->setValue($sumaValor);
					});
					$sheet->cell('L'.$incremantal, function($cell) use ($matricula, $request) {

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Marzo'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						$observacion='';
						foreach($facturas as $key => $factura){
							$observacion = $observacion.'-'.$factura->tx_observacion.'-';
						}
					
						$cell->setValue($observacion);

					});
					$sheet->cell('M'.$incremantal, function($cell) use ($matricula, $request) {

						$sumaValor = 0;

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Abril'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						if ($facturas->count() > 0) {
							foreach ($facturas as $key => $factura) {
								$sumaValor += $factura->i_valor;
							}
						}else {
							$sumaValor = 0;
						}
						$cell->setValue($sumaValor);
					});
					$sheet->cell('N'.$incremantal, function($cell) use ($matricula, $request) {

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Abril'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						$observacion='';
						foreach($facturas as $key => $factura){
							$observacion = $observacion.'-'.$factura->tx_observacion.'-';
						}
					
						$cell->setValue($observacion);

					});
					$sheet->cell('O'.$incremantal, function($cell) use ($matricula, $request) {

						$sumaValor = 0;

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Mayo'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						if ($facturas->count() > 0) {
							foreach ($facturas as $key => $factura) {
								$sumaValor += $factura->i_valor;
							}
						}else {
							$sumaValor = 0;
						}
						$cell->setValue($sumaValor);
					});
					$sheet->cell('P'.$incremantal, function($cell) use ($matricula, $request) {

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Mayo'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						$observacion='';
						foreach($facturas as $key => $factura){
							$observacion = $observacion.'-'.$factura->tx_observacion.'-';
						}
					
						$cell->setValue($observacion);

					});
					$sheet->cell('Q'.$incremantal, function($cell) use ($matricula, $request) {

						$sumaValor = 0;

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Junio'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						if ($facturas->count() > 0) {
							foreach ($facturas as $key => $factura) {
								$sumaValor += $factura->i_valor;
							}
						}else {
							$sumaValor = 0;
						}
						$cell->setValue($sumaValor);
					});
					$sheet->cell('R'.$incremantal, function($cell) use ($matricula, $request) {

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Junio'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						$observacion='';
						foreach($facturas as $key => $factura){
							$observacion = $observacion.'-'.$factura->tx_observacion.'-';
						}
					
						$cell->setValue($observacion);

					});
					$sheet->cell('S'.$incremantal, function($cell) use ($matricula, $request) {

						$sumaValor = 0;

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Julio'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						if ($facturas->count() > 0) {
							foreach ($facturas as $key => $factura) {
								$sumaValor += $factura->i_valor;
							}
						}else {
							$sumaValor = 0;
						}
						$cell->setValue($sumaValor);
					});
					$sheet->cell('T'.$incremantal, function($cell) use ($matricula, $request) {

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Julio'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						$observacion='';
						foreach($facturas as $key => $factura){
							$observacion = $observacion.'-'.$factura->tx_observacion.'-';
						}
					
						$cell->setValue($observacion);

					});
					$sheet->cell('U'.$incremantal, function($cell) use ($matricula, $request) {

						$sumaValor = 0;

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Agosto'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						if ($facturas->count() > 0) {
							foreach ($facturas as $key => $factura) {
								$sumaValor += $factura->i_valor;
							}
						}else {
							$sumaValor = 0;
						}
						$cell->setValue($sumaValor);
					});
					$sheet->cell('V'.$incremantal, function($cell) use ($matricula, $request) {

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Agosto'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						$observacion='';
						foreach($facturas as $key => $factura){
							$observacion = $observacion.'-'.$factura->tx_observacion.'-';
						}
					
						$cell->setValue($observacion);

					});
					$sheet->cell('W'.$incremantal, function($cell) use ($matricula, $request) {

						$sumaValor = 0;

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Septiembre'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						if ($facturas->count() > 0) {
							foreach ($facturas as $key => $factura) {
								$sumaValor += $factura->i_valor;
							}
						}else {
							$sumaValor = 0;
						}
						$cell->setValue($sumaValor);
					});
					$sheet->cell('X'.$incremantal, function($cell) use ($matricula, $request) {

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Septiembre'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						$observacion='';
						foreach($facturas as $key => $factura){
							$observacion = $observacion.'-'.$factura->tx_observacion.'-';
						}
					
						$cell->setValue($observacion);

					});
					$sheet->cell('Y'.$incremantal, function($cell) use ($matricula, $request) {

						$sumaValor = 0;

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Octubre'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						if ($facturas->count() > 0) {
							foreach ($facturas as $key => $factura) {
								$sumaValor += $factura->i_valor;
							}
						}else {
							$sumaValor = 0;
						}
						$cell->setValue($sumaValor);
					});
					$sheet->cell('Z'.$incremantal, function($cell) use ($matricula, $request) {

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Octubre'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						$observacion='';
						foreach($facturas as $key => $factura){
							$observacion = $observacion.'-'.$factura->tx_observacion.'-';
						}
					
						$cell->setValue($observacion);

					});
					$sheet->cell('AA'.$incremantal, function($cell) use ($matricula, $request) {

						$sumaValor = 0;

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Noviembre'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						if ($facturas->count() > 0) {
							foreach ($facturas as $key => $factura) {
								$sumaValor += $factura->i_valor;
							}
						}else {
							$sumaValor = 0;
						}
						$cell->setValue($sumaValor);
					});
					$sheet->cell('AB'.$incremantal, function($cell) use ($matricula, $request) {

						$facturas = Facturas::whereHas('conceptofacturaPivot', function($model) use ($request){
							$model->where('vc_concepto','like', '%'.'Pensión Noviembre'.'%');
						})->where('i_fk_id_matricula', $matricula->i_pk_id)->where('i_vigencia', Configuracion::get_anio_vigencia($request['vigencia']))->where('deleted_at', null)->get();
						
						$observacion='';
						foreach($facturas as $key => $factura){
							$observacion = $observacion.'-'.$factura->tx_observacion.'-';
						}
					
						$cell->setValue($observacion);

					});
					$sheet->cell('AC'.$incremantal, function($cell) use ($matricula, $request) {
						
						$conceptos = ConceptosGasto::where('i_grado',$matricula->vc_grado)
                          ->where('i_vigencia',$matricula->vc_year)
                          ->where('i_estado',1)
						  ->where('vc_concepto','like', '%'.'Pensión Febrero'.'%')
                          ->first();
						
						$cell->setValue($conceptos->i_valor_descuento);
					});
					$sheet->cell('AD'.$incremantal, function($cell) use ($matricula, $request) {

						$conceptos = ConceptosGasto::where('i_grado',$matricula->vc_grado)
                          ->where('i_vigencia',$matricula->vc_year)
                          ->where('i_estado',1)
						  ->where('vc_concepto','like', '%'.'Pensión Febrero'.'%')
                          ->first();
						
						$cell->setValue($conceptos->i_valor);

					});

				});
				$incremantal++;
			}


		})->export('xlsx');

	}

}
