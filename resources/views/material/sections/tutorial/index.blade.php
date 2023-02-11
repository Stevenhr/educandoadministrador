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
<!-- Select picker -->
    <link href="{{ asset('assets/global/plugins/bootstrap-select/css/bootstrap-select.min.css') }}" rel="stylesheet" type="text/css" />

<style type="text/css">
    .video-responsive {
    position: relative;
    padding-bottom: 56.25%; /* 16/9 ratio */
    padding-top: 30px; /* IE6 workaround*/
    height: 0;
    overflow: hidden;
    }

    .video-responsive iframe,
    .video-responsive object,
    .video-responsive embed {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    }
</style>
@endpush

@section('page-title', 'Video Tutorial')


@section('page-description', 'Tutorial Módulo Presupuesto')

@section('content')
<div class="col-md-12">

        <div class="row">
            <div class="col-md-12"><br><H1>VIDEOTUTORIALES EDUCANDO</H1><br><hr></div>
        </div>
{{-- INICIO FILTROS --}}
        @component('themes.bootstrap.components.portlet', ['icon' => 'glyphicon glyphicon-user', 'title' => 'VIDEOTUTORIALES DIRECTIVOS Y DOCENTES'])
                                        
        <div class="row">
               
                <div class="col-md-12"><hr></div>

                <div class="col-md-3">
                    <div class="mt-element-ribbon bg-grey-cararra" style="height:390px">
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-default uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-user"></i>
                        </div>
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-danger uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-youtube"></i>
                        </div>
                       
                        <p class="ribbon-content">Gestión de mis grupos y trabajos. </p>

                            <div class="video-responsive">
                                <iframe  src="https://www.youtube.com/embed/OhNJMq9YP6Y" frameborder="0" allowfullscreen="allowfullscreen"></iframe>
                            </div>
                        
                    </div>
                </div>


                <div class="col-md-3">
                    <div class="mt-element-ribbon bg-grey-cararra" style="height:390px">
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-default uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-user"></i>
                        </div>
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-danger uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-youtube"></i>
                        </div>
                       
                        <p class="ribbon-content">Editar trabajos </p>

                            <div class="video-responsive">
                                <iframe  src="https://www.youtube.com/embed/Q5LiBRoLe7U" frameborder="0" allowfullscreen="allowfullscreen"></iframe>
                            </div>
                        
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="mt-element-ribbon bg-grey-cararra" style="height:390px">
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-default uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-user"></i>
                        </div>
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-danger uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-youtube"></i>
                        </div>
                       
                        <p class="ribbon-content">Editar mi perfil. </p>

                            <div class="video-responsive">
                                <iframe  src="https://www.youtube.com/embed/pcTwHoc-cKQ" frameborder="0" allowfullscreen="allowfullscreen"></iframe>
                            </div>
                        
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="mt-element-ribbon bg-grey-cararra" style="height:390px">
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-default uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-user"></i>
                        </div>
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-danger uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-youtube"></i>
                        </div>
                       
                        <p class="ribbon-content">Gestión Observador Académico. </p>

                            <div class="video-responsive">
                                <iframe  src="https://www.youtube.com/embed/GY1T-Y0JrlI" frameborder="0" allowfullscreen="allowfullscreen"></iframe>
                            </div>
                        
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="mt-element-ribbon bg-grey-cararra" style="height:390px">
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-default uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-user"></i>
                        </div>
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-danger uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-youtube"></i>
                        </div>
                       
                        <p class="ribbon-content">Registro de Inasistencias. </p>

                            <div class="video-responsive">
                                <iframe  src="https://www.youtube.com/embed/UkmK-jXB8lA" frameborder="0" allowfullscreen="allowfullscreen"></iframe>
                            </div>
                        
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="mt-element-ribbon bg-grey-cararra" style="height:390px">
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-default uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-user"></i>
                        </div>
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-danger uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-youtube"></i>
                        </div>
                       
                        <p class="ribbon-content">Comunicados y mis circulares. </p>

                            <div class="video-responsive">
                                <iframe  src="https://www.youtube.com/embed/S0mJJWR8WHQ" frameborder="0" allowfullscreen="allowfullscreen"></iframe>
                            </div>
                        
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="mt-element-ribbon bg-grey-cararra" style="height:390px">
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-default uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-user"></i>
                        </div>
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-danger uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-youtube"></i>
                        </div>
                       
                        <p class="ribbon-content">Aprobación solicitudes de permisos. (Coordinador) </p>

                            <div class="video-responsive">
                                <iframe  src="https://www.youtube.com/embed/hH6wZlgryQ4" frameborder="0" allowfullscreen="allowfullscreen"></iframe>
                            </div>
                        
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="mt-element-ribbon bg-grey-cararra" style="height:390px">
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-default uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-user"></i>
                        </div>
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-danger uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-youtube"></i>
                        </div>
                       
                        <p class="ribbon-content">Reporte de permisos. </p>

                            <div class="video-responsive">
                                <iframe  src="https://www.youtube.com/embed/bCTi-FKwAKc" frameborder="0" allowfullscreen="allowfullscreen"></iframe>
                            </div>
                        
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="mt-element-ribbon bg-grey-cararra" style="height:390px">
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-default uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-user"></i>
                        </div>
                        <div class="ribbon ribbon-vertical-left ribbon-border-dash-vert ribbon-color-danger uppercase">
                            <div class="ribbon-sub ribbon-bookmark"></div>
                            <i class="fa fa-youtube"></i>
                        </div>
                       
                        <p class="ribbon-content">Carga de adelantate y documentación. </p>

                            <div class="video-responsive">
                                <iframe  src="https://www.youtube.com/embed/Mr_gT7NqAQo" frameborder="0" allowfullscreen="allowfullscreen"></iframe>
                            </div>
                        
                    </div>
                </div>

        </div>

        <div class="row">
            <div class="col-md-12"><br><br><hr></div>
        </div>
    
        @endcomponent
    {{-- END FILTROS --}}

</div>    

@endsection


@push('functions')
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
    <script src="{{ asset('js/infografia/infografia.js?v=')}} {{ time() }}" type="text/javascript"></script>
<!-- Select picker -->
    <script src="{{ asset('assets/global/plugins/bootstrap-select/js/bootstrap-select.min.js') }}" type="text/javascript"></script>
<!-- DatePicker --> 
    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script> 
<!-- rwdImageMaps --> 
    <script src="{{ asset('assets/global/plugins/rwdImageMaps/jquery.rwdImageMaps.min.js') }}"></script>

@endpush


