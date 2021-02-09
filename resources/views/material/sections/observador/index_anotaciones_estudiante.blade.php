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
    {{---<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">

        <link href="http://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/global/plugins/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/global/plugins/simple-line-icons/simple-line-icons.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap-rtl.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/global/plugins/bootstrap-switch/css/bootstrap-switch-rtl.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- BEGIN THEME GLOBAL STYLES -->
        <link href="{{ asset('assets/global/css/components-rtl.min.css') }}" rel="stylesheet" id="style_components" type="text/css" />
        <link href="{{ asset('assets/global/css/plugins-rtl.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- END THEME GLOBAL STYLES -->
        <!-- BEGIN THEME LAYOUT STYLES -->
        <link href="{{ asset('assets/layouts/layout/css/layout-rtl.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/layouts/layout/css/themes/darkblue-rtl.min.css') }}" rel="stylesheet" type="text/css" id="style_color" />
        <link href="{{ asset('assets/layouts/layout/css/custom-rtl.min.css') }}" rel="stylesheet" type="text/css" />--}}

    <link href="http://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css" />




@endpush

@section('page-title', 'Observador Estudiantil Digital')

@section('content')
    <div class="col-md-12">

        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Anotaciones en el observador Estudiante', 'color' => 'purple'])
       @if($anotaciones->count() != 0)
        @foreach($anotaciones as $anotacion)
       
<div class="mt-element-card ">
    <div class="mt-card-item">
  <div class="mt-card-header" id="headingTwo">
      <h5 >
        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo{{$anotacion->i_pk_id}}" aria-expanded="false" aria-controls="collapseTwo{{$anotacion->i_pk_id}}">
          Anotacion del : {{$anotacion->dt_fecha_observacion}} para el estudiante {{$estudiante->name.' '.$estudiante->vc_primer_apellido}}
        </button>
      </h5>
    </div>  

    <div id="collapseTwo{{$anotacion->i_pk_id}}" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
      <div class="card-body">
       {{ Form::open(['class' => 'horizontal-form', 'id' => $anotacion->i_pk_id, 'method' => 'GET'  ]) }}
                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group form-md-line-input has-success"> 
                                 <label for="form_control_1">Fecha de la observación (*)</label>
                                {!!Form::date('fecha', $anotacion->dt_fecha_observacion,[
                                    'class'=>'form-control',
                                    'id'=>$anotacion->i_pk_id.'fecha', 
                                    'disabled' => 'disabled',
                                    'placeholder'=>'Seleccione la fecha'])!!}
                                    <span class="help-block"></span> 
                            </div>
                        </div>
                        <div class="col-md-12"></div>
                        <div class="col-md-6">
                            <div class="form-group form-md-line-input has-success"> 
                                <label for="form_control_1">Observación</label>
                                {!!Form::textarea('observacion',$anotacion->vc_observacion,
                                [
                                    'class'=>'form-control',
                                    'id'=>$anotacion->i_pk_id.'observacion', 
                                    'disabled' => 'disabled',
                                    'row'=>'2',

   
                                ])!!}
                            </div>
                        </div>
                
                        <div class="col-md-6">
                            <div class="form-group form-md-line-input has-success"> 
                                <label for="form_control_1">Acciones Pedagógicas</label>
                                {!!Form::textarea('acciones',$anotacion->vc_acciones,
                                [
                                    'class'=>'form-control',
                                    'id'=>$anotacion->i_pk_id.'acciones', 
                                    'disabled' => 'disabled', 
                                    'row'=>'2',

         
                                ])!!}
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group form-md-line-input has-success"> 
                                <label for="form_control_1">Seguimiento</label>
                                {!!Form::textarea('seguimiento',$anotacion->vc_seguimiento,
                                [
                                    'class'=>'form-control',
                                    'id'=>$anotacion->i_pk_id.'seguimiento', 
                                    'disabled' => 'disabled', 
                                    'row'=>'2',

                                ])!!}
                            </div>
                        </div>
                
                        <div class="col-md-6">
                            <div class="form-group form-md-line-input has-success"> 
                                <label for="form_control_1">Resultado Obtenido</label>
                                {!!Form::textarea('obtenido',$anotacion->vc_resultado,
                                [
                                    'class'=>'form-control',
                                    'id'=>$anotacion->i_pk_id.'obtenido', 
                                    'disabled' => 'disabled', 
                                    'row'=>'2',


                                ])!!}
                            </div>
                        </div>
                
                        <div class="col-md-6">
                            <div class="form-group form-md-line-input has-success"> 
                                <label for="form_control_1">Descargos del Estudiante</label>
                                {!!Form::textarea('descargos',$anotacion->vc_descargos,
                                [
                                    'class'=>'form-control',
                                    'id'=>'descargos', 
                                    'row'=>'2',

                                    'required'=>'true',
                                ])!!}
                            </div>
                        </div>
                
                        <div class="col-md-6">
                            <div class="form-group form-md-line-input has-success"> 
                                <label for="form_control_1">Compromisos del Estudiante</label>
                                {!!Form::textarea('compromisos',$anotacion->vc_compromisos,
                                [
                                    'class'=>'form-control',
                                    'id'=>'compromisos', 
                                    'row'=>'2',
                                    'required'=>'true',
                                ])!!}
                            </div>
                        </div>                
                                <div class="form-body">
                                    <input type="hidden" id="i_pk_id" name="i_pk_id" value={{$anotacion->i_pk_id}}>
                                </div>                                

                                <div class="row">
                                    <div class="col-md-12 form-group form-md-line-input has-success">
                                        <div class="form-actions noborder text-center">
                                            {{ Form::submit('Guardar Cambios', ['class' => 'btn green', 'id' =>$anotacion->i_pk_id.'boton' ]) }}
                                        </div>
                                    </div>
                                </div>

                        </div>
                    </div>                              
                    {{ Form::close() }}
      </div>
