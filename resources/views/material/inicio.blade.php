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
|
| @endsection
--}}
@section('content')
    <div class="col-md-12">
        {{-- BEGIN HTML SAMPLE --}}
                        
                        @if($asignaturas)
                            @foreach($periodosAgrupa as $periodos)

                           

                                <div class="row">
                                    <div class="col-lg-12 col-xs-12 col-sm-12">
                                        <div class="portlet light bordered">
                                            <div class="portlet-title">
                                                <div class="caption">
                                                    <i class="icon-cursor font-dark hide"></i>
                                                    <span class="caption-subject font-dark bold uppercase">Mi Rendimiento {{$periodos[0]['periodo']}} 2021</span>
                                                </div>
                                                <div class="actions">
                                                    
                                                </div>
                                            </div>
                                            <div class="portlet-body">
                                                <div class="row">
                                                @foreach($periodos as $asignatur)

                                             

                                                @php 
                                                $porcen = ($asignatur['promedio'] * 100) / 5;
                                                @endphp 
                                                    <div class="margin-bottom-10 visible-sm"> </div>
                                                    <div class="col-md-3">
                                                        <div class="easy-pie-chart">
                                                            <div class="number transactions" data-percent="{{$porcen}}"  >
                                                                <span>+{{round($porcen,1)}}</span>% </div>
                                                            <a class="title" href="javascript:;">{{$asignatur['asignatura']}}
                                                            
                                                            </a>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                
                                </div>
                            @endforeach
                        @endif
        {{-- END HTML SAMPLE --}}
    </div>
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
     <!-- easy pie chart -->
     <script src="{{ asset('assets/global/plugins/jquery-easy-pie-chart.js') }}" type="text/javascript"></script>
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

                    $('.transactions').easyPieChart({
                        //your configuration goes here
                        barColor: function (percent) {
                            
                            var colorr='';
                            if(percent<70)
                            colorr='#FF3206';
                            if(percent>=70 && percent<80)
                            colorr='#FFB706';
                            if(percent>=80 && percent<90)
                            colorr='#FFE806';
                            if(percent>=90 && percent<=100)
                            colorr='#BFFF06';

                            return colorr;
                        }

                    });
</script>

@endpush