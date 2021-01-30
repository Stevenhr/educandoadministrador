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


@section('page-description', 'Actividades, talleres, o trabajos')

@section('content')
<?php
    use App\Modulos\Configuracion\Configuracion;
?>
    

    <div class="col-md-12">

        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Actividades', 'color' => 'purple'])
        
        <div class="tabbable-line">
                    <div class="tab-content">
                        
                        <div class="tab-pane active" id="tab_15_1">
                            <div class="clearfix">
                                <div class="col-md-12">
                                    <div class="panel panel-primary">
                                        <div class="panel-heading">
                                            <h3 class="panel-title"><b>REGISTROS ACTIVIDADES</b></h3>
                                        </div>
                                        <div class="panel-body">
                                        
                                        <div class="row">
                                                <div class="col-xs-12 col-md-12 ">
                                                    <div class="table-responsive">
                                                    <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_registro_plan_accion'>
                                                        <thead>
                                                            <tr>
                                                            <th>#</th>
                                                            <th>Id</th>
                                                            <th>Asignatura</th>
                                                            <th>Tema</th>
                                                            <th>Actividad</th>
                                                            <th>Observación</th>
                                                            <th>Fecha de Entrega</th>
                                                            <th>Calificación</th>
                                                            <th class="text-center">Enviar Actividad</th>
                                                            </tr>
                                                        </thead>
                                                    <tfoot>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Id</th>
                                                            <th>Asignatura</th>
                                                            <th>Tema</th>
                                                            <th>Actividad</th>
                                                            <th>Observación</th>
                                                            <th>Fecha de Entrega</th>
                                                            <th>Calificación</th>
                                                            <th class="text-center">Enviar Actividad</th>
                                                            </tr>

                                                    </tfoot>

                                                    <tbody>

                                                        @php
                                                            //dd($trabajos);
                                                        @endphp

                                                        @if($trabajos)
                                                                @php
                                                                    $cont = 1;
                                                                @endphp
                                                            @foreach($trabajos as $trabajo)
                                                                
                                                                <tr data-row="{{$trabajo->i_pk_id}}">
                                                                 <td><small>{{$cont}}</small> <div id="{{$trabajo->i_pk_id}}mensaje"></div> </td>
                                                                    <td><h5><b>{{$trabajo->i_pk_id}}</b></h5></td>
                                                                    <td>{{$trabajo->i_fk_id_asignatura}}</td>
                                                                    <td>
                                                                        @if ($trabajo->i_fk_id_tema === 1)
                                                                            Tarea
                                                                        @endif
                                                                        @if ($trabajo->i_fk_id_tema === 2)
                                                                            Actividad
                                                                        @endif
                                                                        @if ($trabajo->i_fk_id_tema === 3)
                                                                            Cuestionario
                                                                        @endif
                                                                    </td>
                                                                    <td>{{$trabajo->vc_tarea}}</td>
                                                                    <td>{{$trabajo->tx_observacion}}</td>
                                                                    <td>{{$trabajo->dt_fecha_entrega}}</td>
                                                                    <td>{{$trabajo->i_calificacion != null ? $trabajo->i_calificacion : 'Sin Calificación'}}</td>
                                                                    <td class="text-center">
                                                                        <button type="button" class="btn btn-warning mt-ladda-btn ladda-button" id="submit" data-style="zoom-in">
                                                                            <i class="fa fa-cloud-upload"></i>
                                                                            <span class="ladda-spinner"></span>
                                                                        </button>
                                                                    </td>    
                                                                </tr>
                                                                @php
                                                                    $cont++;
                                                                @endphp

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
                        </div>
                    </div>

                </div>
            
           

        @endcomponent


         {{-- Modal Crear --}}
        @component('themes.bootstrap.components.modal', ['id' => 'modal_observaciones_presu', 'title' => 'Observaciones Registros Presupuestales Proyectos'])
            @slot('body')
                <div class="row">
                    <div class="col-md-10 col-md-offset-1">
                       <div class="panel-heading">Observaciones Registro N° <b><label class="NumPaa"></label></b></div>
                        <div class="panel-body">
                          <table class="table table-bordered table-responsive" id="datos_actividad" >
                            <thead>
                            <tr>
                              <th>#</th>
                              <th>Usuario</th>
                              <th>Observación</th>
                              <th>Fecha y Hora</th>
                            </tr>
                            </thead>
                            <tbody id="registrosObser">
                            </tbody>
                          </table>
                        </div>
                    </div>
                    <div class="col-md-10 col-md-offset-1">
                        <div class="form-group">
                            <textarea class="form-control" placeholder="Espacio para escribir observaciones.." name="observacio" id="observacio"></textarea>
                        </div>
                        <div class="form-group">
                            <input type="hidden" name="paa_registro" id="paa_registro"></input>
                            <a href="#"  id="regisgtrar_observacion" class="btn btn-block btn-primary btn-success"><span class="glyphicon glyphicon-ok"></span> Agregar Observación</a>
                        </div>
                        <div id="mjs_Observa" class="alert alert-info" style="display: none"></div>
                    </div>

                </div>
            @endslot
            @slot('footer')
                <div class="progress progress-striped active" style="display: none;">
                    <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%">
                        <span class="sr-only"> </span>
                    </div>
                </div>
            @endslot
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