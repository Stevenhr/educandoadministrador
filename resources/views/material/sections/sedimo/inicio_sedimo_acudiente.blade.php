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

@section('page-title', 'Sedimo vista acudiente')

@section('content')
<div class="col-md-12">
  @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Sedimos de estudiantes asignados a acudiente', 'color' => 'green'])
            
          
            
             <div class="row">
                <div class="col-md-12">
                <div class="tabbable-line">
                    <ul class="nav nav-tabs ">
                        @foreach($estudiantes as $key=> $estudiante)
                        @if($key == 0)
                         <li class="active">
                            <a href="#{{$estudiante->id}}" data-toggle="tab"> {{$estudiante->name .' '.$estudiante->vc_primer_apellido}} </a>
                        </li>
                        @else
                        <li>
                            <a href="#{{$estudiante->id}}" data-toggle="tab"> {{$estudiante->name .' '.$estudiante->vc_primer_apellido}} </a>

                        </li>
                        @endif
                       
                        @endforeach
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="{{$estudiante->id}}">

                         <div class="col-xs-12" id="tabla2">

  
    
   
                                <div class="tabbable-custom">

                                    <div class="tab-content">
                                        <br><br>
                                
                                        <div class="tab-pane active" id="tab_tabla_registro">
                                                <div class="row">
                                                    
                                                    <div class="col-xs-12 col-md-12 ">

                                                        <table class="stripe row-border order-column compact table-bordered responsive" width="100%" cellspacing="0" id='tablaSedimo2'>
                                                        <thead>
                                                            <tr>
                                                         

                                                            <th>Fecha</th>
                                                            <th>Estudiante</th>
                                                            <th>Calificacion</th>
                                                            <th>Observacion</th>
                                                            <th>Nota</th>
                                                            <th>Opciones</th>
                                                            <th>Estado</th>
                                                            </tr>
                                                        </thead>
                                                        <tfoot>
                                                            <tr>
                                                            
                                                             <th>Fecha</th>
                                                            <th>Estudiante</th> 
                                                             <th><br><p>Calificacion</p></th>
                                                            <th>Observacion </th>
                                                            <th>Nota</th>
                                                            <th>Opciones</th>
                                                            <th>Estado</th>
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
                    </div>

                </div>
            </div>
        
             </div>
           

</div>
   
@endcomponent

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
    actualizarTabla({{$idprimerEstudiante}});

    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
          var target = $(e.target).attr("href") // activated tab
          $array =target.split('#');

          actualizarTabla($array[1]);
    });



    function actualizarTabla(idEstudiante) {
          var estudiante=idEstudiante;   

                $('#tablaSedimo2').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: true,
                    "destroy": true,
                    "order": [[ 0, "desc" ]],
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
                        "url": '{{ route('sedimo_estudiantes_acudiente') }}',
                        "type": 'GET',
                        "data": {'estudiante': estudiante}
                    },
                    columns: [
                        {data: 'fecha', name: 'fecha'},
                        {data: 'estudiante', name: 'estudiante'},
                        {data: 'calificacion', name: 'calificacion'},
                        {data: 'observacionDocente', name: 'observacionDocente'},
                        {data: 'nota', name: 'nota'},
                        {data: 'padreFamilia', name: 'padreFamilia'},
                        {data: 'firmado', name: 'firmado'},


                 
                        
                    ],
                });
            }


            $('#tablaSedimo2').delegate('a[data-target="#visualizacion_acudiente"]', 'click', function (e) {
                e.preventDefault();
                var arrayDeCadenas = $(this).data('boton').split(',');
                var fecha = arrayDeCadenas[0];
                var id=arrayDeCadenas[1];
                var idEstudiante =arrayDeCadenas[2];

                swal({
                    title: "¿Seguro de confirmar visualizacion de la nota ?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#E11414",
                    confirmButtonCancel: "#2AE114",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Confirmar"
                }, function (isConfirm) {
                    if (isConfirm) {
                        $.get(
                            "{{ url('sedimo') }}" + '/confirmarVisualizacionSedimo/' + id
                        ).done(function (data) {

                           swal({
                            title:data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                            });
                            actualizarTabla(idEstudiante);
                            
                        });



                    }
                });

            });
      


    



});

    </script>
@endpush