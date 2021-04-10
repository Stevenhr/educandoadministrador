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

    <link href="http://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css" />

@endpush

@section('page-title', 'Mis Solicitudes de Permisos')

@section('content')
    <div class="col-md-12">

@component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Solicitudes de permisos', 'color' => 'purple'])
    <div class="row">
        <div class="col-md-12">
            <div class="tabbable-line">
                <ul class="nav nav-tabs ">
                    <li class="active">
                        <a href="#portlet_tab1" data-toggle="tab">Aprobados</a>
                    </li>
                    <li class="">
                        <a href="#portlet_tab2" data-toggle="tab">Rechazados</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane active" id="portlet_tab1">
                        @if($permisosaprobe->count() != 0)
                            @foreach($permisosaprobe as $aprobado)
                                <div class="mt-element-card ">
                                    <div class="mt-card-item">
                                        <div class="mt-card-header" id="headingTwo">
                                            <h5 >
                                                <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo{{$aprobado->i_pk_id}}" aria-expanded="false" aria-controls="collapseTwo{{$aprobado->i_pk_id}}">
                                                Solicitud de permiso del : {{$aprobado->updated_at}} Estado: {{($aprobado->i_aprobado===1) ? 'APROBADO' : 'RECHAZADA'}} Asignatura:{{ $aprobado->asignatura->vc_nombre }} Tipo de permiso: {{  $aprobado->tipoPermiso->vc_parametro_detalle }}
                                                </button>
                                            </h5>
                                        </div>  
                                
                                        <div id="collapseTwo{{$aprobado->i_pk_id}}" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                                        <div class="card-body">
                                            {{ Form::open(['class' => 'horizontal-form', 'id' => $aprobado->i_pk_id, 'method' => 'GET'  ]) }}
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group form-md-line-input has-success"> 
                                                            <label for="form_control_1">Observación</label><br>
                                                            <span> {!! $aprobado['tx_observacion'] !!} </span>
                                                        </div>
                                                    </div>                     
                                            {{ Form::close() }}
                                                </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>     
                            @endforeach
                        @endif
                    </div>
                    <div class="tab-pane" id="portlet_tab2">
                        @if($permisosrecha->count() != 0)
                            @foreach($permisosrecha as $rechazado)
                                <div class="mt-element-card ">
                                    <div class="mt-card-item">
                                        <div class="mt-card-header" id="headingTwo">
                                            <h5 >
                                                <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo{{$rechazado->i_pk_id}}" aria-expanded="false" aria-controls="collapseTwo{{$rechazado->i_pk_id}}">
                                                    Solicitud de permiso del : {{$rechazado->updated_at}} Estado: {{($rechazado->i_aprobado===1) ? 'APROBADO' : 'RECHAZADA'}} Asignatura:{{ $rechazado->asignatura->vc_nombre }} Tipo de permiso: {{  $rechazado->tipoPermiso->vc_parametro_detalle }}
                                                </button>
                                            </h5>
                                        </div>  
                                
                                        <div id="collapseTwo{{$rechazado->i_pk_id}}" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                                        <div class="card-body">
                                            {{ Form::open(['class' => 'horizontal-form', 'id' => $rechazado->i_pk_id, 'method' => 'GET'  ]) }}
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group form-md-line-input has-success"> 
                                                            <label for="form_control_1">Observación</label><br>
                                                            <span> {!! $rechazado['tx_observacion'] !!} </span>
                                                        </div>
                                                    </div>                     
                                            {{ Form::close() }}
                                                </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>     
                            @endforeach
                        @endif
                    </div>    
                </div>
            </div>
        </div>
    </div>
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

});
</script>
@endpush