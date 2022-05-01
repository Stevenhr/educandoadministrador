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

    <link href="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css') }}" rel="stylesheet" type="text/css" />

@endpush

@section('page-title', 'Actividades Académicas')

@section('content')
    <div class="col-md-12">

        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Actividades Académicas', 'color' => 'purple'])

            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    {{ Form::open(['class' => 'horizontal-form', 'id' => 'id_form_desarrollo', 'method' => 'POST', 'enctype'=>'multipart/form-data']) }}
                            <div class="form-body">

                                <input type="hidden" name="id_docente" value="{{ $docente }}">

                                    <div class="row">

                                        <div class="col-md-6">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <label for="form_control_1">Fecha (*)</label>
                                                {!!Form::date('fecha', null,[
                                                    'class'=>'form-control',
                                                    'id'=>'fecha', 
                                                    'required'=>'true', 
                                                    'placeholder'=>'Seleccione la fecha'])!!}
                                                    <span class="help-block"></span> 
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <label for="form_control_1">Grupo (*)</label>
                                                {!!Form::select('grupo',$grupos,null,[
                                                    'class'=>'selectpicker form-control',
                                                    'data-live-search'=>'true',
                                                    'id'=>'grupo', 
                                                    'title'=>'Seleccione un grupo.',                               
                                                    'data-live-search'=>'true',
                                                    'required'=>'true',    
                                                ])!!}
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <label for="form_control_1">Descripción</label>
                                                {!!Form::textarea('descripcion',null,
                                                [
                                                    'class'=>'form-control',
                                                    'id'=>'descripcion', 
                                                    'required'=>'true', 
                                                    'row'=>'2',
                                                    'style'=> 'margin: 0px 46.5px 0px 0px; width: 730px; height: 126px;',   
                                                ])!!}
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="control-label col-md-5">Cargar evidencia en formato PDF (*)</label>
                                                <div class="col-md-6">
                                                    <div class="fileinput fileinput-new" data-provides="fileinput">
                                                        <div class="input-group input-large">
                                                            <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                                                <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                                                <span class="fileinput-filename"> </span>
                                                            </div>
                                                            <span class="input-group-addon btn default btn-file">
                                                                <span class="fileinput-new"> Seleccione el archivo </span>
                                                                <span class="fileinput-exists"> Cambiar </span>
                                                                <input type="file" name="evidencia" id="evidencia" accept=".pdf"> </span>
                                                            <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> <Em>Eliminar</Em> </a>
                                                        </div>
                                                        <br>
                                                        <br>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    <div class="row">
                                        
                                        <div class="col-md-12 form-group form-md-line-input has-success">
                                            <div class="form-actions noborder">
                                                {{ Form::submit('Guardar', [
                                                    'class' => 'btn btn-block green', 
                                                    'id' => 'guardar']) }}
                                            </div>
                                        </div>
                                    </div>   

                                    </div>
                            </div>

                            {{ Form::close() }}
                        
                    </form>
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
    <script src="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js') }}" type="text/javascript"></script>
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
    
    $('#id_form_desarrollo').on('submit', function (e) {

        e.preventDefault();
        
        if ($("#evidencia").val() === "") {
            swal("Alerta", "Campos Vacíos, debe completar la información requerida.", "warning");
            return false;
        }

        var formData = new FormData(document.getElementById('id_form_desarrollo'));

        $.ajax({
            url: '{{ route('create_desarrollo') }}',
            type: 'POST',
            data: formData,
            contentType: false,
            cache: false,
            processData: false,
            dataType: "json",
            success: function (data) {
                if (data.type == 'error') {
                    swal({
                        title:  data.title,
                        text: data.message ,
                        buttonsStyling: false,
                        confirmButtonClass: "btn btn-success",
                        type: data.type,
                    });
                }else{
                    swal("Buen trabajo!", "registro éxitoso!", "success")
                }
            }
        });
        $("#fecha").val(' ');
        $("#grupo").val(' ');
        $("#descripcion").val(' ');
        $("#evidencia").val(' ');
    });

           

});
</script>
@endpush