@extends('material.layouts.dashboard')

@push('styles')
<!-- Datatables Styles -->
    <link href="{{ asset('assets/global/plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css') }}" rel="stylesheet" type="text/css" />
<!-- Select picker -->
    <link href="{{ asset('assets/global/plugins/bootstrap-select/css/bootstrap-select.min.css') }}" rel="stylesheet" type="text/css" />

    <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
 <!-- Modal Styles -->
 <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal-bs3patch.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal.css') }}" rel="stylesheet" type="text/css" /> 
 

<!-- Toaster Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-toastr/toastr.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- SweetAlert Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.css') }}" rel="stylesheet"
          type="text/css"/>



@endpush

@section('page-title', 'Gestor de evaluaciones')

@section('content')
<div class="col-md-12">
  @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-search', 'title' => 'Filtros de busqueda', 'color' => 'green'])

        <div class="row">
          <div class="portlet light" id="main" data-url="{{URL::to('/')}}">
            <div class="col-md-12">
                
                
            {{ Form::open(['role' => 'form','id' => 'buscar', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}     
                @include('material.sections.gestor-evaluacion.form.form_filtro_evaluacion')
            {{ Form::close() }}

                                 
            </div>
        </div>
            <hr>
            
        @endcomponent

     
   
       
</div>

   <div clas="col-md-12" id="Form_Creacion">
           @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Creacion de evaluacion', 'color' => 'green'])
          <h4 id="titulo"></h4>
           <br>
         
          {{ Form::open(['role' => 'form','id' => 'crear', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}     
                @include('material.sections.gestor-evaluacion.form.form_evaluacion')
                <hr>
                <div id="preguntas">
                <button id="anadir_pregunta" type="button" class="btn btn-primary">Añadir pregunta <i class="fa fa-plus"></i></button>
                @include('material.sections.gestor-evaluacion.form.form_preguntas')
                </div>


                 <div class="row">
                    
                    <div class="col-md-12 form-group form-md-line-input has-success">
                        <div class="form-actions noborder">
                            {{ Form::submit('Crear', [
                                'class' => 'btn btn-block green', 
                                'id' => 'creacion_evaluacion']) }}
                        </div>
                    </div>
                </div>  
            {{ Form::close() }}  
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
    <!-- Select picker -->
    <script src="{{ asset('assets/global/plugins/bootstrap-select/js/bootstrap-select.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/actividad/actividad.js?v=2019-08-17') }}" type="text/javascript"></script> 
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
        $('#Form_Creacion').hide();


        vURL = $('#main').data('url');

        $('#buscar').on('submit', function (e) {
           e.preventDefault();
           var datos = {
                     'trabajo':$('#trabajo').val(),
                     };
        
           $.get(vURL+'/evaluacion/obtener-trabajo-especifico', datos,function(data){  
                $('#titulo').text('Trabajo Id '+data.trabajo.i_pk_id+': '+data.trabajo.tx_observacion); 
                $('#idTrabajo').val(data.trabajo.i_pk_id);   
              });
           $('#Form_Creacion').show();

        })   
        $('#grupo').change(function(e) {
                  
            var datos = {
                     'grupo':$('#grupo').val(),
                     'docente':$('#docente').val(),
                     };

                     if(datos.grupo !='' && datos.grupo != null ){
                        llenarAsignaturas(datos);
                     }

           var datosTrabajos = {
                     'grupo':$('#grupo').val(),
                     'asignatura':$('#asignatura').val(),
                     };

                     if(datosTrabajos.grupo !='' && datosTrabajos.grupo != null && datosTrabajos.asignatura !='' && datosTrabajos.asignatura != null ){
                        llenarTrabajos(datosTrabajos);
                     } 
        
        });
   
        llenarTiposPregunta(1);
       function llenarTiposPregunta(pregunta){
          $.get(
             "{{ url('evaluacion/obtener-tipos-pregunta') }}" 
                        ).done(function (data) {
                            for (var i = 0; i < data.length; i++) {

                             $('#tipoPregunta-'+pregunta).append('<option value="' + data[i].i_pk_id + '">' + data[i].vc_parametro_detalle + '</option>');
                             }
                            
                            
                        });
       }

        $('#asignatura').change(function(e) {
                  
                    var datos = {
                     'grupo':$('#grupo').val(),
                     'asignatura':$('#asignatura').val(),
                     };

                     if(datos.grupo !='' && datos.grupo != null && datos.asignatura !='' && datos.asignatura != null ){
                        llenarTrabajos(datos);
                     }
        
        });
        function llenarAsignaturas(datos){
                    $.post(
                        vURL+'/evaluacion/obtener-asignaturas-grupo',
                        datos,
                        function(data)
                        {  
                          $optionsAsignaturas='';
                          $.each(data.asignaturas,function(index,asignatura){
                            $optionsAsignaturas+='<option value="'+asignatura.i_pk_id+'">'+asignatura.vc_nombre+'</option>';
                          });
                          $("#asignatura").html($optionsAsignaturas);
                          $(".selectpicker").selectpicker('refresh');
                          $(".selectpicker").selectpicker('refresh');
                          

                        }            
                    );  
        }

        function llenarTrabajos(datos){
                    $.get(
                        vURL+'/evaluacion/obtener-trabajos',
                        datos,
                        function(data)
                        {  


                          $optionsTrabajos='';
                          $.each(data.trabajos,function(index,trabajo){
                            $optionsTrabajos+='<option value="'+trabajo.i_pk_id+'">'+trabajo.vc_tarea+'</option>';
                          });
                          $("#trabajo").html($optionsTrabajos);
                          $(".selectpicker").selectpicker('refresh');
                          $(".selectpicker").selectpicker('refresh');
                          

                        }            
                    );  
        }

        var contadorPreguntas =1;
        var contadorOpciones = 1;

         $('body #Form_Creacion').on('click', 'button', function(){


            contadorOpciones= contadorOpciones+1;
            var bloque= '<div id="opcionNew'+$(this).attr('value')+''+contadorOpciones+'">'+
               '<hr>'+
           '<div class="col-md-12"></div>'+
             '<div class="col-md-4">'+
                        '<div class="form-group form-md-line-input has-success">'+

                      '<label for="form_control_1">Opcion</label>'+
                        '<input type="text" class="form-control" id="opcion-'+$(this).attr('value')+'#'+contadorOpciones+'" name="opcion-'+$(this).attr('value')+'#'+contadorOpciones+'" required>'+
                        
                        '</div>'+
    
            '</div>'+
            '<div class="col-md-4">'+
              '<div class="form-group form-md-line-input has-success">'+
               '<label for="form_control_1">Clasificacion</label>'+ 
                 '<div class="radio">'+
                        '<label>'+
                          '<input type="radio"  name="radio-'+$(this).attr('value')+'#'+contadorOpciones+'" id="radio-'+$(this).attr('value')+'#'+contadorOpciones+'" value="1" required> Verdadero&nbsp&nbsp'+
                        '</label>'+

                        '<label>'+
                          '<input type="radio"  name="radio-'+$(this).attr('value')+'#'+contadorOpciones+'" id="radio-'+$(this).attr('value')+'#'+contadorOpciones+'" value="0"> Falso'+
                        '</label>'+
                      '</div>'+
             '</div>'+

            '</div>'+

            '<div class="col-md-2">'+
              '<div class="form-group form-md-line-input has-success">'+
               '<label for="form_control_1">Acciones</label>'+ 
                   '<br>'+
                    '<a type="button" id="eliminar_opcion'+$(this).attr('value')+'" name="eliminar_opcion'+$(this).attr('value')+'" value="opcionNew'+$(this).attr('value')+''+contadorOpciones+'" class="btn btn-circle red"  title="Eliminar Opcion"><i class="fa fa-trash"></i></a>'+
              '</div>'+
               '</div>'+
           '</div>'

            ;

            $('#opciones'+$(this).attr('value')).append(bloque);

         })


         $('body #Form_Creacion').on('click', 'a', function(){
            $("#"+$(this).attr('value')).remove();
            contadorOpciones= contadorOpciones-1;

         })

        
        
        $('#anadir_pregunta').click(function() {

          contadorPreguntas= contadorPreguntas+1;
          var bloque =
          '<div class="form-body">'+



           '<div class="mt-element-card ">'+
            '<div class="mt-card-item">'+
                '<div class="mt-card-header">'+
                        
                       '<h3><strong>Pregunta '+contadorPreguntas+'</strong></h3>'+
                      
                '</div>'+

                    '<hr>'+

                     '<div class="row">'+
               
               '<div class="col-md-4">'+
                        '<div class="form-group form-md-line-input has-success">'+ 
                       '<br>'+ 
                        '<label for="form_control_1">Tipo de pregunta</label>'+   
                       '<select class="form-control" id="tipoPregunta-'+contadorPreguntas+'" name="tipoPregunta-'+contadorPreguntas+'" required>'+
                              '<option value="">Seleccione un tipo de pregunta</option>'+

                            '</select>'+

                        '</div>'+
    
                     '</div>'+
                '<div class="col-md-8">'+
                '<div class="form-group form-md-line-input has-success">'+ 
                      '<div class="form-group form-md-line-input has-success">'+
                            '<label for="form_control_1">Descripcion</label>'+  
                         '<textarea class="form-control" id="descripcionPregunta-'+contadorPreguntas+'" name="descripcionPregunta-'+contadorPreguntas+'" value="0"rows="3" cols="23" required></textarea>'+
                        '</div>'+
                  '</div>'+
                   
               '</div>'+
         
           '<div id="opciones'+contadorPreguntas+'">'+
               '<hr>'+
            '<div class="col-md-12"></div>'+
             '<div class="col-md-4">'+
                        '<div class="form-group form-md-line-input has-success">'+

                      '<label for="form_control_1">Opcion</label>'+
                        '<input type="text" class="form-control" id="opcion-'+contadorPreguntas+'#'+contadorOpciones+'" name="opcion-'+contadorPreguntas+'#'+contadorOpciones+'" required>'+
                        
                        '</div>'+
    
            '</div>'+
            '<div class="col-md-4">'+
              '<div class="form-group form-md-line-input has-success">'+
               '<label for="form_control_1">Clasificacion</label>'+ 
                 '<div class="radio">'+
                        '<label>'+
                          '<input type="radio"  name="radio-'+contadorPreguntas+'#'+contadorOpciones+'" id="radio-'+contadorPreguntas+'#'+contadorOpciones+'" value="1" required> Verdadero&nbsp&nbsp'+
                        '</label>'+

                        '<label>'+
                          '<input type="radio" name="radio-'+contadorPreguntas+'#'+contadorOpciones+'" id="radio-'+contadorPreguntas+'#'+contadorOpciones+'" value="0"> Falso'+
                        '</label>'+
                      '</div>'+
             '</div>'+

            '</div>'+

            '<div class="col-md-2">'+
              '<div class="form-group form-md-line-input has-success">'+
               '<label for="form_control_1">Acciones</label>'+ 
                   '<br>'+
                    '<button type="button" id="anadir_opcion'+contadorPreguntas+'" name="anadir_opcion'+contadorPreguntas+'" value="'+contadorPreguntas+'" class="btn btn-circle blue-steel"  title="Añadir Opcion"><i class="fa fa-plus"></i></button>'+
              '</div>'+
         

            '</div>'+
           '</div>'+
            
           '</div>'+
                
          
            '</div>'+
           '</div>'+


'</div>'  

;
           
          $('#preguntas').append(bloque);
          llenarTiposPregunta(contadorPreguntas);
        });

        $('#crear').on('submit', function (e) {
                  e.preventDefault();
                  $('#contadorPreguntas').val(contadorPreguntas);
                  $('#contadorOpciones').val(contadorOpciones);
                   var formData = new FormData(this);
    
                    $.ajax({
                        url:  vURL+'{{ route('crear_evaluacion') }}',
                        method: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false
                    }).done(function (data) {
                       mostrarMensaje(data);
                   
                    });
                   
                
        });
       
        function mostrarMensaje(data){

                swal({
                    title:  data.title,
                   text: data.message ,
                   buttonsStyling: false,
                   confirmButtonClass: "btn btn-success",
                   type: data.type,
                }, function (isConfirm) {
                    if (isConfirm) {

                    limpiar();

                    }
                });

          }


          function limpiar(){
            document.getElementById('crear').reset();

            location.reload();
             

         }
     




});

    </script>
@endpush