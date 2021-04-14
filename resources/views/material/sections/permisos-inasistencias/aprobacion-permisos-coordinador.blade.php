@extends('material.layouts.dashboard')

@push('styles')
<!-- Datatables Styles -->
    <link href="{{ asset('assets/global/plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css') }}" rel="stylesheet" type="text/css" />
<!-- Select picker -->
    <link href="{{ asset('assets/global/plugins/bootstrap-select/css/bootstrap-select.min.css') }}" rel="stylesheet" type="text/css" />

    <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
 <!-- Modal Styles -->
 <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal-bs3patch.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal.css') }}" rel="stylesheet" type="text/css" /> 
<!-- Toaster Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-toastr/toastr.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- SweetAlert Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.css') }}" rel="stylesheet"
          type="text/css"/>
 <!-- BEGIN PAGE LEVEL PLUGINS -->
<link href="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css') }}" rel="stylesheet" type="text/css" />
<!-- END PAGE LEVEL PLUGINS -->
<link href="{{ asset('assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet" type="text/css" />


@endpush

@section('page-title', 'Aprobación solicitudes de Permisos inasistencias')

@section('content')
<div class="col-md-12">
    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Solicitudes Permisos inasistencias', 'color' => 'green'])
    <div class="clearfix">
        <div class="col-md-12">
            <br><br>
            <div class="tabbable-custom">

                <div class="tab-content">
                 
                    <div class="tab-pane active" id="tab_tabla_registro">
                            <div class="row">
  
                                <div class="col-xs-12 col-md-12 ">
                                    <br><br>
                                    <table class="stripe row-border order-column compact table-bordered responsive" width="100%" cellspacing="0" id='tablaPermiso'>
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
                                        <th>Aprobación</th>
                                        </tr>
                                    </thead>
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
                                        <th>Aprobación</th>
                                        </tr>
                                    </tfoot>

                            
                                    </table>
                                </div>
                            </div>
                    </div>

                </div>

            </div>

        </div>
    </div> 
       
    @endcomponent  
    
  
         {{-- Modal Mostrar Evidencia permiso --}}
        @component('themes.bootstrap.components.modal-large', 
            [
                'id' => 'modal-visualizador-evidencia',
                'title' => 'Visualización de evidencia permiso',
                'class'=>'modalParametro',
                'icon'=>'icon-settings font-green-haze'
            ])
            @slot('body') 

                <div align ="center">
                        <iframe id="pdfdoc" src="" style="width:1000px; height:600px;" frameborder="0"></iframe>
                </div>
                        
            @endslot 
            @slot('footer')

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
    <!-- Select picker -->
    <script src="{{ asset('assets/global/plugins/bootstrap-select/js/bootstrap-select.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/actividad/actividad.js?v=2019-08-17') }}" type="text/javascript"></script> 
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
<!-- BEGIN PAGE LEVEL PLUGINS -->
<script src="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js') }}" type="text/javascript"></script>
<!-- END PAGE LEVEL PLUGINS -->
<script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>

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
    

      actualizarTablaPermiso();

       function actualizarTablaPermiso() {
 
 

                $('#tablaPermiso').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: false,
                    "destroy": true,
                    "order": [[ 6, "desc" ]],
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
                        "url": '{{ route('permisos_aprobacion') }}',
                        "type": 'GET',
                        "data": {}
                    },
                    columns: [
                        
                        {data: 'estudiante', name: 'estudiante'},
                        {data: 'grupo', name: 'grupo'},
                        {data: 'asignatura', name: 'asignatura'},
                        {data: 'descripcion', name: 'descripcion'},
                        {data: 'modulo', name: 'modulo'},
                        {data: 'tipoPermiso', name: 'tipoPermiso'},
                        {data: 'fecha', name: 'fecha'},
                        {data: 'evidencia', name: 'evidencia'},
                        {data: 'observacion', name: 'observacion'},
                        {data: 'aprobar', name: 'aprobar'},
                    ],
                });
            }

            $('#tablaPermiso').delegate('a[data-target="#visualizacion_acudiente"]', 'click', function (e) {
                e.preventDefault();

                var datos = $(this).data('boton');
                var idIframe = document.getElementById('pdfdoc');
                idIframe.src =datos ;
                $('#modal-visualizador-evidencia').modal('show');

            });

            $('#tablaPermiso').delegate('a[data-target="#aprobar_inasistencia"]', 'click', function (e) {
                e.preventDefault();

                let idPermiso = $(this).data('gram');
                
                    $.get(
                        "{{ url('permiso-inasistencia/aprobarInasistencia') }}"+'/' + idPermiso
                    ).done(function (data) {
                            
                        swal({
                            title:data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                        });

                        actualizarTablaPermiso();

                    });

            });

            $('#tablaPermiso').delegate('a[data-target="#rechazar_inasistencia"]', 'click', function (e) {
                e.preventDefault();

                let idPermiso = $(this).data('gram');
                
                    $.get(
                        "{{ url('permiso-inasistencia/rechazarInasistencia') }}"+'/' + idPermiso
                    ).done(function (data) {
                            
                        swal({
                            title:data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                        });

                        actualizarTablaPermiso();

                    });

            });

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

                });
            });

            $(document).on('blur','.observacion',function(e){ 
                var observacion = $(this).val();
                var idPer = $(this).data('name');
                    $.ajax({
                        url: '{{ route('save_observacion') }}',
                        type: 'POST',
                        data: {'observacion':observacion, 'idPer':idPer},
                        dataType: "json",
                        success: function (data) {
                            document.getElementById(data.i_pk_id+"_label_t").style.display="block";
                            setTimeout(function() {
                                document.getElementById(data.i_pk_id+"_label_t").style.display="none";
                            },2000);
                        }
                    });
            });
        
});

    </script>
@endpush

