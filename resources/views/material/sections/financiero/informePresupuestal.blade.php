@extends('material.layouts.dashboard')


@push('styles')
<!-- Datatables Styles -->
    <link href="{{ asset('assets/global/plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css') }}" rel="stylesheet" type="text/css" />
<!-- Modal Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal-bs3patch.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal.css') }}" rel="stylesheet" type="text/css" />

<!-- Toaster Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-toastr/toastr.min.css') }}" rel="stylesheet" type="text/css" />

<!-- Select picker -->
    <link href="{{ asset('assets/global/plugins/bootstrap-select/css/bootstrap-select.min.css') }}" rel="stylesheet" type="text/css" />

    <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">


@endpush

@section('page-title', 'Informe presupuestal educativo')

@section('content')

<div class="col-xs-12">
        <div class="portlet light " id="main" data-url="{{URL::to('/')}}">
            <div class="portlet-title">
                <div class="caption font-red-sunglo">
                    <span class="caption-subject bold uppercase"> Informe presupuestal</span>
                </div>
            </div>
            <div class="portlet-body form"> 
            @if($matriculas->count())
            @foreach($matriculas as $matricula)
            <div class="row">
                <div class="col-xs-12">

                    <ul class="nav nav-tabs">
                        <li >
                            <a href="{{$matricula->i_pk_id}}" data-toggle="tab" style="background: lightgray;"> <b> {{isset($matricula->vc_nombre_estudiante) ? 'Matricula # '.$matricula->i_pk_id.' asignada a estudiante : '.$matricula->vc_nombre_estudiante : 'Matricula # '.$matricula->i_pk_id.' sin estudiante asignado'  }} - {{$matricula->vigencia->vc_parametro_detalle}}</b></a>
                        </li>
                    </ul>
                </div>
                
                <div class="col-xs-6">
                    <div class="tab-pane" id="portlet_tab2">
                        <div class="portlet light">
                            <div class="portlet-title">
                                <div class="caption font-green">
                                    <i class="icon-settings font-green"></i>
                                    <span class="caption-subject bold uppercase"> Costos educativos</span>
                                </div>
                            </div>
                            <div class="portlet-body form">  
                                <table id="tbl_conceptos{{$matricula->i_pk_id}}" class="table table-striped table-bordered" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Concepto</th>
                                            <th>Valor sin descuento</th>
                                            <th>Valor con descuento</th>
                                            <th>N Factura</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            // dd($matricula->conceptofactura);
                                        @endphp
                                        @if($matricula->conceptofactura->count())

                                        @php
                                        // $conceptosFiltrados = $matricula->conceptofactura
                                        //     ->filter(function ($concepto) {
                                        //         return is_null($concepto->i_uniforme); // Filtra solo los que tienen i_uniforme
                                        //     })
                                        //     ->sortBy('vc_concepto');
                                        $conceptosFiltrados = $matricula->conceptofactura->where('i_reporte', 1);
                                        @endphp

                                        @foreach($conceptosFiltrados as $concepto)
                                        
                                        <tr>
                                            <td>{{$concepto->i_pk_id}}</td>
                                            <td>{{$concepto->vc_concepto}}</td>
                                            <td>$ {{number_format($concepto->i_valor)}}</td>
                                            <td> 
                                                $ {{number_format($concepto->i_valor_descuento)}}
                                            </td>
                                            <td>

                                            @php 
                                                    $listadoIdFactura ='';
                                                    foreach ($concepto->conceptofactura as $key => $fact) {
                                                        if($fact->factura)
                                                        if($fact->factura->i_fk_id_matricula==$matricula->i_pk_id){

                                                            if($listadoIdFactura =='')
                                                            $listadoIdFactura = $fact->i_fk_id_factura;
                                                            else
                                                            $listadoIdFactura = $listadoIdFactura.' , '.$fact->i_fk_id_factura;

                                                        }
                                                    }
                                            @endphp

                                            <div  class="campoArea"> {{$listadoIdFactura}} </div>
                                            </td>
                                    
                                    
                                        </tr>

                                        @endforeach
                                        @else
                                        <tr>
                                            <td colspan="8">No existen registros.</td>
                                        </tr>
                                        @endif

                                    </tbody>
                                    <tfoot>
                                        <tr>
                                        <th>Id</th>
                                        <th>Concepto</th>
                                            <th>Valor</th>
                                            <th>Estado</th>
                                            <th>N Factura</th>
                                        </tr>
                                    </tfoot>
                                </table>  
                            </div>
                            <div align = "center">
                                {{-- <h6><big><strong>Valor Total : ${{isset($matricula->valor_total) ? number_format($matricula->valor_total) : '0' }}</strong></big></h6> --}}
                                {{-- <h6><big><strong>Valor Pagado : ${{isset($matricula->valor_Pagado) ?  number_format($matricula->valor_Pagado) : '0'}}</strong></big></h6> --}}
                                {{-- <h6><big><strong>Valor Pendiente : ${{isset($matricula->valor_Pendiente) ?  number_format($matricula->valor_Pendiente) : '0'}}</strong></big></h6>    --}}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-6">
                    <div class="tab-pane" id="portlet_tab2">
                        <div class="portlet light">
                            <div class="portlet-title">
                                <div class="caption font-green">
                                    <i class="icon-settings font-green"></i>
                                    <span class="caption-subject bold uppercase"> Historial pagos</span>
                                </div>
                            </div>
                            <div class="portlet-body form">  
                                <table id="tbl_facturas{{$matricula->i_pk_id}}" class="table table-striped table-bordered" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>N Factura</th>
                                            <th>Concepto</th>
                                            <th>Valor</th>
                                            <th>Fecha</th>
                                            <th>Modo Pago</th>
                                            <th>Tipo Pago</th>
                                            <th>Observación</th>
                                            <th>Estado</th>
                                            <th>Recibo</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                   
                                        @if($matricula->facturas->count())
                                        @foreach($matricula->facturas as $factura)
                        
                                            @if($factura->conceptofacturaPivot[0]->i_reporte == 1)
                                                <tr>
                                                    <td>{{$factura->i_pk_id}}</td>
                                                    <td>{{$factura->conceptofacturaPivot[0]->vc_concepto}}</td>
                                                    <td>${{number_format($factura->i_valor)}}</td>
                                                    <td>{{$factura->tt_fecha}}</td>
                                                    <td>{{isset($factura->modo) ? $factura->modo->vc_parametro_detalle :'Sin modo de pago' }}</td>
                                                    <td>{{isset($factura->tipo) ? $factura->tipo->vc_parametro_detalle :'Sin tipo de pago' }}</td>
                                                    <td>{{$factura->tx_observacion}}</td>
                                                    <td>
                                                        @if($factura->i_estado === 1)
                                                        <span class="label label-success">Ok</span>
                                                        @else
                                                        <span class="label label-danger">No Aprobado</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('pdfFactura', ['id' =>  $factura->i_pk_id]) }}" class="btn btn-xs uppercase green-turquoise">
                                                            <i class="fa fa-file-pdf-o"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endif

                                        @endforeach
                                        @else
                                        <tr>
                                            <td colspan="8">No existen registros.</td>
                                        </tr>
                                        @endif

                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>N Factura</th>
                                            <th>Concepto</th>
                                            <th>Valor</th>
                                            <th>Fecha</th>
                                            <th>Modo Pago</th>
                                            <th>Tipo Pago</th>
                                            <th>Observación</th>
                                            <th>Estado</th>
                                            <th>Recibo</th>
                                        </tr>
                                    </tfoot>
                                </table>  
                            </div>
                            <div align="center">
                                <h6><big><strong>Valor Pagado : ${{isset($matricula->valor_total_factura) ?number_format($matricula->valor_total_factura) : '0'}} 
                            </strong></big> </h6> 
                            </div>
                        
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            

            @else
            <h6>Lo sentimos no exiten informes para este usuario puesto que no cuenta con matriculas</h6>
            @endif()
                
        

            </div>

        </div>

