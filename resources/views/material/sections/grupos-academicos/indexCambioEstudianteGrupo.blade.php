@extends('material.layouts.dashboard')


@push('styles')
<!-- Toaster Styles -->
<link href="{{ asset('assets/global/plugins/bootstrap-toastr/toastr.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Datatables Styles -->
<link href="{{ asset('assets/global/plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css') }}" rel="stylesheet" type="text/css" />
<!-- Tree View -->
<link href="{{ asset('assets/global/plugins/jstree/dist/themes/default/style.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Modal Styles -->
<link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal-bs3patch.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal.css') }}" rel="stylesheet" type="text/css" />
<!-- SweetAlert Styles -->
<link href="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.css') }}" rel="stylesheet" type="text/css" />
<!-- Toaster Styles -->
<link href="{{ asset('assets/global/plugins/bootstrap-toastr/toastr.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Select2 Style -->
<link href="{{ asset('assets/global/plugins/select2material/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('assets/global/plugins/select2material/css/select2-bootstrap.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('assets/global/plugins/select2material/css/pmd-select2.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('page-title', 'Cambiar Estudiantes a Grupo')


@section('page-description', 'Cambiar estudiantes a grupo.')

@section('content')
    <div class="col-md-12">
        

        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Asignar Estudiante - Grupo'])
            <div class="content" id="main_registro" class="row" data-url="service" ></div>
            <div class="row">
                <div class="content" id="main" class="row" data-url="{{ url('/') }}" ></div>
                <div class="col-md-6 col-md-offset-3">
              
                        {{ Form::open(['class' => 'horizontal-form', 'novalidate' => 'novalidate', 'id' => 'tipo_actividad', 'method' => 'POST' , 'url' => route('estudiantes.show.grupo') ]) }}
                                           
                            <div class="form-body">

                                <div class="row">
                                    <div class="col-md-12 form-group form-md-line-input has-success">
                                        <div class="input-icon">
                                            <label for="form_control_1">Vigencia:</label>
                                            {!!Form::select('i_year',$years, ['label' => '1. Tipo de usuarios asignados'],['class'=>'form-control','data-live-search'=>'true','title'=>'Indique la vigencia','data-size'=>'8', 'id'=>'i_year'])!!}  
                                        </div>
                                    </div>  

                                    <div class="col-md-12 form-group form-md-line-input has-success">
                                        <div class="input-icon">
                                            <label class="mdb-main-label">Grado:</label>
                                            {!!Form::select('i_grados',$grados, [ 'required'], [
                                                'id' => 'i_grados',
                                                'class'=>'form-control selectpicker',
                                                'data-live-search'=>'true',
                                                'title'=>'Seleccione Grado',
                                                ])!!}  
                                        </div>
                                    </div>

                                </div>                                
                            </div>                                

                            <div class="form-actions text-right">
                                {{ Form::submit('Buscar Estudiantes', ['class' => 'btn green', 'id' => 'btn_edit']) }}
                            </div>

                        {{ Form::close() }}
                    </form>
                </div>
            </div>
           
        @endcomponent

        
        @if($estudiantes!=null)
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-forumbee', 'title' => 'Resultados búsqueda'])
               <div class="row">
                   <div class="col-xs-6 col-md-6 text-center">
                        <h3>{{($vigenciaSelec) ? $vigenciaSelec :''}}</h3>
                   </div>
                   <div class="col-xs-6 col-md-6 text-center">
                        <h3>{{($gradoSelec) ?  $gradoSelec :''}}</h3>
                   </div>
                   <div class="col-xs-12 col-md-12">
                       <table class="display responsive no-wrap table table-min" cellspacing="0" id='TablaTipoActividad'>
                          <thead>
                            <tr>
                              <th>ID</th>
                              <th>Estudiante</th>
                              <th>Grupo</th>
                              <th>Activo</th>
 
                              
                            </tr>
                          </thead>
                          <tfoot>
                            <tr class="estado" >
                                <th>ID</th>
                                <th>Estudiante</th>
                                <th>Grupo</th> 
                                <th>Activo</th> 
                          
                            </tr>
                          </tfoot>
                          <tbody>
                             
                            @foreach($estudiantes as $estudiante)
                                @php
                                    //dd($estudiantes);   
                                @endphp
                                <?php $estado=""; ?>
                               
                                <tr data-row="{{ $estudiante['id'] }}">
                                
                                    <td>
                                        {{ $estudiante['id'] }}                                  
                                    </td>
                                    <td>
                                        {{ $estudiante['name'] }}                                  
                                    </td>
                                    <td>
                                        {{ $estudiante['vc_grupo'] }}                                  
                                    </td>
                                    <td>
                                        @if( $estudiante['vc_grupo'] != "No registra")
                                        <div class="mt-checkbox-list">
                                            <label class="mt-checkbox"> 
                                                <input type="checkbox" id="check #{{$estudiante['id']}}" value="{{ $estudiante['id'] }}" name="check #{{$estudiante['id']}}" {{ $estado }}  data-target="#check" data-rel="{{$estudiante['id']}}">
                                                <span></span>
                                            </label>    
                                            <span class="label label-success" id="{{$estudiante['id']}}_id_label_ok"></span>
                                            <span class="label label-danger" id="{{$estudiante['id']}}_id_label_dele"></span>
                                        </div>
                                        @endif 
                                    </td>
                                   

                                </tr>
                            @endforeach
                          </tbody>
                        </table>
                   </div>
               </div> 

                          
            @endcomponent
        @endif


        @if($estudiantes!=null )
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-forumbee', 'title' => 'Asignacion de grupos'])

            @if($grupos!=null)
                <div class="row">

                <div class="col-md-6 col-md-offset-3">
                    {{ Form::open(['class' => 'horizontal-form', 'id' => 'id_form_grupos', 'method' => 'POST'  ]) }}
                     <div class="form-body">
                                <div class="row">
                                    <div class="col-md-12 form-group form-md-line-input has-success">
                                        <div class="input-icon">
                                            <input type="hidden" name="id_usuario" id="id_usuario" value="0">
                                            <label class="mdb-main-label">Grupos:</label>
                                              {!!Form::select('i_fk_grupo',$grupos, null ,[
                                        'class'=>'selectpicker form-control',
                                        'data-live-search'=>'true',
                                        'id'=>'i_fk_grupo',                                
                                        'data-live-search'=>'true',
                                        'required'=>'true',
                                        'placeholder'=>'Seleccione el grupo'])!!}  
                                        </div>
                                    </div>

                                </div>                                
                            </div>                                

                            <div class="form-actions text-center">
                               {{ Form::submit('Cambiar de Grupo', ['class' => 'btn green', 'id' => 'btn_submit_2']) }}
                            </div>
                            {{ Form::close() }}

              
                 
                </div>
            </div>                              
    

            @else
           <h5>Lo sentimos no existen grupos para este curso actualmente</h5>

            @endif


                                   


                                  
            @endcomponent
        @endif

       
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
<!-- My Script -->
<script src="{{ asset('js/tipo-actividad/tipo-actividad.js?v=0.0') }}" type="text/javascript"></script>

