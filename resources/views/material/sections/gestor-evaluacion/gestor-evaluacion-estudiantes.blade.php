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

@section('page-title', 'Gestor de evaluaciones estudiante')

@section('content')
<div class="col-md-12">
  @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-book', 'title' => 'Evaluaciones estudiante', 'color' => 'green'])
  <div class="row">
    @if($evaluaciones->count() !== 0 )
    @foreach($evaluaciones as $key => $evaluacion)
    <div id="contenedor_evaluaciones">
      <div align="center">
          <div class="mt-element-card ">
            <div class="mt-card-item" style="width: 70rem">
                <div class="mt-card-header">
                       <div class="row">
                          <div class="col-md-12">
                            <div align= "left">
                              <h5 style="color:#4DB8A9"><strong>Evaluacion para el trabajo : {{$evaluacion->trabajo->vc_tarea}} , perteneciente a la asignatura {{$evaluacion->trabajo->asignatura->vc_nombre}} </strong></h5>
                              <h6>Descripcion de la evaluacion : {{$evaluacion->tx_descripcion}}</h6>
                              <h6>Fecha y hora de presentacion : <strong>{{$evaluacion->fecha}}</strong> iniciando a las <strong>{{$evaluacion->t_hora_inicio}}</strong>  y finalizando a las  <strong>{{$evaluacion->t_hora_fin}}</strong> </h6>

                            </div>
                            
                          </div>

                        </div>
                          
                 </div> 
                <div class="row">
                  <br>

                  @if($evaluacion->estado == 'Respondida')

                  <h6><strong>La evaluacion ya fue respondida ,la nota es : {{$evaluacion->nota}}</strong></h6>
                  @else
                  <a type="button" id="{{$evaluacion->i_pk_id}}" name="{{$evaluacion->i_pk_id}}" value="{{$evaluacion->t_hora_inicio}}.{{$evaluacion->t_hora_fin}}_{{$evaluacion->dt_fecha}}" class="btn btn-circle light"  title="Presentar Evaluacion"><i class="fa fa-pencil"></i>Presentar Evaluacion</a>
                  @endif
                      
                  <p></p>

            
               </div>
          
           </div>   
                      
          </div>

      </div>

      
     
    </div>
      
    
   
      

  @endforeach   
  @else
        <h5>El estudiante no cuenta con evaluaciones para resolver</h5>
        @endif
  </div>
  
    @endcomponent
        @component('themes.bootstrap.components.modal-large', 
        [
            'id' => 'modal_preguntas_evaluacion',
            'title' => 'Realizar evaluacion',
            'class'=>'modalEvaluacion',
            'icon'=>'icon-settings font-green-haze'
        ])
        @slot('body')
                    <div class="col-md-12">

                    {{ Form::open(['role' => 'form','id' => 'crear', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}     
                      <div id="preguntas">
                        
                     
                      
                      </div>

                      <input type="hidden" name="id_evaluacion" id="id_evaluacion" value="0">
                       <div class="row">
                          
                          <div class="col-md-12 form-group form-md-line-input has-success">
                              <div class="form-actions noborder">
                                  {{ Form::submit('Subir Respuestas', [
                                      'class' => 'btn btn-block green', 
                                      'id' => 'creacion_evaluacion']) }}
                              </div>
                          </div>
                      </div>  
                  {{ Form::close() }}
                        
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
      var preguntasOriginal = $("#preguntas").html();
      var horaFinalTemp = '';
      $('body #contenedor_evaluaciones').on('click', 'a', function(){
        
            var fechasDivididas = $(this).attr('value').split('.');
            var HoraInicial = fechasDivididas[0];
            var segundaParte = fechasDivididas[1].split('_');
            var HoraFinal = segundaParte[0];
            var fecha = segundaParte[1];
            var fechaActual = new Date();
            console.log(fecha + " " + formatDate(fechaActual)   );
            if(fecha > formatDate(fechaActual)){
                        
                        swal({
                            title:'No puede realizar la evaluacion ',
                           text: 'Aun no esta habilitado para realizar la evaluacion, espere que se cumpla la fecha y hora indicadas' ,
                           buttonsStyling: false,
                           confirmButtonClass: "btn btn-success",
                           type: 'info'
                        
                        });
            }else if(fecha < formatDate(fechaActual)){
                       swal({
                            title:'No puede realizar la evaluacion ',
                           text: 'La fecha de la evaluacion  ya expiro por tal motivo no puede realizarla' ,
                           buttonsStyling: false,
                           confirmButtonClass: "btn btn-success",
                           type: 'info'
                        
                        });
                        
            }else{

              console.log(HoraInicial + " " + HoraFinal  + " " + fechaActual   );
              if(validarHora(HoraInicial , HoraFinal , fechaActual) < 1 ){
                    swal({
                            title:'No puede realizar la evaluacion ',
                           text: 'Tenga en cuenta las horas de inicio y fin de la evaluacion para poder entrar a realizarla' ,
                           buttonsStyling: false,
                           confirmButtonClass: "btn btn-success",
                           type: 'info'
                        
                        });
              }else{
                    
                           horaFinalTemp =HoraFinal;
                        $("#preguntas").html(preguntasOriginal);
                        llenarModal($(this).attr('id'));
                        $("#id_evaluacion").val($(this).attr('id'));
                        $('#modal_preguntas_evaluacion').modal('toggle');

              }
              

            }



         })


     function llenarModal(idEvaluacion){
      @foreach($evaluaciones as $key => $evaluacion)
          if(idEvaluacion == {{$evaluacion->i_pk_id}}){
            @foreach($evaluacion->preguntas as $key => $pregunta)
                if ({{$pregunta->opciones->count()}} >1)  {
                    var bloque =
                    '<div id="pregunta'+{{ $pregunta->i_pk_id }}+'" >'+
                      '<div align="center">'+
                          '<div class="mt-element-card ">'+
                              '<div class="mt-card-item " style="width: 70rem">'+
                                  '<div class="mt-card-header">'+
                                      '<div class="row">'+     
                                          '<div class="col-md-12">'+
                                              '<div align="left">'+
                                                  '<h5 style="color:#4DB8A9"><strong>&nbsp;Pregunta Seleccion multiple</strong></h5>'+
                                                  '<h6><strong>&nbsp;Indicaciones :</strong>Seleccione una opcion de las existentes con base en la descripcion de la pregunta</h6>'+
                                                  '<h6><strong>&nbsp;Descripcion :</strong> "{{ htmlspecialchars(preg_replace("([^A-Za-z0-9áéíóú () !x=+-/<>])", "", iconv("utf-8","ascii//TRANSLIT",$pregunta->tx_pregunta))) }}"</h6>'+
                                              '</div>'+
                                          '</div>'+
                                          '@if($pregunta->vc_imagen_foto)'+
                                          '<div class="col-md-12">'+
                                              '<div class="" data-trigger="fileinput" style="width: 200px; height: 150px;">'+
                                                  '<img src="{{$pregunta->vc_imagen_foto}}" alt="No registra" width="200" height="200">'+
                                              '</div>'+
                                          '</div>'+
                                          '@endif'+
                                          '<div class="col-md-12"><br><br>'+
                                          '</div>'+
                                      '</div>'+
                                      '<hr>'+
                                  '</div>'+
                                  '<div class="radio" id="multipleOpcion'+{{ $pregunta->i_pk_id }}+'">'+
                                  '</div>'+
                              '</div>'+
                          '</div>'+
                      '</div>'+
                  '</div>';

                            
                    $('#preguntas').append(bloque);
                    var contador =0;
                    @foreach($pregunta->opciones as $key => $opcion)
                      
                        var bloque2 ='<div align="left">'+

                        '<div id="opcion-'+{{$opcion->i_pk_id}}+'">'+
                                        '<label>'+

                                          '&nbsp<input type="radio"  name="radioMulti-'+{{$pregunta->i_pk_id}}+'" id="radioMulti-'+{{$pregunta->i_pk_id}}+'" value="'+{{$opcion->i_pk_id}}+'" required> <strong>'+opciones(contador)+'</strong>&nbsp{{$opcion->tx_descripcion}}'+
                                        '</label>'+
                                        '<p>'+ 
                                      '</div>'+
                        '</div>';
                        
                        $('#multipleOpcion'+{{$pregunta->i_pk_id}}).append(bloque2);
                        contador = contador +1;
                    @endforeach
      
                }else{
                    var prueba = ($pregunta->opciones) ? $pregunta->opciones->first()->i_pk_id : dd($pregunta);
                    
                    var bloque ='<div id="pregunta'+{{$pregunta->i_pk_id}}+'">'+
                      '<div align="center">'+
                          '<div class="mt-element-card ">'+
                            '<div class="mt-card-item" style="width: 70rem">'+
                                '<div class="mt-card-header">'+
                                      '<div class="row">'+
                                          '<div class="col-md-12">'+
                                            '<div align= "left">'+
                                              '<h5 style="color:#4DB8A9"><strong>&nbspPregunta verdadero/Falso</strong></h5>'+
                                              '<h6 ><strong>&nbspIndicaciones :</strong> seleccione verdadero o falso con base en la descripcion de la pregunta</h6>'+
                                              '<h6 ><strong>&nbspDescripcion :</strong> "{{ preg_replace("([^A-Za-z0-9áéíóú() !x=+-/<>])", "",iconv("utf-8","ascii//TRANSLIT",$pregunta->tx_pregunta) ) }}"</h6>'+
                                            '</div>'+
                                            
                                          '</div>'+

                                          '@if($pregunta->vc_imagen_foto) <div class="col-md-12">'+ 
                                                '<div class="" data-trigger="fileinput" style="width: 200px; height: 150px;"> '+
                                                    ' <img src="{{$pregunta->vc_imagen_foto}}" alt="No registra" width="200" height="200"> '+
                                                '</div>'+ 
                                              '</div>'+
                                              '<div class="col-md-12"><br><br>'+ 
                                          '</div> @endif'+

                                        '</div>'+
                                          '<hr>'+
                                '</div>'+ 
                                '<div class="row">'+
                                          '<div class="col-md-3"></div>'+
                                          '<div class="col-md-6">'+
                                                    
                                                    '<div class="radio">'+
                                                        '<label>'+
                                                          '<input type="radio"  name="radio-'+{{$pregunta->i_pk_id}}+'#'+{{ ($pregunta->opciones) ? $pregunta->opciones->first()->i_pk_id : dd($pregunta)}}+'" id="radio-'+{{$pregunta->i_pk_id}}+'#'+{{ ($pregunta->opciones) ? $pregunta->opciones->first()->i_pk_id : dd($pregunta)}}+'" value="1" required> Verdadero&nbsp&nbsp'+
                                                        '</label>'+

                                                        '<label>'+
                                                          '<input type="radio"  name="radio-'+{{$pregunta->i_pk_id}}+'#'+{{ ($pregunta->opciones) ? $pregunta->opciones->first()->i_pk_id : dd($pregunta)}}+'" id="radio-'+{{$pregunta->i_pk_id}}+'#'+{{ ($pregunta->opciones) ? $pregunta->opciones->first()->i_pk_id : dd($pregunta)}}+'" value="0"> Falso'+
                                                        '</label>'+
                                                      '</div>'+
                                          
                                                    
                                          '</div>'+
                                          
                            
                              '</div>'+
                          
                          '</div>'+   
                                      
                          '</div>'+

                      '</div>'+
                    '</div>';
                            
                    $('#preguntas').append(bloque);
                }
            @endforeach
          }
      @endforeach                 
    

     }

     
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





     function formatoFecha(fecha) {
        let fechaRecibida = new Date(fecha);
        let dia = fechaRecibida.getUTCDate();
        let mes = fechaRecibida.getUTCMonth();
        let ano = fechaRecibida.getFullYear();

        return new Date(ano, mes, dia);
     }


     function formatDate(date) {
        var d = new Date(date),
            month = '' + (d.getMonth() + 1),
            day = '' + d.getDate(),
            year = d.getFullYear();

        if (month.length < 2) 
            month = '0' + month;
        if (day.length < 2) 
            day = '0' + day;

        return [year, month, day].join('-');
    }


     function validarHora(horaInicio , horaFin , fechaActual){
      var horaInicioDescompuesta = horaInicio.split(':');
      var horaFinDescompuesta = horaFin.split(':');

  
      var bandera =0;
      if(fechaActual.getHours() < horaInicioDescompuesta[0] || fechaActual.getHours() > horaFinDescompuesta[0] ){
     
        bandera =0;
      }else if( fechaActual.getHours() == horaInicioDescompuesta[0] && fechaActual.getMinutes() < horaInicioDescompuesta[1] ){
     
        bandera =0;
      }else if(fechaActual.getHours() == horaFinDescompuesta[0] && fechaActual.getMinutes() > horaFinDescompuesta[1]){
  
        bandera =0;
      }else{
  
          bandera =1;
      }
      return bandera;
     }


        $('#crear').on('submit', function (e) {
                  e.preventDefault();
                  var horaFinDescompuesta = horaFinalTemp.split(':');
                  var fechaActual = new Date();
                  if(fechaActual.getHours() == horaFinDescompuesta[0] && fechaActual.getMinutes() > horaFinDescompuesta[1]){
                     $('#modal_preguntas_evaluacion').modal('toggle');
                     swal({
                            title:'Lo sentimos no se puede registrar su respuesta',
                           text: 'El tiempo de cierre de la evaluacion ya expiro' ,
                           buttonsStyling: false,
                           confirmButtonClass: "btn btn-success",
                           type: 'info'
                        
                        });

                  }else{

                    $('#modal_preguntas_evaluacion').modal('toggle');
            
                  var formData = new FormData(this);
    
                    $.ajax({
                        url: '{{ route('guardar_evaluacion_estudiante') }}',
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
    

            location.reload();
             

         }
});

    </script>
@endpush