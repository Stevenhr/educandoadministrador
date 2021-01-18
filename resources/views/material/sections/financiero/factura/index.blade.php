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
<!-- BEGIN PAGE LEVEL PLUGINS -->
    <link href="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css') }}" rel="stylesheet" type="text/css" />
<!-- END PAGE LEVEL PLUGINS -->
    <link href="{{ asset('assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet" type="text/css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css">

@endpush

@section('page-title', 'Gestión de Facturación')
@php
    use App\Modulos\Estado\Estado;
@endphp

@section('page-description', 'gestor de facturación')

@section('content')
    <div class="content" id="main" class="row" data-url="servicio" ></div>
    <div class="col-xs-12">
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'BUSCADOR ESTUDIANTE'])
        <div class="row">
            @include('material.sections.financiero.form.buscador')
        </div>
        @endcomponent
    </div>


    <div class="col-xs-12" id="div-gestor-factura" style="display:none">
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'GESTOR FACTURACIÓN'])
        <div class="row">
            @include('material.sections.financiero.form.Gestor-factura')
        </div>
        @endcomponent
    </div>
   
        {{-- Modal visualizador busqueda--}}

        @component('themes.bootstrap.components.modal-large', 
            [
                'id' => 'modal-busqueda',
                'title' => 'Visualización Búsqueda',
                'class'=>'modalParametro',
                'icon'=>'icon-settings font-green-haze'
            ])
            @slot('body')  
                {{ Form::open(['role' => 'form','id' => 'form-crear-parametro', 'class'=> 'm-portlet', 'method' => 'POST' , 'url' => route('parametro.store')]) }}                         
                    @include('material.sections.financiero.form.tbl_busqueda')
                {{ Form::close() }}  
            @endslot 
            @slot('footer')

            @endslot 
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
    <script src="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.min.js') }}" type="text/javascript"></script>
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
<!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js') }}" type="text/javascript"></script>
<!-- END PAGE LEVEL PLUGINS -->
    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/locales/bootstrap-datepicker.es.min.js') }}" type="text/javascript"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
    
    
@endpush


@push('functions')
<script>
jQuery(document).ready(function () {
        vURL = $('#main').data('url');
        $('.datepicker').datepicker();

        $(".datepickerY").datepicker({
            format: "yyyy",
            viewMode: "years", 
            minViewMode: "years"
        });
        
        
        let tabla_p =   $('#tbl_busqueda').DataTable({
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
                
            });

        $('#busqueda-estudiante').submit(function(e) {

            e.preventDefault();
            var formData = new FormData(this);
            $('#div-gestor-factura').hide();
            $.ajax({
                url: vURL+'/busquedaEstudiante',
                method: 'post',
                data: formData,
                processData: false,
                contentType: false
            }).done(function (data) {

                if (data){
                    tabla_p.clear().draw();
                    $.each(data, function(i, registro) {
                            
                            tabla_arm = '<tr id="' + registro.id + '">' +
                                            '<td><b>' + registro.id + '</b></td>' +
                                            '<td>' + registro.full_name + '</td>' +
                                            '<td>' + registro.i_cedula + '</td>' +
                                            '<td><b>' + registro.codigo + '<b></td>' +
                                            '<td>' +registro.grado + '</td>' +
                                            '<td>' +registro.doc_estudiante + '</td>' +
                                            '<td>' +registro.estudiante + '</td>' +
                                            '<td><a href="#" class="btn btn-xs purple"  style="width: 100%;    margin-top: 5px;" data-rel="' + registro.id + '"  data-nombre="' + registro.full_name + '" data-identificacion="' + registro.i_cedula + '" data-grado="' + registro.i_cedula + '"data-funcion="Seleccionar"><span class="glyphicon glyphicon-check" aria-hidden="true" ></span> Seleccionar</a></td>'+
                                        '</tr>';

                            var tr = $(tabla_arm);
                            tabla_p.row.add(tr).draw(false);
                        });

                    $('#modal-busqueda').modal('show');
                }
                else{
                    swal("Error!", "Imagen no se cargo con éxito!", "error")
                }
            }).fail(function () {
                swal("Error!", "Error en la carga, intente con otra imagen", "error")
            });

        });

        //Eliminar PAA
        $('#tbl_busqueda').delegate('a[data-funcion="Seleccionar"]', 'click', function(e) {
            var id_estudiante = $(this).data('rel');
            var nombre_estudiante = $(this).data('nombre');
            var identificacion = $(this).data('identificacion');
            var grado = $(this).data('grado');
            //var id_plan_accion = $(this).data('accion');
            $('#ttl_nombre').text(nombre_estudiante);
            $('#ttl_identificacion').text(identificacion);
            $('#ttl_grado').text(grado);
            
            $('#modal-busqueda').modal('hide');
            $('#div-gestor-factura').show();
            return false;
        });


        let tbl_conceptos_estudiante =   $('#tbl_conceptos_estudiante').DataTable({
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
                
            });


        let tbl_facturas_estudiante =   $('#tbl_facturas_estudiante').DataTable({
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
                
            });


});
</script>
@endpush