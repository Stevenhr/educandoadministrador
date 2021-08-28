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

@section('page-title', 'Reporte Solicitudes de Permisos')

@section('content')
    <div class="col-md-12">

        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Entrevistas de Admisión', 'color' => 'purple'])


            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                        {{ Form::open(['role' => 'form','id' => 'buscar', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}           
                            <div class="col text-center">
                                <button type="button" class="btn green  btn_anualizacion"   value="2021">  2021 </button>
                                <button type="button" class="btn green  btn_anualizacion"   value="2022">  2022 </button>
                                <button type="button" class="btn green  btn_anualizacion"   value="2023">  2023 </button>
                                <button type="button" class="btn green  btn_anualizacion"   value="2024">  2024 </button>
                                <button type="button" class="btn green  btn_anualizacion"   value="2025">  2025 </button>
                            </div>
                
                            <div class="col-md-4 col-md-offset-4 text-center">
                                <h1 id="tit_anualizacion"></h1>
                                <h3 class="page-title" id="stit_anualizacion"></h3>
                            </div>
                        {{ Form::close() }}
                        
                    </form>
                </div>
            </div>

            <div id="tablaEntrevistas">
                <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_entrevistas'>
                    <thead>
                        <tr>
                            <th>Id Matricula</th>
                            <th>Tipo de documento</th>
                            <th>No de documento</th>
                            <th>Nombre del estudiante</th>
                            <th>Grado</th>
                            <th>Acudiente académico</th>
                            <th>Telefono</th>
                            <th>Acudiente financiero</th>
                            <th>Telefono</th>
                            <th>Codigo matrícula</th>
                            <th>Año</th>
                            <th>Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                    
                        </tbody>
                        <tfoot>
                        <tr>
                            <th>Id Matricula</th>
                            <th>Tipo de documento</th>
                            <th>No de documento</th>
                            <th>Nombre del estudiante</th>
                            <th>Grado</th>
                            <th>Acudiente académico</th>
                            <th>Telefono</th>
                            <th>Acudiente financiero</th>
                            <th>Telefono</th>
                            <th>Codigo matrícula</th>
                            <th>Año</th>
                            <th>Acciones</th>
                        </tr>
                        </tfoot>
                </table>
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

    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/locales/bootstrap-datepicker.es.min.js') }}" type="text/javascript"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/i18n/defaults-*.min.js"></script>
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
     $('#tablaEntrevistas').hide(500);

    function actualizarTabla(vigencia) {

        var idVigencia = vigencia;  

        $('#tbl_entrevistas').DataTable({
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
                "url": '{{ route('tabla_entrevistas') }}',
                "type": 'POST',
                "data": {'idVigencia': idVigencia }
            },
            columns: [
                {data: 'idMatricula', name: 'idMatricula'},
                {data: 'tipoDoc', name: 'tipoDoc'},
                {data: 'numDoc', name: 'numDoc'}, 
                {data: 'estudiante', name: 'estudiante'},
                {data: 'grado', name: 'grado'}, 
                {data: 'acudiente', name: 'acudiente'},
                {data: 'celAcu', name: 'celAcu'},
                {data: 'acudienteF', name: 'acudienteF'},
                {data: 'celAcuF', name: 'celAcuF'},
                {data: 'codigo', name: 'codigo'},
                {data: 'year', name: 'year'},
                {data: 'accion', name: 'accion'},
            ],
        });

    }

    $('.datepicker').datepicker();

    $('.btn_anualizacion').unbind('click').click(function (e) {

        $('#tit_anualizacion').html($(this).val());
        $('#stit_anualizacion').html("ANUALIZACIÓN");

        $('#tablaEntrevistas').show(1000);
        actualizarTabla($(this).val());
        
        e.preventDefault();

    });
       
});
</script>
@endpush