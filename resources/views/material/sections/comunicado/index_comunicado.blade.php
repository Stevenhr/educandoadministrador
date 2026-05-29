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

    <link href="http://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css" />

    <link href="{{ asset('assets/global/plugins/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/simple-line-icons/simple-line-icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/bootstrap-switch/css/bootstrap-switch.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- END GLOBAL MANDATORY STYLES -->
    <!-- BEGIN PAGE LEVEL PLUGINS -->
    <link href="{{ asset('assets/global/plugins/bootstrap-wysihtml5/bootstrap-wysihtml5.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/bootstrap-markdown/css/bootstrap-markdown.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/bootstrap-summernote/summernote.css') }}" rel="stylesheet" type="text/css" />
    <!-- END PAGE LEVEL PLUGINS -->
    <!-- BEGIN THEME GLOBAL STYLES -->
    <link href="{{ asset('assets/global/css/components.min.css') }}" rel="stylesheet" id="style_components" type="text/css" />
    <link href="{{ asset('assets/global/css/plugins.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- END THEME GLOBAL STYLES -->

@endpush

@section('page-title', 'Comunicados')

@section('content')
    <div class="col-md-12">
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Comunicados', 'color' => 'purple'])
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                        {{ Form::open(['role' => 'form','id' => 'buscar', 'class'=> 'm-portlet', 'method' => 'POST', 'files' => true]) }}           
                            <div class="form-body">
                                @if($vigencia != NULL)
                                    
                                    <input type="hidden"  id="docente" name="docente" value="{{$docente}}">
                                    <input type="hidden"  id="vigencia" name="vigencia" value="{{$vigencia}}">
                                    <input type="hidden"  id="remitente" name="remitente" value="{{$remitente}}">

                                    <div class="col-md-12">
                                        <div class="form-group form-md-line-input has-success">
                                            <label class="mdb-main-label">Dirigido A (*)</label>
                                            <select name="i_direccion" id="i_direccion" class="selectpicker form-control" data-live-search="true" title="Seleccione un atributo" required>                          
                                                <option value="1">Docentes</option>                        
                                                <option value="2">Acudientes</option>                        
                                            </select>  
                                        </div>
                                    </div>

                                    <div class="col-md-12" id="div_docente">
                                        <div class="form-group form-md-line-input has-info"> 
                                            <label for="form_control_1">Docente (*)</label>
                                            {!!Form::select('docenteRec',$docentes,null,[
                                                'class'=>'selectpicker form-control',
                                                'data-live-search'=>'true',
                                                'id'=>'docenteRec', 
                                                'title'=>'Seleccione un docente.',                               
                                                'data-live-search'=>'true',
                                                'multiple'=>'multiple',
                                                'multiple data-actions-box'=>'true',
                                            ])!!}
                                        </div>
                                    </div>

                                    <div class="row" style="margin-top: 5px;">
                                        <div class="col-md-4" id="div_grupo">
                                            <div class="form-group form-md-line-input has-info"> 
                                                <label for="form_control_1">Grupo (*)</label>
                                                {!!Form::select('grupo',$grupos,null,[
                                                    'class'=>'selectpicker form-control',
                                                    'data-live-search'=>'true',
                                                    'id'=>'grupo', 
                                                    'title'=>'Seleccione un grupo.',                               
                                                    'data-live-search'=>'true',
                                                ])!!}
                                            </div>
                                        </div>

                                        <div class="col-md-8" id="div_estudiante">
                                            <div class="form-group form-md-line-input has-info"> 
                                                <label for="form_control_1">Estudiante (*)</label>
                                                {!!Form::select('estudiante',[],null,[
                                                    'class'=>'selectpicker form-control',
                                                    'data-live-search'=>'true',
                                                    'id'=>'estudiante', 
                                                    'title'=>'Seleccione un estudiante.',                               
                                                    'data-live-search'=>'true',
                                                    'multiple'=>'multiple',
                                                    'multiple data-actions-box'=>'true',
                                                ])!!}
                                            </div>
                                        </div>
                                    </div>

                                        <div class="row" style="margin-top: 18px;">
                                            <div class="col-md-12">
                                                <div class="portlet light bordered" style="border-top: 3px solid #8E44AD; border-radius: 4px; margin-bottom: 0;">
                                                    <div class="portlet-title" style="padding: 12px 20px;">
                                                        <div class="caption">
                                                            <i class="fa fa-pencil-square-o font-purple"></i>
                                                            <span class="caption-subject font-purple sbold uppercase">Nuevo comunicado</span>
                                                        </div>
                                                    </div>
                                                    <div class="portlet-body" style="padding: 20px 25px 10px;">
                                                        <form action="#" class="form-horizontal">

                                                            {{-- Fila: Tipo + Título --}}
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label class="control-label">Tipo <span class="text-danger">*</span></label>
                                                                        <select name="vc_tipo" id="vc_tipo" class="selectpicker form-control" required>
                                                                            <option value="1">Comunicado</option>
                                                                            <option value="2">Adélántate</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <div class="form-group">
                                                                        <label class="control-label">Título</label>
                                                                        <input type="text" class="form-control" id="vc_titulo" name="vc_titulo"
                                                                               placeholder="Ej: Reunión de padres de familia">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- Fila: Mensaje --}}
                                                            <div class="row" style="margin-top: 5px;">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label class="control-label">Mensaje <span class="text-danger">*</span></label>
                                                                        <textarea class="wysihtml5 form-control" id="vc_comunicado" rows="5"></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- Fila: Adjunto --}}
                                                            <div class="row" style="margin-top: 5px;">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label class="control-label">
                                                                            <i class="fa fa-paperclip"></i> Archivo adjunto
                                                                            <small class="text-muted">(opcional)</small>
                                                                        </label>
                                                                        <div style="margin-top: 6px;">
                                                                            <input type="file" id="vc_adjunto" name="vc_adjunto">
                                                                        </div>
                                                                        <p class="help-block" style="font-size: 11px; margin-top: 4px;">
                                                                            Formatos: PDF, DOC, DOCX, JPG, PNG &mdash; máx. 5 MB
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- Acciones --}}
                                                            <div class="row" style="padding-top: 14px; border-top: 1px solid #f0f0f0; margin-top: 4px;">
                                                                <div class="col-md-12">
                                                                    <button type="submit" class="btn btn-success">
                                                                        <i class="fa fa-paper-plane-o"></i> Enviar comunicado
                                                                    </button>
                                                                    <button type="button" class="btn btn-default" style="margin-left: 6px;">
                                                                        <i class="fa fa-times"></i> Cancelar
                                                                    </button>
                                                                </div>
                                                            </div>

                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="timeline" style="display:none;"></div>

                                    </div>
                                @else
                                    <h4>Lo sentimos, no cuenta con el perfil Docente para poder gestionar comunicados</h4>
                                @endif
                            
                                
                            </div>

                        {{ Form::close() }}
                    </form>

                    <div class="row" style="margin-top: 30px;">
                        <div class="col-md-12">
                            <div class="portlet light bordered">
                                <div class="portlet-title">
                                    <div class="caption">
                                        <i class="icon-bubbles font-dark"></i>
                                        <span class="caption-subject font-dark sbold uppercase">Mis comunicados</span>
                                    </div>
                                </div>
                                <div class="portlet-body">
                                    @include('material.sections.comunicado.form.listado_comunicados')
                                </div>
                            </div>
                        </div>
                    </div>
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

    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/locales/bootstrap-datepicker.es.min.js') }}" type="text/javascript"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>

    <script src="{{ asset('assets/global/plugins/bootstrap-wysihtml5/wysihtml5-0.3.0.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-wysihtml5/bootstrap-wysihtml5.js') }}" type="text/javascript"></script>

    <!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="{{ asset('assets/global/plugins/bootstrap-markdown/lib/markdown.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-markdown/js/bootstrap-markdown.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-summernote/summernote.min.js') }}" type="text/javascript"></script>
    
    <!-- END PAGE LEVEL PLUGINS -->
    <!-- BEGIN THEME GLOBAL SCRIPTS -->
    <script src="{{ asset('assets/global/scripts/app.min.js') }}" type="text/javascript"></script>
    <!-- END THEME GLOBAL SCRIPTS -->
    <!-- BEGIN PAGE LEVEL SCRIPTS -->
    <script src="{{ asset('assets/pages/scripts/components-editors.min.js') }}" type="text/javascript"></script>
    <!-- END PAGE LEVEL SCRIPTS -->
    <!-- BEGIN THEME LAYOUT SCRIPTS -->
    <script src="{{ asset('assets/layouts/layout/scripts/demo.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/layouts/global/scripts/quick-sidebar.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/layouts/global/scripts/quick-nav.min.js') }}" type="text/javascript"></script>
    <!-- END THEME LAYOUT SCRIPTS -->
    

