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

@endpush

@section('page-title', 'Observador Estudiantil Digital')

@section('content')
    <div class="col-md-12">

        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Filtro', 'color' => 'purple'])


            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                        {{ Form::open(['role' => 'form','id' => 'buscar', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}           
                            <div class="form-body">

                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="form-group form-md-line-input has-success"> 
                                            <label for="form_control_2">Vigencia (*)</label> 

                                            {!!Form::select('vigencia',$years,null,[
                                                'class'=>'selectpicker form-control',
                                                'data-live-search'=>'true',
                                                'id'=>'vigencia', 
                                                'title'=>'Seleccione vigencia',                               
                                                'data-live-search'=>'true',
                                                'required'=>'true',
                                             
                                                ])!!}
                                        </div>                        
                                     </div>

                                    <div class="col-md-4">
                                        <div class="form-group form-md-line-input has-success"> 
                                            <label for="form_control_1">Grado (*)</label>
                                            {!!Form::select('grado',$grados,null,[
                                                'class'=>'selectpicker form-control',
                                                'data-live-search'=>'true',
                                                'id'=>'grado', 
                                                'title'=>'Seleccione un grupo.',                               
                                                'data-live-search'=>'true',
                                                'required'=>'true',    
                                            ])!!}
                                        </div>
                                    </div>

                                        <div class="col-md-4">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <label for="form_control_1">Grupo (*)</label>
                                                {!!Form::select('grupo',[],null,[
                                                    'class'=>'selectpicker form-control',
                                                    'data-live-search'=>'true',
                                                    'id'=>'grupo', 
                                                    'title'=>'Seleccione un grupo.',                               
                                                    'data-live-search'=>'true',
                                                    'required'=>'true',
                                                    'multiple'=>'multiple',
                                                    'multiple data-actions-box'=>'true',
                                                ])!!}
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <div class="input-icon">
                                                    <label for="form_control_1">Fecha Inicio</label>
                                                    {!!Form::text('dt_fecha_entrega', null,[
                                                    'class'=>'form-control datepicker',
                                                    'id'=>'dt_fecha_entrega',
                                                    'required'=>'true',
                                                    'readonly'=>'readonly', 
                                                    'placeholder'=>'Fecha'])!!}
                    
                                                    <span class="help-block"></span> 
                                                    <i class="fa fa-file-text-o"></i>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <div class="input-icon">
                                                    <label for="form_control_1">Fecha Fin</label>
                                                    {!!Form::text('dt_fecha_entrega_fin', null,[
                                                    'class'=>'form-control datepicker',
                                                    'id'=>'dt_fecha_entrega_fin',
                                                    'required'=>'true',
                                                    'readonly'=>'readonly', 
                                                    'placeholder'=>'Fecha'])!!}
                    
                                                    <span class="help-block"></span> 
                                                    <i class="fa fa-file-text-o"></i>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    <div class="row">
                                        
                                        <div class="col-md-12 form-group form-md-line-input has-success">
                                            <div class="form-actions noborder">
                                                {{ Form::submit('Buscar Observaciones e Inasistencias', [
                                                    'class' => 'btn btn-block green', 
                                                    'id' => 'busqueda']) }}
                                            </div>
                                        </div>
                                    </div>   

                                    </div>
                            </div>

                            {{ Form::close() }}
                        
                    </form>
                </div>
            </div>

        @endcomponent

        <div id="tablaObservacion">
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Resultados observaciones de estudiantes', 'color' => 'green'])    

           <div class="row">
                                  
              <div class="col-xs-12 col-md-12 ">

                  <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_observaciones'>
                    <thead>
                        <tr>
                            <th class="text-center">Grupo</th>
                            <th class="text-center">Estudiante</th>
                            <th class="text-center">Fecha de Observación</th>
                            <th class="text-center">Observación</th>
                            <th class="text-center">Acciones Pedagógicas</th>
                            <th class="text-center">Seguimiento</th>
                            <th class="text-center">Resultado Obtenido</th>
                            <th class="text-center">Descargos del Estudiante</th>
                            <th class="text-center">Compromisos del Estudiante</th>
                        </tr>
                        </thead>
                        <tbody >
                    
                        </tbody>
                        <tfoot>
                        <tr>
                            <th class="text-center">Grupo</th>
                            <th class="text-center">Estudiante</th>
                            <th class="text-center">Fecha de Observación</th>
                            <th class="text-center">Observación</th>
                            <th class="text-center">Acciones Pedagógicas</th>
                            <th class="text-center">Seguimiento</th>
                            <th class="text-center">Resultado Obtenido</th>
                            <th class="text-center">Descargos del Estudiante</th>
                            <th class="text-center">Compromisos del Estudiante</th>
                        </tr>
                        </tfoot>
                   </table>
              </div>
          </div>
                     

          @endcomponent  
        </div>

        <div id="tablaInasistencia">
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Resultados inasistencias estudiantes', 'color' => 'green'])    

           <div class="row">
                                  
              <div class="col-xs-12 col-md-12 ">

                  <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_inasistencias'>
                       <thead>
                          <tr>
                            <th class="text-center">Grupo</th>
                            <th class="text-center">Estudiante</th>
                            <th class="text-center">Fecha de Inasistencia</th>
                            <th class="text-center">Asignatura</th>
                            <th class="text-center">Docente </th>
                          </tr>
                      </thead>
                       <tfoot>
                          <tr>
                            <th class="text-center">Grupo</th>
                            <th class="text-center">Estudiante</th>
                            <th class="text-center">Fecha de Inasistencia</th>
                            <th class="text-center">Asignatura</th>
                            <th class="text-center">Docente </th>
                          </tr>
                      </tfoot>
  
                   </table>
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

    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/locales/bootstrap-datepicker.es.min.js') }}" type="text/javascript"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/i18n/defaults-*.min.js"></script>
@endpush


@push('functions')
<script>
    $(document).ready(function() {
        @if (session('message')) 
        swal({
            title: "{{ session('title') }}",
            text: "{{ session('message') }}",
            buttonsStyling: false,
            confirmButtonClass: "btn btn-success",
            type: "{{ session('type') }}",
        });
    @endif  
     $('#tablaObservacion').hide(500);
     $('#tablaInasistencia').hide(500);

    $(document).on("change", "#grado", function(event) {

        var datos = {
            'val_vigencia' : $("#vigencia").val(),
            'val_grado' : $("#grado").val(),
        };

        $.post(
            '{{ route('api_grupos') }}',
            datos,
            function(data)
            {  
                $options = '';
                $.each(data, function(index, dato) {
                    $options += '<option value="' + dato.id + '">' + dato.text + '</option>';
                });

                $("#grupo").html($options);
                $(".selectpicker").selectpicker('refresh');  
            }            
            );        
    });

    $('#buscar').on('submit', function (e) {
                e.preventDefault();
                  var idGrupo = $("#grupo").val();
                  var fecha = $("#dt_fecha_entrega").val();
                  var fechaFin = $("#dt_fecha_entrega_fin").val();
                    $('#tablaObservacion').show(1000);
                    $('#tablaInasistencia').show(1000);
                    actualizarTablaObser(idGrupo, fecha, fechaFin);
                    actualizarTablaIna(idGrupo, fecha, fechaFin);
    });

    function actualizarTablaObser(grupo, fecha, fin) {
          var idGrupo = grupo;
          var fecha = fecha;
          var fin = fin;   

                $('#tbl_observaciones').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: true,
                    "destroy": true,
                    language: {
                        "sProcessing": '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i> <span class="sr-only">Procesando...</span>',
                        "sLengthMenu": "Mostrar _MENU_ registros",
                        "sZeroRecords": "No se encontraron resultados",
                        "sEmptyTable": "Ningún dato disponible en esta tabla",
                        "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                        "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                        "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
                        "sInfoPostFix": "",
                        "sSearch": "Buscar:",
                        "sUrl": "",
                        "sInfoThousands": ",",
                        "sLoadingRecords": "Cargando...",
                        "oPaginate": {
                            "sFirst": "Primero",
                            "sLast": "Último",
                            "sNext": "Siguiente",
                            "sPrevious": "Anterior"
                        },
                        "oAria": {
                            "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                            "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                        }
                    },
                    "ajax": {
                        "url": '{{ route('obtener_tabla_observaciones_coor') }}',
                        "type": 'POST',
                        "data": {'idGrupo': idGrupo,'fecha': fecha, 'fin': fin }
                    },
                    columns: [
                        {data: 'grupo', name: 'grupo'},
                        {data: 'estudiante', name: 'estudiante'},
                        {data: 'fecha', name: 'fecha'}, 
                        {data: 'observacion', name: 'observacion'}, 
                        {data: 'acciones', name: 'acciones'},
                        {data: 'seguimiento', name: 'seguimiento'},
                        {data: 'resultado', name: 'resultado'},
                        {data: 'descargos', name: 'descargos'},
                        {data: 'compromisos', name: 'compromisos'},
                    ],
                     dom: 'Bfrtip',
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf'
                        ],
                });
    }

    function actualizarTablaIna(grupo, fecha, fin) {
          var idGrupo = grupo;
          var fecha = fecha; 
          var fin = fin;   

                $('#tbl_inasistencias').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: true,
                    "destroy": true,
                    language: {
                        "sProcessing": '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i> <span class="sr-only">Procesando...</span>',
                        "sLengthMenu": "Mostrar _MENU_ registros",
                        "sZeroRecords": "No se encontraron resultados",
                        "sEmptyTable": "Ningún dato disponible en esta tabla",
                        "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                        "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                        "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
                        "sInfoPostFix": "",
                        "sSearch": "Buscar:",
                        "sUrl": "",
                        "sInfoThousands": ",",
                        "sLoadingRecords": "Cargando...",
                        "oPaginate": {
                            "sFirst": "Primero",
                            "sLast": "Último",
                            "sNext": "Siguiente",
                            "sPrevious": "Anterior"
                        },
                        "oAria": {
                            "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                            "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                        }
                    },
                    "ajax": {
                        "url": '{{ route('obtener_tabla_inasistencia_coor') }}',
                        "type": 'POST',
                        "data": {'idGrupo': idGrupo,'fecha': fecha, 'fin':fin }
                    },
                    columns: [
                        {data: 'grupo', name: 'grupo'},
                        {data: 'estudiante', name: 'estudiante'},
                        {data: 'fecha', name: 'fecha'}, 
                        {data: 'asignatura', name: 'asignatura'}, 
                        {data: 'docente', name: 'docente'},
                    ],
                    dom: 'Bfrtip',
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf'
                        ],
                });
    }

    $('.datepicker').datepicker();
       
});
</script>
@endpush