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

@section('page-title', 'Mis Insignias')

@section('content')
<div class="col-md-12">
  @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Mis Insignias', 'color' => 'green'])    
    
       
                                <div class="row">

                                    @foreach($insignias as $key=> $insignia)
                                      <div class="col-md-2">
                                             <div class="mt-element-card">
                                                <div class="mt-card-item" style="width: 15rem; height:20rem">
                                            
                                                            <div class="mt-card-avatar" >
                                                                <img class="card-img-top img-fluid" width="150px"  height="150px" src="/images/img_Insignias/INSIGNIA_{{$key+1}}.png" alt="Imagen" />  
                                                             
                                                            <div align="center">
                                                               <p>
                                                                {{$insignia->count}}

                                                                @if ($insignia->count != 0 )
                                                                <a role="button" href=""  id="{{$key+1}}" data-datos="{{$key+1}}" class="btn btn-light fa fa-eye"  title="Visualizar " data-toggle="modal" data-target="#listar_estudiantes" ></a>
                                                                @endif
                                                                
                                                                   
                                                                 </p>    
                                                            </div>  
                                                              
                                                             
                                                            </div>

                                                </div>
                                             </div>
                                   
                                </div>
                                    @endforeach 
                                      
                                </div>
                              
      @component('themes.bootstrap.components.modal', ['id' => 'modal_listado_docentes_insignias','title' => 'Lista de docentes'])
             
                @slot('body')
                    <div class="col-md-12">
    
                        
                            <div class="col-xs-12 col-md-12 ">

                                        <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_listado_docentes'>
                                        <thead>
                                            <tr>
                                            <th>Docente</th>
                                            <th>Asignatura</th>
                                            <th>Fecha</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                            < <th>Docente</th>
                                            <th>Asignatura</th>
                                            <th>Fecha</th>
                                            </tr>
                                        </tfoot>

                                
                                        </table>
                                    </div>


                      
                            
                            <div class="col-md-12 text-center">
                                   <hr>
                                <button type="button" class="btn btn blue" data-dismiss="modal">Salir</button>
                            </div>

                    </div>
                @endslot
                @slot('footer')
                @endslot
            @endcomponent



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
  @foreach($insignias as $key=> $insignia)

         $( "#"+{{$key+1}} ).click(function(e) {
                 e.preventDefault();
                let numeroInsignia = $(this).data('datos');
                actualizarTabla(numeroInsignia);
                $('#modal_listado_docentes_insignias').modal('toggle');

        });


  @endforeach
   
   function actualizarTabla(numeroInsignia) {


                var numeroInsignia=numeroInsignia;

                $('#tbl_listado_docentes').DataTable({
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
                        "url": '{{ route('obtener_tabla_listar_docentes_insignias') }}',
                        "type": 'GET',
                        "data": {'numeroInsignia': numeroInsignia }
                    },
                    columns: [
                        
                        {data: 'docente', name: 'docente'},
                        {data: 'asignatura', name: 'asignatura'},
                        {data: 'fecha', name: 'fecha'}

                    ],
                });
            }

});

    </script>
@endpush