</div>
    




</div>

    


            @endforeach
       @else

       <h6>El estudiante no cuenta con ninguna anotacion en el observador</h6>
       @endif
           
                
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

           {{-- $('#3').on('submit', function (e) {
                e.preventDefault();

                var estudiante =$("#estudiante").val();
                var grupo =$("#grupo").val();
                $("#id_grupo").val(grupo);
                $("#id_estudiante").val(estudiante);
                console.log($("#i_pk_id").val());
                console.log($("#descargos").val());
                console.log($("#compromisos").val());
               // var formData = new FormData(document.getElementById('id_form_observacion'+$("#i_pk_id").val()));
                $.ajax({
                    url: '{{ route('edit_observacion_estudiante') }}',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    dataType: "json",
                    success: function (data) {

                            swal({
                            title:  data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                            });
                    }
                });
            });--}}

 

          
           @foreach($anotaciones as $anotacion)

            $('#{{$anotacion->i_pk_id}}').on('submit', function (e) {
                e.preventDefault();

                var estudiante =$("#estudiante").val();
                var grupo =$("#grupo").val();
                $("#id_grupo").val(grupo);
                $("#id_estudiante").val(estudiante);
                console.log($("#i_pk_id").val());
                console.log($("#descargos").val());
                console.log($("#compromisos").val());
                var formData = new FormData(document.getElementById('{{$anotacion->i_pk_id}}'));
                $.ajax({
                    url: '{{ route('edit_observacion_estudiante') }}',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    dataType: "json",
                    success: function (data) {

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
            @endforeach 


            
            /* $('#i_pk_id'+$("#i_pk_id").val()).on('submit', function (e) {
                e.preventDefault();

                var estudiante =$("#estudiante").val();
                var grupo =$("#grupo").val();
                $("#id_grupo").val(grupo);
                $("#id_estudiante").val(estudiante);
                console.log($("#i_pk_id").val());
                console.log($("#descargos").val());
                console.log($("#compromisos").val());
               // var formData = new FormData(document.getElementById('id_form_observacion'+$("#i_pk_id").val()));
                {{--$.ajax({
                    url: '{{ route('edit_observacion_estudiante') }}',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    dataType: "json",
                    success: function (data) {

                            swal({
                            title:  data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                            });
                    }
                });--}}
            });*/

     

});
</script>
@endpush