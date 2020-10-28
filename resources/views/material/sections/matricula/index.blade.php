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

@endpush

@section('page-title', 'Gestión de Matrícula')


@section('page-description', 'ver, crear, modificar y eliminar datos matrícula')

@section('content')
    <div class="col-xs-12">
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'MATRICULAS ADQUIRIDAS'])
        <div class="row">
            @include('material.sections.matricula.form.misMatriculas')
        </div>
        @endcomponent
    </div>
   
   
    @if($matricula)

    <div class="col-xs-12">
        @php
         $tituloMatricula = "MATRICULA - ".str_pad($matricula['i_pk_id'],3,"0",STR_PAD_LEFT);
        @endphp
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => $tituloMatricula ])
        <div class="row">
            <div class="col-xs-12">
                <h3 style = "text-align: center">FORMULARIO DE MATRICULA <br> <b>M-{{ str_pad($matricula['i_pk_id'],3,"0",STR_PAD_LEFT) }} </b></h3>
                <p>Se habilita el registro del alumno con registro de matricula numero: {{ str_pad($matricula['i_pk_id'],3,"0",STR_PAD_LEFT) }} <b>Siga los siguientes pasos: </b></p>
                <br><br>
            </div>
        </div>
        <div class="row">
                <div class="tabbable-custom nav-justified">
                    <ul class="nav nav-tabs nav-justified">
                        <li class="active">
                            <a href="#tab_1_1_1" data-toggle="tab"> <b>  <i class="fa fa-remove"></i>     DATOS DEL ESTUDIENTE</b> </a>
                        </li>
                        <li>
                            <a href="#tab_1_1_2" data-toggle="tab"> <b> <i class="fa fa-remove"></i>    HISTORIA ACADÉMICA</b></a>
                        </li>
                        <li>
                            <a href="#tab_1_1_3" data-toggle="tab">  <b><i class="fa fa-remove"></i>    INFORMACION ADIONAL </b> </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab_1_1_1">
                            <div  class="row">
                                @include('material.sections.matricula.form.formRegistro')
                            </div>
                        </div>
                        <div class="tab-pane" id="tab_1_1_2">
                            <p> Howdy, I'm in Section 2. </p>
                            <p> Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut aliquip ex ea commodo consequat. Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie
                                consequat. Ut wisi enim ad minim veniam, quis nostrud exerci tation. </p>
                            <p>
                                <a class="btn green" href="ui_tabs_accordions_navs.html#tab_1_1_2" target="_blank"> Activate this tab via URL </a>
                            </p>
                        </div>
                        <div class="tab-pane" id="tab_1_1_3">
                            <p> Howdy, I'm in Section 3. </p>
                            <p> Duis autem vel eum iriure dolor in hendrerit in vulputate. Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut aliquip ex ea commodo consequat. Duis autem vel
                                eum iriure dolor in hendrerit in vulputate velit esse molestie consequat </p>
                            <p>
                                <a class="btn yellow" href="ui_tabs_accordions_navs.html#tab_1_1_3" target="_blank"> Activate this tab via URL </a>
                            </p>
                        </div>
                    </div>
                </div>
            
        </div>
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
@endpush


@push('functions')
<script>
    jQuery(document).ready(function () {

   
    });
</script>
@endpush