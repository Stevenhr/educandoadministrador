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
<link href="{{ asset('assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Select picker -->
<link href="{{ asset('assets/global/plugins/bootstrap-select/css/bootstrap-select.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Estilo general -->
<link href="{{ asset('css/general.css') }}" rel="stylesheet" type="text/css" />
<!-- Modal Styles -->
<link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal-bs3patch.css') }}" rel="stylesheet" type="text/css"/>
<link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal.css') }}" rel="stylesheet" type="text/css"/>

@endpush

@section('page-title', 'Cartera General')


@section('page-description', 'Cartera General')

@section('content')

    <div class="col-md-12">
        {!! Form::open(['role' => 'form', 'id' => 'form-reporte-cartera', 'novalidate' => 'novalidate', 'method' => 'POST', 'url' => route('excel_cartera_general') ]) !!}
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Filtros', 'color' => 'blue'])
                @include('material.sections.financiero.form.filtros-cartera')
            @endcomponent
            <div id="tabla" hidden>
                @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Cartera General', 'color' => 'blue'])
                    {{ Form::button('<i class="fa fa-plus-circle"></i>Generar Reporte', ['type' => 'submit', 'class' => 'btn btn-xs blue-madison'] )  }}
                    <div class="col-md-12"><br></div>    
                    <div class="row">
                        <div class="col-xs-12 col-md-12 ">
                            <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_cartera'>
                                <thead>
                                    <tr>
                                        <th class="text-center">No Identificación Cliente</th>
                                        <th class="text-center">Nombre del Cliente</th>
                                        <th class="text-center">Formulario</th>
                                        <th class="text-center">Matricula</th>
                                        <th class="text-center">Pensión Febrero</th>
                                        <th class="text-center">Pensión Marzo</th>
                                        <th class="text-center">Pensión Abril</th>
                                        <th class="text-center">Pensión Mayo</th>
                                        <th class="text-center">Pensión Junio</th>
                                        <th class="text-center">Pensión Julio</th>
                                        <th class="text-center">Pensión Agosto</th>
                                        <th class="text-center">Pensión Septiembre</th>
                                        <th class="text-center">Pensión Octubre</th>
                                        <th class="text-center">Pensión Noviembre</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                
                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <th class="text-center">No Identificación Cliente</th>
                                        <th class="text-center">Nombre del Cliente</th>
                                        <th class="text-center">Formulario</th>
                                        <th class="text-center">Matricula</th>
                                        <th class="text-center">Pensión Febrero</th>
                                        <th class="text-center">Pensión Marzo</th>
                                        <th class="text-center">Pensión Abril</th>
                                        <th class="text-center">Pensión Mayo</th>
                                        <th class="text-center">Pensión Junio</th>
                                        <th class="text-center">Pensión Julio</th>
                                        <th class="text-center">Pensión Agosto</th>
                                        <th class="text-center">Pensión Septiembre</th>
                                        <th class="text-center">Pensión Octubre</th>
                                        <th class="text-center">Pensión Noviembre</th>
                                    </tr>
                                    </tfoot>
                            </table>
                        </div>
                    </div>
                @endcomponent
            </div>
        {!! Form::close() !!} 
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
<!-- Modal Scripts -->
<script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modalmanager.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modal.js') }}" type="text/javascript"></script>
<!-- SweetAlert Scripts -->
<script src="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.min.js') }}" type="text/javascript"></script>
<!-- Validation Scripts -->
<script src="{{ asset('assets/global/plugins/jquery-validation/js/jquery.validate.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/global/plugins/jquery-validation/js/additional-methods.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/global/plugins/jquery-validation/js/localization/messages_es.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/global/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/pages/scripts/form-validation-md.js') }}" type="text/javascript"></script>
<!-- Select2 Script -->
<script src="{{ asset('assets/global/plugins/select2/js/select2.full.min.js') }}" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/i18n/es.js"></script>
<!-- Select picker -->
<script src="{{ asset('assets/global/plugins/bootstrap-select/js/bootstrap-select.min.js') }}" type="text/javascript"></script>
<!-- DatePicker --> 
<script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
<!-- Modal Scripts -->
<script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modalmanager.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modal.js') }}" type="text/javascript"></script>

@endpush


@push('functions')
<script>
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

        $(document).on("click",'#busqueda_cartera',function(e){
            let vigencia = $('#vigencia').val();
            let grado = $('#grado').val();
            actualizarTabla(vigencia, grado);
            $("#tabla").show();
        });
    
        function actualizarTabla(vigencia, grado) {
            $('#tbl_cartera').DataTable({
                processing: true,
                serverSide: true,
                responsive: false,
                "destroy": true,
                language: {
                    "sProcessing": '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i> <span class="sr-only">Procesando...</span>',
                    "sLengthMenu": "Mostrar _MENU_ registros",
                    "sZeroRecords": "No se encontraron resultados",
                    "sEmptyTable": "Ningún dato disponible en esta tabla",
                    "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                    "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                    "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
                    "sInfoPostFix": "",
                    "sSearch": "Buscar:",
                    "sUrl": "",
                    "sInfoThousands": ",",
                    "sLoadingRecords": "Cargando...",
                    "oPaginate": {
                        "sFirst": "Primero",
                        "sLast": "Último",
                        "sNext": "Siguiente",
                        "sPrevious": "Anterior"
                    },
                    "oAria": {
                        "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                    }
                },
                "ajax": {
                    "url": '{{ route('obtener_tabla_cartera') }}',
                    "type": 'POST',
                    "data": {'vigencia': vigencia, 'grado': grado}
                },
                columns: [
                    {data: 'cedula', name: 'cedula'},
                    {data: 'nombre', name: 'nombre'},
                    {data: 'formulario', name: 'formulario'}, 
                    {data: 'matricula', name: 'matricula'}, 
                    {data: 'febrero', name: 'febrero'},
                    {data: 'marzo', name: 'marzo'},
                    {data: 'abril', name: 'abril'},
                    {data: 'mayo', name: 'mayo'},
                    {data: 'junio', name: 'junio'},
                    {data: 'julio', name: 'julio'},
                    {data: 'agosto', name: 'agosto'},
                    {data: 'septiembre', name: 'septiembre'},
                    {data: 'octubre', name: 'octubre'},
                    {data: 'noviembre', name: 'noviembre'},
                ],
            });
        }

    });
</script>
@endpush