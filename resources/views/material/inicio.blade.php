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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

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
  
                            
        @if(Auth::user()->tiposPersona[0]->vc_tipo == "ESTUDIANTE" )
            <div class="col-xs-12">
                @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'Menú'])
                    <div class="row" >                                                  
                        <div class="col-md-2">
                            <div class="mt-card-content " style="width: 18rem;">
                                <img src="{{asset('assets/global/img/misAsignaturas.jpg') }}" class="card-img-top" width="100%" alt="...">
                                <div class="mt-card-btn ">
                                    <h3 class="pmd-card-title-text ">MY SIGNATURES</h3>
                                    <h6 class="pmd-card-subtitle-text">Select the period</h5>
                                    <a href="http://finlandesjp.educandoparaunfuturo.com/mis-asignaturas/p1" class="btn btn-circle ">1</a>
                                    <a href="http://finlandesjp.educandoparaunfuturo.com/mis-asignaturas/p2" class="btn btn-circle ">2</a>
                                    <a href="http://finlandesjp.educandoparaunfuturo.com/mis-asignaturas/p3" class="btn btn-circle ">3</a>
                                    <a href="http://finlandesjp.educandoparaunfuturo.com/mis-asignaturas/p4" class="btn btn-circle ">4</a>  
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mt-card-content  " style="width: 18rem;">
                                <img src="{{asset('assets/global/img/Horario-01.jpg') }}" class="card-img-top" width="100%" alt="...">
                                <div class="mt-card-btn ">
                                <h3 class="pmd-card-title-text ">MY SCHEDULE</h3>
                                <br>
                                <a href="http://finlandesjp.educandoparaunfuturo.com/horario/mi-horario" class="btn btn-primary  ">Go to TimeTable</a>  
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mt-card-avatar " style="width: 17rem;">
                                <img src="{{asset('assets/global/img/observador-01.jpg') }}" class="card-img-top" width="100%" alt="...">
                                <div class="mt-card-btn ">
                                <h3 class=" ">OBSERVER</h3>
                                <br>
                                <a href="http://finlandesjp.educandoparaunfuturo.com/observador/anotaciones-estudiantes" class="btn btn-danger   ">View Observer</a>  
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mt-card-avatar " style="width: 17rem;">
                                <img src="{{asset('assets/global/img/actividades.jpg') }}" class="card-img-top" width="86%" alt="">
                                <div class="mt-card-btn ">
                                <h3 class=" ">ACTIVITIES AND DOCS</h3>                           
                                <a href="http://finlandesjp.educandoparaunfuturo.com/mis-contenidos" class="btn btn-primary   ">View </a>  
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mt-card-avatar " style="width: 17rem;">
                                <img src="{{asset('assets/global/img/grades.jpeg') }}" class="card-img-top" width="93%" alt="">
                                <div class="mt-card-btn ">
                                <h3 class=" bg-after-green-meadow  ">GRADES QUERY</h3>                           
                                <a href="http://finlandesjp.educandoparaunfuturo.com/asignatura-nota-estudiante" class="btn btn-success">Query </a>  
                                </div>
                            </div>
                            
                        </div>
                        
                    </div>
                
                @endcomponent  

                <div class="col-12">
                    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-calendar', 'title' => 'Calendario Academico'])
                
                    <div class="embed-responsive embed-responsive-16by9">
                        <iframe class="embed-responsive-item" src="https://calendar.google.com/calendar/embed?src=calidad.colfinlandes%40gmail.com&ctz=UTC" style="border: 0;" scrolling="no"></iframe>
                    </div>
                
                    @endcomponent
                </div>
                
                
            </div>
        @endif
        
        @if(Auth::user()->tiposPersona[0]->vc_tipo == "DOCENTE" )
        <div class="col-md-12">
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'Menú'])
                <div class="row" >                                                  
                    <div class="col-md-2">
                        <div class="mt-card-content " style="width: 18rem;">
                            <img src="{{asset('assets/global/img/misAsignaturas.jpg') }}" class="card-img-top" width="100%" alt="...">
                            <div class="mt-card-btn ">
                                <h3 class="pmd-card-title-text ">MIS GRUPOS</h3>
                                <h6 class="pmd-card-subtitle-text">Gestione sus tareas y notas</h5>
                                <a href="http://finlandesjp.educandoparaunfuturo.com/docente/index" class="btn btn-danger ">Creación de trabajos</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mt-card-avatar " style="width: 17rem;">
                            <img src="{{asset('assets/global/img/observador-01.jpg') }}" class="card-img-top" width="100%" alt="...">
                            <div class="mt-card-btn ">
                            <h3 class=" ">OBSERVACIONES</h3>
                            <h6 class="pmd-card-subtitle-text">Positivas y Reportes</h5>
                            <a href="http://finlandesjp.educandoparaunfuturo.com/observador/anotaciones" class="btn btn-info">Observador</a>  
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mt-card-avatar " style="width: 17rem;">
                            <img src="{{asset('assets/global/img/actividades.jpg') }}" class="card-img-top" width="86%" alt="">
                            <div class="mt-card-btn ">
                            <h3 class=" ">ADELANTATE</h3>
                            <h6 class="pmd-card-subtitle-text">Documentación y enlances</h5>
                                                       
                            <a href="http://finlandesjp.educandoparaunfuturo.com/docente/desarrolloAcademico" class="btn btn-success">Cargar </a>  
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mt-card-avatar " style="width: 17rem;">
                            <img src="{{asset('assets/global/img/grades.jpeg') }}" class="card-img-top" width="93%" alt="">
                            <div class="mt-card-btn ">
                            <h3 class=" bg-after-green-meadow  ">SABANAS DE NOTAS</h3>
                            <a href="http://finlandesjp.educandoparaunfuturo.com/reporte/notas/reporte-notas-periodo" class="btn btn-warning">Consultas </a>  
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mt-card-avatar " style="width: 19rem;">
                            <img src="{{asset('assets/global/img/icono_planeacion.png') }}" class="card-img-top" width="93%" alt="">
                            <div class="mt-card-btn ">
                            <h3 class=" bg-after-green-meadow  ">GESTIÓN DE LOGROS</h3>
                            <a href="http://finlandesjp.educandoparaunfuturo.com/logro/inicio-logros" class="form-control btn green-meadow">Registrar</a>  
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-2">
                        <div class="mt-card-avatar " style="width: 19rem;">
                            <img src="{{asset('assets/global/img/99.jpg') }}" class="card-img-top" width="93%" alt="99px">
                            <div class="mt-card-btn ">
                            <h3 class=" bg-after-green-meadow  ">REGISTRO DE INASISTENCIA</h3>
                            <a href="http://finlandesjp.educandoparaunfuturo.com/asistencia/asistencia-clase" class="form-control btn dark">Reporte</a>  
                            </div>
                        </div>
                    </div>
                </div>
            
            @endcomponent  

            <div class="col-12">
                @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-calendar', 'title' => 'Calendario Academico'])
            
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe class="embed-responsive-item" src="https://calendar.google.com/calendar/embed?src=calidad.colfinlandes%40gmail.com&ctz=UTC" style="border: 0;" scrolling="no"></iframe>
                </div>
            
                @endcomponent
            </div>
            

            
        </div>
    @endif

    <div class="col-xs-12">
        @if(Auth::user()->tiposPersona[0]->vc_tipo == "ACUDIENTE" )

            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'Cartelera informativa'])
            
                <div class="row">
                    <div class="col-md-12 " ></div>


                    <div class="col-md-4 text-center">    
                        <img src="assets/global/img/ADMIN.png"  width="80%" alt="">
                        <br> <br>
                        <br> 
                        <a href="http://colegiofinlandesjuanpablosegundo.com/" class="form-control btn-primary" target="_blank" >GO TO WEB SITE</a>

                    </div>
                    <div class="col-md-4 text-center">    
                        <img src="assets/global/img/paso-a-paso.png" width="80%" alt="">
                        <br><br>
                        <a href="https://docs.google.com/forms/d/e/1FAIpQLSeaoLps4L8KrEV9RenPDq1lRmXtQcgeUiJcA-oVKb28pmCDGQ/viewform" class="form-control btn btn-success " target="_blank">PRE INSCRIPTION</a>
                    </div>
                    
                    <div class="col-md-4">
                        <img src="{{asset('assets/global/img/pay.jpeg') }}"    width="100%" alt="" >
                        <br><br>
                        <a href="https://www.avalpaycenter.com/wps/portal/portal-de-pagos/web/pagos-aval/resultado-busqueda/realizar-pago?idConv=00015032&origen=buscar&bancaEmpresarial=false&login=temporal" class="form-control btn-danger" target="_blank">GO TO PAY</a>
                    </div>
               

                 <div class="col-md-12"></div>
                <div class="col-md-8"></div>
        

                <div class="col-md-4">
                    <form action="https://wa.me/3103895542" method="get" target="_blank">
                        <button type="submit" class="form-control btn btn-warning animate__animated animate__bounce">Chatea con nosotros en WhatsApp</button>
                    </form>
                </div>
                

                </div>
            @endcomponent    

            

            {{-- LISTAS DE UTILES 
                <div class="col-xs-12">

                @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'Listas de utiles y Normas NUC'])
                    <div class="row" >
                        <div class="col-md-1 "></div>        
                        <div class="col-md-2 text-center">
                            <H3> LISTA DE UTILES PREESCOLAR</H3>
                            {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'preescolar']) !!}
                                {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn green-meadow']) }}
                            {!! Form::close() !!}
                        </div> 
                        <div class="col-md-2 text-center">
                            <H3> LISTA DE UTILES PRIMARIA</H3>
                            {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'primaria']) !!}
                            {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn yellow-crusta']) }}
                            {!! Form::close() !!}
                            
                        </div> 
                        <div class="col-md-2 text-center">
                            <H3> LISTA DE UTILES BASICA SECUNDARIA</H3>
                            {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'secundaria']) !!}
                            {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn green-meadow']) }}
                            {!! Form::close() !!}
                            
                        </div> 
                        <div class="col-md-2 text-center">
                            <H3> LISTA DE UTILES MEDIA</H3><br>
                            {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'media']) !!}
                                {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn yellow-crusta']) }}
                            {!! Form::close() !!}
                            
                        </div> 
                        <div class="col-md-2 text-center">
                            <H3> NORMAS NUC 2023</H3><br>               
                                <a href="{{asset('assets/documentos/Normas NUC 2023.pdf')}}" download="{{asset('assets/documentos/Normas NUC 2023.pdf')}}" class="form-control btn-primary "> Descargar</a> 
                        </div> 
                    </div>     
                 @endcomponent  
              
            </div> --}}

        @endif
    </div>


    @component('themes.bootstrap.components.modal-large', 
        [
            'id' => 'modal-visualizador-nuc',
            'title' => 'NORMA UNICA DEL CUADERNO',
            'class'=>'modalParametro',
            'icon'=>'icon-settings font-green-haze'
        ])
        @slot('body')  
        
                
            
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
        
                <img src="{{asset('assets/global/img/preescolar.jpeg')}}"  width="100%" alt="">
               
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
        
             <img src="{{asset('assets/global/img/primaria.jpeg')}}"  width="100%" alt="">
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
        
             <img src="{{asset('assets/global/img/basica.jpeg')}}"  width="100%" alt="">     
            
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
    
            <img src="{{asset('assets/global/img/media.jpeg')}}"  width="100%" alt="">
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