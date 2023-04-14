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
    <div clas="col-md-12" id="Form_Creacion">
           @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Creacion de evaluacion', 'color' => 'green'])
           <div class="bg-green-sharp bg-font-green-sharp margin-bottom-10" style="padding: 10px; "> Información trabajo: </div>
          
              <div clas="col-md-8">
                  <h4 id="titulo"></h4>
              </div>
              <div clas="col-md-2">
                  <button type="button" data-dismiss="modal" class="btn blue btn-sm ver_preguntas">Ver Preguntas</button> 
              </div>
              <div clas="col-md-12">
                  <br></br>
              </div>
         
           <div class="bg-green-sharp bg-font-green-sharp margin-bottom-10" style="padding: 10px; "> Registro Evaluación: </div>
              {{ Form::open(['role' => 'form','id' => 'crear', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}     
                @include('material.sections.gestor-evaluacion.form.form_evaluacion')
                <hr>
                <div id="pregun">
                  <div align="center">
                    <h4 style="color:#4DB8A9"><strong>Añadir preguntas <i class="fa fa-plus-circle"></i> </strong></h4>
                     <button id="anadir_pregunta" type="button" class="btn btn-circle btn-primary">Verdadero / Falso</button>
                      <button id="anadir_pregunta_Multiple" type="button" class="btn btn-circle btn-light">Seleccion multiple </button>
                      <p>
                  </div>
                </div>
                <div id="preguntas">
                        {{--@include('material.sections.gestor-evaluacion.form.form_preguntas')--}}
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

                              
       
    </div>


@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal-facturacion',
        'title' => 'LISTADO DE PREGUNTAS',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  

        <div id="preguntas_creadas">
                {{--@include('material.sections.gestor-evaluacion.form.form_preguntas')--}}
        </div>
       
    @endslot 
    @slot('footer')

    @endslot 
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
                
                $('#titulo').html(' <b>Trabajo Id :'+data.trabajo.i_pk_id+' </b><br> <b> Descripcion: </b>'+data.trabajo.tx_observacion+'<br> <b> Grupo: </b>'+data.trabajo.grupo.vc_grupo+'<br> <b> Asignatura: </b>'+data.trabajo.asignatura.vc_nombre); 
                $('#idTrabajo').val(data.trabajo.i_pk_id);  

                if(data.evaluacion){

                    $('#idEvaluacion').val(data.evaluacion.i_pk_id);  
                    $('#descripcion').val(data.evaluacion.tx_descripcion);   
                    $('#fecha').val(data.evaluacion.dt_fecha);   
                    $('#hora_inicio').val(data.evaluacion.t_hora_inicio);   
                    $('#hora_fin').val(data.evaluacion.t_hora_fin);  
                }
                
              });
           $('#Form_Creacion').show();

        })   

        $(document).on('click','.eliminar_preguntas',function(e) {
            e.preventDefault();
            var id =$(this).val();
            var datos = {
                  'idpregunta':id,
              };

            $.get(vURL+'/evaluacion/eliminar-pregunta-especifico', datos,function(data) {  
              $('#pregunta_'+  id ).html('<div class="alert alert-danger"><strong>Error!</strong> Eliminada. </div>');
            });
        });

        $('.ver_preguntas').click(function(e){

              e.preventDefault();
              var datos = {
                  'trabajo':$('#idTrabajo').val(),
              };
              $('#preguntas_creadas').html('');
              $.get(vURL+'/evaluacion/obtener-trabajo-especifico', datos,function(data){  
                

                if(data.evaluacion){

            
                  $.each(data.evaluacion.preguntas, function(key, pregunta) {
                    
                      if ( pregunta.opciones.length >1)  {
                        console.log(pregunta);

                        var bloque =
                            '<div id="pregunta_'+ pregunta.i_pk_id +'" >'+
                              '<div align="center">'+
                                  '<div class="mt-element-card ">'+
                                    '<div class="mt-card-item " style="width: 70rem">'+
                                        '<div class="mt-card-header">'+
                                            '<div class="row">'+     
                                                  '<div class="col-md-9">'+
                                                    '<div align= "left">'+
                                                      '<h5 style="color:#4DB8A9" ><strong>&nbspPregunta Seleccion multiple</strong></h5>'+
                                                      '<h6 ><strong>&nbspIndicaciones :</strong>Seleccione una opcion de las existentes con base en la descripcion de la pregunta</h6>'+
                                                      '<h6 ><strong>&nbspDescripcion :</strong> '+ pregunta.tx_pregunta+' </h6>'+
                                                    '</div>'+
                                                    '<div class="col-md-12 text-center" >'+
                                                        '<div class="fileinput fileinput-new" data-provides="fileinput">'+
                                                            '<div class="fileinput-preview thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;"> '+
'                                                                '+
                                                                '<img src="'+ pregunta.vc_imagen_foto+'" alt="No registra" width="200" height="200">'+
'                                                                '+
                                                            '</div>'+
                                                            '<div>'+
                                                                '<form method="POST" enctype="multipart/form-data" id="upload_image_form2" action="javascript:void(0)" >'+
                                                                    '<span class="btn red btn-outline btn-file">'+
                                                                        '<span class="fileinput-new"> Selecionar imagen </span>'+
                                                                        '<span class="fileinput-exists"> cambiar </span>  '+
                                                                        '<input type="file" name="photo" id="photo" accept=".gif,.jpg,.jpeg,.png"> </span>'+
                                                                    '<a href="javascript:;" class="btn red fileinput-exists" data-dismiss="fileinput"> eliminar </a>'+
                                                                    '<input type="hidden" name="id_pregunta" value="'+ pregunta.i_pk_id+'">'+
                                                                    '<button type="submit" class="btn green" id="guardar_img"  value="Guardar">  Guardar </button>'+
                                                                '</form>'+
                                                            '</div>'+
                                                        '</div>'+
                                                    '</div>'+
                                                  '</div>'+
                                                  '<div class="col-md-3">'+
                                                    '<div align="right">'+
                                                    '<button type="button"  value="'+ pregunta.i_pk_id +'" class="btn red btn-xs eliminar_preguntas">Eliminar</button> '+
                                                    '</div>'+
                                                  '</div>'+
                                            '</div>'+
                                            '<hr>'+
                                        '</div>'+ 

                                        '<div class="radio" id="multipleOpcion'+ pregunta.i_pk_id +'">'+    

                                        '</div>'+

                                      
                                        '</div>'+    

                                                  
                                      '</div>'+

                                  '</div>'+

                            '</div>';
                                      
                        $('#preguntas_creadas').append(bloque);

                        var contador =0;
                        
                        if(pregunta.opciones){
                          $.each(pregunta.opciones, function(key, opcion) {
                            
                            var chequeado = '';  
                            if(opcion.i_clasificacion==1)
                              chequeado = 'checked';  
                            else
                              chequeado = '';  

                            var bloque2 ='<div align="left">'+

                              '<div id="opcion-'+ opcion.i_pk_id +'">'+
                                              '<label>'+
  
                                                '&nbsp<input type="radio"  name="radioMulti-'+ pregunta.i_pk_id +'" id="radioMulti-'+ pregunta.i_pk_id +'" value="'+ opcion.i_pk_id +'" required '+ chequeado +'> <strong>'+opciones(contador)+'</strong>&nbsp '+ opcion.tx_descripcion +''+
                                              '</label>'+
                                              '<p>'+ 
                                            '</div>'+
                              '</div>';
                              
                              $('#multipleOpcion'+ pregunta.i_pk_id ).append(bloque2);
                              contador = contador +1;
                          });
                        }

                      }else{
                        
                        var opcionrespuesta = pregunta.opciones[pregunta.opciones.length - 1] ;
                        var  verdadero =1;
                        var  falso = '';

                        var chequeado = '';  
                            if(opcionrespuesta.i_clasificacion==1){

                              verdadero ='checked';
                              falso = '';
                            }
                            else{
                              verdadero ='';
                              falso = 'checked';

                            }
                          
                          
                          var bloque ='<div id="pregunta_'+ pregunta.i_pk_id +'">'+
                            '<div align="center">'+
                                '<div class="mt-element-card ">'+
                                  '<div class="mt-card-item" style="width: 70rem">'+
                                      '<div class="mt-card-header">'+
                                            '<div class="row">'+
                                                '<div class="col-md-9">'+
                                                  '<div align= "left">'+
                                                    '<h5 style="color:#4DB8A9"><strong>&nbspPregunta verdadero/Falso</strong></h5>'+
                                                    '<h6 ><strong>&nbspIndicaciones :</strong> seleccione verdadero o falso con base en la descripcion de la pregunta</h6>'+
                                                    '<h6 ><strong>&nbspDescripcion :</strong> '+ pregunta.tx_pregunta+'</h6>'+
                                                  '</div>'+

                                                    '<div class="col-md-12 text-center" >'+
                                                        '<div class="fileinput fileinput-new" data-provides="fileinput">'+
                                                            '<div class="fileinput-preview thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;"> '+
'                                                                '+
                                                                '<img src="'+ pregunta.vc_imagen_foto+'" alt="Girl in a jacket" width="200" height="200">'+
'                                                                '+
                                                            '</div>'+
                                                            '<div>'+
                                                                '<form method="POST" enctype="multipart/form-data" id="upload_image_form1" action="javascript:void(0)" >'+
                                                                    '<span class="btn red btn-outline btn-file">'+
                                                                        '<span class="fileinput-new"> Selecionar imagen....... </span>'+
                                                                        '<span class="fileinput-exists"> cambiar </span>  '+
                                                                        '<input type="file" name="photo" id="photo" accept=".gif,.jpg,.jpeg,.png"> </span>'+
                                                                    '<a href="javascript:;" class="btn red fileinput-exists" data-dismiss="fileinput"> eliminar </a>'+
                                                                    '<input type="hidden" name="id_pregunta" value="'+ pregunta.i_pk_id+'">'+
                                                                    '<button type="submit" class="btn green" id="guardar_img"  value="Guardar">  Guardar </button>'+
                                                                '</form>'+
                                                            '</div>'+
                                                        '</div>'+
                                                    '</div>'+
                                                  
                                                '</div>'+
                                                '<div class="col-md-3">'+
                                                  '<div align="right">'+
                                                  '<button type="button"  value="'+ pregunta.i_pk_id +'" class="btn red btn-xs eliminar_preguntas">Eliminar</button>'+
                                                  '</div>'+
                                                '</div>'+
  
                                              '</div>'+
                                                '<hr>'+
                                      '</div>'+ 
                                      '<div class="row">'+
                                                '<div class="col-md-3"></div>'+
                                                '<div class="col-md-6">'+
                                                          
                                                          '<div class="radio">'+
                                                              '<label>'+
                                                                '<input type="radio"  name="radio-'+ pregunta.i_pk_id +'" id="radio-'+ pregunta.i_pk_id +'" value="1" required '+verdadero+'> Verdadero&nbsp&nbsp'+
                                                              '</label>'+
  
                                                              '<label>'+
                                                                '<input type="radio"  name="radio-'+ pregunta.i_pk_id +'" id="radio-'+ pregunta.i_pk_id +'" value="0" '+falso+'> Falso'+
                                                              '</label>'+
                                                            '</div>'+
                                                
                                                          
                                                '</div>'+
                                                
                                  
                                    '</div>'+
                                
                                '</div>'+   
                                            
                                '</div>'+
  
                            '</div>'+
                          '</div>';

                   
                          $('#preguntas_creadas').append(bloque);
                      }
                  }); 

                  $('#modal-facturacion').modal('show');

                }else{
                  $('#idEvaluacion').val(0);  
                  $('#descripcion').val('');   
                  $('#fecha').val('');   
                  $('#hora_inicio').val('');   
                  $('#hora_fin').val('');  
                  $('#preguntas_creadas').html(''); 
                  $('#modal-facturacion').modal('show');
                }
                
              });
          
        });

        function opciones(opcion){
        var retorno = '';

        switch (opcion) {
          case 0:
             retorno ='A.)';
            break;
          case 1:
             retorno ='B.)';
            break;
          case 2:
             retorno ='C.)';
            break;
          case 3:
             retorno ='D.)';
            break;
        
          case 4:
             retorno ='E.)';
            break;
          case 5:
             retorno ='F.)';
            break;
          case 6:
             retorno ='G.)';
            break;
          case 7:
             retorno ='H.)';
            break;
          case 8:
             retorno ='I.)';
            break;
        
          case 9:
             retorno ='J.)';
            break;
          case 10:
             retorno ='K.)';
            break;
          default:
           retorno ='';
        }

       return retorno;

      }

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
                            $optionsTrabajos+='<option value="'+trabajo.i_pk_id+'">'+trabajo.vc_tarea+' - '+trabajo.tipo.vc_nombre+'</option>';
                          });
                          $("#trabajo").html($optionsTrabajos);
                          $(".selectpicker").selectpicker('refresh');
                          $(".selectpicker").selectpicker('refresh');
                          

                        }            
                    );  
        }


        var contadorPreguntas =0;
        var contadorOpciones = 0;
        var contadorPreguntasAuxiliar = 0;


         $('body #Form_Creacion').on('click', 'button', function(){
            var id = $(this).attr('id');
            if (id === 'anadir_pregunta'){
              añadirPreguntaTrueFalse();
            }else if (id === 'anadir_pregunta_Multiple'){
              añadirPreguntaMultiple();
            }else{

             contadorOpciones= contadorOpciones+1;

            var bloque='<div id="opcion-'+contadorOpciones+'">'+
                          '<label>'+
                          
                         '&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type="radio"  name="radioMulti-'+$(this).attr('value')+'" id="radioMulti-'+$(this).attr('value')+'" value="'+contadorOpciones+'" required>&nbsp<input type="text"  placeholder="escriba la respuesta" style="width : 300px; "name="opcion-'+$(this).attr('value')+'#'+contadorOpciones+'" id="opcion-'+$(this).attr('value')+'#'+contadorOpciones+'" required>&nbsp&nbsp<a type="button" id="opcion_eliminar-'+$(this).attr('value')+'#'+contadorOpciones+'" name="opcion_eliminar-'+$(this).attr('value')+'#'+contadorOpciones+'" value="opcion-'+contadorOpciones+'" class="btn btn-circle red btn-xs"  title="Eliminar Opcion"><i class="fa fa-minus-circle"></i></a>'+
                        '</label>'+ 
                         '<p>'+
                        '</div>'
                       

            ;

            $('#multipleOpcion'+$(this).attr('value')).append(bloque);
            }


            

         })


         $('body #Form_Creacion').on('click', 'a', function(){
            var idDividido = $(this).attr('id').split('_');

             if(idDividido[0] === 'preguntaM'){
              MensajeEliminar($(this).attr('value') , 0);
             }else if (idDividido[0] === 'preguntaT'){
              MensajeEliminar($(this).attr('value') , 1);
     
          
             }else{
               //contadorOpciones= contadorOpciones-1;
              $("#"+$(this).attr('value')).remove();
             }

         })

         function MensajeEliminar(valorEliminar , tipoPregunta){
          swal({
                    title: "¿Esta seguro de eliminar la pregunta ?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#E11414",
                    confirmButtonCancel: "#2AE114",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Confirmar"
                }, function (isConfirm) {
                    if (isConfirm) {
                    $("#"+valorEliminar).remove();
                    if(tipoPregunta == 0){
                      //contadorPreguntas= contadorPreguntas-1;
                      //contadorOpciones= contadorOpciones-2;
                      contadorPreguntasAuxiliar=contadorPreguntasAuxiliar-1;
                    }else{
                      contadorPreguntasAuxiliar=contadorPreguntasAuxiliar-1;
                      //contadorPreguntas= contadorPreguntas-1;
                      //contadorOpciones= contadorOpciones-1;
                    }
                 
                    }
                });

         }

        function añadirPreguntaMultiple(){
          contadorPreguntas= contadorPreguntas+1;
          contadorPreguntasAuxiliar = contadorPreguntasAuxiliar+1;
          var  contadorOpcionesTemp =contadorOpciones+1;
          contadorOpciones= contadorOpciones+2;

          var bloque =
          '<div id="pregunta-'+contadorPreguntas+'" >'+
            '<div align="center">'+
              '<div class="mt-element-card ">'+
                '<div class="mt-card-item " style="width: 70rem">'+
                    '<div class="mt-card-header">'+
                        '<div class="row">'+     
                              '<div class="col-md-3">'+
                                '<div align= "left">'+
                                  '<h6 style="color:#4DB8A9" ><strong>Pregunta Seleccion multiple</strong></h6>'+
                                '</div>'+
                              '</div>'+
                              '<div class="col-md-6">'+
                                '<div class="form-group form-md-line-input has-success">'+ 
                                  '<textarea  placeholder= "Escriba una descripcion para la pregunta" class="form-control" id="descripcionPregunta-'+contadorPreguntas+'" name="descripcionPregunta-'+contadorPreguntas+'" value="0"rows="2" cols="20" required></textarea>'+
                                  '</div>'+
                              '</div>'+
                              '<div class="col-md-3">'+
                                '<div align="right">'+
                                '<a type="button" id="preguntaM_eliminar-'+contadorPreguntas+'" name="preguntaM_eliminar-'+contadorPreguntas+'" value="pregunta-'+contadorPreguntas+'" class="btn btn-circle light"  title="Eliminar pregunta"><i class="fa fa-trash"></i></a>'+
                                '</div>'+
                              '</div>'+
                        '</div>'+
                        '<hr>'+
                    '</div>'+ 

                    '<div align="center">'+
                        '<div class="form-group form-md-line-input has-success">'+
                          '<button type="button" id="anadir_opcion'+contadorPreguntas+'" name="anadir_opcion'+contadorPreguntas+'" value="'+contadorPreguntas+'" class="btn btn-circle light"  title="Añadir Opcion">Añadir Respuesta <i class="fa fa-plus-circle"></i></button>'+

                        '</div>'+

                    '</div>'+

                    '<div class="radio" id="multipleOpcion'+contadorPreguntas+'">'+
                            
                            '<div id="opcion-'+contadorOpcionesTemp+'">'+
                              '<label>'+
                                '<input type="radio"  name="radioMulti-'+contadorPreguntas+'" id="radioMulti-'+contadorPreguntas+'" value="'+contadorOpcionesTemp+'" required> &nbsp<input type="text"  placeholder="escriba la respuesta" style="width : 300px; "name="opcion-'+contadorPreguntas+'#'+contadorOpcionesTemp+'" id="opcion-'+contadorPreguntas+'#'+contadorOpcionesTemp+'" required>'+
                              '</label>'+
                              '<p>'+ 
                            '</div>'+
                          
                            '<div id="opcion-'+contadorOpciones+'">'+
                              '<label>'+
                                '<input type="radio"  name="radioMulti-'+contadorPreguntas+'" id="radioMulti-'+contadorPreguntas+'" value="'+contadorOpciones+'" required> &nbsp<input type="text"  placeholder="escriba la respuesta" style="width : 300px; "name="opcion-'+contadorPreguntas+'#'+contadorOpciones+'" id="opcion-'+contadorPreguntas+'#'+contadorOpciones+'" required>'+
                              '</label>'+
                              '<p>'+ 
                            '</div>'+

                    '</div>'+

              
                '</div>'+    

                          
              '</div>'+

            '</div>'+

          '</div>';
                   
          $('#preguntas').append(bloque);

        }



        function añadirPreguntaTrueFalse(){

          contadorPreguntas= contadorPreguntas+1;
          contadorOpciones= contadorOpciones+1;
          contadorPreguntasAuxiliar = contadorPreguntasAuxiliar+1;
          var bloque =

          '<div id="pregunta-'+contadorPreguntas+'">'+
              '<div align="center">'+
                  '<div class="mt-element-card ">'+
                    '<div class="mt-card-item" style="width: 70rem">'+
                        '<div class="mt-card-header">'+
                              '<div class="row">'+
                                  '<div class="col-md-6">'+
                                    '<div align= "left">'+
                                      '<h6 style="color:#4DB8A9"><strong>Pregunta verdadero/Falso</strong></h6>'+
                                    '</div>'+
                                    
                                  '</div>'+

                                  '<div class="col-md-6">'+
                                    '<div align="right">'+
                                      '<a type="button" id="preguntaT_eliminar-'+contadorPreguntas+'" name="preguntaT_eliminar-'+contadorPreguntas+'" value="pregunta-'+contadorPreguntas+'" class="btn btn-circle light"  title="Eliminar pregunta"><i class="fa fa-trash"></i></a>'+
                                    '</div>'+
                                    
                                  '</div>'+
                                '</div>'+
                                  '<hr>'+
                        '</div>'+ 
                        '<div class="row">'+
                                  '<div class="col-md-3"></div>'+
                                  '<div class="col-md-6">'+
                                          '<div class="form-group form-md-line-input has-success">'+ 
                                            '<textarea  placeholder= "Escriba una descripcion para la pregunta" class="form-control" id="descripcionPregunta-'+contadorPreguntas+'" name="descripcionPregunta-'+contadorPreguntas+'" value="0"rows="2" cols="20" required></textarea>'+

                                            '<input type="hidden"  name="opcion-'+contadorPreguntas+'#'+contadorOpciones+'" id="opcion-'+contadorPreguntas+'#'+contadorOpciones+'" value=".">'+
                                            '<div class="radio">'+
                                                '<label>'+
                                                  '<input type="radio" name="radio-'+contadorPreguntas+'#'+contadorOpciones+'" id="radio-'+contadorPreguntas+'#'+contadorOpciones+'" value="1" required> Verdadero&nbsp&nbsp'+
                                                '</label>'+

                                                '<label>'+
                                                  '<input type="radio"  name="radio-'+contadorPreguntas+'#'+contadorOpciones+'" id="radio-'+contadorPreguntas+'#'+contadorOpciones+'" value="0"> Falso'+
                                                '</label>'+
                                              '</div>'+
                                  
                                            '</div>'+
                                  '</div>'+
                                  '<div class="col-md-12"></div>'+
                    
                      '</div>'+
                  
                  '</div>'+   
                              
                  '</div>'+

              '</div>'+
          '</div>';
                   
          $('#preguntas').append(bloque);
        }


        $('#crear').on('submit', function (e) {
                  e.preventDefault();

                  if(contadorPreguntasAuxiliar == 0){
                      swal({
                            title:'Debe agregar preguntas',
                           text: 'Por favor agregue preguntas para poder crear la evaluacion' ,
                           buttonsStyling: false,
                           confirmButtonClass: "btn btn-success",
                           type: 'info'
                        
                        });

                  }else{


                  $('#contadorPreguntas').val(contadorPreguntas);
                  $('#contadorOpciones').val(contadorOpciones);
                   var formData = new FormData(this);
    
                    $.ajax({
                        url: '{{ route('crear_evaluacion') }}',
                        method: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false
                    }).done(function (data) {
                       mostrarMensaje(data);
                   
                    });
                  }
                   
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
            $('#preguntas').html(''); 

        }

        
        $(document).on("submit", "upload_image_form1", function (e) {
            e.preventDefault();

            var formData = new FormData(this);

            $.ajax({
                url:  vURL+'/evaluacion/registroImg',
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

        
        $(document).on("submit", ".upload_image_form2", function (e) {

              e.preventDefault();

              var formData = new FormData(this);

              $.ajax({
                  url:  vURL+'/evaluacion/registroImg',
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
     

});

    </script>
@endpush