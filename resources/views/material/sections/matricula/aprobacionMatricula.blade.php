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

    <link href="{{ asset('assets/global/plugins/icheck/skins/all.css') }}" rel="stylesheet" type="text/css" />
    <!-- Select picker -->
    <link href="{{ asset('assets/global/plugins/bootstrap-select/css/bootstrap-select.min.css') }}" rel="stylesheet" type="text/css" /> 
@endpush

@section('page-title', 'Aprobación de matrícula')


@section('page-description', 'Filtrar matrículas por grado para realizar su aprobación')

@section('content')

<?php
    use App\Modulos\Configuracion\Configuracion;
    use App\Modulos\Estado\Estado;
?>
    <div class="content" id="main_techo" class="row" data-url="{{url("/matricula")}}" ></div>

    <div class="col-md-12">

    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Filtros Matrículas', 'color' => 'green'])
        <div class="row">
            <div class="col-md-12">
                <div class="tabbable-line">
                    <ul class="nav nav-tabs ">
                        <li class="active">
                            <a href="#tab_15_1" data-toggle="tab"> Filtros </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab_15_1">
                                @include('material.sections.matricula.form.form-filtros-matricula')
                        </div>
                    </div>

                </div>
            </div>
        </div>
        </div>                                 
    @endcomponent


    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Registros de Matrículas', 'color' => 'green'])    
    
    <div class="clearfix">
            <div class="col-md-12">
                <br><br>
                <div class="tabbable-custom">
                    <ul class="nav nav-tabs ">
                        <li class="active">
                            <a href="#tab_tabla_registro" data-toggle="tab"><b> REGISTROS DE MATRÍCULAS </b> </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <br><br>
                
                        <div class="tab-pane active" id="tab_tabla_registro">
                                <div class="row">
                                    
                                    <div class="col-xs-12 col-md-12 ">

                                        <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_aprob_registro_presu'>
                                        <thead>
                                            <tr>
                                            <th><input type="checkbox" name="select_all" value="1" id="example-select-all"></th>
                                            <th>ID</th>
                                            <th>Estado Entrevista</th>
                                            <th>Acudiente</th>
                                            <th>No Celular</th>
                                            <th>Estudiante</th>
                                            <th>Codigo Matrícula</th>
                                            <th>Grado</th>
                                            <th>Vigencia</th>
                                            <th>Usuario que Registro</th>
                                            <th>Paso I <br>Datos del estudiante </th>
                                            <th>Paso II <br>Datos académicos </th>
                                            <th>Paso III <br>Datos adicionales </th>
                                            <th>Paso IV <br>Documentos </th>
                                            <th>Estado</th>
                                            <th>Observación</th>
                                            <th>Ver Matrícula</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                            <th>Check</th>
                                            <th>ID</th>
                                            <th>Estado Entrevista</th>
                                            <th>Acudiente</th>
                                            <th>No Celular</th>
                                            <th>Estudiante</th>
                                            <th>Codigo Matrícula</th>
                                            <th>Grado</th>
                                            <th>Vigencia</th>
                                            <th>Usuario que Registro</th>
                                            <th>Paso I <br>Datos del estudiante </th>
                                            <th>Paso II <br>Datos académicos </th>
                                            <th>Paso III <br>Datos adicionales </th>
                                            <th>Paso IV <br>Documentos </th>
                                            <th>Estado</th>
                                            <th>Observación</th>
                                            <th>Ver Matrícula</th>
                                            </tr>
                                        </tfoot>

                                        <tbody >
                                            
                                            @if($registros)
                                                @foreach($registros as $registro)
                                                    @php
                                                        //dd($registro);
                                                    @endphp
                                                    <tr data-row="{{ $registro['i_pk_id'] }}" id="tr_{{ $registro['i_pk_id'] }}" >
                                                        <td></td>                                                   
                                                        <td><h2>{{$registro['i_pk_id']}}</h2> </td>
                                                        <td class="text-center">
                                                            <div>
                                                                <small> 
                                                                    <b>
                                                                        @if ($registro->entrevista == null)
                                                                            <span class="badge badge-dark" id="label_{{ $registro['i_pk_id'] }}">-Sin entrevista</span>
                                                                        @endif
                                                                        @if ($registro->entrevista != null)
                                                                            @if ($registro->entrevista->i_estado == 1)
                                                                            <span class="badge badge-success" id="label_{{ $registro['i_pk_id'] }}">-Aprobado</span>
                                                                            @endif
                                                                            @if ($registro->entrevista->i_estado == 2)
                                                                                <span class="badge badge-danger" id="label_{{ $registro['i_pk_id'] }}">-Rechazado</span>
                                                                            @endif
                                                                            @if ($registro->entrevista->i_estado == 3)
                                                                                <span class="badge badge-warning" id="label_{{ $registro['i_pk_id'] }}">-Pendiente</span>
                                                                            @endif
                                                                            @if ($registro->entrevista->i_estado == null)
                                                                                <span class="badge badge-warning" id="label_{{ $registro['i_pk_id'] }}">-En proceso de revisión</span>
                                                                            @endif
                                                                        @endif
                                                                    </b>
                                                                </small>
                                                            </div>
                                                        </td>
                                                        <td>{{$registro->usuario->fullname}}</td>
                                                        <td>{{$registro->usuario->vc_celular}}</td>
                                                        <td>{{($registro->vc_nombre_estudiante)?$registro->vc_nombre_estudiante:'No Registra'}}</td>
                                                        <td>{{$registro->vc_codigo_matricula}}</td>                                                            
                                                        <td>{{$registro->grados->vc_parametro_detalle}}</td>                                                           
                                                        <td>{{$registro->vigencia->vc_parametro_detalle}}</td>                                                          
                                                        <td>{{$registro->usuarioAccion->fullname}}</td>  
                                                        <td>{!!($registro->matriculaDatos)?Estado::toStringRegistro(1):Estado::toStringRegistro(0)!!}</td>  
                                                        <td>{!!(count($registro->matriculaDatosAcademicos)>0)?Estado::toStringRegistro(1):Estado::toStringRegistro(0)!!}</td>  
                                                        <td>{!!($registro->matriculaDatosAdicionales)?Estado::toStringRegistro(1):Estado::toStringRegistro(0)!!}</td>  
                                                        <td>{!!($registro->matriculaDatosDocumentos)?Estado::toStringRegistro(1):Estado::toStringRegistro(0)!!}</td> 
                                                        <td class="text-center">
                                                            <div>
                                                                <small> 
                                                                    <b>
                                                                        @if ($registro->i_estado == 1)
                                                                        <span class="badge badge-default" id="label_{{ $registro['i_pk_id'] }}">-{{ Estado::toString($registro->i_estado) }}</span>
                                                                        @endif
                                                                        @if ($registro->i_estado == 2)
                                                                            <span class="badge badge-primary" id="label_{{ $registro['i_pk_id'] }}">-{{ Estado::toString($registro->i_estado) }}</span>
                                                                        @endif
                                                                        @if ($registro->i_estado == 3)
                                                                            <span class="badge badge-warning" id="label_{{ $registro['i_pk_id'] }}">-{{ Estado::toString($registro->i_estado) }}</span>
                                                                        @endif
                                                                        @if ($registro->i_estado == 4)
                                                                            <span class="badge badge-danger" id="label_{{ $registro['i_pk_id'] }}">-{{ Estado::toString($registro->i_estado) }}</span>
                                                                        @endif
                                                                        @if ($registro->i_estado == 5)
                                                                            <span class="badge badge-success" id="label_{{ $registro['i_pk_id'] }}">-{{ Estado::toString($registro->i_estado) }}</span>
                                                                        @endif
                                                                    </b>
                                                                </small>
                                                            </div>
                                                        </td>
                                                        <td>

                                                            <div   id = "mjs_estado_1_{{ $registro['i_pk_id'] }}">
                                                                @php
                                                                $porcionesObservaciones = explode("\n", $registro->tx_observacion);
                                                                @endphp
                                                                @foreach($porcionesObservaciones as $observacion)
                                                                <li> {!!$observacion!!}</li>
                                                                @endforeach
                                                            </div>
                                                        </td> 
                                                        <td class="text-center">
                                                            <a role="button" id="div_formulario_observador" style="" href="{{ route('index_matricula_consulta',[$registro->vc_codigo_matricula]) }}" class="btn green btn-s" target="_blank">
                                                                <i class="fa fa-eye"></i> 
                                                            </a>
                                                        </td>
                                                                                                                                                                            
                                                    </tr>

                                                @endforeach
                                            @endif
                                        </tbody>
                                        </table>
                                    </div>
                                </div>
                        </div>

                    </div>

                </div>

            </div>
        </div> 
    @endcomponent
        
    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Formulario de Aprobación de Matrícula', 'color' => 'green'])
    <div class="row">
        {!! Form::open(['role' => 'form', 'id' => 'form-registro-concepto', 'novalidate' => 'novalidate', 'method' => 'POST']) !!} 
                    
                <div class="col-md-4"></div>
                <div class="col-md-4 ">
                
                    <div class="form-group form-md-line-input has-info">
                        <div class="input-icon">
                            {!!Form::select('i_estado_aprobacion_registrar', 
                                Configuracion::array_estados_filtros() , 
                            [ 'required'],
                            [
                                'id' => 'i_estado_aprobacion_registrar',
                                'class'=>'form-control selectpicker',
                                'data-live-search'=>'true',
                                'title'=>'Seleccione el Estado.',
                                'required'=>'required',
                            ])!!}   

                            <label for="i_proyecto">Estado (*)</label>
                                <span class="help-block"></span>
                                <i class="fa fa-cog" aria-hidden="true"></i>
                        </div>        
                    </div>     
                </div>
                <div class="col-md-4"></div>

                <div class="col-md-12"></div>
                <div class="col-md-4"></div>
                <div class="col-md-4 ">    
                    @php
                       // dd($tipo_persona);
                    @endphp                                      
                    {!! Field::textarea('tx_observacion_estado_aprobacion','', ['id' => 'tx_observacion_estado_aprobacion', 'required', 'label' => 'Observación'], ['help' => 'Digita la acción.', 'icon' => 'icon-note']) !!}
                        <input type="hidden" name="paas" id="paas" value="">
                        <input type="hidden" name="i_grado_busc" id="i_grado_busc" value="{{  json_encode($id_grado) }}">
                        <input type="hidden" name="i_vigencia_busc" id="i_vigencia_busc" value="{{ $id_vigencia }}">
                        <input type="hidden" name="i_tipo_persona" id="i_tipo_persona" value="{{ json_encode($tipo_persona) }}">
                </div>
                <div class="col-md-4"></div>
                <div class="col-md-12">     

                <div class="col-md-12">
                    <div class="form-actions text-center" style="background-color: #74a8ea;">                                                    
                            <input type="button" value="Enviar" class="btn grey" id="btn_env_subd">
                    </div>
                </div>
          

        {!! Form::close() !!} 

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
<!-- Toastr Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-toastr/toastr.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/ui-toastr.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/counterup/jquery.waypoints.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/counterup/jquery.counterup.min.js') }}" type="text/javascript"></script>
<!-- Validation Scripts -->
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/jquery.validate.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/additional-methods.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/localization/messages_es.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/form-validation-md.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/general-request.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/matricula/aprobacionMatricula.js?v=')}} {{ time() }} " type="text/javascript"></script>
<!-- Select2 Script -->
    <script src="{{ asset('assets/global/plugins/select2/js/select2.full.min.js') }}" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/i18n/es.js"></script>
    <!-- Select picker -->
   <script src="{{ asset('assets/global/plugins/bootstrap-select/js/bootstrap-select.min.js') }}" type="text/javascript"></script>

    <!-- DatePicker --> 
    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script> 

    <script src="{{ asset('assets/global/plugins/icheck/icheck.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/form-icheck.min.js') }}" type="text/javascript"></script>
    <!-- Graficas --> 
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
@endpush


