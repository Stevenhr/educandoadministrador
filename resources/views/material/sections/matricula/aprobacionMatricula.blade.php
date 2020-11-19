@extends('material.layouts.dashboard')


@push('styles')
<!-- Datatables Styles -->
    <link href="{{ asset('assets/global/plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css') }}" rel="stylesheet" type="text/css" />
<!-- Modal Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal-bs3patch.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal.css') }}" rel="stylesheet" type="text/css" />
<!-- SweetAlert Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.css') }}" rel="stylesheet" type="text/css" />
<!-- Toaster Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-toastr/toastr.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Select2 Style -->
    <link href="{{ asset('assets/global/plugins/select2material/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/select2material/css/select2-bootstrap.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/select2material/css/pmd-select2.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Style dataTable personalizado -->
    <link href="{{ asset('css/estilos_datatable.css') }}" rel="stylesheet" type="text/css" />

    <link href="{{ asset('assets/global/plugins/icheck/skins/all.css') }}" rel="stylesheet" type="text/css" />
    <!-- Select picker -->
    <link href="{{ asset('assets/global/plugins/bootstrap-select/css/bootstrap-select.min.css') }}" rel="stylesheet" type="text/css" /> 
@endpush

@section('page-title', 'Aprobación de matrícula')


@section('page-description', 'Filtrar matrículas por grado para realizar su aprobación')

@section('content')

    <div class="col-md-12">

    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Filtros Matrículas', 'color' => 'green'])
    <div class="row">
        <div class="col-md-12">
            <div class="tabbable-line">
                <ul class="nav nav-tabs ">
                    <li class="active">
                        <a href="#tab_15_1" data-toggle="tab"> Filtros </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane active" id="tab_15_1">
                            @include('material.sections.matricula.form.form-filtros-matricula')
                    </div>
                </div>

            </div>
        </div>
    </div>
    </div>                                 
    @endcomponent


    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Registros de Matrículas', 'color' => 'green'])    
     
    @endcomponent
        
    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Formulario de Aprobación de Matrícula', 'color' => 'green'])
            

    @endcomponent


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
<!-- SweetAlert Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.min.js') }}" type="text/javascript"></script>
<!-- Toastr Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-toastr/toastr.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/ui-toastr.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/counterup/jquery.waypoints.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/counterup/jquery.counterup.min.js') }}" type="text/javascript"></script>
<!-- Validation Scripts -->
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/jquery.validate.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/additional-methods.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/localization/messages_es.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/form-validation-md.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/general-request.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/presupuesto/aprobacion-plan-anual-funcionamiento.js?v=')}} {{ time() }} " type="text/javascript"></script>
<!-- Select2 Script -->
    <script src="{{ asset('assets/global/plugins/select2/js/select2.full.min.js') }}" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/i18n/es.js"></script>
    <!-- Select picker -->
   <script src="{{ asset('assets/global/plugins/bootstrap-select/js/bootstrap-select.min.js') }}" type="text/javascript"></script>

    <!-- DatePicker --> 
    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script> 

    <script src="{{ asset('assets/global/plugins/icheck/icheck.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/form-icheck.min.js') }}" type="text/javascript"></script>
    <!-- Graficas --> 
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
@endpush


@push('functions')
<script>
     jQuery(document).ready(function () {

        var URL_techo = $('#main_techo').data('url');
        
        $('#tab_datos_rubro_btn').on('click', function(e)
        {
            var id = $('#i_rubro_busc').val();
            var vigencia = $('#i_vigencia_busc').val();

            $('#contenido-datos-rubro-anual').html('<div class="loader">Loading...</div>');
            $.ajax({
                url: URL_techo+'/datosRubro/'+id+'/'+vigencia,
                data: {},
                dataType: 'json',
                success: function(data)
                {
                    
                    $('#val_total').html(data.presupuesto_total);
                    $('#val_pendiente').html(data.pendiente_total);
                    $('#val_aprobado').html(data.aprobado_total);
                    $('#val_devuelto').html(data.devuelto_total);
                    $('#val_libre').html(data.libre);

                    $('.por_pendiente').html(data.pendiente_porcentaje);
                    $('.por_aprobado').html(data.aprobado_porcentaje);
                    $('.por_devuelto').html(data.devuelto_porcentaje);
                    $('.por_libre').html(data.libre_porcentaje);

                    $('#contenido-datos-rubro-anual').html('');

                    var elem = document.getElementById("bar_pendiente");                    
                    elem.style.width =  data.pendiente_porcentaje + "%";;
                    
                    var elem2 = document.getElementById("bar_aprobado");                    
                    elem2.style.width =  data.aprobado_porcentaje + "%";;

                    var elem3 = document.getElementById("bar_devuelto");                    
                    elem3.style.width =  data.devuelto_porcentaje + "%";;

                    var elem4 = document.getElementById("bar_libre");                    
                    elem4.style.width =  data.libre_porcentaje + "%";


                    grafica_reporte(data.grafica.data_Anual, data.grafica.nombreProyecto, 'container');

                }
            });
            
            e.preventDefault();
            
        });



        function grafica_reporte(datos, titulo, contendor)
        {
            
        var my_data_list = [];
        $.each(datos, function(indice, valor) {     
            my_data_list.push({name: valor.name , y: parseInt( valor.y)});
        });

        Highcharts.chart(contendor, {
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false,
                type: 'pie'
            },
            title: {
                text: ''+titulo
            },
            tooltip: {
                pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b> <br> Valor:<b> ${point.y}</b>'
            },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    colorByPoint: true,
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: true,
                        format: '<b>{point.name}</b>: {point.percentage:.1f} % <br> Valor:<b> ${point.y:,.2f} </b>',
                        connectorColor: 'silver'
                    },
                    showInLegend: true
                }
            },
            series: [{
                name: 'Porcentaje',
                colorByPoint: true,
                data: my_data_list
            }]
        });

        }

        @if (session('message'))
            swal({
                title: "{{ session('title') }}",
                text: "{{ session('message') }}",
                buttonsStyling: false,
                confirmButtonClass: "btn btn-success",
                type: "{{ session('type') }}",
            });
        @endif
        {{-- cuando no se envía por redirect --}}
        @if (isset($message))
            swal({
                title: "{{ $title }}",
                text: "{!! $message !!}",
                buttonsStyling: false,
                confirmButtonClass: "btn btn-success",
                type: "{{ $type }}",
            });
        @endif  
     });
</script>
@endpush
