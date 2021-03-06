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

@section('page-title', 'Asistencia a Clase')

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
                           @include('material.sections.asistencia.form.form_filtro_asistencia')
                            {{ Form::close() }}

                                
                        </div>
                    </div>

                </div>
            </div>
        </div>
            <hr>

             @component('themes.bootstrap.components.modal', ['id' => 'modal_listado_estudiantes_grupo','title' => 'Lista de estudiantes'])
             
                @slot('body')
                    <div class="col-md-12">
                        <div align="center">
                          <h4 id="titulo" name="titulo" value=""></h4>  
                        </div>
                        

                        <form id="formulario_inasistencia"  role="form" method="POST" action="">
                            {{ csrf_field() }}
                            <input type="hidden" name="id_estudiantes" id="id_estudiantes" value= "0">
                            <input type="hidden" name="id_justificado" id="id_justificado" value= "0">
                            <input type="hidden" name="id_observacion" id="id_observacion" value= "0">
                            <input type="hidden" name="id_grupo" id="id_grupo" value= "0">
                            <input type="hidden" name="id_asignatura" id="id_asignatura" value= "0">
                            <input type="hidden" name="fecha_inasistencia" id="fecha_inasistencia" value="0">
                            <div class="col-xs-12 col-md-12 ">

                                        <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_estudiantes'>
                                        <thead>
                                            <tr>
                                            <th>Estudiante</th>
                                            <th>No asistio</th>
                                            <th>Justificada</th>
                                            <th>Observacion</th>
                                            <th>Eliminar</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                            <th>Estudiante</th>
                                            <th>No asistio</th>
                                            <th>Justificada</th>
                                            <th>Observacion</th>
                                            <th>Eliminar</th>
                                            </tr>
                                        </tfoot>

                                
                                        </table>
                                    </div>


                      
                            
                            <div class="col-md-12 text-center">
                                   <hr>
                                <button type="button" class="btn btn red" data-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-success">Guardar</button>
                            </div>
                        </form>
                    </div>
                @endslot
                @slot('footer')
                @endslot
            @endcomponent

            
        @endcomponent

</div>
   