@push('functions')
<script>
     jQuery(document).ready(function () {

        var URL_techo = $('#main_techo').data('url');
        
        $('#tab_datos_rubro_btn').on('click', function(e)
        {
            var id = $('#i_rubro_busc').val();
            var vigencia = $('#i_vigencia_busc').val();

            $('#contenido-datos-rubro-anual').html('<div class="loader">Loading...</div>');
            $.ajax({
                url: URL_techo+'/datosRubro/'+id+'/'+vigencia,
                data: {},
                dataType: 'json',
                success: function(data)
                {
                    
                    $('#val_total').html(data.presupuesto_total);
                    $('#val_pendiente').html(data.pendiente_total);
                    $('#val_aprobado').html(data.aprobado_total);
                    $('#val_devuelto').html(data.devuelto_total);
                    $('#val_libre').html(data.libre);

                    $('.por_pendiente').html(data.pendiente_porcentaje);
                    $('.por_aprobado').html(data.aprobado_porcentaje);
                    $('.por_devuelto').html(data.devuelto_porcentaje);
                    $('.por_libre').html(data.libre_porcentaje);

                    $('#contenido-datos-rubro-anual').html('');

                    var elem = document.getElementById("bar_pendiente");                    
                    elem.style.width =  data.pendiente_porcentaje + "%";;
                    
                    var elem2 = document.getElementById("bar_aprobado");                    
                    elem2.style.width =  data.aprobado_porcentaje + "%";;

                    var elem3 = document.getElementById("bar_devuelto");                    
                    elem3.style.width =  data.devuelto_porcentaje + "%";;

                    var elem4 = document.getElementById("bar_libre");                    
                    elem4.style.width =  data.libre_porcentaje + "%";


                    grafica_reporte(data.grafica.data_Anual, data.grafica.nombreProyecto, 'container');

                }
            });
            
            e.preventDefault();
            
        });



        function grafica_reporte(datos, titulo, contendor)
        {
            
        var my_data_list = [];
        $.each(datos, function(indice, valor) {     
            my_data_list.push({name: valor.name , y: parseInt( valor.y)});
        });

        Highcharts.chart(contendor, {
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false,
                type: 'pie'
            },
            title: {
                text: ''+titulo
            },
            tooltip: {
                pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b> <br> Valor:<b> ${point.y}</b>'
            },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    colorByPoint: true,
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: true,
                        format: '<b>{point.name}</b>: {point.percentage:.1f} % <br> Valor:<b> ${point.y:,.2f} </b>',
                        connectorColor: 'silver'
                    },
                    showInLegend: true
                }
            },
            series: [{
                name: 'Porcentaje',
                colorByPoint: true,
                data: my_data_list
            }]
        });

        }

        @if (session('message'))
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
            swal({
                title: "{{ $title }}",
                text: "{!! $message !!}",
                buttonsStyling: false,
                confirmButtonClass: "btn btn-success",
                type: "{{ $type }}",
            });
        @endif  
     });
</script>
@endpush
