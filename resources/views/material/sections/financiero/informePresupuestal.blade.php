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

    <style>
 
        .DTTT_button_copy div{
            z-index: 5000 !important;
        }

        .DTTT_button_csv div{
            z-index: 5001 !important;
        }

        .DTTT_button_xls div{
            z-index: 5002 !important;
        }

        .DTTT_button_pdf div{
            z-index: 5003 !important;
        }

        .DTTT_button_print div{
            z-index: 5004 !important;
        }
        .portlet.light .dataTables_wrapper .dt-buttons {
            margin-top: 0px !important;
            position: relative !important;
            float: left !important;
        }
        .w-320{
            min-width: 320px;
        }

    </style>

@endpush

@section('page-title', 'Informe presupuestal educativo')

@section('content')

<div class="portlet light " id="main" data-url="{{URL::to('/')}}">
     <div class="portlet-title">
        <div class="caption font-red-sunglo">
            <span class="caption-subject bold uppercase"> Informe presupuestal</span>
        </div>
    </div>
     <div class="portlet-body form"> 
       
        {{--<ul class="nav nav-tabs">
                    @if($matriculas->count())
                    @foreach($matriculas as $matricula)
                    <li >
                        <a href="{{$matricula->i_pk_id}}" data-toggle="tab" style="background: lightgray;"> <b> {{$matricula->vc_nombre_estudiante}}</b></a>
                    </li>
                   @endforeach 
                   @endif
                  
                   
        </ul>--}}

            <div class="tab-pane" id="portlet_tab2">
            <div class="portlet light">
                <div class="portlet-title">
                    <div class="caption font-green">
                        <i class="icon-settings font-green"></i>
                        <span class="caption-subject bold uppercase"> Costos educativos</span>
                    </div>
                </div>
                <div class="portlet-body form">  
                    <table id="tbl_actividades" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                
                                <th>Concepto</th>
                                <th>Valor</th>
                                <th>Estado</th>
                                <th>N Factura</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                       
                            @endphp
                            @if($conceptosGasto->count())
                            @foreach($conceptosGasto as $concepto)


                            <tr>
                                <td>{{$concepto->vc_concepto}}</td>
                                <td>{{$concepto->i_valor_descuento}}</td>
                                {{--<td>{{$concepto->i_estado}}</td>--}}
                                <td> 
                                    @if($concepto->i_estado === 'Pagado')
                                     <span class="label label-success">Pagado</span>
                                
                                @else
                                <span class="label label-danger">Pendiente</span>
                                @endif
                                 </td>
                                <td>{{isset($concepto->conceptofactura)? $concepto->conceptofactura->first()->i_fk_id_factura : 'Sin factura'}}</td>
                           
                          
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
                               <th>Concepto</th>
                                <th>Valor</th>
                                <th>Estado</th>
                                <th>N Factura</th>
                            </tr>
                        </tfoot>
                    </table>  
                </div>
                <h6>Valor Total :{{$valor_total}}</h6>
               <h6>Valor Pagado :{{$valor_Pagado}}</h6>
               <h6>Valor Pendiente :{{$valor_Pendiente}}</h6>  
            </div>
        </div>
          <div class="tab-pane" id="portlet_tab2">
            <div class="portlet light">
                <div class="portlet-title">
                    <div class="caption font-green">
                        <i class="icon-settings font-green"></i>
                        <span class="caption-subject bold uppercase"> Historial pagos</span>
                    </div>
                </div>
                <div class="portlet-body form">  
                    <table id="tbl_actividades" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                
                                <th>N Factura</th>
                                <th>Valor</th>
                                <th>Fecha</th>
                                <th>Tipo Pago</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            
                            @endphp
                            @if($facturas->count())
                            @foreach($facturas as $factura)


                            <tr>
                                <td>{{$factura->i_pk_id}}</td>
                                <td>{{$factura->i_valor}}</td>
                                <td>{{$factura->tt_fecha}}</td>
                                <td>{{isset($factura->tipo) ? $factura->tipo->vc_parametro_detalle :'Sin tipo de pago' }}</td>

                               
                                @if($factura->i_estado === 1)
                                <td><span class="label label-success">Ok</span><td>
                                @else
                                <td><span class="label label-danger">No Aprobado</span><td>
                                @endif
                                {{--<td>
                                    @include('material.sections.perfiles.form.borrar')
                                 </td>--}}
                        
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
                               <th>N Factura</th>
                                <th>Valor</th>
                                <th>Fecha</th>
                                <th>Tipo Pago</th>
                                <th>Estado</th>

                            </tr>
                        </tfoot>
                    </table>  
                </div>
                <h6>Valor Pagado :{{$valor_total_factura}}</h6>
            </div>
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
    vURL = $('#main').data('url');

     @if (session('message')) 
        swal({
            title: "{{ session('title') }}",
            text: "{{ session('message') }}",
            buttonsStyling: false,
            confirmButtonClass: "btn btn-success",
            type: "{{ session('type') }}",
        });
    @endif  
    $('#tbl_actividades').DataTable();
   
    
    //Create a record
    $('#btn_create').unbind('click').click(function (e) {

        e.preventDefault();


        var validateForm = $('#form-create-modulo');
        FormValidationMd.init(validateForm, validateRules, false, false);

        if(validateForm.valid()) {
            $('.progress').show();
            $('#btn_cancel_create').attr('disabled', 'disabled');
            $('#btn_create').attr('disabled', 'disabled');
            var route, type;
            route = '{{ route('create_modulo') }}';
            type = 'POST';
            var data = new FormData();
            data.append("vc_nombre", $('#create_nombre').val());
            data.append("vc_redireccion", $('#create_direccion').val());
            data.append("vc_estado", $('#create_estado_select').val());

            var form = $('#form-create-modulo');
            var table = $('#modulo-table');
            var tableRoute = "{{ route('table_school') }}";
            ajaxRequest.init(route, type, data, modal, form, table, tableRoute, true);
        }
    });
});

</script>

@endpush

