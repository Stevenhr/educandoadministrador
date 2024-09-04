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
@php
    use App\Modulos\Estado\Estado;
@endphp

@section('page-description', 'ver, crear, modificar y eliminar datos matrícula')

@section('content')
    <div class="content" id="main" class="row" data-url="servicio" ></div>
    <div class="col-xs-12">
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'MATRICULAS ADQUIRIDAS'])
        <div class="row">
            @if(!$revision)
            @include('material.sections.matricula.form.misMatriculas')
            @endif
        </div>
        @endcomponent
    </div>


    @if($matricula)
        <div class="col-xs-12">
    
        @php
         $tituloMatricula = "MATRICULA - ".str_pad($matricula['i_pk_id'],3,"0",STR_PAD_LEFT);
         //dd($matriculaDatosAdicionalPasada);
         //dd($matricula['tx_observacion']);
         $porcionesObservaciones = explode("\n", $matricula['tx_observacion']);
         //dd($porcionesObservaciones);
        @endphp

        
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => $tituloMatricula ])
        
        @if($matricula['i_estado']==Estado::APROBADO)
        <div class="row" >
            @include('material.sections.matricula.form.informacionAprobado')
        </div>
        @endif

        @if($matricula['i_estado']==Estado::PENDIENTE  || $matricula['i_estado']==Estado::DEVUELTO  || $revision  || $matricula['i_estado']==Estado::REVISION  || $matricula['i_estado']==Estado::APROBADO)
        <div class="row" >
          @if($matricula['tx_observacion']!= "" && !empty($matricula['tx_observacion']))
            <div class="col-xs-12">
                <div class="alert alert-block alert-warning fade in">
                    <h4 class="alert-heading">OBSERVACIONES:</h4>
                    @foreach($porcionesObservaciones as $observacion)
                    <li> {!!$observacion!!}</li>
                    @endforeach

                </div>
                <br>
            </div>
          @endif

            <div class="col-xs-12">
                <h3 style = "text-align: center">FORMULARIO DE MATRICULA <br> <b>M-{{ str_pad($matricula['i_pk_id'],3,"0",STR_PAD_LEFT) }} </b><br> <b><p>GRADO {{$matricula->grados->vc_parametro_detalle}}</p> <b><p>{{$matricula->vigencia->vc_parametro_detalle}}</p> </b><br></b></h3>
                <p>Se habilita el registro del alumno con registro de matricula numero: {{ str_pad($matricula['i_pk_id'],3,"0",STR_PAD_LEFT) }} <b>Siga los siguientes pasos: </b></p>
            
                @if($matricula['i_entrevista']>0)      
                <p>* <b>Recuerde que su matricula requiere entrevista</b>, por tal motivo, usted debe registrar los pasos del 1 a 4 y esperar que la entrevista sea aprobada para que sea activado el paso 5 el cual envía la matricula a revisión para su posterior aprobación.</p>
                @endif
                <br><br>
            </div>

        </div>

        @php
            $matriculaDatosBandera = false;
        @endphp
      
        @if($matriculaDatos)
        
            @php
                $matriculaDatosBandera = true;
            @endphp
            
        @elseif(isset($matriculaDatosPasada))
            @php
                if($matriculaDatosPasada)
                $matriculaDatos = $matriculaDatosPasada;
            @endphp
        @endif



        
        @php
            $matriculaDatosAcademicosBandera = false;
        @endphp
      
        @if(count($matriculaDatosAcademicos)>0)
        
            @php
                $matriculaDatosAcademicosBandera = true;
            @endphp
            
        @elseif($matriculaDatosAcademicosPasada)
            @php
                //$matriculaDatosAcademicos = $matriculaDatosAcademicosPasada;
            @endphp
        @endif


        
        @php
            $matriculaDatosAdicionalBandera = false;
        @endphp
      
        @if($matriculaDatosAdicional)
        
            @php
                $matriculaDatosAdicionalBandera = true;
            @endphp
            
        @elseif(isset($matriculaDatosAdicionalPasada))
            @php
                if($matriculaDatosAdicionalPasada)
                $matriculaDatosAdicional = $matriculaDatosAdicionalPasada;
            @endphp
        @endif


       

        
        <div class="row">
                
                <div class="col-md-12">
                    <div class="form-group ">
                        <div class="col-md-12 text-center" >
                            <label class="control-label">Foto Estudiante 3x4</label>
                        </div>
                        <div class="col-md-12 text-center" >
                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                <div class="fileinput-preview thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;"> 
                                    @if($matriculaDatos)
                                    <img src="{{ $matriculaDatos->vc_imagen_foto }}" alt="Girl in a jacket" width="300" height="400">
                                    @endif
                                </div>
                                <div>
                                    <form method="POST" enctype="multipart/form-data" id="upload_image_form" action="javascript:void(0)" >
                                        <span class="btn red btn-outline btn-file">
                                            <span class="fileinput-new"> Selecionar imagen....... </span>
                                            <span class="fileinput-exists"> cambiar </span>  
                                            <input type="file" name="photo" id="photo" accept=".gif,.jpg,.jpeg,.png"> </span>
                                        <a href="javascript:;" class="btn red fileinput-exists" data-dismiss="fileinput"> eliminar </a>
                                        <input type="hidden" name="id_matricula" value="{{$matricula['i_pk_id']}}">
                                        <button type="submit" class="btn green" id="guardar_img"  value="Guardar">  Guardar </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 text-center" >
                        <br><br><br><br>
                    </div>
                </div>

               

                <div class="tabbable-custom nav-justified"  id="tabs">
                    <ul class="nav nav-tabs nav-justified">
                        <li class="active" >
                            <a href="#tab_1_1_1" data-toggle="tab" style="@if(isset($matriculaDatos->vc_num_documento) && $matriculaDatosBandera==true) background: #e9f9eb; @endif"> <b>  <i class="fa @if(isset($matriculaDatos->vc_num_documento)) fa-check success @else fa-remove @endif" ></i>  PASO 1.  DATOS DEL ESTUDIANTE 
                            @if (!$matriculaDatosBandera)
                                <div class="alert alert-warning">
                                    Valide datos pregarados y Guarde.
                                </div>
                            @endif
                            </b> </a>
                        </li>
                        <li>
                            <a href="#tab_1_1_2" data-toggle="tab" style="@if(count($matriculaDatosAcademicos)>0  && $matriculaDatosAcademicosBandera==true ) background: #e9f9eb; @endif"> <b> <i class="fa @if(count($matriculaDatosAcademicos)>0) fa-check success @else fa-remove @endif"></i>   PASO 2.  HISTORIA ACADÉMICA</b></a>
                        </li>
                        <li>
                            <a href="#tab_1_1_3" data-toggle="tab" style="@if($matriculaDatosAdicional && $matriculaDatosAdicionalBandera==true  ) background: #e9f9eb; @endif"> <b> <i class="fa @if($matriculaDatosAdicional) fa-check success @else fa-remove @endif"></i>  PASO 3.  INFORMACIÓN ADICIONAL 
                            @if (!$matriculaDatosAdicionalBandera)
                                <div class="alert alert-warning">
                                    Valide datos pregarados y Guarde.
                                </div>
                            @endif
                            </b> </a>
                        </li>

                        <li>
                            <a href="#tab_1_1_4" id="tab_1_1_4_4" data-toggle="tab" style="@if($matriculaDatosDocumentos && isset($matriculaDatos->vc_num_documento) && (count($matriculaDatosAcademicos)>0) && $matriculaDatosAdicional) background: #e9f9eb; @endif"> <b> <i class="fa @if($matriculaDatosDocumentos && $matriculaDatos &&  (count($matriculaDatosAcademicos)>0)  && $matriculaDatosAdicional)  fa-check success @else fa-remove @endif"></i>  PASO 4. ENVIAR MATRICULA </b> </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab_1_1_1">
                            <br><br>
                            <div  class="row">
                                @include('material.sections.matricula.form.formRegistro')
                            </div>
                        </div>
                        <div class="tab-pane" id="tab_1_1_2">
                        <br><br>
                            <div  class="row">
                                @include('material.sections.matricula.form.historialAcademico')
                            </div>
                        </div>
                        <div class="tab-pane" id="tab_1_1_3">
                            <div  class="row">
                                @include('material.sections.matricula.form.informacionAdicional')
                            </div>
                        </div>

                        <div class="tab-pane" id="tab_1_1_4">
                            <div  class="row">
                                <div class="col-md-4"></div> 
                                <div class="col-md-4 text-center">
                                    <H3><b>ENVIAR A REVISIÓN</b></H3>
                                    <h5>Después de ingresar todos los datos del paso 1,2 y 3, y que este seguro que toda la información este cargada correctamente en el sistema por favor de clic en enviar a revisión. <b> Muchas Gracias!!. </b></h5>

                                    <br><br>
                                    {!! Form::open(['role' => 'form', 'id' => 'form-enviar-matricula', 'novalidate', 'method' => 'POST', 'url' => route('datosmatricula.store')]) !!}
                                        @php 
                                        $activar ="disabled";
                                        if(isset($matriculaDatos->vc_num_documento) && $matriculaDatosAdicional && ($matricula['i_entrevista']==0 || $matricula['i_entrevista']==2)) 
                                            $activar="";
                                        
                                        if(!$matriculaDatosBandera  ||  !$matriculaDatosAdicionalBandera)
                                        $activar="disabled";

                                        @endphp
                                        <input type="hidden" name="id_matricula_revision" id="id_matricula_revision" value="{{$matricula['i_pk_id']}}">
                                        {{ Form::submit('Enviar Datos a Revisión', ['class' => 'form-control btn green','id' => 'enviar', $activar]) }}


                                        
                                    {!! Form::close() !!}
                                    <br>
                                    <h6>Recuerde que el botón se activará únicamente cuando los pasos 1, 2 y 3 contengan información y el color del título dentro de su caja sea verde, indicando que han sido validados.. </h6>
                                </div> 
                                <div class="col-md-4"></div> 
                            </div>
                        </div>
                    </div>
                </div>
            
        </div>

          
        @elseif($matricula['i_estado']==Estado::CANCELADO )
        <div class="row" >
            <div class="col-xs-4">
                <h3 style = "text-align: center">FORMULARIO DE MATRICULA <br> <b>M-{{ str_pad($matricula['i_pk_id'],3,"0",STR_PAD_LEFT) }} </b><br> <b><p>GRADO {{$matricula->grados->vc_parametro_detalle}}</p></b></h3>
                <h3><p>Se encuentra <b class="text-danger">devuelto o cancelado</b> por parte de la institución: </b></p></h3>
                <br><br>
            </div>
        </div>
        @endif


       

        @endcomponent
    </div>
    
    @endif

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
<script>
jQuery(document).ready(function () {
        vURL = $('#main').data('url');
        $('.datepicker').datepicker({format: 'yyyy-mm-dd'});

        $(".datepickerY").datepicker({
            format: "yyyy",
            viewMode: "years", 
            minViewMode: "years"
        });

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
                if (data.success){
                    $('#form-datos-personales  input[name="id"]').val(data.success.i_pk_id);
                    swal("Buen trabajo!", "Imagen cargada con éxito!", "success")
                }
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
                            $('#form-datos-academicos #id_matricula_pasada').val(0);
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