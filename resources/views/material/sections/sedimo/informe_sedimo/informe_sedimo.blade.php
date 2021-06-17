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



@endpush

@section('page-title', 'Informe Sedimo')

@section('content')
<div class="col-md-12">
      @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Filtros de busqueda', 'color' => 'green'])
        <div class="row">
            <div class="col-md-12">
                <div class="tabbable-line">
                    <ul class="nav nav-tabs ">
                        <li class="active">
                            <a href="#tab_filtro" data-toggle="tab"> Filtros </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab_filtro">

                          {{ Form::open(['role' => 'form','id' => 'buscar', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}           
                           @include('material.sections.sedimo.informe_sedimo.form_filtro_informe_sedimo')
                            {{ Form::close() }}

                                
                        </div>
                    </div>

                </div>
            </div>
        </div>
                                       
    @endcomponent 
    @component('themes.bootstrap.components.modal', ['id' => 'modal_listado_sedimos_estudiante','title' => 'Sedimos estudiante'])
             
                @slot('body')
                    <div class="col-md-12">
                    
    
                            <div class="col-xs-12 col-md-12 ">

                                        <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_sedimos'>
                                        <thead>
                                            <tr>
                                            <th>Director</th>
                                            <th>Nota Sedimo</th>
                                            <th>Fecha</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                            <th>Director</th>
                                            <th>Nota Sedimo</th>
                                            <th>Fecha</th>
                                            </tr>
                                        </tfoot>

                                
                                        </table>
                                    </div>


                      
                            
                            <div class="col-md-12 text-center">
                                   <hr>
                                <button type="button" class="btn btn-success" data-dismiss="modal">Salir</button>
                            </div>
                        
                    </div>
                @endslot
                @slot('footer')
                @endslot
    @endcomponent


    <div id="tabla">
            
             @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Resultados busqueda', 'color' => 'green'])    
    
                        <div class="clearfix">
                            <div class="col-md-12">
                                <br><br>
                           

                                        <br><br>
                                
                                       
                                                <div class="row">
                                                    
                                                    <div class="col-xs-12 col-md-12 ">

                                                        <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_informe'>
                                                        <thead>
                                                            <tr>
                                                         

                                                            <th>Estudiante</th>
                                                            <th>Total Calificaciones sedimos</th>
                                                            <th>Promedio Sedimos</th>
                                                            </tr>
                                                        </thead>
                                                        <tfoot>
                                                            <tr>
                                                            
                                                            <th>Estudiante</th>
                                                            <th>Total Calificaciones asignadas</th>
                                                            <th>Promedio Sedimos</th>
                                                            </tr>
                                                        </tfoot>
                                                    
                                                
                                                        </table>
                                                    </div>
                                                </div>
                                        


                               

                            </div>
                        </div> 
            @endcomponent


    </div>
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
      $('#tabla').hide(250);
      $('#grado').change(function(e) {
        var idGrado=$("#grado").val();
        e.preventDefault();
            $.get(
                "{{ url('obtener-grupos') }}" +'/'+ idGrado
                ).done(function (data) {

                     for (var i = 0; i < data.length; i++) {


                    $('#grupo').append('<option value="' + data[i].i_pk_id + '">' + data[i].vc_grupo + '</option>');
                    }
                });
              
                $('#grupo').val(null).empty().change();
                $('#grupo').append('<option value="">Seleccione un grupo </option>');
                $(".selectpicker").selectpicker('refresh');
          });
       $('#buscar').on('submit', function (e) {
                  e.preventDefault();
                  var idGrupo=$("#grupo").val();
                  var idModulo=$("#modulo").val();
                  actualizarTabla(idGrupo, idModulo);
                  $('#tabla').show(250);
                
        });

       function actualizarTabla(grupo, modulo) {


                var idGrupo=grupo;
                var idModulo=modulo;
                $('#tbl_informe').DataTable({
                    "lengthMenu": [[ 10, 15,-1], [ 10, 15 ,"All" ]],
                    processing: true,
                    serverSide: true,
                    responsive: false,
                    "destroy": true,
                    "paging": false,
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
                        "url": '{{ route('obtener_tabla_informe_sedimo') }}',
                        "type": 'POST',
                        "data": {'idGrupo': idGrupo, 'idModulo':idModulo}
                    },
                    columns: [
                        
                        {data: 'estudiantes', name: 'estudiantes'},
                        {data: 'totalCalificaciones', name: 'totalCalificaciones',orderable: false, searchable: false},  
                        {data: 'promedio', name: 'promedio'},                 
                    ],
                     dom: 'Bfrtip',
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf'
                        ],
                });
            }
             $('#tbl_informe').delegate('a[data-target="#sedimos_estudiante"]', 'click', function (e) {
                e.preventDefault();

                 let data =$(this).data('datos');
                 var arrayDeCadenas = data.split(',');
                 var Estudiante= arrayDeCadenas[0];
                 var Grupo = arrayDeCadenas[1];
                 var modulo = arrayDeCadenas[2];

                 actualizarTablaListado(Estudiante , Grupo, modulo);
                $('#modal_listado_sedimos_estudiante').modal('toggle');

            });

              function actualizarTablaListado(estudiante, grupo, modulo) {

                var idEstudiante=estudiante;
                var idGrupo=grupo;
                var idModulo = modulo;
                
                $('#tbl_sedimos').DataTable({
                    "lengthMenu": [[ 10, 15,-1], [ 10, 15 ,"All" ]],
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
                        "url": '{{ route('obtener_tabla_sedimos') }}',
                        "type": 'POST',
                        "data": {'idGrupo': idGrupo ,'idEstudiante': idEstudiante, 'idModulo': idModulo}
                    },
                    columns: [
                       
                        {data: 'director', name: 'director'},
                        {data: 'nota', name: 'nota'},
                        {data: 'fecha', name: 'fecha'},
                    ],
                     dom: 'Bfrtip',
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf'
                        ],
                });
            }

});

    </script>
@endpush