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

@section('page-title', 'Listado estudiantes por grupo')

@section('content')
<div class="col-xs-12">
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
                           @include('material.sections.grupos-academicos.listadoestudiantesgrupo.form_filtro_grupo')
                            {{ Form::close() }}

                                
                        </div>
                    </div>

                </div>
            </div>
        </div>
                                       
    @endcomponent

</div>


<div class="col-xs-12">

    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Resultados busqueda', 'color' => 'green'])    
    
    <div class="clearfix">
            <div class="col-md-12">
                <br><br>
                <div class="tabbable-custom">
                    <ul class="nav nav-tabs ">
                        <li class="active">
                            <a href="#tab_tabla_listado" data-toggle="tab"><b> REGISTROS </b> </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <br><br>
                
                        <div class="tab-pane active" id="tab_tabla_registro">
                                <div class="row">
                                    
                                    <div class="col-xs-12 col-md-12 ">

                                        <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_listado'>
                                        <thead>
                                            <tr>
                                         

                                            <th>Nombre del estudiante</th>
                                            <th>Tipo de documento</th>
                                            <th>Codigo de matricula</th>
                                            <th>Foto</th>
                                            <th>Nombre de acudiente</th>
                                            <th>N celular</th>
                                            <th>Email</th>
                                            <th>Usuario Estudiante</th>
                                            <th>Documento Estudiante</th>
                                            <th>Grado</th>
                                            <th>Grupo</th>
                                            <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                            
                                            <th>Nombre del estudiante</th>
                                            <th>Tipo de documento</th>
                                            <th>Codigo de matricula</th>
                                            <th>Foto</th>
                                            <th>Nombre de acudiente</th>
                                            <th>N celular</th>
                                            <th>Email</th>
                                            <th>Usuario Estudiante</th>
                                            <th>Documento Estudiante</th>
                                            <th>Grado</th>
                                            <th>Grupo</th>
                                            <th>Acciones</th>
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
       <div id="pdf">
           @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Descargar pdf', 'color' => 'green'])  

           {{ Form::open(['role' => 'form','id' => 'buscar', 'class'=> 'm-portlet', 'method' => 'POST' , 'url' => route('descarga_pdf') ]) }}       <div class="row">
                    <input type="hidden" name="grado_p" id="grado_p" value="0">
                    <input type="hidden" name="grupo_p" id="grupo_p" value="0">
                    <input type="hidden" name="vigencia_p" id="vigencia_p" value="0">
                    <div class="col-md-12 form-group form-md-line-input has-success">
                        <div class="form-actions noborder">
                            {{ Form::submit('Descargar pdf', [
                                'class' => 'btn btn-block green', 
                                'id' => 'descarga_pdf']) }}
                        </div>
                    </div>
                </div>      
                           
            {{ Form::close() }}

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
@endpush

@push('functions')
<script> 
$(document).ready(function() {

    vURL = $('#main').data('url');

        @if (session('message')) 
        swal({
            title: "{{ session('title') }}",
            text: "{{ session('message') }}",
            buttonsStyling: false,
            confirmButtonClass: "btn btn-success",
            type: "{{ session('type') }}",
        });
    @endif  
   // $('#pdf').hide(1000);
    $('#tbl_listado').DataTable();


     $('#buscar').on('submit', function (e) {
                e.preventDefault();
                  var idGrado=$("#grado").val();
                  var idGrupo=$("#grupo").val();
                  var idVigencia=$("#vigencia").val();   

                actualizarTabla(idGrado , idGrupo , idVigencia);
                    $("#grado_p").val(idGrado);
                    $("#grupo_p").val(idGrupo);
                    $("#vigencia_p").val(idVigencia);
                    //$('#pdf').show(1000);
                
        });

       function actualizarTabla(grado , grupo , vigencia) {
          var idGrado=grado;
          var idGrupo=grupo;
          var idVigencia=vigencia;   

                $('#tbl_listado').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: false,
                    "paging": false,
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
                        "url": '{{ route('obtener_tabla_listar_grupo') }}',
                        "type": 'POST',
                        "data": {'idGrado': idGrado ,'idGrupo': idGrupo ,'idVigencia': idVigencia}
                    },
                    columns: [
                        {data: 'nombre_estudiante', name: 'nombre_estudiante'},
                        {data: 'tipo_documento', name: 'tipo_documento'},
                        {data: 'codigo_matricula', name: 'codigo_matricula'},
                        {data: 'foto_estudiante', name: 'foto_estudiante'},
                        {data: 'nombre_acudiente', name: 'nombre_acudiente'},
                        {data: 'n_celular', name: 'n_celular'},
                        {data: 'email', name: 'email'},
                        {data: 'estudiante', name: 'estudiante'},
                        {data: 'documento', name: 'documento'},
                        {data: 'grado', name: 'grado'},
                        {data: 'grupo', name: 'grupo'},
                        {data: 'eliminar', name: 'eliminar', orderable: false, searchable: false},

                 
                        
                    ],
                });
            }
   
    $('#grado').change(function(e) {
        var idGrado=$("#grado").val();
        var vigencia=$("#vigencia").val();
        e.preventDefault();
      $.get(
            "{{ url('obtener-grupos-vigencia') }}" +'/'+ idGrado +'/'+ vigencia
                ).done(function (data) {
                   console.log(data);

                     for (var i = 0; i < data.length; i++) {


                    $('#grupo').append('<option value="' + data[i].i_pk_id + '">' + data[i].vc_grupo + '</option>');
                    }
                });
              
                $('#grupo').val(null).empty().change();
                $('#grupo').append('<option value="">Seleccione un grupo </option>');
                $(".selectpicker").selectpicker('refresh');
    });

    $("#tbl_listado").on('click', ' .reset-password', function(e) {
        var id = $(this).data('id');
        swal({
                title: "¿Desea Resetear la contraseña del usuario?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#E11414",
                confirmButtonCancel: "#2AE114",
                cancelButtonText: "NO",
                confirmButtonText: "SI"
        }, function (isConfirm) {

            //if (result.dismiss != "cancel") {
            if (isConfirm) {
                var datos = {
                    'id': id
                };
                $.post(
                    '{{ route('reset-password') }}',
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
        })

    });
            
            
      $('#tbl_listado').delegate('a[data-target="#eliminar_estudiante"]', 'click', function (e) {
                e.preventDefault();
                let idEstado = $(this).data('gram');
                 var arrayDeCadenas = idEstado.split(',');
                 var grado = arrayDeCadenas[0];
                 var grupo= arrayDeCadenas[1];
                 var vigencia =arrayDeCadenas[2];
                 var idEstudiante = arrayDeCadenas[3];

                console.log(idEstado);
                swal({
                    title: "¿Seguro de eliminar este estudiante del grupo?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#E11414",
                    confirmButtonCancel: "#2AE114",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Eliminar"
                }, function (isConfirm) {
                    if (isConfirm) {
                        $.get(
                            "{{ url('/eliminarEstudianteGrupo') }}"+'/' + idEstudiante
                        ).done(function (data) {
                            //console.log(data.mensaje);
                            actualizarTabla(grado , grupo , vigencia );
                             //toastr.info(data.mensaje);
                              swal({
                            title:  data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                            });

                        });
                    }
                });

            });

});

</script>

@endpush
