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

@section('page-title', 'Gestión de Matrícula')


@section('page-description', 'gerstión entrevista')

@section('content')
    <div class="content" id="main" class="row" data-url="servicio" ></div>
    <div class="col-xs-12">
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'ESTADO DE MI ENTREVISTA'])
     
            @include('material.sections.matricula.form.miEntrevista')
   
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/i18n/defaults-*.min.js"></script>
    
@endpush


@push('functions')
<script>
jQuery(document).ready(function () {
        vURL = $('#main').data('url');
        $('.datepicker').datepicker();

        $(".datepickerY").datepicker({
            format: "yyyy",
            viewMode: "years", 
            minViewMode: "years"
        });

        $('#tbl_mis_entrevistas').DataTable();

        $('#upload_image_form').submit(function(e) {

            e.preventDefault();

            var formData = new FormData(this);

            $.ajax({
                url: vURL+'/registroImg',
                method: 'post',
                data: formData,
                processData: false,
                contentType: false
            }).done(function (data) {
                if (data.success)
                swal("Buen trabajo!", "Imagen cargada con éxito!", "success")
                else
                swal("Error!", "Imagen no se cargo con éxito!", "error")
            }).fail(function () {
                swal("Error!", "Error en la carga, intente con otra imagen", "error")
            });
        });


        $('#form-datos-personales').submit(function(e) {

            e.preventDefault();
            var ruta = ' {{ route('datosmatricula.store') }}';

            $.post(
            ruta,
            $(this).serialize(),
            function(data){
                console.log(data.errors);
                if(data.status == 'error')
				{
                    validador(data.errors);
                    swal("Error Campos Obligatorios!", "Verifique los campos vacíos en color rojo.!", "error")
					
				} 
				else 
				{
					
                    validador(data.errors);
                    swal("Buen trabajo!", "Registro de Datos del Estudiante con éxito!", "success")
                    $('#form-datos-personales  input[name="id"]').val(data.i_pk_id);
				}
        	 
            }
        );

        });


        var validador = function(data)
        {

            $('#form-datos-personales .form-group').removeClass('has-error');
            $('#form-datos-personales .form-group').addClass('has-info');
            
            for (var error in data){
            var selector = '';
                if (typeof data[error] !== 'function') {
                    switch(error)
                    {

                        case 'vc_num_documento':
                        case 'name':
                        case 'vc_primer_apellido':
                        case 'dt_fecha_nacimiento':
                        case 'vc_direccion':
                        case 'vc_barrio':
                        case 'vc_ips':
                            selector = 'input';
                        break;
                              

                        case 'i_fk_tipo_documento':
                        case 'i_fk_departamento':
                        case 'i_fk_municipio':
                        case 'i_fk_genero':
                        case 'i_fk_departamento_naci':
                        case 'i_fk_municipio_naci':
                        case 'i_fk_departamento_resi':
                        case 'i_fk_municipio_resi':
                        case 'i_fk_id_eps':
                        case 'i_fk_id_tipo_sangre':
                        case 'i_poblacion_victima':
                        case 'i_sisben':
                        case 'i_estrato':
                        case 'i_p1_alumno_madre':
                        case 'i_p2_beneficiario_madre':
                        case 'i_p2_beneficiario_vetera':
                        case 'i_p2_beneficiario_heroe':
                     
                            selector = 'select';
                        break;


                        case 'cades':
                            selector = 'radio';
                        break;
                    }
                    $('#form-datos-personales '+selector+'[name="'+error+'"]').closest('.form-group').removeClass('has-info');
                    $('#form-datos-personales '+selector+'[name="'+error+'"]').closest('.form-group').addClass('has-error');
                }
            }
        }


        $(document).on("change", "#i_fk_departamento", function(event) {

                $.get(
                    vURL + '/obtener-municipios/' + $(this).val(),
                    function(data) {
                        cargar_data(data, $('#i_fk_municipio'));
                    }
                );

        });


        $(document).on("change", "#i_fk_departamento_naci", function(event) {

            $.get(
                vURL + '/obtener-municipios/' + $(this).val(),
                function(data) {
                    cargar_data(data, $('#i_fk_municipio_naci'));
                }
            );

        });


        $(document).on("change", "#i_fk_departamento_resi", function(event) {

            $.get(
                vURL + '/obtener-municipios/' + $(this).val(),
                function(data) {
                    cargar_data(data, $('#i_fk_municipio_resi'));
                }
            );

        });


        $(document).on("change", "#i_fk_departamento_expul", function(event) {

            $.get(
                vURL + '/obtener-municipios/' + $(this).val(),
                function(data) {
                    cargar_data(data, $('#i_fk_municipio_expul'));
                }
            );

        });

        function cargar_data(data, elemento) {

  
            $options = '';
            $.each(data, function(index, dato) {
                $options += '<option value="' + dato.id + '">' + dato.text + '</option>';
            });

            $(elemento).html($options);
            $(".selectpicker").selectpicker('refresh');

        }

        var t = $('#datos_academicos').DataTable();

        $('#form-datos-academicos').submit(function(e) {
        
            e.preventDefault();
            var ruta = ' {{ route('registro_academico') }}';

                $.post(
                    ruta,
                    $(this).serialize(),
                    function(data){
                        
                        if(data.status == 'error')
                        {
                            validador2(data.errors);
                            swal("Error Campos Obligatorios!", "Verifique los campos vacíos en color rojo.!", "error")
                            
                        } 
                        else 
                        {
                            var html = '';
                            var num = 1;
                            $('#registrosAcademicos').html('');
                            $.each(data.datos, function(i, dato) {
                                html += '<tr data-row="fila' + dato['i_pk_id'] + '">' +
                                    '<th scope="row" class="text-center">' + num + '</th>' +
                                    '<td>' + dato['grados']['vc_parametro_detalle'] + '</td>' +
                                    '<td>' + dato['vc_year'] + '</td>' +
                                    '<td>' + dato['vc_institucion'] + '</td>' +
                                    '<td>' + dato['tipo_institucion']['vc_parametro_detalle'] + '</td>' +
                                    '<td><a href="javascript:;" data-funcion="eliminar" data-rel="' + dato['i_pk_id'] + '"><i class="fa fa-remove"></i> Eliminar </a></td></tr>';
                                num++;
                            });
                            $('#registrosAcademicos').html(html);

                            validador2(data.errors);
                            swal("Buen trabajo!", "Registro de Datos académicos con éxito!", "success")
                        
                        }
                        
                }
            );
   
        });


        var validador2 = function(data)
        {

            $('#form-datos-academicos .form-group').removeClass('has-error');
            $('#form-datos-academicos .form-group').addClass('has-info');
            
            for (var error in data){
            var selector = '';
                if (typeof data[error] !== 'function') {
                    switch(error)
                    {

                        case 'vc_year':
                        case 'vc_institucion':
                            selector = 'input';
                        break;

                        case 'i_fk_tipo_institucion':
                        case 'i_fk_grado':
                     
                            selector = 'select';
                        break;

                        

                    }
                    $('#form-datos-academicos '+selector+'[name="'+error+'"]').closest('.form-group').removeClass('has-info');
                    $('#form-datos-academicos '+selector+'[name="'+error+'"]').closest('.form-group').addClass('has-error');
                }
            }
        }


        $('#datos_academicos').delegate('a[data-funcion="eliminar"]','click',function (e)
        {
            var registro = $(this).data('rel');
            
            swal({
                title: "Estas seguro?",
                text: "Usted esta apunto de eliminar un registro de un año academico.!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Si, elimnar!",
                closeOnConfirm: false
            },
            function(){
                    var $tr = $('#datos_academicos').find('tr[data-row="fila'+registro+'"]');
                    $.get(
                        vURL+'/eliminar/academico/'+registro,
                        function(data)
                        {   
                            
                            if(data){
                                $tr.addClass('danger');
                                
                                swal({
                                        title: 'Bien',
                                        text: "Datos eliminados con exito. ",
                                        buttonsStyling: false,
                                        confirmButtonClass: "btn btn-success",
                                        type: "success",
                                    });
                                
                                setTimeout(function(){
                                    $tr.css('display', 'none');
                                }, 1000);
                            }else{
                                swal({
                                    title: 'Error',
                                    text: "No se eliminaron los datos. ",
                                    buttonsStyling: false,
                                    confirmButtonClass: "btn btn-danger",
                                    type: "error",
                                });
                                
                            }
                        }
                    );

            });
            
            return false;
        });


        $('#form-datos-adicionales').submit(function(e) {
                
                e.preventDefault();
                var ruta = ' {{ route('registro_informacion_adicional') }}';

                    $.post(
                        ruta,
                        $(this).serialize(),
                        function(data){
                            
                            
                            if(data.status == 'error')
                            {
                                validador3(data.errors);
                                swal("Error Campos Obligatorios!", "Verifique los campos vacíos en color rojo.!", "error")
                                
                            } 
                            else 
                            {
                                var html = '';
                                var num = 1;
                                $('#registrosAcademicos').html('');
                                $.each(data.datos, function(i, dato) {
                                    html += '<tr data-row="fila' + dato['i_pk_id'] + '">' +
                                        '<th scope="row" class="text-center">' + num + '</th>' +
                                        '<td>' + dato['i_fk_grado'] + '</td>' +
                                        '<td>' + dato['vc_year'] + '</td>' +
                                        '<td>' + dato['vc_institucion'] + '</td>' +
                                        '<td>' + dato['i_fk_tipo_institucion'] + '</td>' +
                                        '<td><a href="javascript:;" data-funcion="eliminar" data-rel="' + dato['i_pk_id'] + '"><i class="fa fa-remove"></i> Eliminar </a></td></tr>';
                                    num++;
                                });
                                $('#registrosAcademicos').html(html);

                                validador3(data.errors);
                                swal("Buen trabajo!", "Registro de Datos académicos con éxito!", "success")
                                $('#form-datos-adicionales input[name="id"]').val(data.i_pk_id);
                            
                            }
                            
                    }
                );

            });



            
        var validador3 = function(data)
        {

            $('#form-datos-adicionales .form-group').removeClass('has-error');
            $('#form-datos-adicionales .form-group').addClass('has-info');
            
            for (var error in data){
            var selector = '';
                if (typeof data[error] !== 'function') {
                    switch(error)
                    {


                        case 'vc_sector_privado':
                        case 'vc_otro_municipio':
                        case 'vc_institu_bienestar':
                        case 'vc_num_documento_f1':
                        case 'name_f1':
                        case 'vc_primer_apellido_f1':
                        case 'vc_direccion_f1':
                        case 'vc_telefono_f1':
                        case 'vc_celular_f1':
                        case 'vc_parentesco_f1':
                        case 'vc_num_documento_f2':
                        case 'name_f2':
                        case 'vc_primer_apellido_f2':
                        case 'vc_direccion_f2':
                        case 'vc_telefono_f2':
                        case 'vc_celular_f2':
                        case 'vc_parentesco_f2':
                            selector = 'input';
                        break;


                        case 'vc_situa_anterior':
                        case 'i_fk_tipo_documento_f1':
                        case 'i_fk_departamento_f1':
                        case 'i_fk_municipio_f1':
                        case 'i_fk_tipo_documento_f2':
                        case 'i_fk_departamento_f2':
                        case 'i_fk_municipio_f2':
                            selector = 'select';
                        break;

                        case 'cades':
                            selector = 'radio';
                        break;


                        case 'tx_problematicas':
                            selector = 'textarea';
                        break;

                    }
                    $('#form-datos-adicionales '+selector+'[name="'+error+'"]').closest('.form-group').removeClass('has-info');
                    $('#form-datos-adicionales '+selector+'[name="'+error+'"]').closest('.form-group').addClass('has-error');
                }
            }
        }


        $(document).on("change", "#i_fk_departamento_f2", function(event) {

            $.get(
                vURL + '/obtener-municipios/' + $(this).val(),
                function(data) {
                    cargar_data(data, $('#i_fk_municipio_f2'));
                }
            );

        });


        $(document).on("change", "#i_fk_departamento_f1", function(event) {

                $.get(
                    vURL + '/obtener-municipios/' + $(this).val(),
                    function(data) {
                        cargar_data(data, $('#i_fk_municipio_f1'));
                    }
                );

        });


        $(document).on("click", "#tab_1_1_5_5", function(event) {

            $.get(
                    vURL + '/validar-estados/' + $("#id_matricula_revision").val(),
                    function(data) {
                        console.log(data);
                        $("#tabs").tabs({ active: 4 });
                        if(data.status==='ok')
                        document.getElementById('enviar').disabled = false;
                        else
                        document.getElementById('enviar').disabled = true;
                    }
                );
        });

        $('#doc_contrato').submit(function(e) {
            e.preventDefault();
            $('#modal-visualizador-doc').modal('show');
        });

        $('#doc_pagare').submit(function(e) {
            e.preventDefault();
            $('#modal-visualizador-pagare').modal('show');
        });

        $('#doc_politicas').submit(function(e) {
            e.preventDefault();
            $('#modal-visualizador-politicas').modal('show');
        });

        $('#doc_manual').submit(function(e) {
            e.preventDefault();
            $('#modal-visualizador-manual').modal('show');
        });


        $('.upload_formulario').submit(function(e) {

            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                url: vURL+'/upload_documentos',
                method: 'post',
                data: formData,
                processData: false,
                contentType: false
            }).done(function (data) {
                if (data.respuesta){
                    swal("Buen trabajo!",data.mensaje, "success");
                    var elemento = document.getElementById(data.div);
                    elemento.href=data.ruta;
                    elemento.style.display="";
                }
                else{
                    swal("Error!", "Imagen no se cargo con éxito!", "error")
                }
            }).fail(function () {
                swal("Error!", "Error en la carga, intente con otra imagen", "error")
            });
        });


        $('#form-enviar-matricula').submit(function(e) {

            e.preventDefault();

            swal({
                title: "Estas Seguro de enviar a revisión?",
                text: "Los datos del formulario deben estar totalmente diligenciados para su aprobación. !",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-warning",
                confirmButtonText: "Si, enviar!",
                closeOnConfirm: false
                },
                function(){
                    $.get(
                        vURL + '/revision-matricula/' + $("#id_matricula_revision").val(),
                        function(data) {
                            if(data){
                                swal("Bien!", "Datos enviados correctamente.", "success");
                                setTimeout(function(){ location.reload(); }, 3000);
                                
                            }
                            else{
                                swal("Error!", "No se pudo enviar para revisión.", "error");
                            }
                        }
                    );
                });
                
        });

        $(document).on('keyup', '.mayuscula', function() {
            $(this).val($(this).val().toUpperCase());
        });    

});
</script>
@endpush