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

@section('page-title', 'Creación trabajos')

@section('content')
<div class="col-xs-12">
    <div class="portlet light " id="main" data-url="{{URL::to('/')}}">
     <div class="portlet-title">
        <div class="caption font-red-sunglo">
            <span class="caption-subject bold uppercase"> Crear trabajo</span>
        </div>
    </div>
     <div class="portlet-body form">
     {!! Form::open(['role' => 'form', 'id' => 'form-trabajo', 'novalidate' => 'novalidate', 'method' => 'POST', 'enctype'=>'multipart/form-data', 'url' => route('guardar_trabajo') ]) !!} 
<div class="form-body">

                <div class="row">
                 
                
                    <div class="col-md-6">
                        <div class="form-group form-md-line-input has-success"> 
                            
                            <div class="input-icon">
                                <label for="form_control_1">Tema</label>
                            {!!Form::text('vc_tema', null,[
                                'class'=>'form-control',
                                'id'=>'vc_tema', 
                                 'required'=>'true', 
                                'placeholder'=>'Escriba el tema'])!!}
                                <span class="help-block"></span> 
                                <span class="help-block" id="error-vc_tema"></span>
                                <i class="fa fa-file-text-o"></i>
                            </div>
                        </div>
                    </div>

                    

                  
                    <div class="col-md-3">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Módulo</label>

                            {!!Form::select('i_modulo',$modulos,null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_modulo',            
                                'data-size'=>"5",
                                'data-actions-box'=>'true',                    
                                'required'=>'true',
                                'placeholder'=>'Seleccione el módulo'])!!}
                                <span class="help-block"></span> 
                        </div>
                    </div>


                    <div class="col-md-12">
                        <div class="form-group form-md-line-input has-success"> 
                            
                            <div class="input-icon">
                                <label for="form_control_1">Subtema</label>
                            {!!Form::text('vc_titulo', null,[
                                'class'=>'form-control',
                                'id'=>'vc_titulo', 
                                 'required'=>'true', 
                                'placeholder'=>'Escriba el titulo'])!!}
                                <span class="help-block"></span> 
                                <span class="help-block" id="error-vc_titulo"></span>
                                <i class="fa fa-file-text-o"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Mecanismo de evaluación</label>

                            {!!Form::textarea('tx_descripcion', null, ['class'=>'form-control','name'=>'tx_descripcion','rows' => 4, 'title'=>'Registre la descripción '])!!}  
                            <span class="help-block"></span> 
                        </div>
                    </div>


                    <div class="col-md-6">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Saber</label>

                            {!!Form::select('i_fk_id_tipo',$tipo_trabajo,null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_fk_id_tipo',                                
                                'required'=>'true',
                                'data-size'=>"5",
                                'data-actions-box'=>'true',
                                'placeholder'=>'Seleccione el tipo'])!!}
                                <span class="help-block"></span> 
                        </div>
                    </div>


                    <div class="col-md-2">
                        <div class="form-group form-md-line-input has-success"> 
                            <div class="input-icon">
                                <br>
                                    <div class="md-checkbox-list">
                                        <div class="md-checkbox">
                                            <input type="checkbox" id="checkbox1" name="evidencia" class="md-check" checked>
                                            <label for="checkbox1">
                                                <span></span>
                                                <span class="check"></span>
                                                <span class="box"></span> Evidencia </label>
                                                
                                        </div>
                                    
                                    </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            
                            <div class="input-icon">
                                <br>
                                <label for="form_control_1">Fecha Entrega</label>
                                
                                {!!Form::text('dt_fecha_entrega', null,[
                                'class'=>'form-control datepicker',
                                'readonly'=>'readonly',
                                 'required'=>'true', 
                                'placeholder'=>'Fecha de entrega'])!!}

                                <span class="help-block"></span> 
                                <i class="fa fa-file-text-o"></i>
                            </div>
                        </div>
                    </div>

                   


                    <div class="col-md-12">
                       
                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                <div class="input-group input-large">
                                    <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                        <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                        <span class="fileinput-filename"> </span>
                                    </div>
                                            <span class="input-group-addon btn default btn-file">
                                                <span class="fileinput-new"> Seleccionar archivo </span>
                                                <span class="fileinput-exists"> Cambiar </span>
                                                <input type="file" name="documento"  accept=".pdf"> 
                                            </span>
                                            <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> Eliminar </a>                                 
                                </div>         
                            </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group form-md-line-input has-success"> 
                            <div class="input-icon">
                                <br>
                                    <div class="md-checkbox-list">
                                        <div class="md-checkbox">
                                            <input type="checkbox" id="nivelacion" name="nivelacion" class="md-check" value="0" >
                                            <label for="nivelacion">
                                                <span></span>
                                                <span class="check"></span>
                                                <span class="box"></span> Nivelación</label>
                                        </div>
                                    
                                    </div>
                            </div>
                        </div>
                    </div>

                    <div id="selector_estudiantes" class="col-md-10">
                        <input type="hidden" id="id_grupo_temp" name="id_grupo_temp" value="0">
                        <input type="hidden" id="id_asignatura_temp" name="id_asignatura_temp" value="0">

                            <div class="form-group form-md-line-input has-success"> 
                                <label for="form_control_1">Estudiantes para nivelación</label>
                                     {!!Form::select('estudiantes[]',[],null,[
                                         'class'=>'selectpicker form-control',
                                         'data-live-search'=>'true',
                                         'id'=>'estudiantes', 
                                         'title'=>'Seleccione los estudiantes',                               
                                         'data-live-search'=>'true',
                                         'required'=>'true',
                                         'multiple'=>'true',
                                                    ])!!}
                            </div>
                        
                    </div>


                </div>
                
               
                <div class="row">
                    <input type="hidden" class="form-control" value="0" name="i_id_trabajo"       id ="i_id_trabajo">
                    <input type="hidden" class="form-control" value="0" name="form_id_grupo"      id ="form_id_grupo">
                    <input type="hidden" class="form-control" value="0" name="form_id_asignatura" id ="form_id_asignatura">
        
                    <div class="col-md-12 form-group form-md-line-input has-success">
                        <div class="form-actions noborder">
                            {{ Form::submit('Guardar', [
                                'class' => 'btn btn-block green', 
                                'id' => 'crear-concepto']) }}
                        </div>
                    </div>
                </div>   

    </div>

    {!! Form::close() !!} 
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
@endpush

@push('functions')
<script>
    $(document).ready(function () {
        $('#form-trabajo').submit(function (event) {
            event.preventDefault(); // Evita que el formulario se envíe de forma predeterminada

            $.ajax({
                type: "POST",
                url: "{{ route('guardar_trabajo') }}",
                data: $(this).serialize(),
                success: function (response) {
                    if (response.status === 'error') {
                        // Muestra los mensajes de error al lado de cada campo
                        var errors = response.errors;
                        $.each(errors, function (field, message) {
                            // Agrega el mensaje de error al elemento HTML correspondiente
                            $('#' + field).siblings('.help-block').html(message);
                            $('#' + field).closest('.form-group').addClass('has-error');
                        });
                    } else {
                        // Éxito, puedes hacer algo si es necesario
                    }
                },
                error: function (xhr, status, error) {
                    // Maneja el error de la solicitud AJAX
                    console.error(error);
                }
            });
        });
    });
</script>
@endpush