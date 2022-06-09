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

    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">

        <link href="http://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/global/plugins/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/global/plugins/simple-line-icons/simple-line-icons.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- BEGIN PAGE LEVEL PLUGINS -->
        <link href="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('page-title', 'Mis trabajos')
@section('page-description', 'Visualizacion de actividades y trabajos.')



@section('content')
    <div class="col-md-12">
        
            
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' =>"Mis trabajos" , 'color' => 'green']) 
        <div class="row">
            <div class="col-xs-12 col-md-12 ">
            <a role="button"href="{{ Route('mis_asignaturas_p'.$periodo.'') }}"  class="volver btn green-seagreen glyphicon glyphicon-arrow-left"  title="volver"> Volver</a><br><br>
           
            </div>
            <div class="col-md-12 text-center ">
                <h2 style="color:{{$asignatura->vc_color}}"><b>{{$asignatura->vc_nombre}}</b></h2>
                <h3 class="font-grey-gallery"><b>PERIODO {{$periodo}}</b></h3>
                <h4 class="font-grey-gallery"><b>GRUPO {{$grupo->vc_grupo}}</b></h4><br><br>
            </div>
            <div class="col-md-3">
                    <div class="mt-element-list">
                        <div class="mt-list-head list-simple font-white bg-red">
                            <div class="list-head-title-container">
                                <div class="list-date">{{ date('d-m-y') }}</div>
                                <h4 class="list-title">Alerta trabajos pendientes</h4>
                            </div>
                        </div>
                        <div class="mt-list-container list-simple">
                            <ul>
                                @foreach ($pendientes as $key => $t_pendiente)
                                    @if($t_pendiente->i_nivelacion == 0) 
                                    <li class="mt-list-item">
                                        <div class="list-icon-container done">
                                            <i >{{$t_pendiente->i_pk_id}}</i>
                                        </div>
                                        <div class="list-datetime">  <h6 >{{$t_pendiente->modulo->vc_parametro_detalle}} </h6></div>
                                        <div class="list-item-content">
                                            <h5 >
                                                {{$t_pendiente->vc_tarea}}
                                            </h5>
                                        </div>
                                    </li>
                                    @endif

                                    @if($t_pendiente->i_nivelacion == 1 ) 

                                    @php
                                    $arrayNivel = json_decode($t_pendiente->js_estudiantes_nivelacion);
                                    @endphp

                                        @if(in_array($id_usuario, $arrayNivel)) 
                                        <li class="mt-list-item purple">
                                            <div class="list-icon-container done">
                                                <i >{{$t_pendiente->i_pk_id}}</i>
                                            </div>
                                            <div class="list-datetime">  <h6 >{{$t_pendiente->modulo->vc_parametro_detalle}} </h6></div>
                                            <div class="list-item-content">
                                                <h5 class="font-yellow-crusta font-md bold">
                                                    {{$t_pendiente->vc_tarea}}
                                                </h5>
                                            </div>
                                        </li>
                                        @endif
                                    @endif

                                @endforeach 
                               
                            </ul>
                        </div>
                    </div>

                    <div class="mt-element-list">
                        <div class="mt-list-head list-simple font-white bg-purple">
                            <div class="list-head-title-container">
                                <div class="list-date">{{ date('d-m-y') }}</div>
                                <h4 class="list-title">Observaciones destacadas</h4>
                            </div>
                        </div>
                        <div class="mt-list-container list-simple">
                            <ul>
                                @foreach ($notificaiones as $key => $notificaion)
                                <li class="mt-list-item">
                                    <div class="list-icon-container done">
                                        <i >{{$notificaion->trabajo->i_pk_id}}</i>
                                    </div>
                                    <div class="list-datetime">  <h6 >{{$notificaion->trabajo->modulo->vc_parametro_detalle}} </h6></div>
                                    <div class="list-item-content">
                                        <h5 >
                                            {{$notificaion->tx_observacion_docente}}
                                        </h5>
                                    </div>
                                </li>
                                @endforeach
                               
                            </ul>
                        </div>
                    </div>
            </div>
            <div class="col-md-9">
                                   
                        <div class="mt-element-list">
                                 <div class="mt-list-head list-todo dark">
                                     <div class="list-head-title-container">
                                         <h3 class="list-title"> MODULOS Y TRABAJOS</h3>
                                         <div class="list-head-count">
                                             <div class="list-head-count-item">
                                                 <i class="glyphicon glyphicon-th"></i> {{ count($trabajos) }} </div>
                                         </div>
                                     </div>
                                     <a href="javascript:;">
                                         <div class="list-count pull-right red-mint">
                                             <i class="fa fa-plus"></i>
                                         </div>
                                     </a>
                                 </div>
                                 <div class="mt-list-container list-todo">
                                     <div class="list-todo-line red"></div>
                                     <ul> 
                                         @foreach ($trabajos as $key => $modulos)

                                        

                                         <li class="mt-list-item">
                                             <div class="list-todo-icon bg-white font-blue-steel">
                                                 <i class="glyphicon glyphicon-th-large"></i>
                                             </div>
                                             <div class="list-todo-item blue-steel">
                                                 <a class="list-toggle-container font-white" data-toggle="collapse" href="#task-1-{{$modulos[0]->i_fk_id_modulo}}" aria-expanded="false">
                                                     <div class="list-toggle done uppercase">
                                                         <div class="list-toggle-title bold">{{($modulos)?$modulos[0]->modulo->vc_parametro_detalle:'' }} </div>
                                                         <div class="badge badge-default pull-right bold">{{count($modulos)}}</div>
                                                     </div>
                                                 </a>
                                                 <div class="task-list panel-collapse collapse " id="task-1-{{$modulos[0]->i_fk_id_modulo}}">
                                                     <ul>
                                                       
                                                        @foreach ($modulos->sortByDesc('dt_fecha_entrega') as $key => $trabajo)
                                                       
                                                            @php
                                                                $passNivel = true;
                                                                $nivelacion = '';
                                                                if($trabajo->i_nivelacion==1){
                                                                    $array = json_decode($trabajo->js_estudiantes_nivelacion);
                                                                    if(in_array($id_usuario, $array)){
                                                                        $passNivel = true;
                                                                        $nivelacion = "<br><br><span class='label label-sm label-warning'>Nivelación</span>";
                                                                    }else{
                                                                        $passNivel = false;
                                                                    }
                                                                }else{
                                                                    $passNivel = true;
                                                                }
                                                            @endphp

                                                            @if($passNivel)
                                                            <li class="task-list-item done">
                                                                <div class="task-icon">
                                                                    <a href="javascript:;">
                                                                        <i class="glyphicon glyphicon-tags"></i>
                                                                    </a>
                                                                    
                                                                </div>
                                                                <div class="task-status">
                                                                    <a class="done" href="javascript:;">
                                                                        Nota
                                                                    </a>
                                                                    <br>
                                                                    <a  class="done texc-center " href="javascript:;">
                                                                        <h3><b>{{ (isset($trabajo->notas) && count($trabajo->notas)>0 ) ? $trabajo->notas->first()->i_calificacion :'' }}</b></h3>
                                                                    </a>

                                                                    
                                                                </div>
                                                                <div class="task-content">
                                                                
                                                                    <h4 class="uppercase bold">
                                                                        <a href="javascript:;"><b>{{$trabajo->i_pk_id}}.</b> TEMA: {{$trabajo->i_fk_id_tema}}</a>
                                                                        {!!$nivelacion!!}
                                                                    </h4>
                                                                    <p><b>Trabajo:</b> {{$trabajo->vc_tarea}} </p>
                                                                    <p><b>Descripción:</b> {{$trabajo->tx_observacion}}</p>
                                                                    <div class="row">
                                                                        <div class="col-md-4"><p><b>Fecha entrega :</b> {{$trabajo->dt_fecha_entrega}}</p></div>
                                                                        <div class="col-md-4"> <p><b>Tipo:</b> {{$trabajo->tipo->vc_parametro_detalle}}</p></div>
                                                                        <div class="col-md-2">
                                                                            @if(isset($trabajo->tx_documento))
                                                                            <a role="button" href="{{ route('ver_archivo', [ 'archivo' => isset($trabajo->tx_documento)?$trabajo->tx_documento:'', 'disk' => 'trabajos' ]) }}" class="btn btn-xs font-blue-sharp" target="_blank">
                                                                                <i class="glyphicon glyphicon-circle-arrow-down"> </i> Guia
                                                                            </a>
                                                                            @endif
                                                                        </div>

                                                                        <div class="col-md-2">
                                                                            @if(isset($trabajo->tx_documento))
                                                                            <a role="button" href="https://www.youtube.com/watch?v=JgHWY_ffb9g" class="btn btn-xs font-red-pink" target="_blank">
                                                                                <i class="fa fa-youtube-play"> </i> PDF (ayuda)
                                                                            </a>
                                                                            @endif
                                                                        </div>

                                                                    
                                                                        @if($trabajo->i_evidencia==1)


                                                                                @php
                                                                                    $styl = "display:none" ;
                                                                                    $fech_entrega = "" ;
                                                                                    $label = "<span class='label label-danger'> Pendiente por solucionar </span>" ;
                                                                                @endphp 

                                                                                @if((isset($trabajo->notas) && count($trabajo->notas)>0 ))
                                                                                    @if(count($trabajo->notas->where('i_fk_id_usu_estudiante' , $id_usuario)) >0 )
                                                                                        @php

                                                                                            $notaEstu = $trabajo->notas->firstWhere('i_fk_id_usu_estudiante' , $id_usuario);
                                                                                            $styl = "" ;
                                                                                            $label = ($notaEstu->i_calificacion!=null)? "<span class='label label-success'> Calificada </span>" :  "<span class='label label-warning'> En proceso de revisión </span>" ;
                                                                                            $fech_entrega = ($notaEstu->dt_fecha_entrega!=null)? $notaEstu->dt_fecha_entrega :  "No registra" ;
                                                                                        @endphp 
                                                                                    @else
                                                                                        @php
                                                                                            $styl = "" ;
                                                                                            $label = "<span class='label label-danger'> Pendiente por solucionar </span>" ;
                                                                                        @endphp 
                                                                                    @endif
                                                                                @endif

                                                                        <div class="col-md-12"></div>
                                                                        <div class="col-md-4">
                                                                            <h5 class="uppercase bold ">
                                                                                <a class="font-blue" href="javascript:;">SOLUCIÓN</a>  {!! $label !!}
                                                                                
                                                                            </h5>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            
                                                                            <h5 class="uppercase  ">
                                                                                <a class="font-blue bold " href="javascript:;">FECHA DE CARGUE </a> {!! $fech_entrega !!}
                                                                                @if($fech_entrega!="")
                                                                                    @if($trabajo->dt_fecha_entrega >= $fech_entrega)
                                                                                            <span class='label label-success'> a tiempo <i class="fa fa-thumbs-up"></i></span>
                                                                                    @else
                                                                                        <span class='label label-danger'> tarde <i class="fa fa-thumbs-down"></i></span>
                                                                                    @endif
                                                                                @endif

                                                                            </h5>
                                                                        </div>
                                                                        <div class="col-md-4"></div>
                                                                        <div class="col-md-12"></div>
                                                                        {!! Form::open(['role' => 'form', 'novalidate' => 'novalidate', 'method' => 'POST', 'id' => 'form-crear-solucion-'.$trabajo->i_pk_id ,'enctype'=>'multipart/form-data' ]) !!} 
                                                                            
                                                                            @if(empty($trabajo->notas->first()->i_calificacion)  || $trabajo->notas->first()->i_calificacion==0)
                                                                            <div class="col-md-12">
                                
                                                                                    <div class="fileinput fileinput-new" data-provides="fileinput">
                                                                                        <div class="input-group input-large">
                                                                                            <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                                                                                <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                                                                                <span class="fileinput-filename"> </span>
                                                                                            </div>
                                                                                                    <span class="input-group-addon btn default btn-file">
                                                                                                        <span class="fileinput-new"> Seleccionar archivo PDF (6Mb Max)</span>
                                                                                                        <span class="fileinput-exists"> Cambiar </span>
                                                                                                        <input type="file" name="documento"  accept=".pdf"> 
                                                                                                        <input type="hidden" name="id_trabajo"  value="{{$trabajo->i_pk_id}}"> 
                                                                                                        <input type="hidden" name="id_nota"  value="{{ (isset($trabajo->notas) && count($trabajo->notas)>0 ) ? $trabajo->notas->first()->i_pk_id:0 }}"> 
                                                                                                    </span>
                                                                                                    <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> Eliminar </a>                                 
                                                                                        </div>         
                                                                                    </div>
                                                                            </div>
                                                                            <div class="col-md-12">
                                                                                {!!Form::textarea('tx_observaciones', (isset($trabajo->notas) && count($trabajo->notas)>0 ) ? $trabajo->notas->first()->tx_observacion :"" ,['class'=>'form-control','placeholder'=>'Mis observaciones: ','rows'=>2])!!}  
                                                                                <br>
                                                                            </div>
                                                                            <div class="col-md-3">
                                                                            @php
                                                                            $fecha_actual = date("Y-m-d");

                                                                            $bandera=false;
                                                                            $data = json_decode($trabajo->tx_permiso);
                                                                            if(is_array($data) && count($data)>0)
                                                                            if (in_array($id_usuario, $data)) {
                                                                                $bandera=true;
                                                                            }
                                                                            
                                                                            @endphp
                                                                                @if($trabajo->dt_fecha_entrega>=$fecha_actual || $bandera)
                                                                                {{ Form::submit('Guardar Solución', ['class' => 'btn btn-xs btn-block green-sharp buton-crear-solucion', 'data-form'=>'form-crear-solucion-'.$trabajo->i_pk_id ]) }}
                                                                                    @if($bandera)
                                                                                        <span > <b>*</b> Con permiso del docente para cargue.</span>    
                                                                                    @endif
                                                                                @else
                                                                                <span class='label label-danger'> Tiempo de entrega finalizado - {{$trabajo->dt_fecha_entrega}}<i class="fa fa-thumbs-down"></i></span>
                                                                                @endif
                                                                            </div>
                                                                            @endif
                                                                            <div class="col-md-3">
                                                                    

                                                                                <a role="button" id="evidencia_btn{{$trabajo->i_pk_id}}" href="{{ route('ver_archivo', [ 'archivo' => (isset($trabajo->notas) && count($trabajo->notas)>0 ) ? $trabajo->notas->first()->tx_evidencia:'', 'disk' => 'evidencia' ]) }}" class="btn font-white purple-soft btn-xs btn-block" style="{{$styl}}" target="_blank">
                                                                                    <i class="glyphicon glyphicon-circle-arrow-down"></i>  evidencia
                                                                                </a><br>
                                                                                
                                                                            
                                                                            </div>
                                                                            @if(!empty($trabajo->notas->first()->tx_observacion_docente))
                                                                            <div class="col-md-12">
                                                                                <p> <b>Observación docente: </b> {{$trabajo->notas->first()->tx_observacion_docente}}</p>
                                                                            </div>
                                                                            @endif

                                                                        {!! Form::close() !!} 
                                                                        @else
                                                                        <div class="col-md-12">
                                                                            <h5 class="uppercase bold ">
                                                                                <a class="font-blue" href="javascript:;">SOLUCIÓN </a> 
                                                                                @if(isset($trabajo->notas) && count($trabajo->notas)>0 ) 
                                                                                    @if(count($trabajo->notas->where('i_fk_id_usu_estudiante' , $id_usuario)) >0 )
                                                                                        <span class='label label-success'> Calificada </span> 
                                                                                    @else 
                                                                                        <span class='label label-warning'> Calificando... </span> 
                                                                                    @endif
                                                                                @else 
                                                                                    <span class='label label-warning'> Calificando... </span> 
                                                                                @endif
                                                                            </h5>
                                                                                @if(!empty($trabajo->notas->first()->tx_observacion_docente))
                                                                                
                                                                                    <p> <b>Observación docente: </b> {{$trabajo->notas->first()->tx_observacion_docente}}</p>
                                                                            
                                                                                @endif
                                                                            <h6 class="bold ">
                                                                                NOTA: <a class="font-purple" href="javascript:;">Este trabajo no requiere evidencia por parte del estudiante, espere su calificación. </a>
                                                                            
                                                                            </h6>
                                                                        </div>
                                                                        
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </li>
                                                            @endif
                                                        
                                                        @endforeach
                                                        
                                                     </ul>
                                                     <div class="task-footer bg-grey">
                                                         <div class="row">
                                                             <div class="col-xs-12">
                                                               
                                                             </div>
                                                            
                                                         </div>
                                                     </div>
                                                 </div>
                                             </div>
                                         </li>
                                         @endforeach
                                         
                                      

                                     </ul>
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
<!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js') }}" type="text/javascript"></script>

    
@endpush


@push('functions')
<script>
    jQuery(document).ready(function () {
        
            $(document).on('click','.buton-crear-solucion',function(e){
                e.preventDefault();
                    
                    var formm=$(this).data("form");
                    var formData = new  FormData(document.getElementById(formm));
                    let btuto = this;
                    btuto.disabled = true;
                    btuto.value = 'Espere por favor...';

                    $.ajax({
                        url: '{{ route('guardar_trabajo_solucion') }}',
                        type: 'POST',
                        data: formData,
                        contentType: false,
                        cache: false,
                        processData: false,
                        dataType: "json",
                        success: function (data) {
                            
                            if(data.type!="error"){
                                document.getElementById('evidencia_btn'+data.id_trabajo).style.display="block";
                                document.getElementById('evidencia_btn'+data.id_trabajo).setAttribute('href', data.ruta);
                                document.getElementById(formm).elements['id_nota'].value=data.id_nota;
                            }
                            
                            btuto.value = 'Guardar Solución';
                            btuto.disabled = false;

                            swal({
                                title:  data.title,
                                text: data.message ,
                                buttonsStyling: false,
                                confirmButtonClass: "btn btn-success",
                                type: data.type,
                                });
                        }
                    });
                
            });
    });
</script>
@endpush