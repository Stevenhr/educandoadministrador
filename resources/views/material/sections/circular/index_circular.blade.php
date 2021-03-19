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
                                    <input type="hidden"  id="id" name="id" value="0">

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
                                                        <input type="radio" name="rad_todos" class="icheck" value="4"> Docentes </label>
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
                                         <div id="cancelarEdit" class="col-md-12 form-group form-md-line-input has-success">
                                        <button type="button" class="btn btn-block red">Cancelar Edicion</button>
                                    </div>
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

        {{-- Modal Mostrar Circular --}}
        @component('themes.bootstrap.components.modal-large', 
            [
                'id' => 'modal-visualizador-circular',
                'title' => 'Visualización de circular',
                'class'=>'modalParametro',
                'icon'=>'icon-settings font-green-haze'
            ])
            @slot('body') 

                <div align ="center">
                    <img width="50%" height="100%" src="" id="myImage"/>
                </div>
                        
            @endslot 
            @slot('footer')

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

@push('functions')
<script>
    $(document).ready(function() {
     $('#cancelarEdit').hide(250);
    cargarCards();
    
    $('#clickmewow').click(function()
    {
        $('#radio1003').attr('checked', 'checked');
    });


    $('#cancelarEdit').click(function()
    {
        limpiar();

    });


    $('#buscar').on('submit', function (e) {
        e.preventDefault();

        var formData = new FormData(this);
        if($('#id').val() === "0"){

           $.ajax({
            url: '{{ route('crear_circular') }}',
            method: 'post',
            data: formData,
            processData: false,
            contentType: false
        }).done(function (data) {
            if (data.success){
                swal("Buen trabajo!", "Circular creada con éxito!", "success");
                
            }
            else{
                swal("Error!", "La circular no se creo correctamente!", "error")
            }
            limpiar()
        }).fail(function () {
            swal("Error!", "Error en la carga, intente con otra imagen", "error")
        }); 
        }else{
            editar(formData);
        }
        
                     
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

      function limpiar(){
             cargarCards();
             document.getElementById('buscar').reset();
             $('#id').val("0").trigger('change');
             $('#cancelarEdit').hide(250);
             

      }
     function editar(formData) {

       $.ajax({
            url: '{{ route('actualizar_circular') }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false
        }).done(function (data) {
            if (data.success){
                swal("Buen trabajo!", "Circular Editada con éxito!", "success");
                
            }
            else{
                swal("Error!", "La circular no se edito correctamente!", "error")
            }
            limpiar();
            
        });
    }

        
    $(document).on('click','.zoom_imagen',function(e){ 
        e.preventDefault();
                var img = $(this).data('img');
                var myImage = document.getElementById('myImage');
                console.log(myImage);
                myImage.src = img;
        $('#modal-visualizador-circular').modal('show');

    });

    $(document).on('click','#eliminar',function(e){ 
        e.preventDefault();
        var idEliminar = $(this).data('boton');
        swal({
                    title: "¿Seguro de eliminar esta circular?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#E11414",
                    confirmButtonCancel: "#2AE114",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Eliminar"
                }, function (isConfirm) {
                    if (isConfirm) {
                        $.get(
                            "{{ url('/circular/eliminarCircular') }}"+'/' + idEliminar
                        ).done(function (data) {

                                       swal({
                                        title:  data.title,
                                        text: data.message ,
                                        buttonsStyling: false,
                                        confirmButtonClass: "btn btn-success",
                                        type: data.type,
                                        });

                                        limpiar();

                        });
                    }
                });
    
      

    });
   
    $(document).on('click','#editar',function(e){ 
        e.preventDefault();
        var idEditar = $(this).data('boton');
        

                $.get(
                    "{{ url('circular/obtenerCircularModificar') }}" + '/' + idEditar
                ).done(function (data) {
                    $('#id').val(data.i_pk_id).trigger('change');
                    $('#vc_titulo').val(data.vc_titulo).trigger('change');
                    $('#vc_descripcion').val(data.vc_descripcion).trigger('change');
                    $('#rad_todos').val(data.i_vista).trigger('change');
                    $("input[name=rad_todos]"+"[value="+data.i_vista+"]").prop("checked",true);
                    swal("Datos cargados", "Los datos fueron cargados para su edicion ", "info");
                    $('#cancelarEdit').show(250);

                });

    });

 
    


    


});
</script>
@endpush