<!DOCTYPE html>
<!--[if IE 8]> <html lang="{{ config('app.locale') }}" class="ie8"> <![endif]-->
<!--[if IE 9]> <html lang="{{ config('app.locale') }}" class="ie9"> <![endif]-->
<!--[if !IE]><!--> <html lang="{{ config('app.locale') }}"> <!--<![endif]-->
{{-- BEGIN HEAD --}}
<head>
    <meta charset="utf-8"/>
    <title>{{ config( 'app.name' ) }} @yield('title')</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <meta content="{{ config( 'app.description' ) }}" name="description"/>
    <meta content="{{ config( 'app.author' ) }}" name="author"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @include('material.partials.head')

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


    <link href="{{ asset('assets/layouts/layout2/css/themes/blue.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{-- asset('assets/layouts/layout2/css/custom.css') --}}" rel="stylesheet" type="text/css" />
    
</head>
{{-- END HEAD --}}
{{-- BEGIN BODY --}}
<body class="">
    {{-- BEGIN HEADER --}}
        
    {{-- END HEADER --}}
    {{-- BEGIN HEADER & CONTENT DIVIDER --}}
        <div class="clearfix"> </div>
    {{-- END HEADER & CONTENT DIVIDER --}}
    {{-- BEGIN PAGE CONTAINER --}}
    <div class="page-container">
        {{-- BEGIN SIDEBAR --}}
      
        {{-- END SIDEBAR --}}
        {{-- BEGIN CONTENT --}}
        <div class="page-content-wrapper">
            {{-- BEGIN CONTENT BODY --}}
            <div class="page-content">
                {{-- BEGIN PAGE HEADER --}}
                {{-- BEGIN THEME PANEL --}}
                {{--@ include('material.partials.theme-panel')--}}
                {{-- END THEME PANEL --}}
                {{-- BEGIN PAGE TITLE & DESCRIPTION --}}
                <div class="col-xs-6 col-md-6 ">
                    <h1 class="page-title"> GRUPO {{$grupo->vc_grupo}}
                        <small>MIS CALIFICACIONES</small>
                        <medium><b>{{$periodo->vc_parametro_detalle}}</b></medium>
                        @if($modulo)
                        <small>MÓDULO</small>
                        <medium class="uppercase purple"><b class="purple">{{$modulo->vc_parametro_detalle}}</b></medium>
                        @endif
                    </h1>
                </div>
                <div class="col-xs-6 col-md-6 float-right">
                    <a role="button" href="window.close()"  class="volver btn red-sunglo glyphicon glyphicon-close "  onClick="self.close();" onKeyPress="self.close();" style = "float:right" title="volver"> Cerrar</a><br><br>
                </div>
                <div class="col-xs-12 col-md-12 "></div>
                {{-- END PAGE TITLE & DESCRIPTION --}}
                {{-- BEGIN BREADCRUMB --}}
              
                {{-- END BREADCRUMB --}}
                {{-- END PAGE HEADER --}}
                {{-- BEGIN CUSTOM CONTENT --}}
                <div class="row">
                    @component('themes.bootstrap.components.tab', ['icon' => 'fa fa-building-o', 'title' =>"Mis trabajos" , 'color' => 'green', 'grupo' => $grupo,'docente' => $docente,'estudiante' => $estudiante,'periodo' => $periodo,'modulo' => $modulo]) 
                
                    @endcomponent 
                </div>
                {{-- END CUSTOM CONTENT --}}
            </div>
            {{-- BEGIN CONTENT BODY --}}
        </div>
        {{-- END CONTENT --}}
        {{-- BEGIN QUICK SIDEBAR --}}
        @include('material.partials.quick-sidebar')
        {{-- END QUICK SIDEBAR --}}
    </div>
    {{-- END PAGE CONTAINER --}}
    {{-- BEGIN FOOTER --}}
    
    {{-- END FOOTER --}}
    {{-- BEGIN SCRIPTS --}}
        @include('material.partials.scripts')
    {{-- END SCRIPTS --}}
    {{-- BEGIN CUSTOM FUNCTIONS --}}
        @stack('functions')
    {{-- END CUSTOM FUNCTIONS --}}
</body>
{{-- END BODY --}}
</html>

