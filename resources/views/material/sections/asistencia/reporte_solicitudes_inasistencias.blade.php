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

@section('page-title', 'Reporte Solicitudes de Permisos')

@section('content')
    <div class="col-md-12">

        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Filtro', 'color' => 'purple'])


            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                        {{ Form::open(['role' => 'form','id' => 'buscar', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}           
                            <div class="form-body">

                                <div class="row">

                                    <div class="col-md-3">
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
                                    
                                    <div class="col-md-3">
                                        <div class="form-group form-md-line-input has-success">
                                            <label class="mdb-main-label">Estado (*)</label>
                                            <select name="i_estado" id="i_estado" label="Meta" class="form-control selectpicker" data-live-search="true" title="Seleccione un estado" required>                          
                                                <option value="1">Aprobado</option>
                                                <option value="2">Rechazadas</option>                                                                     
                                                <option value="3">Pendiente</option>                                              
                                            </select>                             
                                            <span class="help-block"></span>
                                            <div class="input-group-btn">
                                            </div>                    
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group form-md-line-input has-success"> 
                                            <div class="input-icon">
                                                <label for="form_control_1">Fecha Inicio (*)</label>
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

                                    <div class="col-md-3">
                                        <div class="form-group form-md-line-input has-success"> 
                                            <div class="input-icon">
                                                <label for="form_control_1">Fecha Fin (*)</label>
                                                {!!Form::text('dt_fecha_fin', null,[
                                                'class'=>'form-control datepicker',
                                                'id'=>'dt_fecha_fin',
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
                                                {{ Form::submit('Buscar solicitudes de permisos', [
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

        <div id="tablaSolicitud">
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Resultados solicitudes de permisos', 'color' => 'green'])    

           <div class="row">
                                  
              <div class="col-xs-12 col-md-12 ">

                  <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_solicitudes'>
                    <thead>
                        <tr>
                            <th>Estudiante</th>
                            <th>Grupo</th>
                            <th>Asignatura</th>
                            <th>Motivo Permiso</th>
                            <th>Modulo</th>
                            <th>Tipo de Permiso</th>
                            <th>Fecha</th>
                            <th>Evidencia</th>
                            <th>Observación</th>
                            <th>Estado</th>
                        </tr>
                        </thead>
                        <tbody >
                    
                        </tbody>
                        <tfoot>
                        <tr>
                            <th>Estudiante</th>
                            <th>Grupo</th>
                            <th>Asignatura</th>
                            <th>Motivo Permiso</th>
                            <th>Modulo</th>
                            <th>Tipo de Permiso</th>
                            <th>Fecha</th>
                            <th>Evidencia</th>
                            <th>Observación</th>
                            <th>Estado</th>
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
     $('#tablaSolicitud').hide(500);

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
                  var idVigencia = $("#vigencia").val();
                  var idEstado = $("#i_estado").val();
                  var inicio = $("#dt_fecha_entrega").val();
                  var fin = $("#dt_fecha_fin").val();
                    $('#tablaSolicitud').show(1000);
                    actualizarTablaSol(idVigencia, idEstado, inicio, fin);
                    
    });

    function actualizarTablaSol(vigencia, estado, inicio, fin) {
          var idVigencia = vigencia;
          var idEstado = estado;
          var inicio = inicio;
          var fin = fin;   

                $('#tbl_solicitudes').DataTable({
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
                        "url": '{{ route('tabla_solicitudes_permisos') }}',
                        "type": 'POST',
                        "data": {'idVigencia': idVigencia, 'idEstado': idEstado, 'inicio': inicio, 'fin': fin, }
                    },
                    columns: [
                        {data: 'estudiante', name: 'estudiante'},
                        {data: 'grupo', name: 'grupo'},
                        {data: 'asignatura', name: 'asignatura'}, 
                        {data: 'motivo', name: 'motivo'}, 
                        {data: 'modulo', name: 'modulo'},
                        {data: 'tipo', name: 'tipo'},
                        {data: 'fecha', name: 'fecha'},
                        {data: 'evidencia', name: 'evidencia'},
                        {data: 'observacion', name: 'observacion'},
                        {data: 'estado', name: 'estado'},
                    ],
                });
    }

    $('.datepicker').datepicker();
       
});
</script>
@endpush