@endpush


@push('functions')
<script>
    jQuery(document).ready(function () {

        @if (session('message'))
            swal({
                title: "{{ session('title') }}",
                text: "{{ session('message') }}",
                buttonsStyling: false,
                confirmButtonClass: "btn btn-success",
                type: "{{ session('type') }}",
            });
        @endif

        var table =  $('#TablaTipoActividad').DataTable({
                        paging: false,     // Desactiva la paginación
                        responsive: false  // Desactiva la respuesta (responsiveness)
                    });
        table.column(2).order('asc').draw();


        valor_checkbox();

            function valor_checkbox() {
                 var id = [];
                     $('input[type=checkbox]:checked').each(function() {
                            if($(this).val()!= 'on'){
                                  id.push($(this).val());
                            }
                  
                     });

             $("#id_usuario").val(id);
            }


        /*$('input[type=checkbox]').on('change', function() {
            if ($(this).is(':checked') ) {

            } else {

            }
            valor_checkbox();
            });*/


            $('#id_form_grupos').on('submit', function (e) {
                e.preventDefault();
                valor_checkbox();
                var formData = new FormData(document.getElementById('id_form_grupos'));
                $.ajax({
                    url: '{{ route('cambiar_grupo') }}',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    dataType: "json",
                    success: function (data) {
                        //console.log(data.message);
                      //  toastr.info(data.mensaje);
           
                          swal({
                            title:  data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                            });
                    }
                });
            });



        

     



   


        
       /* $("#i_grados").change(function()
        {
            var val_grado    = $('#i_grados').val();
            var val_vigencia = $('#i_year').val();
          
          var data = {
            'val_grado'    : val_grado,
            'val_vigencia' : val_vigencia
          }

          $.post(
            URL+"/obtener-grupos",
            data
          ).then(function(data) {
             options = [];
              
              $.each(data, function(indice, valor) {     
                    options+= "<option value='" +valor.id+"' >" + valor.text + "</option>";
              }); 

              $("#i_grupos").html(options);
              //$(".selectpicker").selectpicker('refresh');   
          });            
        });*/

    });
</script>
@endpush