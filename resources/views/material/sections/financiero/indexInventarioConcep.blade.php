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
{{ Form::open(['role' => 'form','id' => 'formInventario', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}           
    <div class="col-md-12">
        <div class="row"></div>
        <div class="col-md-12">
            <div class="col-md-2">
                <div class="form-group form-md-line-input has-info"> 
                    <label for="form_control_2">Vigencia (*)</label> 
                    <span class="help-block"></span>
                    {!!Form::select('vigencia',$years,null,[
                        'class'=>'selectpicker form-control',
                        'id'=>'vigencia', 
                        'title'=>'Seleccione vigencia',                               
                        'required'=>'true',
                    ])!!}
                </div>                        
            </div>
            <div class="col-md-4">
                <div class="form-group form-md-line-input has-info"> 
                    <label for="form_control_2">Concepto (*)</label> 
                    <span class="help-block"></span>
                    {!!Form::select('concepto',[],null,[
                        'class'=>'selectpicker form-control',
                        'id'=>'concepto',
                        'data-live-search'=>'true',
                        'title'=>'Seleccione concepto',                               
                        'required'=>'true',
                    ])!!}
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group form-md-line-input has-info"> 
                    <label for="i_cantidad">Cantidad (*)</label>
                    {!!Form::number('i_cantidad', null,[
                        'class'=>'form-control',
                        'id'=>'i_cantidad',
                        'step'=>'any',
                        'required'=>'true', 
                        'min' =>"0",
                        'max' =>"100",
                        'placeholder'=>'Escriba la cantidad'])!!}
                </div>
                <label id="label" name="label" value=""></label>
                <div></div>
            </div>
            <br>
            <div class="col-md-3 form-group form-md-line-input has-info">                        
                <div class="input-icon">
                    <label for="i_estado"></label>  
                    {{ Form::submit('Crear', [
                        'class' => 'btn blue btn-outline', 
                        'id' => 'crear_cantidad']) }}
                </div>
            </div> 
        </div>
        <div id="tabla">
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Resultados productos, servicios o costos educativos', 'color' => 'green'])
            <div class="col-md-12"><br></div>    
                <div class="row">
                    <div class="col-xs-12 col-md-12 ">
                        <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_inventario_conceptos'>
                            <thead>
                                <tr>
                                    <th class="text-center">id</th>
                                    <th class="text-center">Concepto</th>
                                    <th class="text-center">Cantidad</th>
                                    <th class="text-center">Cantidad Vendido</th>
                                    <th class="text-center">Cantidad Saldo</th>
                                    <th class="text-center">Vigencia</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                                </thead>
                                <tbody>
                            
                                </tbody>
                                <tfoot>
                                <tr>
                                    <th class="text-center">id</th>
                                    <th class="text-center">Concepto</th>
                                    <th class="text-center">Cantidad</th>
                                    <th class="text-center">Cantidad Vendido</th>
                                    <th class="text-center">Cantidad Saldo</th>
                                    <th class="text-center">Vigencia</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                                </tfoot>
                        </table>
                    </div>
                </div>
            @endcomponent
        </div>
    </div>
{{ Form::close() }}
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
    });

    actualizarTabla();

    $(document).on("change", "#vigencia", function(event) {

        var datos = {
            'vigencia' : $("#vigencia").val(),
        };
        $.post(
            '{{ route('api_conceptos_vigencia_unif') }}',
            datos,
            function(data)
            {
                $options = '';
                $.each(data, function(index, dato) {
                    $options += '<option value="' + dato.id + '">' + dato.text + '</option>';
                });

                $("#concepto").html($options);
                $(".selectpicker").selectpicker('refresh');
            });        
    });

    $('#formInventario').on('submit', function (e) {

        e.preventDefault();

        var formData = new FormData(document.getElementById('formInventario'));

        $.ajax({
            url: '{{ route('create_inventario_concepto') }}',
            type: 'POST',
            data: formData,
            contentType: false,
            cache: false,
            processData: false,
            dataType: "json",
            success: function (data) {
                swal({
                    title:  data.title,
                    text: data.message ,
                    buttonsStyling: false,
                    confirmButtonClass: "btn btn-success",
                    type: data.type,
                });
            }
            actualizarTabla();
        });
    });

    function actualizarTabla() {
            
        $('#tbl_inventario_conceptos').DataTable({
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
                "url": '{{ route('obtener_tabla_inventario_concepto') }}',
                "type": 'POST',
                "data": {}
            },
            columns: [
                {data: 'id', name: 'id'},
                {data: 'concepto', name: 'concepto'},
                {data: 'cantidad', name: 'cantidad'}, 
                {data: 'vendido', name: 'vendido'}, 
                {data: 'saldo', name: 'saldo'},
                {data: 'vigencia', name: 'vigencia'}, 
                {data: 'acciones', name: 'acciones', orderable: false, searchable: false},
            ],
        });

    }

</script>
@endpush