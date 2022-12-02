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
@endpush

@section('page-title', 'Vinculación de Matrícula')


@section('page-description', 'registro de vinculación de matrícula.')

@section('content')
    <div class="col-md-12">
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Vinculación de matrícula', 'color' => 'purple'])
            
            <div class="col-md-4 col-md-offset-4 text-center">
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

            {{-- Datatable --}}
            @component('themes.bootstrap.components.datatable', ['id' => 'modulo-table'])
                @slot('columns', ['Id Matricula', 'Acudiente Académico',  'Acudiente Financiero', 'Tipo de Documento ','Numero de documento','Numero de celular','Email', 'Grado','Año','Codigo Matricula','Nombre de Estudiante','Tipo de Documento Estudiante','Numero de Documento Estudiante','Requiere Entrevista','Acciones'])
            @endcomponent

            {{-- Modal Crear --}}
            @component('themes.bootstrap.components.modal', ['id' => 'create-asignado', 'title' => 'Vinculación de Matrícula.'])
                    @slot('body')
                    <div class="row">
                        
                        <div class="col-md-10 col-md-offset-1">
                            {!! Form::open(['role' => 'form', 'id' => 'form-create-relacion', 'novalidate' => 'novalidate', 'method' => 'POST', 'url' => route('crear_vincular_matricula')]) !!} 

                            <div class="form-body">
                                <h4><b>Datos Acudientes:</b></h4><br><br>

                                {!! Field::hidden('id', 0, ['id' => 'i_pk_id']) !!}

                                {!! Field::select('i_usuario', $usuarios ,[ 'class'=>'form-control pmd-select2','id' => 'i_usuario','label' => 'Usuario acudiente académico','data-live-search'=>'true',]) !!}                          
                                {!! Field::select('i_usuario_financiero', $usuarios ,[ 'class'=>'form-control pmd-select2','id' => 'i_usuario_financiero','label' => 'Usuario acudiente financiero','data-live-search'=>'true',]) !!}                          

                                <h4><b>Datos Estudiante :</b></h4><br><br>

                                {!! Field::select('i_tipo', $tipoDocumentos ,[ 'class'=>'form-control pmd-select2','id' => 'i_tipo','label' => 'Tipo de Documento','data-live-search'=>'true']) !!} 

                                {!! Field::text('i_number', null ,[ 'class'=>'form-control','id' => 'i_number','label' => 'Numero de documento','data-live-search'=>'true']) !!} 

                                {!! Field::select('i_grados', $grados ,[ 'class'=>'form-control pmd-select2','id' => 'i_grados','label' => 'Grados de la matricula','data-live-search'=>'true']) !!} 

                                {!! Field::select('i_year', $years ,[ 'class'=>'form-control pmd-select2','id' => 'i_year','label' => 'Año de la matricula','data-live-search'=>'true']) !!} 

                                {!! Field::text('i_name', null ,[ 'class'=>'form-control mayuscula','id' => 'i_name','label' => 'Nombre del Estudiante','data-live-search'=>'true']) !!} 

                                {!! Field::select('i_estado', [0 => 'Inactivo', 1 => 'Activo', 2 => 'Eliminar'],['label' => 'Estado', 'id' => 'i_estado']) !!}

                                {!! Field::select('i_entrevista', [0 => 'No', 1 => 'Si'],['label' => '¿Requiere Entrevista? (*)', 'id' => 'i_entrevista']) !!}

                            </div>
                           
                            <div class="form-actions">
                                {{ Form::button('Cancelar', ['class' => 'btn red', 'data-dismiss' =>"modal", 'id' => 'btn_cancel_create']) }}
                                {{ Form::button('Asignar', ['class' => 'btn green', 'id' => 'btn_create']) }}
                            </div>
                            {!! Form::close() !!} 
                        </div>
                    </div>
                @endslot
                @slot('footer')
                    <div class="progress progress-striped active" style="display: none;">
                        <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%">
                            <span class="sr-only"> </span>
                        </div>
                    </div>
                @endslot
            @endcomponent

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

    <!-- DatePicker --> 
    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script> 
@endpush


