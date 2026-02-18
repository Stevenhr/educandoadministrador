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

@section('page-title', 'Adelántate')

@section('content')
    <div class="col-md-12">

@component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Adelántate', 'color' => 'purple'])
    <div class="row">
        <div class="col-md-12">
            <div class="tabbable-line">
                <ul class="nav nav-tabs ">
                    <li class="active">
                        <a href="#portlet_tab1" data-toggle="tab">Adelántate</a>
                    </li>
                    <!--
                    <li class="">
                        <a href="#portlet_tab2" data-toggle="tab">Enviados</a>
                    </li>-->
                </ul>
                <div class="tab-content">
                    <div class="tab-pane active" id="portlet_tab1">
                        @if($comunicados->count() != 0)
                            @foreach($comunicados as $comunicado)
                                @php
                                    //dd($comunicado);   
                                @endphp
                                @if($comunicado->docente->tiposPersona) 
                                    @foreach ($comunicado->docente->tiposPersona as $tipo)   
                                        @php
                                            $arrayRoles = $tipo->vc_tipo; 
                                        @endphp  
                                    @endforeach  
                                @endif
                                <div class="mt-element-card ">
                                    <div class="mt-card-item">
                                        <div class="mt-card-header" id="headingTwo">
                                            <h5 >
                                                <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo{{$comunicado->i_pk_id}}" aria-expanded="false" aria-controls="collapseTwo{{$comunicado->i_pk_id}}">
                                                Comunicado del : {{$comunicado->updated_at}} Por: {{$comunicado->docente->full_name}}  Rol: {{ $arrayRoles }}
                                                </button>
                                            </h5>
                                        </div>  
                                
                                        <div id="collapseTwo{{$comunicado->i_pk_id}}" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                                        <div class="card-body">
                                            {{ Form::open(['class' => 'horizontal-form', 'id' => $comunicado->i_pk_id, 'method' => 'GET'  ]) }}
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group form-md-line-input has-success"> 
                                                            <label for="form_control_1">Comunicado</label><br>
                                                            <div style="line-height:1.6;">
                                                                {!! str_replace('</span><span>', '</span><br><br><span>', $comunicado['vc_comunicado']) !!}
                                                            </div>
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
                        @if($comunicadosSend->count() != 0)
                            @foreach($comunicadosSend as $send)
                                @if($send->estudiante->tiposPersona) 
                                    @foreach ($send->estudiante->tiposPersona as $tipo)   
                                        @php
                                            $arrayRoles = $tipo->vc_tipo; 
                                        @endphp  
                                    @endforeach  
                                @endif
                                <div class="mt-element-card ">
                                    <div class="mt-card-item">
                                        <div class="mt-card-header" id="headingTwo">
                                            <h5 >
                                                <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo{{$send->i_pk_id}}" aria-expanded="false" aria-controls="collapseTwo{{$send->i_pk_id}}">
                                                Comunicado del : {{$send->updated_at}} Enviado a: {{$send->estudiante->full_name}}  Rol: {{ $arrayRoles }}
                                                </button>
                                            </h5>
                                        </div>  
                                
                                        <div id="collapseTwo{{$send->i_pk_id}}" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                                        <div class="card-body">
                                            {{ Form::open(['class' => 'horizontal-form', 'id' => $send->i_pk_id, 'method' => 'GET'  ]) }}
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group form-md-line-input has-success"> 
                                                            <label for="form_control_1">Comunicado</label><br>
                                                            <span> {!! $send['vc_comunicado'] !!} </span>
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