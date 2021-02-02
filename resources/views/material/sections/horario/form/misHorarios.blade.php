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

@section('page-title', 'Gestion de Horarios')

@section('content')

<div id="tabla">

    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-map', 'title' => 'Mi Horario', 'color' => 'green'])    

   <div class="row">
                          
      <div class="col-xs-12 col-md-12 ">

          <table id="tbl_gestor" class="table table-striped table-bordered" style="width:100%">
              <thead>
              <tr>
                  <th>id</th>
                  <th class="text-center">Grupo</th>
                  <th class="text-center">Hora Inicio</th>
                  <th class="text-center">Hora Finalización</th>
                  <th class="text-center">Lunes</th>
                  <th class="text-center">Martes</th>
                  <th class="text-center">Miercoles</th>
                  <th class="text-center">Jueves</th>
                  <th class="text-center">Viernes</th>
              </tr>
              </thead>
              <tbody >
          
              </tbody>
              <tfoot>
              <tr>
                  <th>id</th>
                  <th class="text-center">Grupo</th>
                  <th class="text-center">Hora Inicio</th>
                  <th class="text-center">Hora Finalización</th>
                  <th class="text-center">Lunes</th>
                  <th class="text-center">Martes</th>
                  <th class="text-center">Miercoles</th>
                  <th class="text-center">Jueves</th>
                  <th class="text-center">Viernes</th>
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
@endpush


@push('functions')
<script>
    $(document).ready(function() {
        actualizarTablaGestor();

       function actualizarTabla() {
          var idGrupo=grupo;   

                $('#tbl_gestor').DataTable({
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
                        "url": '{{ route('obtener_tabla_horarios') }}',
                        "type": 'POST',
                        "data": {'idGrupo': idGrupo }
                    },
                    columns: [
                        {data: 'i_pk_id', name: 'i_pk_id'},
                        {data: 'grupo', name: 'grupo'},
                        {data: 'i_fk_id_horaIni', name: 'i_fk_id_horaIni'},
                        {data: 'i_fk_id_horaFin', name: 'i_fk_id_horaFin'},
                        {data: 'i_fk_id_asiLunes', name: 'i_fk_id_asiLunes'}, 
                        {data: 'i_fk_id_asiMartes', name: 'i_fk_id_asiMartes'},
                        {data: 'i_fk_id_asiMierco', name: 'i_fk_id_asiMierco'},
                        {data: 'i_fk_id_asiJueves', name: 'i_fk_id_asiJueves'},
                        {data: 'i_fk_id_asiViernes', name: 'i_fk_id_asiViernes'},
                        {data: 'eliminar', name: 'eliminar', orderable: false, searchable: false},
                        {data: 'i_estado', name: 'i_estado'},
                    ],
                });
            }

            $('#grupo').change(function(e) {
                 var idGrupo=$("#grupo").val();
                 actualizarTabla(idGrupo);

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

                    }            
                );        

            });

            
             $('#id_form_horario').on('submit', function (e) {
                e.preventDefault();
                
                var grupo =$("#grupo").val();
                var vigencia =$("#vigencia").val();
                
                $("#id_grupo").val(grupo);
                $("#id_vigencia").val(vigencia);

                var formData = new FormData(document.getElementById('id_form_horario'));
                $.ajax({
                    url: '{{ route('horarios.store') }}',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    dataType: "json",
                    success: function (data) {
                        console.log(data.message);
                          actualizarTabla(grupo);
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

             $('#tbl_gestor').delegate('a[data-target="#eliminar_horario"]', 'click', function (e) {
                e.preventDefault();
                let idEstado = $(this).data('gram');;
                
                swal({
                    title: "¿Seguro de eliminar esta franja de horario?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#E11414",
                    confirmButtonCancel: "#2AE114",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Eliminar"
                }, function (isConfirm) {
                    if (isConfirm) {
                        $.get(
                            "{{ url('horario/eliminarHorario') }}"+'/' + idEstado
                        ).done(function (data) {
                            swal({
                            title:  data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                            });
                            
                            actualizarTabla(idEstado);
                        });
                    }
                });

            });

});
</script>
@endpush