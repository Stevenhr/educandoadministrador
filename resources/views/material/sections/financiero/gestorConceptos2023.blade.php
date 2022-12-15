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

@section('page-title', 'Gestión de productos, servicios o costos educativos')


@section('page-description', 'Listado productos, servicios o costos educativos.')

@section('content')
    <div class="col-md-12">
        <div class="row"></div>
        <div class="col-md-12">
            @include('material.sections.financiero.form.form-filtros-productos')
        </div>
        <div id="tabla">
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Resultados productos, servicios o costos educativos', 'color' => 'green'])
            <button type="button" data-toggle="modal" class="btn btn-xs purple-plum" id="create">
                <i class="fa fa-plus-circle" aria-hidden="true"></i>
                Crear Producto
            </button> 
            <div class="col-md-12"><br></div>    
                <div class="row">
                    <div class="col-xs-12 col-md-12 ">
                        <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_productos'>
                            <thead>
                                <tr>
                                    <th class="text-center">id</th>
                                    <th class="text-center">Producto</th>
                                    <th class="text-center">Grado</th>
                                    <th class="text-center">Valor Sin Descuento</th>
                                    <th class="text-center">Valor Con Descuento</th>
                                    <th class="text-center">Usuario Registro</th>
                                    <th class="text-center">Vigencia</th>
                                    <th class="text-center">Acciones</th>
                                    
                                </tr>
                                </thead>
                                <tbody>
                            
                                </tbody>
                                <tfoot>
                                <tr>
                                    <th class="text-center">id</th>
                                    <th class="text-center">Producto</th>
                                    <th class="text-center">Grado</th>
                                    <th class="text-center">Valor Sin Descuento</th>
                                    <th class="text-center">Valor Con Descuento</th>
                                    <th class="text-center">Usuario Registro</th>
                                    <th class="text-center">Vigencia</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                                </tfoot>
                        </table>
                    </div>
                </div>
            @endcomponent
        </div>
        {{-- Modal Crear Contrato --}}
        @component('themes.bootstrap.components.modal', [
                    'id' => 'create-productos', 
                    'title' => 'Crear Productos, Servicios o Costos Educativos',
                    'icon'=>'fa fa-plus-circle',
                    'class'=>'',
                    'width'=>'90',
                ]) 
            @slot('body')
                <div class="col-md-12">    
                    <div class="row">
                        @include('material.sections.financiero.form.campos_create_producto')
                    </div>
                </div>
            @endslot
            @slot('footer')
                <div class="progress progress-striped active" style="display: none;">
                    <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="100"
                        aria-valuemin="0" aria-valuemax="100" style="width: 100%">
                        <span class="sr-only"> </span>
                    </div>
                </div>
            @endslot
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

        $(document).on("click",'#busqueda_productos',function(e){
            let idVigencia = $('#vigencia').val();
            let idGrado = $('#grado').val();
            actualizarTabla(idVigencia, idGrado);
        });

        $(document).on("click",'#create',function(e){
            var validateFormInsumos = $('#createProductos');
            validateFormInsumos[0].reset();
            $(".selectpicker").selectpicker('refresh');
            $('#create-productos').modal('show');
        });

        $("#i_valor").on({
            "focus": function (event) {
                $(event.target).select();
            },
            "keyup": function (event) {
                $(event.target).val(function (index, value ) {
                    return formatNumber(value);
                });
            }
        });

        $("#i_valor_full").on({
            "focus": function (event) {
                $(event.target).select();
            },
            "keyup": function (event) {
                $(event.target).val(function (index, value ) {
                    return formatNumber(value);
                });
            }
        });

        $('#createProductos').on('submit', function (e) {

            e.preventDefault();

            var formData = new FormData(document.getElementById('createProductos'));
            let idVigencia = $('#vigencia').val();
            let idGrado = $('#grado').val();

            $.ajax({
                    url: '{{ route('create_producto_gasto') }}',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    dataType: "json",
                    success: function (data) {
                        actualizarTabla(idVigencia, idGrado);
                        swal({
                            title:  data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                        });
                        $('#create-productos').modal('hide');
                    }
                });
        });

        function actualizarTabla(idVigencia, idGrado) {
            
            $('#tbl_productos').DataTable({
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
                    "url": '{{ route('obtener_tabla_productos') }}',
                    "type": 'POST',
                    "data": {'idVigencia': idVigencia, 'idGrado': idGrado}
                },
                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'producto', name: 'producto'},
                    {data: 'grado', name: 'grado'}, 
                    {data: 'valorFull', name: 'valorFull'}, 
                    {data: 'valor', name: 'valor'},
                    {data: 'usuario', name: 'usuario'},
                    {data: 'vigencia', name: 'vigencia'}, 
                    {data: 'acciones', name: 'acciones', orderable: false, searchable: false},
                ],
            });

        }

        function formatNumber(n) {
            n = String(n).replace(/\D/g, "");
            return n === '' ? n : Number(n).toLocaleString();
        }

        $('#tbl_productos').delegate('a[data-target="#eliminarProducto"]', 'click', function (e) {

            e.preventDefault();
            var idProducto = $(this).data('gram');
            var idVigencia = $(this).data('vigencia');
            var idGrado = $(this).data('grado');

            swal({
                title: "¿Seguro de eliminar el Producto?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#E11414",
                confirmButtonCancel: "#2AE114",
                cancelButtonText: "Cancelar",
                confirmButtonText: "Confirmar"
            }, function (isConfirm) {
                if (isConfirm) {
                    $.get(
                        "{{ url('/financiero/eliminarProducto') }}"+'/' + idProducto
                    ).done(function (data) {
                        if (data) {
                            swal({
                                title: data.title,
                                text: data.message ,
                                buttonsStyling: false,
                                confirmButtonClass: "btn btn-success",
                                type: data.type,
                            });
                        }
                        actualizarTabla(idVigencia, idGrado); 
                    });
                }
            });
        });

        $('#tbl_productos').delegate('a[data-target="#editarProducto"]', 'click', function (e) {
            
            e.preventDefault();
                
            var idProducto = $(this).data('gram');
            var idVigencia = $(this).data('vigencia');
            var idGrado = $(this).data('grado');

            $.get(
                "{{ url('financiero/obtenerProducto') }}" + '/' + idProducto
            ).done(function (data) {

                let valorFull = data.i_valor_descuento.replace(/[.,]/g, "");
                valorFull = valorFull.slice(0, -2)
                
                $('#i_pk_id').val(data.i_pk_id);
                $('#i_vigencia').select({width: null,}).val(data.i_vigencia).trigger('change');
                $('#vc_producto').val(data.vc_concepto);
                $('#i_fk_id_grado').select({width: null,}).val(data.i_grado).trigger('change');
                $('#i_valor').val(formatNumber(data.i_valor));
                $('#i_valor_full').val(formatNumber(valorFull));
                $(".selectpicker").selectpicker('refresh');
                $('#create-productos').modal('show');

            });

        });

    });
</script>
@endpush