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

@section('page-title', 'Cierre Contable')


@section('page-description', 'Cierre Contable')

@section('content')

    <div class="col-md-12">
        {!! Form::open(['role' => 'form', 'id' => 'form-create-reporte', 'novalidate' => 'novalidate', 'method' => 'POST', 'url' => route('excel_cierre_countable') ]) !!} 
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Filtros', 'color' => 'blue'])
                @include('material.sections.financiero.form.filtros-cierre')
            @endcomponent
            <div id="tabla" hidden>
                @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Cierre Contable', 'color' => 'blue'])
                    {{ Form::button('<i class="fa fa-plus-circle"></i>Generar Reporte', ['type' => 'submit', 'class' => 'btn btn-xs blue-madison'] )  }}
                    <div class="col-md-12"><br></div>    
                    <div class="row">
                        <div class="col-xs-12 col-md-12 ">
                            <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_cierre'>
                                <thead>
                                    <tr>
                                        <th class="text-center">id</th>
                                        <th class="text-center">Estudiante</th>
                                        <th class="text-center">No de Identificación</th>
                                        <th class="text-center">Grado</th>
                                        <th class="text-center">Acudiente</th>
                                        <th class="text-center">No de Identificación</th>
                                        <th class="text-center">Concepto</th>
                                        <th class="text-center">Ingreso</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                
                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <th class="text-center">id</th>
                                        <th class="text-center">Estudiante</th>
                                        <th class="text-center">No de Identificación</th>
                                        <th class="text-center">Grado</th>
                                        <th class="text-center">Acudiente</th>
                                        <th class="text-center">No de Identificación</th>
                                        <th class="text-center">Concepto</th>
                                        <th class="text-center">Ingreso</th>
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

        $(document).on("click",'#busqueda_cierre',function(e){
            let fecha_ini = $('#fecha_ini').val();
            let fecha_fin = $('#fecha_fin').val();
            let idTipo = $('#i_tipo').val();
            actualizarTabla(fecha_ini, fecha_fin, idTipo);
            $("#tabla").show();
        });

        function actualizarTabla(fecha_ini, fecha_fin, idTipo) {

            var fecha_ini = fecha_ini;
            var fecha_fin = fecha_fin;
            var idTipo = idTipo;   

            $('#tbl_cierre').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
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
                    "url": '{{ route('obtener_tabla_cierre') }}',
                    "type": 'GET',
                    "data": {'fechaIni': fecha_ini, 'fechaFin': fecha_fin, 'tipo': idTipo}
                },
                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'estudiante', name: 'estudiante'},
                    {data: 'identificacion', name: 'identificacion'},
                    {data: 'grado', name: 'grado'},
                    {data: 'acudiente', name: 'acudiente'},
                    {data: 'cedula', name: 'cedula'},
                    {data: 'concepto', name: 'concepto'},
                    {data: 'ingreso', name: 'ingreso'},
                ],
                
            });

        }

        $(document).on("click",'#generateReporte',function(e){

            e.preventDefault();

            let fecha_ini = $('#fecha_ini').val();
            let fecha_fin = $('#fecha_fin').val();
            let idTipo = $('#i_tipo').val();

            var datos = {
                'fecha_ini' : fecha_ini,
                'fecha_fin' : fecha_fin,
                'idTipo' : idTipo,
            };
            
            $.post(
                '{{ route('excel_cierre_countable') }}',
                datos,
                function(data)
                {  

                }            
            ); 
            
        });

    });
</script>
@endpush