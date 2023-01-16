<?php

namespace App\Modulos\Financiero\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Modulos\Financiero\Interfaces\FacturaInterface;
use App\Modulos\Estado\Estado;
use educando\usuario\Repository\ParametroDetalleRepository;
use educando\usuario\Repository\UsuarioInterface;
use App\Modulos\Matricula\Repository\MatriculaDatosInterface;
use App\Modulos\Matricula\Repository\MatriculaInterface;
use App\Modulos\Financiero\ConceptosGastoInterface;
use App\Modulos\Financiero\Facturas;
use Illuminate\Support\Carbon;
use Yajra\DataTables\DataTables;
use App\Modulos\Usuario\User;
use PDF;
use App\Modulos\Configuracion\Configuracion;
use App\Modulos\Matricula\Matricula;

class FacturaController extends Controller {

    protected $parametrosRepository;
    protected $usuarioRepository;
    protected $matriculaRepository;
    protected $matriculaDatosRepository;
    protected $conceptoRepository;
    protected $facturaRepository;

    public function __construct(MatriculaInterface $matriculaRepository,MatriculaDatosInterface $matriculaDatosRepository,ParametroDetalleRepository $configuracion,  UsuarioInterface $usuarioRepository, ConceptosGastoInterface $conceptoRepository, FacturaInterface $facturaRepository ){
        $this->parametrosRepository=$configuracion;
        $this->usuarioRepository=$usuarioRepository;
        $this->matriculaRepository=$matriculaRepository;
        $this->matriculaDatosRepository=$matriculaDatosRepository;
        $this->conceptoRepository = $conceptoRepository;
        $this->facturaRepository = $facturaRepository;
    }  


	
	public function index()
	{
        $data = [
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_GRADOS),
            'tipo_pago'=>$this->parametrosRepository->obtenerParametro(Estado::TIPO_PAGO),
            'select_activo'=>( in_array(auth()->user()->id,Estado::USUARIOS_FACTRURA_APROBDAS) ? true : false ),
            'modos'=>$this->parametrosRepository->obtenerParametro(Estado::MODO_PAGO),
        ];
	    return view('material.sections.financiero.factura.index',$data);
	}

	public function data()
    {
         return $this->facturaRepository->dataTable();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
    
    	/*if($request['i_pk_id']==0){
            if ($this->fuenteRepository->crear($request->all()))
            {
                return response()->json([
                    'title'     => '¡Bien hecho!',
                    'message'   => 'Datos creados correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'title'     => 'Lo sentimos',
                    'message'   => 'No se pudo completar tu solicitud.',
                ], 422);
            }
        }else{
            if ($this->fuenteRepository->actualizar($request->all(),$request['i_pk_id']))
            {
                return response()->json([
                    'title'     => '¡Bien hecho!',
                    'message'   => 'Datos actualizados correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'title'     => 'Lo sentimos',
                    'message'   => 'No se pudo completar tu solicitud.',
                ], 422);
            }
        }*/
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    public function busquedaEstudiante(Request $request)
    {
        $usuarios = null;

        if(isset($request->i_num_acudiente) && !empty($request->i_num_acudiente))
        $usuarios = [$this->usuarioRepository->obtenerUsuarioPorCedula($request->i_num_acudiente)];

        
        if(isset($request->vc_nombre_acudiente) && !empty($request->vc_nombre_acudiente))
        $usuarios = $this->usuarioRepository->obtenerUsuarioPorNombre(strtoupper($request->vc_nombre_acudiente));
        
        if(isset($request->i_num_estudiante) && !empty($request->i_num_estudiante)){
            $estudiante = $this->matriculaDatosRepository->obtenerEstudiantePorDocumento($request->i_num_estudiante, $request->i_vigencia,['matricula']);
            
            $idAcudiente = $estudiante->matricula->usuario_financiero->i_cedula;
            $usuarios = [$this->usuarioRepository->obtenerUsuarioPorCedula($idAcudiente)];
        }

        if(isset($request->vc_nombre_estudiante) && !empty($request->vc_nombre_estudiante)){
            $estudiantess = $this->matriculaDatosRepository->obtenerEstudiantePorNombre(strtoupper($request->vc_nombre_estudiante),['matricula']);
            $idsAcudientes = [];
            foreach ($estudiantess as $key => $estudi) {
                //dd($estudi->matricula);
                # code...
                //dd($estudi->matricula->usuario->i_cedula);
                //dd($estudi->matricula);
                if(isset($estudi->matricula) && isset($estudi->matricula->usuario))
                $idsAcudientes[] = $estudi->matricula->usuario->i_cedula;

            }

            //dd($idsAcudientes);
            
            
            $usuarios = $this->usuarioRepository->obtenerUsuarioPorCedulas($idsAcudientes);
        }

        
        
        $data = [];
        if($usuarios){
            
            foreach ($usuarios as $key => $estudiante) {
             
                $matriculas = $this->matriculaRepository->obtenerMisMatriculasVigencia($estudiante->id, Configuracion::get_vigencia($request->i_vigencia) );

                foreach ($matriculas as $key => $matricula) {
                    
                    $data [] = [
                        'id'=>$estudiante->id,
                        'full_name'=>$estudiante->name." ".$estudiante->vc_segundo_nombre." ".$estudiante->vc_primer_apellido." ".$estudiante->vc_segundo_apellido,
                        'i_cedula'=>$estudiante->i_cedula,
                        'codigo'=>$matricula->vc_codigo_matricula,
                        'estudiante'=>($matricula->matriculaDatos)? $matricula->matriculaDatos->name." ".$matricula->matriculaDatos->vc_segundo_nombre." ".$matricula->matriculaDatos->vc_primer_apellido." ".$matricula->matriculaDatos->vc_segundo_apellido : "N.R",
                        'grado'=>$matricula->grados->vc_parametro_detalle,
                        'i_grado'=>$matricula->vc_grado,
                        'doc_estudiante'=> ($matricula->matriculaDatos)? $matricula->matriculaDatos->vc_num_documento  : "N.R",
                        'id_matricula'=> ($matricula)? $matricula->i_pk_id  : 0,
                        'vigencia'=> ($request)? $request->i_vigencia   : 0,
                        
                    ];
                }
            }
        }
        
        return $data;
        
    }


    public function datosFinancieroMatricula(Request $request)
    {
        // dd($request->all());
        $conceptos = $this->conceptoRepository->obtenerVigenciaGrado($request->i_grado, $request->vigencia,[]);
        $matricula = $this->matriculaRepository->obtener($request->id_matricula,['facturas.conceptofactura']);
        $facturas =  $matricula->facturas;

        $user = Auth::user()->tiposPersona;
        $permisos=false;
        foreach ($user as $key => $tipo) {
            if($tipo->i_pk_id==Estado::ROL_ADMIN || $tipo->i_pk_id==Estado::ROL_OPFINAN)
            $permisos=true;
        }
        $data =[];

        $dataFacturas =[];
        $listaidConceptosPagos =[];
        $listaidFacturasPagos =[];
        $listaidFacturasEstado =[];
        $listaValoPagoConcepto =[];

        foreach ($facturas as $key => $factura) {
            $dataConceptosPagos =[];
            foreach ($factura->conceptofactura as $key => $value) {
                
                array_push($listaidConceptosPagos,$value->conceptoGasto->i_pk_id);
                array_push($listaidFacturasPagos,$factura->i_pk_id);
                array_push($listaidFacturasEstado,$factura->i_estado);
                array_push($listaValoPagoConcepto,$value->i_valor_aplicado);

                $dataConceptosPagos [] = [
                    "i_pk_id" => $value->conceptoGasto->i_pk_id,
                    "vc_concepto" => $value->conceptoGasto->vc_concepto,
                    "i_fk_id_tipo" => $value->conceptoGasto->i_fk_id_tipo,
                    "i_valor" => $value->conceptoGasto->i_valor,
                    "i_descuento" => $value->conceptoGasto->i_descuento,
                    "i_valor_descuento" => $value->conceptoGasto->i_valor_descuento,
                    "i_dias_descuento"=>$value->conceptoGasto->i_dias_descuento
                ];
            }
            
            $ruta = route('pdfFactura', ['id' =>  $factura->i_pk_id]);
            
            $dataFacturas [] = [
                "i_pk_id" => $factura->i_pk_id,
                "i_fk_id_matricula" => $factura->i_fk_id_matricula,
                "tt_fecha" => $factura->tt_fecha,
                "tt_fecha_registro" => $factura->tt_fecha_registro,
                "valor" => $factura->i_valor,
                "tipo" => $factura->tipo->vc_parametro_detalle,
                "modo" => $factura->modo ? $factura->modo->vc_parametro_detalle : 'Sin Registro',
                "observacion" => $factura->tx_observacion != null ? $factura->tx_observacion : 'Sin Observación',
                "user" => $factura->usuarioAccion->full_name,
                "conceptospagos"=> $dataConceptosPagos,
                "estado"=> ($factura->i_estado == 0  &&  in_array(auth()->user()->id,Estado::USUARIOS_FACTRURA_APROBDAS) ) ? ' <a href="#" data-id="'.$factura->i_pk_id.'"  data-grado="'.$request->i_grado.'"  data-matricula="'.$request->id_matricula.'"  data-vigencia="'.$request->vigencia.'" data-funcion="estado" class="btn red-pink btn-xs bton_estado"><i class="fa fa-exchange"></i>
                Pendiente</a>'   :  Estado::toStringEstadoFactura($factura->i_estado) ,
                "btonDescarga"=> ' <a href="'.$ruta.'" class="btn btn-xs uppercase green-turquoise"><i class="fa fa-file-pdf-o"></i>
                                    </a>',
                "btonEliminar"=> ($permisos) ? ' <a href="'.$ruta.'" class="btn btn-xs uppercase red-flamingo"  data-funcion="eliminar" data-id="'.$factura->i_pk_id.'"  data-grado="'.$request->i_grado.'"  data-matricula="'.$request->id_matricula.'"  data-vigencia="'.$request->vigencia.'" ><i class="fa fa-remove"></i>
                                    </a>' : "N.R",
            ];
        }

        $dataConceptosContantes =[];
        foreach ($conceptos->where('i_fk_id_tipo',Estado::TIPO_TARIFA) as $key => $concepto) {

            $posicion = array_search($concepto->i_pk_id, $listaidConceptosPagos);

            $estado = "";
            if(in_array($concepto->i_pk_id, $listaidConceptosPagos)){
                if($listaidFacturasEstado[$posicion]==1)
                    $estado = '<span class="label label-success"> Pagado </span>';
                if($listaidFacturasEstado[$posicion]==0)
                    $estado = '<span class="label label-danger"> Pendiente </span>';

            }else{
                $estado = '<span class="label label-default"> No Registra </span>';
            }

            $posiciones = array_keys( $listaidConceptosPagos, $concepto->i_pk_id);
    
            $listadoIdFactura ='';
            foreach ($posiciones as $key => $posi) {
                if($listadoIdFactura =='')
                $listadoIdFactura = $listaidFacturasPagos[$posi];
                else
                $listadoIdFactura = $listadoIdFactura.' , '.$listaidFacturasPagos[$posi];
            }
     
            $dataConceptosContantes [] = [
                "i_pk_id" => $concepto->i_pk_id,
                "vc_concepto" => $concepto->vc_concepto,
                "tipo" => $concepto->tipo->vc_parametro_detalle,
                "i_valor" => $concepto->i_valor,
                "i_descuento" => $concepto->i_descuento,
                "i_valor_descuento" => $concepto->i_valor_descuento,
                "i_dias_descuento" => ($concepto->i_dias_descuento != null) ? $concepto->i_dias_descuento : "Siete",
                "vigencia" => $concepto->vigencia->vc_parametro_detalle,
                "grado" => $concepto->grado->vc_parametro_detalle,
                "estado_pago" => $estado,
                "id_factura" => $listadoIdFactura ,
                "valor_aplicado" => (is_numeric($posicion))? $listaValoPagoConcepto[$posicion] : '' ,
                
            ];
        }

        $dataConceptosOtros =[];
        foreach ($conceptos->where('i_fk_id_tipo',Estado::TIPO_OTRO) as $key => $concepto) {
        
            $dataConceptosOtros [] = [
                "i_pk_id" => $concepto->i_pk_id,
                "vc_concepto" => $concepto->vc_concepto,
                "tipo" => $concepto->tipo->vc_parametro_detalle,
                "i_valor" => $concepto->i_valor,
                "i_descuento" => $concepto->i_descuento,
                "i_valor_descuento" => $concepto->i_valor_descuento,
                "i_dias_descuento" => ($concepto->i_dias_descuento != null) ? $concepto->i_dias_descuento : "Siete",
                "vigencia" => $concepto->vigencia->vc_parametro_detalle,
                "grado" => (isset( $concepto->grado )) ? $concepto->grado->vc_parametro_detalle : "GENERAL",
                
            ];
        }
        
        $data = [
            "dataConceptosContantes" => $dataConceptosContantes,
            "dataConceptosOtros" => $dataConceptosOtros,
            "dataFacturas" => $dataFacturas,
        ];
        
        return $data;
    }


    public function datosFacturas(Request $request)
    {
        //dd($request->all());
        $idmatricula = $request->id_matricula;
        $matricula  = $this->matriculaRepository->obtener($idmatricula,['grados','facturas.conceptofactura']);
        $conceptos = $this->conceptoRepository->obtenerVigenciaGradoFac($matricula->vc_grado,$matricula->vc_year,[]);
        
        $array_resultante=[];
        foreach ($matricula->facturas as $key => $factura) {
            $array_resultante= array_merge($array_resultante,$factura->conceptofactura->pluck('i_fk_id_concepto')->toArray());
        }

        $dataConceptosContantes =[];
        
        foreach ($conceptos->where('i_fk_id_tipo',Estado::TIPO_TARIFA) as $key => $concepto) {
            $estado="";
            if (in_array($concepto->i_pk_id, $array_resultante)) {
                $estado="(Pagado)";
            }
            $dataConceptosContantes [] = [
                "i_pk_id" => $concepto->i_pk_id,
                "vc_concepto" => $concepto->vc_concepto." ".$estado,
                "tipo" => $concepto->tipo->vc_parametro_detalle,
                "i_valor" => $concepto->i_valor,
                "i_descuento" => $concepto->i_descuento,
                "i_valor_descuento" => $concepto->i_valor_descuento,
                "i_dias_descuento" => $concepto->i_dias_descuento,
                "d_fecha_cobro" => $concepto->d_fecha_cobro,
                "vigencia" => $concepto->vigencia->vc_parametro_detalle,
                "grado" => $concepto->grado->vc_parametro_detalle,                
                "estado" => $estado,                
            ];
        }

        $dataConceptosOtros =[];
        foreach ($conceptos->where('i_fk_id_tipo',Estado::TIPO_OTRO) as $key => $concepto) {
        
            $estado="";
            if (in_array($concepto->i_pk_id, $array_resultante)) {
                $estado="(Pagado)";
            }

            $dataConceptosOtros [] = [
                "i_pk_id" => $concepto->i_pk_id,
                "vc_concepto" => $concepto->vc_concepto." ".$estado,
                "tipo" => $concepto->tipo->vc_parametro_detalle,
                "i_valor" => $concepto->i_valor,
                "i_descuento" => $concepto->i_descuento,
                "i_valor_descuento" => $concepto->i_valor_descuento,
                "i_dias_descuento" => $concepto->i_dias_descuento,
                "d_fecha_cobro" => $concepto->d_fecha_cobro,
                "vigencia" => $concepto->vigencia->vc_parametro_detalle,
                "grado" => (isset( $concepto->grado )) ? $concepto->grado->vc_parametro_detalle : "GENERAL",
                "estado" => $estado,        
            ];
        }

        $data = [
            "dataConceptosContantes" => $dataConceptosContantes,
            "dataConceptosOtros" => $dataConceptosOtros,
        ];
        
        return $data;
    }


    public function crearFactura(Request $request)
    {
        return $this->facturaRepository->crear($request->all());
    }

    public function reporteFactura(Request $request)
    {
       
        return view('material.sections.financiero.factura.facturas_registradas');
    }

    public function tableFactura(Request $request)
    {

        $date = Carbon::parse($request['inicio'])->format('Y-m-d');
		$dateFin = Carbon::parse($request['fin'])->format('Y-m-d');

        $facturas = Facturas::with('matricula.usuario.tipoDocumento','matricula.estudiante.tipoDocumento','matricula.grados','tipo','conceptofactura','conceptofacturaPivot.tipo','usuarioAccion')
                            ->whereBetween('tt_fecha_registro', array($date, $dateFin))
                            ->get();
   
         return Datatables::of($facturas->sortBy('i_pk_id'))
            
            ->addColumn('i_pk_id', function ($row) {

         	    return '<h3>'.'<b>'.$row->i_pk_id.'</b>'.'</h3>';

            })->addColumn('acudiente', function ($row) {

         	    return $row->matricula->usuario->full_name;

            })->addColumn('tdocumentoa', function ($row) {
        
                return $row->matricula->usuario->tipoDocumento->vc_parametro_detalle;
          
            })->addColumn('ndocumentoa', function ($row) {
                
          		return $row->matricula->usuario->i_cedula;
        
            })
            ->addColumn('estudiante', function ($row) {
                
                return ($row->matricula->estudiante) ? $row->matricula->estudiante->full_name : 'N/R';
                
            })->addColumn('tdocumentoe', function ($row) {
                
                return ($row->matricula->estudiante) ?  $row->matricula->estudiante->tipoDocumento->vc_parametro_detalle: 'N/R';
                  
            })->addColumn('ndocumentoe', function ($row) {
                
                return ($row->matricula->estudiante) ?   $row->matricula->estudiante->i_cedula: 'N/R';

            })->addColumn('matricula', function ($row) {
                
                return $row->matricula->vc_codigo_matricula;

            })->addColumn('grado', function ($row) {
                
                return $row->matricula->grados->vc_parametro_detalle;

            })->addColumn('tipo', function ($row) {
                
                return $row->tipo->vc_parametro_detalle;

            })->addColumn('concepto', function ($row) {
                $concepto='';
                foreach($row->conceptofacturaPivot as $value){
                    $concepto = $concepto.'<li>'.$value->vc_concepto.'</li>';
                }
                
                return $concepto;

            })->addColumn('valor', function ($row) {
                
                return '<strong>'.'$'.number_format($row->i_valor, 2, ",",".").'</strong>';

            })->addColumn('datefactura', function ($row) {
                
                return $row->tt_fecha;

            })->addColumn('dateregistro', function ($row) {

                return $row->tt_fecha_registro;

            })->addColumn('useraction', function ($row) {

                return $row->usuarioAccion->full_name;

            })->rawColumns(['concepto','i_pk_id','valor'])->make(true);
    }

    public function pdfFactura(Request $request, $id)
    {
        $data = [
            'factura'=>  $this->facturaRepository->obtener($id,['conceptofacturaPivot','matricula.grados','matricula.matriculaDatosAdicionales.tipo_documento1','matricula.matriculaDatosAdicionales.usuariof2'])
        ];
        // dd($data);
        //  $view =  view('material.sections.financiero.facturaPdf',$data);
        $view =  view('material.sections.financiero.facturaPdf_2022',$data);

        //return $view;

        $pdf = PDF::loadHTML($view);
    //    portrait
        return $pdf->setPaper('folio', 'landscape')->download("Factura_".$id.".pdf"); 
    }

    public function cambiarEstadoFacturacion(Request $request, $id)
    {
            return $this->facturaRepository->cambiarEstado($id, Estado::ACTIVO);
    }

    public function eliminarFacturacion(Request $request, $id)
    {
            return $this->facturaRepository->eliminar($id, Estado::ACTIVO);
    }

    public function leerFacturacion()
    {
        return $this->facturaRepository->insertarDatosMasivo();
    }

    public function gestorFacturaA()
	{

        $estudiantes=collect([]);
    	$acudiente=auth()->user()->id;
        $aprobacionMatricula = Configuracion::APROBADOMATRICULA;

        $matriculasAcudiente = Matricula::where('i_fk_id_user',$acudiente)
                ->where('i_estado', $aprobacionMatricula)
                ->with('matriculaDatos')->get();

        foreach ($matriculasAcudiente as $key => $matricula) {
            $matricula->usuario =User::where('id' , $matricula->i_fk_user_estudiante)->first();
            if($matricula->usuario != null){
                $estudiantes->push($matricula->usuario);
            }
        }

        $estudiantes->each(function($estudiante){
            $estudiante->nombre= $estudiante->name.' '.$estudiante->vc_primer_apellido;
        });

        $data = [
            'grados'=>$this->parametrosRepository->obtenerParametro(Estado::TIPO_PAGO),
            'estudiantes'=>$estudiantes->pluck('nombre' , 'id')->toArray(),
            'years'=>$this->parametrosRepository->obtenerParametro(Estado::CODIGO_YEAR),
        ];
	    return view('material.sections.financiero.factura.gestor_acudiente',$data);
	}

    public function busquedaEstudianteAcu(Request $request)
    {

        $estudiante = User::with('matriculaEstudiante.usuario')->where('id' , $request->estudiante)->first();
        $user_log = Auth::user()->tiposPersona;

        foreach ($user_log as $key => $tipo) {
            if($tipo->i_pk_id==Estado::ROL_ACUDIENTE)
            $flag_user=1;
        }

        $data = [];
        if($estudiante){
            $data [] = [
                'id'=>$estudiante->id, //id estudiante
                'full_name'=>$estudiante->matriculaEstudiante->usuario->name." ".$estudiante->matriculaEstudiante->usuario->vc_segundo_nombre." ".$estudiante->matriculaEstudiante->usuario->vc_primer_apellido." ".$estudiante->matriculaEstudiante->usuario->vc_segundo_apellido, //Acudiente
                'i_cedula'=>$estudiante->matriculaEstudiante->usuario->i_cedula, //documento acudiente
                'codigo'=>$estudiante->matriculaEstudiante->vc_codigo_matricula,
                'estudiante'=>$estudiante->name." ".$estudiante->vc_segundo_nombre." ".$estudiante->vc_primer_apellido." ".$estudiante->vc_segundo_apellido,
                'grado'=>$estudiante->matriculaEstudiante->grados->vc_parametro_detalle,
                'i_grado'=>$estudiante->matriculaEstudiante->vc_grado,
                'doc_estudiante'=> $estudiante->i_cedula,
                'id_matricula'=> ($estudiante->matriculaEstudiante)? $estudiante->matriculaEstudiante->i_pk_id  : 0,
                'vigencia'=> ($request)? $request->vigencia   : 0,
                'flag_user_log'=> ($flag_user) ? $flag_user : 0,
            ];
            
        }
        return $data;
        
    }

    public function busquedaValorProducto(Request $request){
        
        return $this->conceptoRepository->obtenerConcepto($request->all());
        
    }
    
}