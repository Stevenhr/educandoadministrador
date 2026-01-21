@extends('material.layouts.dashboard')


@push('styles')
<!-- Datatables Styles -->
    <link href="{{ asset('assets/global/plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css') }}" rel="stylesheet" type="text/css" />

<!-- Toaster Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-toastr/toastr.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- SweetAlert Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.css') }}" rel="stylesheet" type="text/css"/>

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
                                <button type="button" class="btn green  btn_anualizacion"   value="2026">  2026 </button>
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
                            <th>Estado</th>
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
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                        </tfoot>
                </table>
            </div>

            <!-- Modal -->
            <div class="modal fade" id="create-entrevista" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Entrevista de Admisión</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>
                    {!! Form::open(['role' => 'form', 'id' => 'form-create-entrevista', 'novalidate' => 'novalidate', 'method' => 'POST', 'url' => route('crear_entrevista')]) !!} 
                    <div class="form-body">
                        {!! Field::hidden('idMatricula', 0, ['id' => 'idMatricula']) !!}
                        {!! Field::hidden('idEntrevista', 0, ['id' => 'idEntrevista']) !!}
                        {!! Field::hidden('id', 0, ['id' => 'i_pk_id']) !!}

                        {!! Field::date('d_fecha_entrevista', ['auto' => 'off', 'class' => 'timepicker timepicker-no-seconds', 'label' => 'Fecha de la Entrevista', 'required' => 'required'], ['icon' => 'fa fa-clock-o', 'help' => 'Digita la fecha de la entrevista']) !!}
                        {!! Field::time('d_hora_entrevista', ['auto' => 'off', 'label' => 'Hora de la Entrevista', 'required' => 'required'], ['icon' => 'fa fa-clock-o', 'help' => 'Digita la hora de la entrevista']) !!}

                        {!! Form::label('path', 'Selecciona el archivo: Información de la Entrevista', array('class' => 'negrita')) !!}
                        <br>                          
                        {{ Form::file("pdf",[ 
                            'class' => 'form-group', 
                            'id' => 'pdfEntrevista',
                            'accept'=>'.pdf', 
                            'name'=> 'pdfEntrevista',
                            'required' => 'false',])
                        }}

                        {!! Field::textarea('i_obser', null ,[ 'class'=>'form-control mayuscula','id' => 'i_obser','label' => 'Observaciones','data-live-search'=>'true']) !!} 

                        {!! Field::select('i_estado', [0 => 'No Aprobado', 1 => 'Aprobado', 3=>'Pendiente'],['label' => 'Estado', 'id' => 'i_estado']) !!}

                    </div>
                    <div class="modal-footer">
                        {{ Form::button('Cancelar', ['class' => 'btn red', 'data-dismiss' =>"modal", 'id' => 'btn_cancel_create']) }}
                        {{ Form::button('Guardar', ['class' => 'btn green', 'id' => 'btn_create']) }}
                    </div>
                    {!! Form::close() !!} 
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

    var validateRules = {
        'd_fecha_entrevista': {  required: true },
        'd_hora_entrevista':  {  required: true },
        'path':    {  required: true },
        'pdfEntrevista':  {  required: true },
        'i_obser':  {  required: true },
        'i_estado':  {  required: true },
    };

    function actualizarTabla(vigencia) {

        var idVigencia = vigencia;  

        $('#tbl_entrevistas').DataTable({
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
                {data: 'estado', name: 'estado'},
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

    $('#btn_create').unbind('click').click(function (e) {
            e.preventDefault();
            
            var validateForm = $('#form-create-entrevista');
            FormValidationMd.init(validateForm, validateRules, false, false);
            
            if(validateForm.valid()) {

                $('.progress').show();
                $('#btn_cancel_create').attr('disabled', 'disabled');
                $('#btn_create').attr('disabled', 'disabled');
                var route, type;
                route = '{{ route('crear_entrevista') }}';
                type = 'POST';
                var data = new FormData(document.getElementById('form-create-entrevista'));

                ajaxRequest.init(route, type, data, true);
                $('#btn_cancel_create').removeAttr("disabled");
                $('#btn_create').removeAttr("disabled");
                $('.progress').hide();
                $('#create-entrevista').modal('hide');
            }
    });

    $('#tablaEntrevistas').delegate(".crearEntrevista", 'click', function (e) {

        let idMatricula = $(this).data('id');
        let idEntrevista = $(this).data('identre');

        if (idEntrevista != 0) {
            $.ajax({
                url: '{{ route('get_entrevista') }}',
                type: 'POST',
                data: {'idEntrevista':idEntrevista},
                dataType: "json",
                success: function (resp) {
                    $('#idEntrevista').val(resp.i_pk_id);
                    $('#idMatricula').val(resp.i_fk_id_matricula);
                    $('#d_fecha_entrevista').val(resp.d_fecha_entrevista);
                    $('#d_hora_entrevista').val(resp.d_hora_entrevista);
                    $('#i_obser').val(resp.tx_observacion);
                    $('#i_estado').val(resp.i_estado);
                }
            });
        }

        $('#idMatricula').val(idMatricula);
        $('#idEntrevista').val(idEntrevista);
        
        $('#create-entrevista').modal('show');
    });
       
});
</script>
@endpush