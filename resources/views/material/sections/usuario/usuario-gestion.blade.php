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

@section('page-title', 'Informe Indicadores de Logro')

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
                           @include('material.sections.usuario.form.filtro_usuarios_gestion')
                            {{ Form::close() }}

                                
                        </div>
                    </div>

                </div>
            </div>
        </div>
                                       
    @endcomponent 

    <div id="tabla">
            
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Resultados busqueda', 'color' => 'green'])    

                <div class="clearfix">
                    <div class="col-md-12">
                        <div class="row">   
                            <div class="col-xs-12 col-md-12 ">
                                <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_usuarios_gestion'>
                                    <thead>
                                        <tr>
                                            <th>Tipo de Documento</th>
                                            <th>Documento</th>
                                            <th>Nombre</th>
                                            <th>Fecha de Nacimiento</th>
                                            <th>Email</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Tipo de Documento</th>
                                            <th>Documento</th>
                                            <th>Nombre</th>
                                            <th>Fecha de Nacimiento</th>
                                            <th>Email</th>
                                            <th>Acciones</th>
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

    $(document).on("change", "#grupo", function(event) {
        var idGrupo = $("#grupo").val();
        var datos = {
        'val_grupo' : $("#grupo").val(),
        };
        $.post(
            '{{ route('api_estudiantes') }}',
            datos,
            function(data)
            {  
                $options = '';
                $.each(data.usuarios, function(index, dato) {
                    $options += '<option value="' + dato.id + '">' + dato.FullApellidos + '</option>';
                });

                $("#estudiantes").html($options);
                $(".selectpicker").selectpicker('refresh');  
            }            
        );        

    });

       $('#buscar').on('submit', function (e) {

            e.preventDefault();
            var idVigencia = $("#vigencia").val();
            var idGrado = $("#grado").val();
            var idGrupo = $("#grupo").val();
            var idEstudiante = $("#estudiantes").val();

            actualizarTabla(idVigencia, idGrado, idGrupo, idEstudiante);
            $('#tabla').show(250);  

        });

       function actualizarTabla(vigencia, grado, grupo, estudiante) {

                var idVigencia = vigencia;
                var idGrado = grado;
                var idGrupo = grupo;
                var idEstudiante = estudiante;

                $('#tbl_usuarios_gestion').DataTable({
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
                        "url": '{{ route('obtener_tabla_usuarios_gestion') }}',
                        "type": 'POST',
                        "data": {'idVigencia': idVigencia, 'idGrado':idGrado, 'idGrupo':idGrupo, 'idEstudiante':idEstudiante}
                    },
                    columns: [
                        
                        {data: 'tipoDocumento', name: 'tipoDocumento'},
                        {data: 'documento', name: 'documento'},
                        {data: 'nombre', name: 'nombre'},
                        {data: 'nacimiento', name: 'nacimiento'},
                        {data: 'email', name: 'email'},
                        {data: 'accion', name: 'accion'},
                        
                    ],
                     dom: 'Bfrtip',
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf'
                        ],
                });
            }
        
        $("#tbl_usuarios_gestion").on('click', ' .reset-password', function(e) {
            alert('Holi');
            var id = $(this).data('id');
            swal({
                title: "Mensaje de confirmación",
                html: "¿Desea Resetear la contraseña del usuario?",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Si',
                showCancelButton: true,
                cancelButtonText: 'No',
            }).then((result) => {

                if (result.dismiss != "cancel") {

                    var datos = {
                        'id': id
                    };
                    $.post(
                        vURL + '/reset-password',
                        datos,
                        function(data) {
                            swal({
                                title: data.title,
                                html: data.message,
                                type: data.type,
                            });
                        }
                    );
                } else {
                    //console.log("No se actualizará");
                }
            }).catch(swal.noop);

        });

});

    </script>
@endpush