@push('functions')
<script>
    jQuery(document).ready(function () {
        //const number = document.querySelector('.number');
        $(".pmd-select2").select2({
            width: null,
            placeholder: "Selecccionar",
        });

        var validateRules = {
            'i_usuario': {  required: true },
            'i_grados':  {  required: true },
            'i_year':    {  required: true },
            'i_estado':  {  required: true },
            'i_name':  {  required: true },
            'i_tipo':  {  required: true },
            'i_number':  {  required: true },
            'i_usuario_financiero':  {  required: true },
            'i_entrevista':{required: true},
        };
        var validateMessage = {};

        var table, url, columns, modal;

        table = $('#modulo-table');
        columns = [

            {data: 'i_pk_id', name: 'i_pk_id'},
            {data: 'i_fk_id_user', name: 'i_fk_id_user'},
            {data: 'i_fk_id_user_acud_financiero', name: 'i_fk_id_user_acud_financiero'},
            {data: 'i_fk_tipo_documento_acu', name: 'i_fk_tipo_documento_acu'},
            {data: 'i_cedula', name: 'i_cedula'},
            {data: 'vc_celular', name: 'vc_celular'},
            {data: 'email', name: 'email'},
            {data: 'vc_grado', name: 'vc_grado'},
            {data: 'vc_year', name: 'vc_year'},
            {data: 'vc_codigo_matricula', name: 'vc_codigo_matricula'},
            //{data: 'i_estado', name: 'i_estado'},
            {data: 'vc_nombre_estudiante', name: 'vc_nombre_estudiante'},
            {data: 'i_fk_tipo_documento', name: 'i_fk_tipo_documento'},
            {data: 'vc_numero_documento', name: 'vc_numero_documento'},
            {data: 'i_entrevista', name: 'i_entrevista'},
            {
                data: 'link',
                name: 'link',
                orderable: false,
                searchable: false,
                exportable: false,
                printable: false,
                className: 'text-right',
                render: null,
                responsivePriority:2
            },

        ];
       modal = 'create-asignado';
       table = $('#modulo-table').DataTable({
            responsive: false
        });
            

       table.on('click', '.edit', function () {
            
            var validateForm = $('#form-create-relacion');
            validateForm[0].reset();
            $('.progress').hide();
            $('#btn_cancel_create').removeAttr('disabled');
            $('#btn_create').removeAttr('disabled');
          
            $('#i_pk_id').val($(this).data('id'));

            $('#i_usuario').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('idnombre')).trigger('change');
            $('#i_usuario_financiero').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('idnombrefinan')).trigger('change');

            $('#i_grados').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('idgrado')).trigger('change');

            $('#i_year').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('idyear')).trigger('change');

            $('#i_estado').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('estado')).trigger('change');

            $('#i_name').text({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('idname')).trigger('change');

            $('#i_tipo').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('idtipo')).trigger('change');

            $('#i_number').text({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('idnumber')).trigger('change');

            $('#i_entrevista').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('identre')).trigger('change');

            $('#create-asignado').modal('show');
            
            var sendAjax = function () {
                var dataRequest = function () {
                    var route, type;
                    route = '{{ route('crear_vincular_matricula') }}';
                    type = 'POST';
                   
                    var data = new FormData(document.getElementById('form-create-relacion'));
                    data.append('_method', 'PUT')
                    data.append("i_pk_id", $('#i_pk_id').val());
                    data.append("i_usuario", $('#i_usuario').val());
                    data.append("i_usuario_financiero", $('#i_usuario_financiero').val());
                    data.append("i_grados", $('#i_grados').val());
                    data.append("i_year", $('#i_year').val());
                    data.append("vc_codigo_matricula", $('#vc_codigo_matricula').val());
                    data.append("i_estado", $('#i_estado').val());
                    data.append("i_name", $('#i_name').val());
                    data.append("i_tipo", $('#i_tipo').val());
                    data.append("i_number", $('#i_number').val());
                    
                    $('#btn_cancel_create').attr('disabled', 'disabled');
                    $('#btn_create').attr('disabled', 'disabled');
                    var table = $('#modulo-table');
                    var modal = 'create-asignado';
                    var tableRoute = "{{ route('table_vinculacion_matricula', ':anualizacion') }}";
                    tableRoute = tableRoute.replace(':anualizacion',  $('#i_year').val());
                    $('.progress').show();
                    ajaxRequest.init(route, type, data, modal, validateForm, table, tableRoute, true);
                }
                return {
                    init: function () {
                        dataRequest();
                    }
                }
            }();
            FormValidationMd.init(validateForm, validateRules, validateMessage, sendAjax);
        });

       //Create a record
        $('#btn_create').unbind('click').click(function (e) {
            e.preventDefault();
            
            var validateForm = $('#form-create-relacion');
            FormValidationMd.init(validateForm, validateRules, false, false);
            
            if(validateForm.valid()) {
                $('.progress').show();
                $('#btn_cancel_create').attr('disabled', 'disabled');
                $('#btn_create').attr('disabled', 'disabled');
                var route, type;
                route = '{{ route('crear_vincular_matricula') }}';
                type = 'POST';
                var data = new FormData(document.getElementById('form-create-relacion'));

                data.append("i_pk_id", $('#i_pk_id').val());
                data.append("i_usuario", $('#i_usuario').val());
                data.append("i_usuario_financiero", $('#i_usuario_financiero').val());
                data.append("i_grados", $('#i_grados').val());
                data.append("i_year", $('#i_year').val());
                data.append("i_estado", $('#i_estado').val());
                data.append("i_name", $('#i_name').val());
                data.append("i_tipo", $('#i_tipo').val());
                data.append("i_number", $('#i_number').val());

                var form = $('#form-create-relacion');
                var table = $('#modulo-table');

                var tableRoute = "{{ route('table_vinculacion_matricula', ':anualizacion') }}";
                tableRoute = tableRoute.replace(':anualizacion',  $('#i_year').val());

                ajaxRequest.init(route, type, data, modal, form, table, tableRoute, true);
                $('#btn_cancel_create').removeAttr("disabled");
                $('#btn_create').removeAttr("disabled");
                $('.progress').hide();
            }
        });

        $('.btn_anualizacion').unbind('click').click(function (e) {
            
            url = "{{ route('table_vinculacion_matricula', ':anualizacion') }}";
            url = url.replace(':anualizacion', $(this).val());

            $('#tit_anualizacion').html($(this).val());
            $('#stit_anualizacion').html("ANUALIZACIÓN");
            
            if ( $.fn.dataTable.isDataTable( '#modulo-table' ) ) {
                table = $('#modulo-table').DataTable().clear().destroy();
                table = $('#modulo-table');
            }
            

            dataTableServer.init(table, url, columns, modal);
            e.preventDefault();

        });

        $(document).on('keyup', '.mayuscula', function() {
            $(this).val($(this).val().toUpperCase());
        });
    });
</script>
@endpush