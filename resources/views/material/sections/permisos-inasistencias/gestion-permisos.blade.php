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
 <!-- BEGIN PAGE LEVEL PLUGINS -->
<link href="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css') }}" rel="stylesheet" type="text/css" />
<!-- END PAGE LEVEL PLUGINS -->
<link href="{{ asset('assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet" type="text/css" />



@endpush

@section('page-title', 'Gestion de Permisos')

@section('content')
<div class="col-md-12"  id="main" data-url="{{URL::to('/')}}">
  @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Gestion de permisos', 'color' => 'green'])
             <div class="row">
            <div class="col-md-12">
                
                    
            

                          {{ Form::open(['role' => 'form','id' => 'guardar', 'class'=> 'm-portlet', 'method' => 'POST'  ]) }}           
                         {{--  @include('material.sections.permisos-inasistencias.form.form_gestion_permisos') --}}



                            {{ Form::close() }}

                        <iframe loading="lazy" style="position: absolute; width: 100%; height: 100%; top: 0; left: 0; border: none; padding: 0;margin: 0;"
                           src="https://www.canva.com/design/DAHGK-m39lU/_xQivofmSsi-0I51HdnXIQ/watch?embed"  allowfullscreen="allowfullscreen" allow="fullscreen">
                         </iframe>

                                
                     
            </div>
        </div>
            <hr>
           

           

            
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
<!-- BEGIN PAGE LEVEL PLUGINS -->
<script src="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js') }}" type="text/javascript"></script>
<!-- END PAGE LEVEL PLUGINS -->
<script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>


@endpush

@push('functions')

    <script>
        var vURL = null;
       $(document).ready(function() {

        vURL = $('#main').data('url'); 
                @if (session('message')) 
                swal({
                    title: "{{ session('title') }}",
                    text: "{{ session('message') }}",
                    buttonsStyling: false,
                    confirmButtonClass: "btn btn-success",
                    type: "{{ session('type') }}",
                });
                 @endif  
    

                $('#guardar').on('submit', function (e) {
                          e.preventDefault();;
                          console.log($('#asignaturas').val());
                           var formData = new FormData(this);

                               $.ajax({
                                url: '{{ route('enviar_solicitud') }}',
                                method: 'POST',
                                data: formData,
                                processData: false,
                                contentType: false
                            }).done(function (data) {
                                mostrarMensaje(data);
                                limpiar()
                               
                            }); 
                            


                        
                });

          function mostrarMensaje(data){
                swal({
                   title:  data.title,
                   text: data.message ,
                   buttonsStyling: false,
                   confirmButtonClass: "btn btn-success",
                   type: data.type,
                 });

          }

           function limpiar(){

             
            $("#estudiante").val('default');
            $("#estudiante").selectpicker("refresh");
            $("#vigencia").val('default');
            $("#vigencia").selectpicker("refresh");
            $("#modulo").val('default');
            $("#modulo").selectpicker("refresh");
            $("#tipoPermiso").val('default');
            $("#tipoPermiso").selectpicker("refresh");
            $("#asignaturas").val('default');
            $("#asignaturas").selectpicker("refresh");
            $("#fecha").val('default');
            $("#descripcion").val('');
            $('#archivo').val('')
            
            document.getElementById('guardar').reset();

              }

            $('#estudiante').change(function(e) {
              
                var datos = {
                 'estudiante' : $(this).val() ,
                 'fecha':$('#fecha').val()
                 };

                 if(datos.estudiante !='' && datos.estudiante!= null && datos.fecha !='' && datos.fecha!= null ){
                    llenarAsignaturas(datos);
                 }
            });


            $('#fecha').change(function(e) {
              
                var datos = {
                 'estudiante':$('#estudiante').val(),
                 'fecha' : $(this).val()
                 };

                 if(datos.estudiante !='' && datos.estudiante!= null && datos.fecha !='' && datos.fecha!= null ){
                    llenarAsignaturas(datos);
                 }
    
            });


           function llenarAsignaturas(datos){
                $.post(
                    vURL+'/permiso-inasistencia/obtener-asignaturas-estudiante',
                    datos,
                    function(data)
                    {  
                      $optionsAsignaturas='';
                      $.each(data.asignaturas,function(index,asignatura){
                        $optionsAsignaturas+='<option value="'+asignatura.i_pk_id+'">'+asignatura.vc_nombre+'</option>';
                      });
                      $("#asignaturas").html($optionsAsignaturas);
                      $(".selectpicker").selectpicker('refresh');
                      $(".selectpicker").selectpicker('refresh');
                      

                    }            
                );  
            }


            $('#tipoPermiso').change(function(e) {

              var opcionSeleccionada =$("#tipoPermiso option:selected").text();
              if(opcionSeleccionada == "CITA MÉDICA" || opcionSeleccionada == "VIAJE" || opcionSeleccionada == "ENFERMEDAD" || opcionSeleccionada == "INCAPACIDAD MÉDICA"){
                $("#archivo").prop('required',true);
              }else{
                $("#archivo").prop('required',false);
              }
               
                
            });

        

});

    </script>
@endpush