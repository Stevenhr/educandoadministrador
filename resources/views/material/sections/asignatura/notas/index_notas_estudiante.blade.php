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
        <!-- BEGIN PAGE LEVEL PLUGINS -->
        <link href="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('page-title', 'Mis Notas')
@section('page-description', 'Visualizacion de Notas.')



@section('content')
    <div class="col-md-12">
        
            
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' =>"Mis notas" , 'color' => 'green']) 
        <div class="row">

            
            <div class="col-md-12 text-center ">
                <h2 ><b>{{$datosestudiante->FullApellidos}}</b></h2>
                <h4 class="font-grey-gallery"><b>GRUPO {{$grupo->vc_grupo}}</b></h4><br><br>
            </div>


            <div class="tabbable-custom nav-justified">
                <ul class="nav nav-tabs nav-justified">
                 
                    <li>
                        <a href="#tab_1_1_1" data-toggle="tab"> Periodo I </a>
                    </li>
                    <li>
                        <a href="#tab_1_1_2" data-toggle="tab"> Periodo II </a>
                    </li>
                    <li>
                        <a href="#tab_1_1_3" data-toggle="tab"> Periodo III </a>
                    </li>
                    <li>
                        <a href="#tab_1_1_4" data-toggle="tab"> Periodo IV </a>
                    </li>
                  
                </ul>
                <div class="tab-content">
                    <div class="tab-pane " id="tab_1_1_1">
                     
                        <div class="row">
                        @component('themes.bootstrap.components.tab', ['icon' => 'fa fa-building-o', 'title' =>"Mis notas" , 'color' => 'green', 'grupo' => $grupo,'docente' => $docente,'estudiante' => $estudiante,'periodo' => $periodo1]) 
                        @endcomponent
                        
                        </div>
                     
                    </div>

                    <div class="tab-pane active" id="tab_1_1_2">
                     
                     <div class="row">
                        @component('themes.bootstrap.components.tab', ['icon' => 'fa fa-building-o', 'title' =>"Mis notas" , 'color' => 'green', 'grupo' => $grupo,'docente' => $docente,'estudiante' => $estudiante,'periodo' => $periodo2]) 
                        @endcomponent
                        
                        </div>
                    
                    </div>

                    <div class="tab-pane " id="tab_1_1_3">
                        <div class="row">
                            @component('themes.bootstrap.components.tab', ['icon' => 'fa fa-building-o', 'title' =>"Mis notas" , 'color' => 'green', 'grupo' => $grupo,'docente' => $docente,'estudiante' => $estudiante,'periodo' => $periodo3]) 
                            @endcomponent
                        
                        </div>
                    
                    </div>

                    <div class="tab-pane " id="tab_1_1_4">
                        <div class="row">
                            @component('themes.bootstrap.components.tab', ['icon' => 'fa fa-building-o', 'title' =>"Mis notas" , 'color' => 'green', 'grupo' => $grupo,'docente' => $docente,'estudiante' => $estudiante,'periodo' => $periodo4]) 
                            @endcomponent
                        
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
<!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js') }}" type="text/javascript"></script>

    
@endpush


@push('functions')
<script>
    jQuery(document).ready(function () {
        
            $(document).on('click','.buton-crear-solucion',function(e){
                e.preventDefault();
                    
                    var formm=$(this).data("form");
                    var formData = new  FormData(document.getElementById(formm));
                    let btuto = this;
                    btuto.disabled = true;
                    btuto.value = 'Espere por favor...';

                    $.ajax({
                        url: '{{ route('guardar_trabajo_solucion') }}',
                        type: 'POST',
                        data: formData,
                        contentType: false,
                        cache: false,
                        processData: false,
                        dataType: "json",
                        success: function (data) {
                            
                            document.getElementById('evidencia_btn'+data.id_trabajo).style.display="block";
                            document.getElementById('evidencia_btn'+data.id_trabajo).setAttribute('href', data.ruta);
                            document.getElementById(formm).elements['id_nota'].value=data.id_nota;
                            
                            btuto.value = 'Guardar Solución';
                            btuto.disabled = false;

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
    });
</script>
@endpush