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

@section('page-title', 'Facturas Registradas')

@section('content')
    <div class="col-md-12">

        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Filtro', 'color' => 'purple'])


            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                        {{ Form::open(['role' => 'form','id' => 'buscar', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}           
                            <div class="form-body">

                                    <div class="row">

                                        <div class="col-md-6">
                                            <div class="form-group form-md-line-input has-success"> 
                                                 <div class="input-icon">
                                                    <label for="form_control_1">Fecha inicio (*)</label>
                                                {!!Form::date('fecha_inicio', null,[
                                                    'class'=>'form-control',
                                                    'id'=>'fecha_inicio', 
                                                     'required'=>'true', 
                                                    'placeholder'=>'Seleccione la fecha de inicio'])!!}
                                                    <span class="help-block"></span> 
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group form-md-line-input has-success"> 
                                                
                                                 <div class="input-icon">
                                                    <label for="form_control_1">Fecha fin (*)</label>
                                                {!!Form::date('fecha_fin', null,[
                                                    'class'=>'form-control',
                                                    'id'=>'fecha_fin', 
                                                     'required'=>'true', 
                                                    'placeholder'=>'Seleccione la fecha final'])!!}
                                                    <span class="help-block"></span> 
                                                </div>
                                            </div>
                                        </div>

                                    <div class="row">
                                        
                                        <div class="col-md-12 form-group form-md-line-input has-success">
                                            <div class="form-actions noborder">
                                                {{ Form::submit('Buscar', [
                                                    'class' => 'btn btn-block green', 
                                                    'id' => 'busqueda_reporte']) }}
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

        <div id="tabla">
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Resultados busqueda', 'color' => 'green'])    

                <div class="row">             
                    <div class="col-xs-12 col-md-12 ">
                        <table id="tbl_gestor" class="stripe row-border order-column compact" style="width:100%">
                            <thead>
                            <tr>
                                <th class="text-center">id</th>
                                <th class="text-center">Acudiente</th>
                                <th class="text-center">Tipo Documento</th>
                                <th class="text-center">No. Documento</th>
                                <th class="text-center">Estudiante</th>
                                <th class="text-center">Tipo Documento</th>
                                <th class="text-center">No. Documento</th>
                                <th class="text-center">Matricula</th>
                                <th class="text-center">Grado</th>
                                <th class="text-center">Tipo</th>
                                <th class="text-center">Concepto</th>
                                <th class="text-center">Valor</th>
                                <th class="text-center">Fecha de factura</th>
                                <th class="text-center">Fecha de registro</th>
                                <th class="text-center">Usuario Acción</th>
                            </tr>
                            </thead>
                            <tbody >
                        
                            </tbody>
                            <tfoot>
                            <tr>
                                <th class="text-center">id</th>
                                <th class="text-center">Acudiente</th>
                                <th class="text-center">Tipo Documento</th>
                                <th class="text-center">No. Documento</th>
                                <th class="text-center">Estudiante</th>
                                <th class="text-center">Tipo Documento</th>
                                <th class="text-center">No. Documento</th>
                                <th class="text-center">Matricula</th>
                                <th class="text-center">Grado</th>
                                <th class="text-center">Tipo</th>
                                <th class="text-center">Concepto</th>
                                <th class="text-center">Valor</th>
                                <th class="text-center">Fecha de factura</th>
                                <th class="text-center">Fecha de registro</th>
                                <th class="text-center">Usuario Acción</th>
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
        @if (session('message')) 
        swal({
            title: "{{ session('title') }}",
            text: "{{ session('message') }}",
            buttonsStyling: false,
            confirmButtonClass: "btn btn-success",
            type: "{{ session('type') }}",
        });
    @endif  
      $('#tabla').hide(500);

    $('#buscar').on('submit', function (e) {
                e.preventDefault();
                  var dateIni = $("#fecha_inicio").val();
                  var dateFin = $("#fecha_fin").val();
                    $('#tabla').show(1000);
                    actualizarTabla(dateIni, dateFin);
    });

        function actualizarTabla(inicio, fin) {
          var inicio = inicio;  
          var fin = fin;  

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
                        "url": '{{ route('obtener_tabla_gen_facturas') }}',
                        "type": 'POST',
                        "data": {'inicio': inicio,'fin': fin}
                    },
                    columns: [
                        {data: 'i_pk_id', name: 'i_pk_id'},
                        {data: 'acudiente', name: 'acudiente'},
                        {data: 'tdocumentoa', name: 'tdocumentoa'},
                        {data: 'ndocumentoa', name: 'ndocumentoa'},
                        {data: 'estudiante', name: 'estudiante'},
                        {data: 'tdocumentoe', name: 'tdocumentoe'},
                        {data: 'ndocumentoe', name: 'ndocumentoe'},
                        {data: 'matricula', name: 'matricula'},
                        {data: 'grado', name: 'grado'},
                        {data: 'tipo', name: 'tipo'},
                        {data: 'concepto', name: 'concepto'},
                        {data: 'valor', name: 'valor'},
                        {data: 'datefactura', name: 'datefactura'},
                        {data: 'dateregistro', name: 'dateregistro'},
                        {data: 'useraction', name: 'useraction'},
                    ],
                });
        }

});
</script>
@endpush