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
            {{-- Datatable --}}
            @component('themes.bootstrap.components.datatable', ['id' => 'modulo-table'])
                @slot('columns', ['#', 'Acudiente', 'Grado','Año','Codigo Matricula', 'Estado', 'Acciones'])
            @endcomponent

            {{-- Modal Crear --}}
            @component('themes.bootstrap.components.modal', ['id' => 'create-asignado', 'title' => 'Asignación de usuario al rubro.'])
                    @slot('body')
                    <div class="row">
                        <div class="col-md-6 col-md-offset-3">
                            {!! Form::open(['role' => 'form', 'id' => 'form-create-relacion', 'novalidate' => 'novalidate', 'method' => 'POST', 'url' => route('crear_vincular_matricula')]) !!} 

                            <div class="form-body">
                                {!! Field::hidden('id', 0, ['id' => 'i_pk_id']) !!}

                                {!! Field::select('i_usuario', $usuarios ,[ 'class'=>'form-control pmd-select2','id' => 'i_usuario','label' => 'Usuario','data-live-search'=>'true',]) !!}                          

                                {!! Field::select('i_grados', $grados ,[ 'class'=>'form-control pmd-select2','id' => 'i_grados','label' => 'Grados','data-live-search'=>'true']) !!} 

                                {!! Field::select('i_year', $years ,[ 'class'=>'form-control pmd-select2','id' => 'i_year','label' => 'Año','data-live-search'=>'true']) !!} 

                                {!! Field::select('i_estado', [0 => 'Inactivo', 1 => 'Activo', 2 => 'Eliminar'],['label' => 'Estado', 'id' => 'i_estado']) !!}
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
            'i_estado':  {  required: true }
        };
        var validateMessage = {};

        var table, url, columns, modal;

        table = $('#modulo-table');
        url = "{{ route('table_vinculacion_matricula') }}";
        columns = [

            {data: 'i_pk_id', name: 'i_pk_id'},
            {data: 'i_fk_id_user', name: 'i_fk_id_user'},
            {data: 'vc_grado', name: 'vc_grado'},
            {data: 'vc_year', name: 'vc_year'},
            {data: 'vc_codigo_matricula', name: 'vc_codigo_matricula'},
            {data: 'i_estado', name: 'i_estado'},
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
       dataTableServer.init(table, url, columns, modal);
       var table = table.DataTable(); 

       table.on('click', '.edit', function () {
            
            var validateForm = $('#form-create-relacion');
            validateForm[0].reset();
            $('.progress').hide();
            $('#btn_cancel_create').removeAttr('disabled');
            $('#btn_create').removeAttr('disabled');
            
            $('#i_pk_id').val($(this).data('id'));

            $('#i_usuario').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('iduser')).trigger('change');

            $('#i_grados').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('idrubro')).trigger('change');

            $('#i_year').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('idrubro')).trigger('change');

            $('#i_estado').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val($(this).data('estado')).trigger('change');

            $('#create-asignado').modal('show');
            

            var sendAjax = function () {
                var dataRequest = function () {
                    var route, type;
                    route = '{{ route('crear_vincular_matricula') }}';
                    type = 'POST';

                    var data = new FormData();
                    data.append('_method', 'PUT')
                    data.append("i_pk_id", $('#id').val());
                    data.append("i_tipo_gasto", $('#i_tipo_gasto').val());
                    data.append("i_componente_gasto", $('#i_componente_gasto').val());
                    data.append("vc_nombre", $('#vc_nombre').val());
                    data.append("vc_codigo", $('#vc_codigo').val());
                    data.append("i_estado", $('#i_estado').val());
                    
                    $('#btn_cancel_create').attr('disabled', 'disabled');
                    $('#btn_create').attr('disabled', 'disabled');
                    var table = $('#modulo-table');
                    var modal = 'edit-school';
                    var tableRoute = "{{ route('table_vinculacion_matricula') }}";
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
            console.log('evento click');
            var validateForm = $('#form-create-relacion');
            FormValidationMd.init(validateForm, validateRules, false, false);
            console.log(validateForm);
            if(validateForm.valid()) {
                $('.progress').show();
                $('#btn_cancel_create').attr('disabled', 'disabled');
                $('#btn_create').attr('disabled', 'disabled');
                var route, type;
                route = '{{ route('crear_vincular_matricula') }}';
                type = 'POST';
                var data = new FormData();

                data.append("i_pk_id", $('#i_pk_id').val());
                data.append("i_usuario", $('#i_usuario').val());
                data.append("i_grados", $('#i_grados').val());
                data.append("i_year", $('#i_year').val());
                data.append("i_estado", $('#i_estado').val());

                var form = $('#form-create-relacion');
                var table = $('#modulo-table');
                var tableRoute = "{{ route('table_vinculacion_matricula') }}";
                ajaxRequest.init(route, type, data, modal, form, table, tableRoute, true);
                $('#btn_cancel_create').removeAttr("disabled");
                $('#btn_create').removeAttr("disabled");
                $('.progress').hide();
            }
        });
   
    });
</script>
@endpush