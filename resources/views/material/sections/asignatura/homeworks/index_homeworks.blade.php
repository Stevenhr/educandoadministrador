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
<!-- Select2 Style -->
    <link href="{{ asset('assets/global/plugins/select2material/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/select2material/css/select2-bootstrap.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/select2material/css/pmd-select2.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Style dataTable personalizado -->
    <link href="{{ asset('css/estilos_datatable.css') }}" rel="stylesheet" type="text/css" />
<!-- Select picker -->
    <link href="{{ asset('assets/global/plugins/bootstrap-select/css/bootstrap-select.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Estilo general -->
    <link href="{{ asset('css/general.css') }}" rel="stylesheet" type="text/css" />

@endpush

@section('page-title', 'Actividades, talleres, o trabajos')


@section('page-description', '')

@section('content')

    <div class="col-md-12">

        @component('themes.bootstrap.components.portlet', ['icon' => '', 'title' => '', 'color' => 'purple'])
        
        <div class="row">
            @php
                //dd($trabajos);   
            @endphp
            <div class="col-lg-12">
                <div class="portlet light portlet-fit bordered">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class=" icon-layers font-green"></i>
                            <span class="caption-subject font-green bold uppercase">ACTIVIDADES</span>
                            <div class="caption-desc font-grey-cascade"> Aca encontraras Actividades, tareas o cuestionarios que debes realizar. </div>
                        </div>
                    </div>
                    <div class="portlet-body">
                        <div class="mt-element-list">
                            <div class="mt-list-head list-simple ext-1 font-white bg-blue-chambray">
                                <div class="list-head-title-container">
                                    <h3 class="list-title">Lista de actividades</h3>
                                </div>
                            </div>
                            <div class="mt-list-container list-simple ext-1 group">
                                <a class="list-toggle-container" data-toggle="collapse" href="#completed-simple" aria-expanded="false">
                                    <div class="list-toggle done uppercase"> Completadas
                                        <span class="badge badge-default pull-right bg-white font-green bold">2</span>
                                    </div>
                                </a>
                                <div class="panel-collapse collapse in" id="completed-simple">
                                    <ul>
                                        <li class="mt-list-item done">
                                            <div class="list-icon-container">
                                                <i class="icon-check"></i>
                                            </div>
                                            <div class="list-datetime"> 8 Nov </div>
                                            <div class="list-item-content">
                                                <h3 class="uppercase">
                                                    <a href="javascript:;">Concept Proof</a>
                                                </h3>
                                            </div>
                                        </li>
                                        <li class="mt-list-item done">
                                            <div class="list-icon-container">
                                                <i class="icon-check"></i>
                                            </div>
                                            <div class="list-datetimet"> <a href="#" class="">Detalles</a> </div>
                                            <div class="list-item-content">
                                                <h3 class="uppercase">
                                                    <a href="javascript:;">Listings Feature</a>
                                                </h3>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <a class="list-toggle-container" data-toggle="collapse" href="#pending-simple" aria-expanded="false">
                                    <div class="list-toggle uppercase"> Pendientes
                                        <span class="badge badge-default pull-right bg-white font-dark bold">3</span>
                                    </div>
                                </a>
                                <div class="panel-collapse collapse" id="pending-simple">
                                    <ul>
                                        <li class="mt-list-item">
                                            <div class="list-icon-container">
                                                <i class="icon-close"></i>
                                            </div>
                                            <div class="list-datetime"> 8 Nov </div>
                                            <div class="list-item-content">
                                                <h3 class="uppercase">
                                                    <a href="javascript:;">Listings Feature</a>
                                                </h3>
                                            </div>
                                        </li>
                                        <li class="mt-list-item">
                                            <div class="list-icon-container">
                                                <i class="icon-close"></i>
                                            </div>
                                            <div class="list-datetime"> 8 Nov </div>
                                            <div class="list-item-content">
                                                <h3 class="uppercase">
                                                    <a href="javascript:;">Listings Feature</a>
                                                </h3>
                                            </div>
                                        </li>
                                        <li class="mt-list-item">
                                            <div class="list-icon-container">
                                                <i class="icon-close"></i>
                                            </div>
                                            <div class="list-datetime"> 8 Nov </div>
                                            <div class="list-item-content">
                                                <h3 class="uppercase">
                                                    <a href="javascript:;">Listings Feature</a>
                                                </h3>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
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
    <script src="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.min.js') }}" type="text/javascript"></script>
<!-- Validation Scripts -->
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/jquery.validate.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/additional-methods.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/localization/messages_es.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/form-validation-md.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/general-request.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/presupuesto/anteproyecto.js?v=')}} {{ time() }}" type="text/javascript"></script>
<!-- Select2 Script -->
    <script src="{{ asset('assets/global/plugins/select2/js/select2.full.min.js') }}" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/i18n/es.js"></script>
<!-- Select picker -->
    <script src="{{ asset('assets/global/plugins/bootstrap-select/js/bootstrap-select.min.js') }}" type="text/javascript"></script>
    <!-- DatePicker --> 
    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script> 
@endpush


@push('functions')
<script>
    jQuery(document).ready(function () {
        
        @if (session('message'))
            $('#id').val(0);
            swal({
                title: "{{ session('title') }}",
                text: "{{ session('message') }}",
                buttonsStyling: false,
                confirmButtonClass: "btn btn-success",
                type: "{{ session('type') }}",
            });
        @endif
        {{-- cuando no se envía por redirect --}}
        @if (isset($message))
            $('#id').val(0);
            swal({
                title: "{{ $title }}",
                text: "{{ $message }}",
                buttonsStyling: false,
                confirmButtonClass: "btn btn-success",
                type: "{{ $type }}",
            });
        @endif  
   
    });
</script>
@endpush