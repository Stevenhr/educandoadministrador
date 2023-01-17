{{--
|--------------------------------------------------------------------------
| Extends
|--------------------------------------------------------------------------
|
| Hereda los estilos y srcipts de la de la plantilla original.
| Es la base para todas las páginas que se deseen crear.
|
--}}
@extends('material.layouts.dashboard')

{{--
|--------------------------------------------------------------------------
| Styles
|--------------------------------------------------------------------------
|
| Inyecta CSS requerido ya sea por un JS o para un elemento específico
|
| @push('styles')
|
| @endpush
--}}
@push('styles')
    <link href="{{-- asset('assets/global/plugins/bootstrap-daterangepicker/daterangepicker.min.css') --}}" rel="stylesheet" type="text/css" />
    <!-- Modal Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal-bs3patch.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal.css') }}" rel="stylesheet" type="text/css" />
@endpush

<?php use Illuminate\Support\Facades\Crypt;
?>


{{--
|--------------------------------------------------------------------------
| Page Title
|--------------------------------------------------------------------------
|
| Inyecta el título a la sección del contenido de página.
| Recibe texto o variables de los controladores
| Sin embargo, también se puede usar de la siguiente forma
|
| @section('page-title', $miVariable)
| @section('page-title', 'Título')
|
|
--}}
@section('page-title', 'EDUCANDO')
{{--
|--------------------------------------------------------------------------
| Page Description
|--------------------------------------------------------------------------
|
| Inyecta una breve descripción a la sección del contenido de página.
| Recibe texto o variables de los controladores o se puede dejar sin datos
| Sin embargo, también se puede usar de la siguiente forma
|
| @section('page-description', $miVariable)
| @section('page-description', 'Título')
--}}

@section('page-description', 'Colegio Finlandes Juan Pablo II')

{{--
|--------------------------------------------------------------------------
| Content
|--------------------------------------------------------------------------
|
| Inyecta el contenido HTML que se usará en la página
|
| @section('content')

| @endsection
--}}


@section('content')
  
      
    
    <div class="col-xs-12">
        
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'Listas de utiles y Normas NUC'])
            <div class="row" >
                <div class="col-md-1 "></div>        
                <div class="col-md-2 text-center">
                    <H3> LISTA DE UTILES PREESCOLAR</H3>
                   
                </div> 
                <div class="col-md-2 text-center">
                    <H3> LISTA DE UTILES PRIMARIA</H3>
                    
                </div> 
                <div class="col-md-2 text-center">
                    <H3> LISTA DE UTILES BASICA SECUNDARIA</H3>
                    
                </div> 
                <div class="col-md-2 text-center">
                    <H3> LISTA DE UTILES MEDIA</H3>
                    
                </div> 
                <div class="col-md-2 text-center">
                    <H3> NORMAS NUC 2023</H3>
                    
                </div> 
                
            </div>
            <div class="row">
                <div class="col-md-1 "></div>
                <div class="col-md-2 col-md text-center">
                    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'preescolar']) !!}
                        {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn green-meadow']) }}
                    {!! Form::close() !!}
                </div> 
                <div class="col-md-2 col-md text-center">
                    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'primaria']) !!}
                        {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn yellow-crusta']) }}
                    {!! Form::close() !!}
                </div> 
                <div class="col-md-2 col-md text-center">
                    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'secundaria']) !!}
                        {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn green-meadow']) }}
                    {!! Form::close() !!}
                </div> 
                <div class="col-md-2 col-md text-center">
                    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'media']) !!}
                        {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn yellow-crusta']) }}
                    {!! Form::close() !!}
                </div> 
                <div class="col-md-2 col-md text-center">
                    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'nuc']) !!}
                        {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn green-meadow']) }}
                    {!! Form::close() !!}
                </div> 
            </div>

            
            
        @endcomponent   
    </div>

    <div class="col-xs-12">
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'Cartelera informativa'])

            <div class="row">
                <div class="col-md-12 " ></div>
        

                <div class="col-md-6 text-center">    
                    <img src="{{asset('assets/global/img/cierreMatriculas.jpg')}}"  width="100%" alt="">
                </div>
                <div class="col-md-6">
                    <img src="{{asset('assets/global/img/fechas.jpeg') }}"   width="100%" alt="" >
                </div>
            </div>
        @endcomponent    
    </div>

    @component('themes.bootstrap.components.modal-large', 
        [
            'id' => 'modal-visualizador-nuc',
            'title' => 'NORMA UNICA DEL CUADERNO',
            'class'=>'modalParametro',
            'icon'=>'icon-settings font-green-haze'
        ])
        @slot('body')  
        
                
                <iframe  width="100%" height="100%"  src="https://docs.google.com/document/d/e/2PACX-1vS4TUWaI_rwyOnPRiqiN-GeOH81ATirCR4DVrj1nhBw0x8d0B5d3cTTx3MidqlDwNEYoroX7kxSusHx/pub?embedded=true"></iframe>
            
        @endslot 
        @slot('footer')

        @endslot 
    @endcomponent

    @component('themes.bootstrap.components.modal-large', 
        [
            'id' => 'modal-visualizador-preescolar',
            'title' => 'LISTA DE UTILES PREESCOLAR',
            'class'=>'modalParametro',
            'icon'=>'icon-settings font-green-haze'
        ])
        @slot('body')  
        
                
                <iframe  width="100%" height="100%"  src="https://docs.google.com/document/d/e/2PACX-1vQlirM23q6evvsc9ov0ch71zkJiPVUblQy8yJX4JFe8-YdusP66oEE6hzjbwovZtHRSAhvEuZ60ADTr/pub"></iframe>
            
        @endslot 
        @slot('footer')

        @endslot 
    @endcomponent

    @component('themes.bootstrap.components.modal-large', 
        [
            'id' => 'modal-visualizador-primaria',
            'title' => 'LISTA DE UTILES PRIMARIA',
            'class'=>'modalParametro',
            'icon'=>'icon-settings font-green-haze'
        ])
        @slot('body')  
        
                
                <iframe  width="100%" height="100%"  src="https://docs.google.com/document/d/e/2PACX-1vTHfBDEgge0zHo0s2uVrV2sMpkp8UimrUZPxy_kxHR2_fOYMnGR0YiJPnGru_if7O7yHpWy-jEKzock/pub"></iframe>
            
        @endslot 
        @slot('footer')

        @endslot 
    @endcomponent

    @component('themes.bootstrap.components.modal-large', 
        [
            'id' => 'modal-visualizador-secundaria',
            'title' => 'LISTA DE UTILES SECUNDARIA',
            'class'=>'modalParametro',
            'icon'=>'icon-settings font-green-haze'
        ])
        @slot('body')  
        
                
                <iframe  width="100%" height="100%"  src="https://docs.google.com/document/d/e/2PACX-1vQMKV0JpWIA2F3hk-AHVeL30hzh9YBNG96M8lYPejDN7vnQU0JtgAwP05bnvIK5_dyEpRDnD40NNQYW/pub"></iframe>
            
        @endslot 
        @slot('footer')

        @endslot 
    @endcomponent

    @component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal-visualizador-media',
        'title' => 'LISTA DE UTILES MEDIA',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
    
            
            <iframe  width="100%" height="100%"  src="https://docs.google.com/document/d/e/2PACX-1vT61PtbJDLHlbkkA6HjPiQ3sozm8bv2nW5onWEm2UY4QdDDRbAhEYEgR-NJ6h7M8UxCq3otdFNn2z8E/pub"></iframe>
        
    @endslot 
    @slot('footer')

    @endslot 