@endpush


@push('functions')
<script>
    $(document).ready(function() {
        $('#div_docente').hide(500);
        $('#div_grupo').hide(500);
        $('#div_estudiante').hide(500);

        $('#clickmewow').click(function()
        {
            $('#radio1003').attr('checked', 'checked');
        });

        @if (session('message')) 
        swal({
            title: "{{ session('title') }}",
            text: "{{ session('message') }}",
            buttonsStyling: false,
            confirmButtonClass: "btn btn-success",
            type: "{{ session('type') }}",
        });
    @endif

    $(document).on("change", "#i_direccion", function(event) {
        var val_remit = $("#i_direccion").val();
        
        if (val_remit == 1) {
            $('#div_docente').show(1000);
            $('#div_grupo').hide(1000);
            $('#div_estudiante').hide(1000);
        }else{
            $('#div_grupo').show(1000);
            $('#div_estudiante').show(1000);
            $('#div_docente').hide(1000);
        }      

});

    $(document).on("change", "#grupo", function(event) {

        var datos = {
        'val_grupo' : $("#grupo").val(),
        };
        $.post(
            '{{ route('api_estudiantes') }}',
            datos,
            function(data)
            {  
                $options = '';
                $.each(data.usuarios, function(index, dato) {
                    $options += '<option value="' + dato.id + '">' + dato.FullApellidos + '</option>';
                });

                $("#estudiante").html($options);
                $(".selectpicker").selectpicker('refresh');  

            }            
        );        

    });

    $('#buscar').on('submit', function (e) {
        e.preventDefault();

        var formData = new FormData();
        formData.append('vigencia', $("#vigencia").val());
        formData.append('docente',  $("#docente").val());
        formData.append('grupo',    $("#grupo").val());
        formData.append('comunicado', $("#vc_comunicado").val());
        formData.append('remitente',  $("#remitente").val());
        formData.append('vc_tipo',    $("#vc_tipo").val());
        formData.append('vc_titulo',  $("#vc_titulo").val());

        $.each($("#estudiante").val() || [], function(i, val) {
            formData.append('estudiante[]', val);
        });
        $.each($("#docenteRec").val() || [], function(i, val) {
            formData.append('docente_rece[]', val);
        });

        var adjunto = $("#vc_adjunto")[0].files[0];
        if (adjunto) {
            formData.append('vc_adjunto', adjunto);
        }

        $.ajax({
            url: '{{ route('crear_comunicado') }}',
            type: 'POST',
            data: formData,
            dataType: "json",
            processData: false,
            contentType: false,
            success: function (data) {
                swal("Buen trabajo!", "Mensaje enviado con éxito!", "success");
                $('#timeline').html(data.html);
            }
        });
    });

    $(document).on("change", "#estudiante", function(event) {
        
        var grupo = $("#grupo").val();
        var estudiante = $("#estudiante").val();
        var comunicado = $("#vc_comunicado").val();
        var vigencia = $("#vigencia").val();
        var docente = $("#docente").val();
        var remitente = $("#remitente").val();

        var datos = {
            'vigencia':vigencia, 
            'docente':docente, 
            'grupo':grupo,
            'estudiante':estudiante,
            'comunicado':comunicado,
            'remitente':remitente,
        };
        $.post(
            '{{ route('mostrar_comunicado') }}',
            datos,
            function(data)
            {  
                $('#timeline').html(data.html);
            }            
        );        

    });

    $('.datepicker').datepicker();

    $(document).on("change", "#docenteRec", function(event) {
        
        var grupo = $("#grupo").val();
        var estudiante = $("#estudiante").val();
        var comunicado = $("#vc_comunicado").val();
        var vigencia = $("#vigencia").val();
        var docente = $("#docente").val();
        var remitente = $("#remitente").val();
        var docente_rece = $("#docenteRec").val();

        var datos = {
            'vigencia':vigencia, 
            'docente':docente, 
            'grupo':grupo,
            'estudiante':estudiante,
            'comunicado':comunicado,
            'remitente':remitente,
            'docente_rece':docente_rece,
        };
        $.post(
            '{{ route('mostrar_comunicado') }}',
            datos,
            function(data)
            {  
                $('#timeline').html(data.html);
            }            
        );        

    });

    $(document).on('click', '.eliminar-comunicado', function(e) {
        e.preventDefault();
        var idEliminar = $(this).data('id');

        swal({
            title: "¿Seguro de eliminar este comunicado?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#E11414",
            cancelButtonText: "Cancelar",
            confirmButtonText: "Eliminar"
        }, function(isConfirm) {
            if (isConfirm) {
                $.get("{{ url('/comunicado/eliminarComunicado') }}/" + idEliminar)
                    .done(function(data) {
                        swal({
                            title: data.title,
                            text: data.message,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                        }, function() {
                            if (data.type === 'success') {
                                location.reload();
                            }
                        });
                    });
            }
        });
    });

    $(document).on('click', '.editar-comunicado', function(e) {
        e.preventDefault();
        var idEditar = $(this).data('id');

        $('.editar-comunicado-panel').hide();
        $('#editar-comunicado-' + idEditar).show(300);
    });

    $(document).on('click', '.cancelar-edicion-comunicado', function(e) {
        e.preventDefault();
        var idEditar = $(this).data('id');

        $('#editar-comunicado-' + idEditar).hide(300);
    });

    $(document).on('click', '.guardar-comunicado', function(e) {
        e.preventDefault();
        var idEditar = $(this).data('id');
        var panel = $('#editar-comunicado-' + idEditar);
        var comunicado = panel.find('.editar-comunicado-texto').val();

        if (!comunicado || $.trim(comunicado) === '') {
            swal("Error", "El comunicado no puede estar vacio", "error");
            return;
        }

        $.post("{{ url('/comunicado/actualizarComunicado') }}/" + idEditar, {
            '_token': "{{ csrf_token() }}",
            'comunicado': comunicado
        }).done(function(data) {
            swal({
                title: data.title,
                text: data.message,
                buttonsStyling: false,
                confirmButtonClass: "btn btn-success",
                type: data.type,
            }, function() {
                if (data.type === 'success') {
                    location.reload();
                }
            });
        }).fail(function(xhr) {
            var mensaje = "No fue posible actualizar el comunicado";

            if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
                mensaje = xhr.responseJSON.message;
            }

            swal("Error", mensaje, "error");
        });
    });
       
});
</script>
@endpush