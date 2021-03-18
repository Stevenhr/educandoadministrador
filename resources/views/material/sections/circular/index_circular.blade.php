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

    <link href="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css') }}" rel="stylesheet" type="text/css">

    <link href="{{ asset('assets/global/plugins/icheck/skins/all.css') }}" rel="stylesheet" type="text/css">
        

@endpush

@section('page-title', 'Circulares')

@section('content')
    <div class="col-md-12">
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Gestión de Circulares', 'color' => 'purple'])
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                        {{ Form::open(['role' => 'form','id' => 'buscar', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}           
                            <div class="form-body">   
                                <div class="row">
                                    <input type="hidden"  id="user" name="user" value="{{$user}}">

                                    <div class="col-md-12">
                                        <div class="form-group form-md-line-input has-success"> 
                                            <div class="input-icon">
                                            <label for="form_control_1">Titulo</label>
                                            {!!Form::text('vc_titulo', null,[
                                            'class'=>'form-control',
                                            'id'=>'vc_titulo', 
                                            'required'=>'true', 
                                            'placeholder'=>'Escriba el titulo'])!!}
                                            <span class="help-block"></span> 
                                            <i class="fa fa-file-text-o"></i>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-12">
                                        <div class="form-group form-md-line-input has-success"> 
                                            <div class="input-icon">
                                            <label for="form_control_1">Descripción</label>
                                            {!!Form::textarea('vc_descripcion', null,[
                                            'class'=>'form-control',
                                            'id'=>'vc_descripcion', 
                                            'required'=>'true', 
                                            'placeholder'=>'Escriba la descripción'])!!}
                                            <span class="help-block"></span> 
                                            <i class="fa fa-file-text-o"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="control-label col-md-3">Cargar circular</label>
                                            <div class="col-md-3">
                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                    <div class="input-group input-large">
                                                        <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                                            <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                                            <span class="fileinput-filename"> </span>
                                                        </div>
                                                        <span class="input-group-addon btn default btn-file">
                                                            <span class="fileinput-new"> Seleccione el archivo </span>
                                                            <span class="fileinput-exists"> Cambiar </span>
                                                            <input type="file" name="circular" accept=".gif,.jpg,.jpeg,.png"> </span>
                                                        <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> <Em>Eliminar</Em> </a>
                                                    </div>
                                                    <br>
                                                    <br>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2"></div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="icheck-inline" id="radios">
                                                    <label>
                                                        <input type="radio" name="rad_todos" class="icheck" value="1"> Todos </label>
                                                    <label>
                                                        <input type="radio" name="rad_todos" class="icheck" value="2"> Acudientes </label>
                                                    <label>
                                                        <input type="radio" name="rad_todos" class="icheck" value="3"> Estudiantes </label>
                                                    <label>
                                                        <input type="radio" name="rad_todos" class="icheck" value="2"> Docentes </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3"></div>

                                    <div class="col-md-12 form-group form-md-line-input has-success">
                                        <div class="form-actions noborder">
                                            {{ Form::submit('Guardar', [
                                                'class' => 'btn btn-block green', 
                                                'id' => 'crear-circular']) }}
                                        </div>
                                    </div>
                                
                                </div>
                            </div>
                        {{ Form::close() }}
                </div>

            
                <div id="cards">
                                                    
                </div>
            </div>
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

    <script src="{{ asset('assets/global/plugins/icheck/icheck.min.js') }}" type="text/javascript"></script>
    
@endpush


@push('functions')

@push('functions')
<script>
    $(document).ready(function() {
    
    cargarCards();
    
    $('#clickmewow').click(function()
    {
        $('#radio1003').attr('checked', 'checked');
    });

    $('#buscar').on('submit', function (e) {
        e.preventDefault();

        var formData = new FormData(this);

        $.ajax({
            url: '{{ route('crear_circular') }}',
            method: 'post',
            data: formData,
            processData: false,
            contentType: false
        }).done(function (data) {
            if (data.success)
            swal("Buen trabajo!", "Circular creada con éxito!", "success")
            else
            swal("Error!", "La circular no se creo correctamente!", "error")
        }).fail(function () {
            swal("Error!", "Error en la carga, intente con otra imagen", "error")
        });
                     
    });

    $('.datepicker').datepicker();

    function cargarCards() {

        var user = $("#user").val();

        $.ajax({

            url: '{{ route('mostrar_circular') }}',
            type: 'POST',
            data: {
                'user':user, 
            },
            dataType: "json",
            success: function (data) {
                $('#cards').html(data.html);
            }
                        
        });
    }

        
    $(document).on('click','.zoom_imagen',function(e){ 
        $('.imagen').magnificPopup({
            type: 'image',
            closeOnContentClick: true,
            mainClass: 'mfp-img-mobile',
            image: {
                verticalFit: true
            }
	    });
    });

});
</script>
@endpush