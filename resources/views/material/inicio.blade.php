@extends('material.layouts.dashboard')

@push('styles')
    <link href="{{ asset('assets/global/plugins/bootstrap-daterangepicker/daterangepicker.min.css')}}" rel="stylesheet" type="text/css" />
    <!-- Modal Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal-bs3patch.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
@endpush

<?php use Illuminate\Support\Facades\Crypt;
?>



@section('page-title', 'EDUCANDO')


@section('page-description', 'Colegio Finlandes Juan Pablo II')


@section('content')
             
        @if(Auth::user()->tiposPersona[0]->vc_tipo == "ESTUDIANTE" )
            <div class="col-xs-12 hide">
                @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'Menú'])
                    <div class="row" >                                                  
                        <div class="col-md-2 hide">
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
                        
                        <div class="col-md-2 hide">
                            <div class="mt-card-avatar " style="width: 17rem;">
                                <img src="{{asset('assets/global/img/actividades.jpg') }}" class="card-img-top" width="86%" alt="">
                                <div class="mt-card-btn ">
                                <h3 class=" ">ACTIVITIES AND DOCS</h3>                           
                                <a href="http://finlandesjp.educandoparaunfuturo.com/mis-contenidos" class="btn btn-primary   ">View </a>  
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 hide">
                            <div class="mt-card-avatar " style="width: 17rem;">
                                <img src="{{asset('assets/global/img/grades.jpeg') }}" class="card-img-top" width="93%" alt="">
                                <div class="mt-card-btn ">
                                <h3 class=" bg-after-green-meadow  ">GRADES QUERY</h3>                           
                                <a href="http://finlandesjp.educandoparaunfuturo.com/asignatura-nota-estudiante" class="btn btn-success">Query </a>  
                                </div>
                            </div>
                            
                        </div>

                        <div class="col-md-2 hide">
                            <div class="mt-card-avatar " style="width: 17rem;">
                                <img src="{{asset('assets/global/img/5358797.png') }}" class="card-img-top" width="93%" alt="">
                                <div class="mt-card-btn ">
                                <h3 class=" bg-after-green-meadow  ">REPORT CARD</h3>                           
                                <a href="http://finlandesjp.educandoparaunfuturo.com/comunicado/mis-comunicados" class="btn btn-danger">Query </a>  
                                </div>
                            </div>
                            
                        </div>
                        <div class="col-md-2 hide">
                            <div class="mt-card-content" style="width: 18rem;">
                                <img src="{{asset('assets/global/img/CUADRITO STEAM.png') }}" class="card-img-top" width="100%" alt="...">
                                <div class="mt-card-btn">
                                    <h3 class="pmd-card-title-text">LEARNING PLAY</h3>
                                    <br>
                                    <a href="https://colegiofinlandesjuanpablosegundo.com/steam" class="btn btn-primary" target="_blank">LEARNING PLAY</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2 hide">
                            <div class="mt-card-avatar " style="width: 17rem;">
                                <img src="{{asset('assets/global/img/olimpic2.png') }}" class="card-img-top" width="100%" alt="...">
                                <div class="mt-card-btn ">
                                <h3 class=" ">OLIMPIC GAMES</h3>
                                <br>
                                <a href="https://colegiofinlandesjuanpablosegundo.com/olimpiadas-3/" class="btn btn-danger"target="_blank">10th Edition</a>  
                                </div>
                            </div>
                        </div>
                        
                    </div>
                
                @endcomponent  

                <div class="col-12">
                    
                    <div class="col-12">
                        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-calendar', 'title' => 'Calendario Academico'])
                    
                        <div style="position: relative; width: 100%; height: 0; padding-top: 56.2500%;
                        padding-bottom: 0; box-shadow: 0 2px 8px 0 rgba(63,69,81,0.16); margin-top: 1.6em; margin-bottom: 0.9em; overflow: hidden;
                        border-radius: 8px; will-change: transform;">
                         <iframe loading="lazy" style="position: absolute; width: 100%; height: 100%; top: 0; left: 0; border: none; padding: 0;margin: 0;"
                           src="https://www.canva.com/design/DAGhhqZPpGs/w7Za18N8BAvEAhRmxOd9Tw/view?embed" allowfullscreen="allowfullscreen" allow="fullscreen">
                         </iframe>
                       </div>
                       <a href="https:&#x2F;&#x2F;www.canva.com&#x2F;design&#x2F;DAGhhqZPpGs&#x2F;w7Za18N8BAvEAhRmxOd9Tw&#x2F;view?utm_content=DAGhhqZPpGs&amp;utm_campaign=designshare&amp;utm_medium=embeds&amp;utm_source=link" target="_blank" rel="noopener"></a> COLEGIO FINLANDES JUAN PABLO II
                    
                        @endcomponent
                    </div>
                                    
                </div>
                
                
                
            </div>
        @endif
        
        
            <div class="col-md-12 ">
                <div class="col-md-12 hide">
                    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'Tablero de control'])
                        <div class="row hide" >                                                  
                            <div class="col-md-2 hide">
                                <div class="mt-card-content " style="width: 18rem;">
                                    <img src="{{asset('assets/global/img/misAsignaturas.jpg') }}" class="card-img-top" width="100%" alt="...">
                                    <div class="mt-card-btn ">
                                        <h3 class="pmd-card-title-text ">MIS GRUPOS</h3>
                                        <h6 class="pmd-card-subtitle-text">Gestione sus tareas y notas</h5>
                                        <a href="http://finlandesjp.educandoparaunfuturo.com/docente/index" class="btn btn-danger ">Creación de trabajos</a>
                                    </div>
                                </div>
                            </div>
                            <!-- 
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
                            -->
                            <!-- 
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
                            -->
                            <div class="col-md-2">
                                <div class="mt-card-avatar " style="width: 17rem;">
                                    <img src="{{asset('assets/global/img/grades.jpeg') }}" class="card-img-top" width="93%" alt="">
                                    <div class="mt-card-btn ">
                                    <h3 class=" bg-after-green-meadow  ">SABANAS DE NOTAS</h3>
                                    <a href="http://finlandesjp.educandoparaunfuturo.com/reporte/notas/reporte-notas-periodo" class="btn btn-warning">Consultas </a>  
                                    </div>
                                </div>
                            </div>
                            <!-- 
                            <div class="col-md-2">
                                <div class="mt-card-avatar " style="width: 19rem;">
                                    <img src="{{asset('assets/global/img/icono_planeacion.png') }}" class="card-img-top" width="93%" alt="">
                                    <div class="mt-card-btn ">
                                    <h3 class=" bg-after-green-meadow  ">GESTIÓN DE LOGROS</h3>
                                    <a href="http://finlandesjp.educandoparaunfuturo.com/logro/inicio-logros" class="form-control btn green-meadow">Registrar</a>  
                                    </div>
                                </div>
                            </div>
                            -->
                            <!-- comentarea este div -->
                            <!-- 
                            <div class="col-xs-2">
                                <div class="mt-card-avatar " style="width: 19rem;">
                                    <img src="{{asset('assets/global/img/99.jpg') }}" class="card-img-top" width="93%" alt="99px">
                                    <div class="mt-card-btn ">
                                    <h3 class=" bg-after-green-meadow  ">REGISTRO DE INASISTENCIA</h3>
                                    <a href="http://finlandesjp.educandoparaunfuturo.com/asistencia/asistencia-clase" class="form-control btn dark">Reporte</a>  
                                    </div>
                                </div>
                            </div>
                            -->
                        </div>
                    
                    @endcomponent  
                </div>
                <div class="col-12">
                    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-calendar', 'title' => 'Calendario Academico'])
                
                        <div style="position: relative; width: 100%; height: 0; padding-top: 56.2500%;
                            padding-bottom: 0; box-shadow: 0 2px 8px 0 rgba(63,69,81,0.16); margin-top: 1.6em; margin-bottom: 0.9em; overflow: hidden;
                            border-radius: 8px; will-change: transform;">
                            <iframe loading="lazy" style="position: absolute; width: 80%; height: 80%; top: 0; left: 0; border: none; padding: 0;margin: 0;"
                            src="https://www.canva.com/design/DAGhhqZPpGs/w7Za18N8BAvEAhRmxOd9Tw/view?embed" allowfullscreen="allowfullscreen" allow="fullscreen">
                            </iframe>
                        </div>
                        
                
                    @endcomponent
                </div>

                <div class="col-12">
                    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-calendar', 'title' => 'Tablero de control'])
                
                        <div style="position: relative; width: 100%; height: 0; padding-top: 56.2500%;
                            padding-bottom: 0; box-shadow: 0 2px 8px 0 rgba(63,69,81,0.16); margin-top: 1.6em; margin-bottom: 0.9em; overflow: hidden;
                            border-radius: 8px; will-change: transform;">
                            <iframe loading="lazy" style="position: absolute; width: 80%; height: 80%; top: 0; left: 0; border: none; padding: 0;margin: 0;"
                            src="https://www.canva.com/design/DAHDqIM99bo/d5KZ5FYEqSd6JfjXFe2lfg/edit?utm_content=DAHDqIM99bo&utm_campaign=designshare&utm_medium=link2&utm_source=sharebutton" allowfullscreen="allowfullscreen" allow="fullscreen">
                            </iframe>
                        </div>
                        <a href="https:&#x2F;&#x2F;www.canva.com&#x2F;design&#x2F;DAGhhqZPpGs&#x2F;w7Za18N8BAvEAhRmxOd9Tw&#x2F;view?utm_content=DAGhhqZPpGs&amp;utm_campaign=designshare&amp;utm_medium=embeds&amp;utm_source=link" target="_blank" rel="noopener"></a>COLEGIO FINLANDES JUAN PABLO II
                
                    @endcomponent
                </div>
                

                
            </div>
   

    <div class="col-xs-12">
        @if(Auth::user()->tiposPersona[0]->vc_tipo == "ACUDIENTE" )

            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'Cartelera informativa'])
                <style>
                    .img-uniforme {
                        width: 100%;
                        height: 700px;
                        /*object-fit: cover;*/
                        border-radius: 8px;
                    }
                    .col-flex {
                        display: flex;
                        flex-direction: column;
                        justify-content: space-between;
                        margin-bottom: 20px;
                    }
                </style>
                <div class="row">
                    <div class="col-md-4 text-center col-flex">    
                        <img src="assets/global/img/formalizacionMatricula.jpeg" class="img-uniforme" alt="Matrícula">
                        <div class="mt-3">
                            <a href="http://colegiofinlandesjuanpablosegundo.com/" class="btn btn-primary btn-block animate__animated animate__bounce" target="_blank">GO TO WEB SITE</a>
                        </div>
                    </div>

                    <div class="col-md-4 text-center col-flex">    
                        <img src="assets/global/img/atencionPresencial.jpeg" class="img-uniforme" alt="Atención">
                        <div class="mt-3">
                            <a href="https://wa.me/3103895542" class="btn btn-warning btn-block animate__animated animate__bounce" target="_blank">Chatea en WhatsApp</a>
                        </div>
                    </div>
                    
                    <div class="col-md-4 text-center col-flex">
                        <img src="{{asset('assets/global/img/horarioAtencion.jpeg') }}" class="img-uniforme" alt="Horario">
                        <div class="mt-3">
                            <a href="https://www.avalpaycenter.com/wps/portal/portal-de-pagos/web/banco-avvillas/resultado-busqueda/realizar-pago?idConv=00015032&origen=buscar" class="btn btn-danger btn-block animate__animated animate__bounce" target="_blank">GO TO PAY</a>
                        </div>
                    </div>
                </div>
            @endcomponent    

            <div class="col-12">
                @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-calendar', 'title' => 'Calendario Academico'])
            
                {{-- <div style="position: relative; width: 100%; height: 0; padding-top: 56.2500%;
                padding-bottom: 0; box-shadow: 0 2px 8px 0 rgba(63,69,81,0.16); margin-top: 1.6em; margin-bottom: 0.9em; overflow: hidden;
                border-radius: 8px; will-change: transform;">
                 <iframe loading="lazy" style="position: absolute; width: 100%; height: 100%; top: 0; left: 0; border: none; padding: 0;margin: 0;"
                   src="https://www.canva.com/design/DAGhhqZPpGs/w7Za18N8BAvEAhRmxOd9Tw/view?embed" allowfullscreen="allowfullscreen" allow="fullscreen">
                 </iframe>
               </div>
               <a href="https:&#x2F;&#x2F;www.canva.com&#x2F;design&#x2F;DAGhhqZPpGs&#x2F;w7Za18N8BAvEAhRmxOd9Tw&#x2F;view?utm_content=DAGhhqZPpGs&amp;utm_campaign=designshare&amp;utm_medium=embeds&amp;utm_source=link" target="_blank" rel="noopener"></a>COLEGIO FINLANDES JUAN PABLO II
                --}}
                @endcomponent
            </div>

            

            
                <div class="col-xs-12">

                @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'Listas de utiles y Normas NUC'])
                    <div class="row d-none" >        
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
                            <H3> LISTA DE UTILES DÉCIMO</H3><br>
                            {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'media']) !!}
                                {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn yellow-crusta']) }}
                            {!! Form::close() !!}
                            
                        </div>
                        <div class="col-md-2 text-center">
                            <H3> LISTA DE UTILES ONCE</H3><br>
                            {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'once']) !!}
                                {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn green-meadow']) }}
                            {!! Form::close() !!}
                            
                        </div> 
                        <div class="col-md-2 text-center">
                            <H3> NORMAS NUC </H3><br>               
                                <a href="{{asset('assets/documentos/Normas NUC 2023.pdf')}}" download="{{asset('assets/documentos/Normas NUC 2023.pdf')}}" class="form-control btn-primary "> Descargar</a> 
                        </div> 
                    </div>     
                @endcomponent  
              
            </div>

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
        'class'=>'modalParametro d-none',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
        <iframe 
            src="{{ asset('assets/global/pdf/listaPreescolar.pdf') }}" 
            width="100%" 
            height="500px" 
            style="border: none;">
        </iframe>
    @endslot 
    @slot('footer')

    @endslot 
    @endcomponent

    @component('themes.bootstrap.components.modal-large', 
        [
            'id' => 'modal-visualizador-primaria',
            'title' => 'LISTA DE UTILES PRIMARIA',
            'class'=>'modalParametro d-none',
            'icon'=>'icon-settings font-green-haze'
        ])
        @slot('body')  
        
        <iframe 
            src="{{ asset('assets/global/pdf/listaPrimaria.pdf') }}" 
            width="100%" 
            height="500px" 
            style="border: none;">
        </iframe>
        @endslot 
        @slot('footer')

        @endslot 
    @endcomponent

    @component('themes.bootstrap.components.modal-large', 
        [
            'id' => 'modal-visualizador-secundaria',
            'title' => 'LISTA DE UTILES SECUNDARIA',
            'class'=>'modalParametro d-none',
            'icon'=>'icon-settings font-green-haze'
        ])
        @slot('body')  
        
        <iframe 
            src="{{ asset('assets/global/pdf/listaBasica.pdf') }}" 
            width="100%" 
            height="500px" 
            style="border: none;">
        </iframe>    
            
        @endslot 
        @slot('footer')

        @endslot 
    @endcomponent

    @component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal-visualizador-media',
        'title' => 'LISTA DE UTILES DÉCIMO',
        'class'=>'modalParametro d-none',
        'icon'=>'icon-settings font-green-haze'
    ])
    
    @slot('body')  
    
        <iframe 
            src="{{ asset('assets/global/pdf/listaDecimo.pdf') }}" 
            width="100%" 
            height="500px" 
            style="border: none;">
        </iframe>    
    @endslot 
    @slot('footer')

    @endslot 


@endcomponent

@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal-visualizador-once',
        'title' => 'LISTA DE UTILES ONCE',
        'class'=>'modalParametro d-none',
        'icon'=>'icon-settings font-green-haze'
    ])
    
    @slot('body')  
    
        <iframe 
            src="{{ asset('assets/global/pdf/listaOnce.pdf') }}" 
            width="100%" 
            height="500px" 
            style="border: none;">
        </iframe>    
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

@push('functions')

    <script src="{{-- {{ asset('ruta/del/archivo/js') }} --}}" type="text/javascript"></script>
    <!-- Modal Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modalmanager.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modal.js') }}" type="text/javascript"></script>

    <script  type="text/javascript">
    $('#once').submit(function(e) {
            e.preventDefault();
            $('#modal-visualizador-once').modal('show');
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