@endcomponent

@endsection



{{--
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| Inyecta scripts necesarios para usar plugins
| > Tablas
| > Checkboxes
| > Radios
| > Mapas
| > Notificaciones
| > Validaciones de Formularios por JS
| > Entre otros
| @push('functions')
|
| @endpush
--}}

@push('functions')
    <script src="{{-- {{ asset('ruta/del/archivo/js') }} --}}" type="text/javascript"></script>
    <!-- Modal Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modalmanager.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modal.js') }}" type="text/javascript"></script>
    
    <script  type="text/javascript">
      $('#nuc').submit(function(e) {
            e.preventDefault();
            $('#modal-visualizador-nuc').modal('show');
        });
    </script>
     <!-- easy pie chart -->
    
@endpush

@push('functions')

    <script src="{{-- {{ asset('ruta/del/archivo/js') }} --}}" type="text/javascript"></script>
    <!-- Modal Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modalmanager.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modal.js') }}" type="text/javascript"></script>

    <script  type="text/javascript">
    $('#preescolar').submit(function(e) {
            e.preventDefault();
            $('#modal-visualizador-preescolar').modal('show');
        });
    </script>
@endpush

@push('functions')

    <script src="{{-- {{ asset('ruta/del/archivo/js') }} --}}" type="text/javascript"></script>
    <!-- Modal Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modalmanager.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modal.js') }}" type="text/javascript"></script>

    <script  type="text/javascript">
    $('#primaria').submit(function(e) {
            e.preventDefault();
            $('#modal-visualizador-primaria').modal('show');
        });
    </script>
@endpush

@push('functions')

    <script src="{{-- {{ asset('ruta/del/archivo/js') }} --}}" type="text/javascript"></script>
    <!-- Modal Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modalmanager.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modal.js') }}" type="text/javascript"></script>

    <script  type="text/javascript">
    $('#secundaria').submit(function(e) {
            e.preventDefault();
            $('#modal-visualizador-secundaria').modal('show');
        });
    </script>
@endpush

@push('functions')

    <script src="{{-- {{ asset('ruta/del/archivo/js') }} --}}" type="text/javascript"></script>
    <!-- Modal Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modalmanager.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modal.js') }}" type="text/javascript"></script>

    <script  type="text/javascript">
    $('#media').submit(function(e) {
            e.preventDefault();
            $('#modal-visualizador-media').modal('show');
        });
    </script>
@endpush

{{--
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| Inyecta scripts para inicializar componentes Javascript como
| > Tablas
| > Checkboxes
| > Radios
| > Mapas
| > Notificaciones
| > Validaciones de Formularios por JS
| > Entre otros
| @push('functions')
|
| @endpush
--}}
@push('functions')

<script>
    @if (session('title'))
        swal({
            'title': `{{ session('title') }}`,
            'html': `{{ session('message') }}`, 
            'type': `{{ session('type') }}`
        })
    @endif

                  
</script>

@endpush