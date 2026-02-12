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

@section('page-title', 'Mi Horarios')

@section('content')

<div id="tabla">

    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-map', 'title' => 'Mi Horario', 'color' => 'green'])    

   <div class="row">
      <div class="col-xs-12 col-md-12 ">
        @if ($estudiante)
            @if($estudiante->grupo_estudiante->isEmpty() === false)
                <h1 class="text-center"><b>{{$grupo->vc_grupo}}<b></h1>
            @else
                @if (isset($grupo))
                    <h1 class="text-center"><b>{{$grupo->vc_grupo}}<b></h1>
                @else
                    <h1 class="text-center"><b>Aún no estas asignado a ningún grupo.<b></h1>       
                @endif
            @endif
        @endif
        {{--  <h1 class="text-center"><b>{{($estudiante)?$estudiante->grupo_estudiante[0]->vc_grupo:$grupo->vc_grupo}}<b></h1>  --}}
          <br>
          <table id="tbl_gestor" class="table table-striped table-bordered" style="width:100%">
              <thead>
              <tr>
                  {{-- <th class="text-center">Hora Inicio</th>
                  <th class="text-center">Hora Fin</th> --}}
                  <th class="text-center">Day 1</th>
                  <th class="text-center">Day 2</th>
                  <th class="text-center">Day 3</th>
                  <th class="text-center">Day 4</th>
                  <th class="text-center">Day 5</th>
                  <th class="text-center">Day 6</th>
              </tr>
              </thead>
              <tbody >
          
              </tbody>
              <tfoot>
              <tr>
                  {{-- <th class="text-center">Hora Inicio</th>
                  <th class="text-center">Hora Fin</th> --}}
                  <th class="text-center">Day 1</th>
                  <th class="text-center">Day 2</th>
                  <th class="text-center">Day 3</th>
                  <th class="text-center">Jueves</th>
                  <th class="text-center">Day 5</th>
                  <th class="text-center">Day 6</th>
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

        actualizarTabla();

       function actualizarTabla() {

                $('#tbl_gestor').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: false,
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
                        "url": '{{ ($estudiante) ? route('obtener_tabla_mi_horario') : route('obtener_tabla_mi_horario_grupo')}}',
                        "type": 'POST',
                        "data": {'idGrupo': '{{ ($estudiante)?0:$grupo->i_pk_id}}'  }
                    },
                    columns: [
                        // {data: 'i_fk_id_horaIni', name: 'i_fk_id_horaIni'},
                        // {data: 'i_fk_id_horaFin', name: 'i_fk_id_horaFin'},
                        {data: 'i_fk_id_asiLunes', name: 'i_fk_id_asiLunes'}, 
                        {data: 'i_fk_id_asiMartes', name: 'i_fk_id_asiMartes'},
                        {data: 'i_fk_id_asiMierco', name: 'i_fk_id_asiMierco'},
                        {data: 'i_fk_id_asiJueves', name: 'i_fk_id_asiJueves'},
                        {data: 'i_fk_id_asiViernes', name: 'i_fk_id_asiViernes'},
                        {data: 'i_fk_id_asignatura_day6', name: 'i_fk_id_asignatura_day6'},
                    ],
                });
            }

});
</script>
@endpush