</div>

        


@endsection


@push('functions')
<!-- Toastr Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-toastr/toastr.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/ui-toastr.js') }}" type="text/javascript"></script>
<!-- Datatables Scripts -->
    <script src="{{ asset('assets/global/scripts/datatable.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/datatables/datatables.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/table-datatable.js') }}" type="text/javascript"></script>
<!-- Modal Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modalmanager.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modal.js') }}" type="text/javascript"></script>

<!-- Validation Scripts -->
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/jquery.validate.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/additional-methods.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/localization/messages_es.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/form-validation-md.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/general-request.js') }}" type="text/javascript"></script>
<!-- Select2 Script -->
    <script src="{{ asset('assets/global/plugins/select2/js/select2.full.min.js') }}" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/i18n/es.js"></script>

<!-- Select picker -->
    <script src="{{ asset('assets/global/plugins/bootstrap-select/js/bootstrap-select.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/actividad/actividad.js?v=2019-08-17') }}" type="text/javascript"></script> 
@endpush


@push('functions')

<script> 
var vURL = null;
$(document).ready(function() {

     @if (session('message')) 
        swal({
            title: "{{ session('title') }}",
            text: "{{ session('message') }}",
            buttonsStyling: false,
            confirmButtonClass: "btn btn-success",
            type: "{{ session('type') }}",
        });
    @endif 

    @if($matriculas->count())
      @foreach($matriculas as $matricula)
      @if($matricula->conceptofactura->count())
       $('#tbl_conceptos'+ {{$matricula->i_pk_id}}).DataTable({
        paging: false,
        scrollY: 500,
        scrollX: false,
        
        "order": [[ 0, "asc" ]]
        }); 

       @endif
       @if($matricula->facturas->count())
       $('#tbl_facturas'+ {{$matricula->i_pk_id}}).DataTable({
            scrollY: 500,
            scrollX: false,
       }); 
       @endif

      @endforeach

    @endif
       //$('#tbl_facturas').DataTable();
      // $('#tbl_conceptos').DataTable(); 

});

</script>

@endpush

