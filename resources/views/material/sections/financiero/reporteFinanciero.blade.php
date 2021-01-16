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
    <!-- SweetAlert Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.css') }}" rel="stylesheet"
          type="text/css"/>

<!-- Select picker -->
    <link href="{{ asset('assets/global/plugins/bootstrap-select/css/bootstrap-select.min.css') }}" rel="stylesheet" type="text/css" />

    <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">

@endpush

@section('page-title', 'Reporte Financiero')
@section('page-description', 'Reporte por fechas de facturacion , con datos el acudiente y el estudiante se puede filtrar por tipo de pago.')

@section('content')
 <div class="col-md-12">

    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Filtros de busqueda', 'color' => 'green'])
        <div class="row">
            <div class="col-md-12">
                <div class="tabbable-line">
                    <ul class="nav nav-tabs ">
                        <li class="active">
                            <a href="#tab_filtro" data-toggle="tab"> Filtros </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab_filtro">



                            {{ Form::open(['role' => 'form','id' => 'buscar', 'class'=> 'm-portlet', 'method' => 'POST' , 'url' => route('busqueda_reporte')]) }}           
                           @include('material.sections.financiero.form.form-filtros-reportefinanciero')
                            {{ Form::close() }}

                                
                        </div>
                    </div>

                </div>
            </div>
        </div>
        </div>                                 
    @endcomponent
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Resultados busqueda', 'color' => 'green'])    
    
    <div class="clearfix">
            <div class="col-md-12">
                <br><br>
                <div class="tabbable-custom">
                    <ul class="nav nav-tabs ">
                        <li class="active">
                            <a href="#tab_tabla_registro" data-toggle="tab"><b> REGISTROS </b> </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <br><br>
                
                        <div class="tab-pane active" id="tab_tabla_registro">
                                <div class="row">
                                    
                                    <div class="col-xs-12 col-md-12 ">

                                        <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_reporte'>
                                        <thead>
                                            <tr>
                                         

                                            <th>N Factura</th>
                                            <th>Fecha factura</th>
                                            <th>Concepto</th>
                                            <th>Valor</th>
                                            <th>Tipo de pago</th>
                                            <th>Identificacion estudiante</th>
                                            <th>Nombre estudiante </th>
                                            <th>CC Acudiente </th>
                                            <th>Nombre acudiente </th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                            
                                            <th>N Factura</th>
                                            <th>Fecha  factura</th>
                                            <th>Concepto</th>
                                            <th>Valor</th>
                                            <th>Tipo de pago</th>
                                            <th>Identificacion estudiante</th>
                                            <th>Nombre estudiante </th>
                                            <th>CC Acudiente </th>
                                            <th>Nombre acudiente </th>
                                            </tr>
                                        </tfoot>

                                        <tbody >
                                            
                                            @if($facturas->count())
                                                @foreach($facturas  as $factura)
                                            
                                                    <tr>

                                                    <td>{{$factura->i_pk_id}}</td>
                                                    <td>{{$factura->tt_fecha}}</td>
                                                    <td>{{isset($factura->concepto)? $factura->concepto :'Sin concepto' }}</td>
                                                     <td>{{$factura->i_valor}}</td>
                                                    <td>{{isset($factura->tipo) ? $factura->tipo->vc_parametro_detalle :'Sin tipo de pago'}}</td>
                                                    <td>{{isset($factura->matricula) ? $factura->matricula->vc_numero_documento :'Sin identificacion'}}</td>
                                                    <td>{{isset($factura->matricula->matriculaDatos) ?$factura->matricula->matriculaDatos->name .' '.$factura->matricula->matriculaDatos->vc_primer_apellido :$factura->matricula->vc_nombre_estudiante}}</td>
                                                     <td>{{isset($factura->matricula->matriculaDatosAdicionales) ?$factura->matricula->matriculaDatosAdicionales->vc_num_documento_f1: isset($factura->matricula->usuario)?$factura->matricula->usuario->i_cedula:'Sin documento'}}</td>
                                                    <td>{{isset($factura->matricula->matriculaDatosAdicionales) ?$factura->matricula->matriculaDatosAdicionales->name_f1 .' '.$factura->matricula->matriculaDatosAdicionales->vc_primer_apellido_f1 :isset($factura->matricula->usuario)?$factura->matricula->usuario->name .' '.$factura->matricula->usuario->vc_primer_apellido:'Sin nombre acudiente'}}</td>


                                                    </tr>

                                                @endforeach
                                            @else
                                            <h6>Sin datos</h6>
                                            @endif
                                        </tbody>
                                        </table>
                                    </div>
                                </div>
                        </div>

                    </div>

                </div>

            </div>
        </div> 
    @endcomponent
        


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
        <!-- SweetAlert Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.min.js') }}"
            type="text/javascript"></script>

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
$(document).ready(function() {


    $('#tbl_reporte').DataTable();
   
   
   
    

});

</script>

@endpush