<div class="col-xs-12" id="tabla">

    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Resultados busqueda', 'color' => 'green'])    
    
    <div class="clearfix">
            <div class="col-md-12">
                <br><br>
                <div class="tabbable-custom">

                    <div class="tab-content">
                        <br><br>
                
                        <div class="tab-pane active" id="tab_tabla_registro">
                                <div class="row">
                                    
                                    <div class="col-xs-12 col-md-12 ">

                                        <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_listado'>
                                        <thead>
                                            <tr>
                                         

                                            <th>Grupo</th>
                                            <th>Asignatura</th>
                                            <th>Fecha</th>
                                            <th>Docente</th>
                                            <th>Menu</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                            
                                             <th>Grupo</th>
                                            <th>Asignatura</th>
                                            <th>Fecha</th>
                                            <th>Docente</th>
                                            <th>Menu</th>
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
     $('#buscar').on('submit', function (e) {
                e.preventDefault();
                  var idGrupo=$("#grupo").val();
                  var idAsignatura=$("#asignatura").val();
                  var fecha=$("#fecha").val();   
                  $.ajax({
                    url: '{{ route('consultar_horario') }}',
                    type: 'POST',
                    data: {
                        'idGrupo':idGrupo, 
                        'idAsignatura':idAsignatura,
                        'fecha':fecha, 
                    },
                    dataType: "json",
                    success: function (data) {
                          
                          if (data.type == 'error') {
                            console.log(data.type);
                            swal({
                            title:  data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                            });
                          }
                           
                    }
                 });
                actualizarTabla(idGrupo , idAsignatura , fecha);
                $('#tabla').show(250);
                
        });

     $('#formulario_inasistencia').on('submit', function (e) {
                e.preventDefault();
                valor_checkbox();


                 console.log('antes de enviar e:'+$("#id_estudiantes").val());
                 console.log('antes de enviar r:'+$("#id_justificado").val());
                 console.log('antes de enviar o:'+$("#id_observacion").val());

                var formData = new FormData(document.getElementById('formulario_inasistencia'));
                $.ajax({
                    url: '{{ route('asignar_inasistencia_estudiante') }}',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    dataType: "json",
                    success: function (data) {
                        $("#modal_listado_estudiantes_grupo").modal('hide');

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

       function actualizarTabla(grupo , asignatura , fecha) {
          var idGrupo=grupo;
          var idAsignatura=asignatura;
          var fecha=fecha;   

                $('#tbl_listado').DataTable({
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
                        "url": '{{ route('obtener_tabla_listar_grupo_asignatura') }}',
                        "type": 'GET',
                        "data": {'idGrupo': idGrupo ,'idAsignatura': idAsignatura ,'fecha': fecha}
                    },
                    columns: [
                        {data: 'grupo', name: 'grupo'},
                        {data: 'asignatura', name: 'asignatura'},
                        {data: 'fecha', name: 'fecha'},
                        {data: 'docente', name: 'docente'},
                        {data: 'listado', name: 'listado', orderable: false, searchable: false},
                        
                    ],
                    
                });
            
            }


       function actualizarTablaListado(grupo , asignatura ,fecha) {


                var idGrupo=grupo;
                var idAsignatura=asignatura;
                var fecha=fecha; 
                $('#tbl_estudiantes').DataTable({
                    "lengthMenu": [[-1, 10, 15], ["All", 10, 15 ]],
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
                        "url": '{{ route('obtener_tabla_listar_grupo_estudiantes') }}',
                        "type": 'GET',
                        "data": {'idGrupo': idGrupo ,'idAsignatura': idAsignatura ,'fecha': fecha}
                    },
                    columns: [
                        
                        {data: 'estudiante', name: 'estudiante'},
                        {data: 'check', name: 'check', orderable: false, searchable: false},
                        {data: 'justificacion', name: 'justificacion', orderable: false, searchable: false},
                        {data: 'observacion', name: 'observacion', orderable: false, searchable: false},
                        {data: 'eliminar', name: 'eliminar', orderable: false, searchable: false},                 
                    ],
                });
            }




    $('#grupo').change(function(e) {
        var idGrupo=$("#grupo").val();
        var idDocente=$("#docente").val();
        e.preventDefault();
       
      $.get(
            "{{ url('asistencia/obtener-asignaturas-grupo') }}" +'/'+ idGrupo +'/'+idDocente
                ).done(function (data) {


                     for (var i = 0; i < data.length; i++) {


                    $('#asignatura').append('<option value="' + data[i].i_pk_id + '">' + data[i].vc_nombre + '</option>');
                    }
                });
              
                $('#asignatura').val(null).empty().change();
                $('#asignatura').append('<option value="">Seleccione una asignatura </option>');
                $(".selectpicker").selectpicker('refresh');
    });
            
            
      $('#tbl_listado').delegate('a[data-target="#listar_estudiantes"]', 'click', function (e) {
                e.preventDefault();
                let array = $(this).data('gram');
                 var arrayDeCadenas = array.split(',');
                 var Grupo = arrayDeCadenas[0];
                 var asignatura= arrayDeCadenas[1];
                 var fecha =arrayDeCadenas[2];
                 var nombreGrupo =arrayDeCadenas[3];

                 $("#id_grupo").val(Grupo);
                 $("#id_asignatura").val(asignatura);
                 $("#fecha_inasistencia").val(fecha);
                 $("#titulo").html('Grupo : ' + nombreGrupo);
                actualizarTablaListado(Grupo , asignatura , fecha);
               $('#modal_listado_estudiantes_grupo').modal('toggle');

            });
 

         function valor_checkbox() {
                 var id = [];
                 var justificacion= [];
                 var observaciones =[];
                     $('input[type=checkbox]:checked').each(function() {
                                 /*if($(this).val()!= 'on'){
                                  id.push($(this).val());

                                  }*/
                            if(contiene_letras($(this).val()) === 0){
                                  id.push($(this).val());
                                  

                                  }else{
                                    if($(this).val()!= 'on'){
                                    var arrayDeCadenas = $(this).val().split('.');
                                    justificacion.push(arrayDeCadenas[1]);
                                    observaciones.push($("#o"+arrayDeCadenas[1]).val() + '.'+arrayDeCadenas[1]);


                                     }
                             }
                  
                     });

                $("#id_estudiantes").val(id);
                $("#id_justificado").val(justificacion);
                $("#id_observacion").val(observaciones);

            }

        function contiene_letras(texto){

            var letras="abcdefghyjklmnñopqrstuvwxyz";
            texto = texto.toLowerCase();
             for(i=0; i<texto.length; i++){
                if (letras.indexOf(texto.charAt(i),0)!=-1){
                     return 1;
                 }else{
                     return 0;
                 }
                }
               

        }

        $('#tbl_estudiantes').delegate('a[data-target="#eliminar_inasistencia"]', 'click', function (e) {
                e.preventDefault();
                let estudiante = $(this).data('gram');
                var idGrupo=$("#grupo").val();
                var idAsignatura = $("#asignatura").val();
                var fecha = $("#fecha").val();   
                
                        $.get(
                            "{{ url('asistencia/eliminarInasistencia') }}"+'/' + estudiante +'/' + idAsignatura +'/' + fecha
                        ).done(function (data) {
                            
                            actualizarTablaListado(idGrupo, idAsignatura, fecha);

                        });
                    
        });

});

    </script>
@endpush