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

@section('page-title', 'Estadisticas por periodos')

@section('content')
    <div class="col-md-12">

        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Generación de planillas de notas', 'color' => 'purple'])

            {{ Form::open(['role' => 'form','id' => 'buscar', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}                    
                <div class="form-body">
                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group form-md-line-input has-success"> 
                                <label for="form_control_2">Vigencia (*)</label> 

                                {!!Form::select('vigencia',$years,null,[
                                    'class'=>'selectpicker form-control',
                                    'data-live-search'=>'true',
                                    'id'=>'vigencia', 
                                    'title'=>'Seleccione vigencia',                               
                                    'data-live-search'=>'true',
                                    'required'=>'true',
                                    
                                ])!!}
                            </div>                        
                        </div>

                        <div class="col-md-4">
                            <div class="form-group form-md-line-input has-success"> 
                                <label for="form_control_1">Grado (*)</label> 

                                {!!Form::select('grado',$grados,null,[
                                    'class'=>'selectpicker form-control',
                                    'data-live-search'=>'true',
                                    'id'=>'grado', 
                                    'title'=>'Seleccione grado',                               
                                    'data-live-search'=>'true',
                                    'required'=>'true',
                                    
                                ])!!}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group form-md-line-input has-success"> 
                                <label for="form_control_2">Grupo (*)</label> 

                                {!!Form::select('grupo',[],null,[
                                    'class'=>'selectpicker form-control',
                                    'data-live-search'=>'true',
                                    'id'=>'grupo', 
                                    'title'=>'Seleccione grupo',                               
                                    'data-live-search'=>'true',
                                    'required'=>'true',
                                    
                                ])!!}
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 form-group form-md-line-input has-success">
                                <div class="form-actions noborder">
                                    {{ Form::submit('Generar', [
                                        'class' => 'btn btn-block green', 
                                    ]) }}
                                </div>
                            </div>
                        </div>   
                    </div>
                </div>
            {{ Form::close() }}
        @endcomponent
        <div id="tabla">
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Resultados busqueda', 'color' => 'green'])    

                <div class="row">             
                    <div class="col-xs-12 col-md-12 ">
                        <table id="tbl_notas_periodo" class="stripe row-border order-column compact" style="width:100%">
                        </table>
                    </div>
                    <div class="col-xs-12 col-md-12 ">
                        <b>P.N = Pendiente Nivelación</b>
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

            let tablaDatos = null;
            $(document).on("submit","#buscar", function (e) { 
                $('#tabla').show(1000);
                var vigencia =$("#vigencia").val();
                var grado = $("#grado").val();
                var grupo = $("#grupo").val();

                if ( $.fn.dataTable.isDataTable( '#tbl_notas_periodo') ) {
                    $('#tbl_notas_periodo').empty();
                    $('#tbl_notas_periodo').dataTable().fnClearTable(); 
                    $('#tbl_notas_periodo').DataTable().clear().destroy();
                   
                }

               

              
                
                $.ajax({
                    url: '{{ route('get_notas_periodo') }}',
                    type: 'POST',
                    data: {'vigencia':vigencia, 'grado':grado, 'grupo':grupo},
                    dataType: "json",
                    success: function (data) {
                            
                            
                            var datos = [
                                { "Codigo": 43447, "Codigo": 43447, "Tipo": "sin-imagen.jpg", "precio": "APORT" },
                                { "Codigo": 43447, "Codigo": 43447, "Tipo": "sin-imagen.jpg", "precio": "APORT" }
                            ]

                            var titulos = [
                                { "title": "uno", "targets": 0 },

                                { "title": "dos", "targets": 1 },
                                { "title": "tres", "targets": 2 }
                            ];

                            var columnas = [
                                { "data": "Codigo" },
                                { "data": "Codigo" },
                                { "data": "Tipo" },
                                { "data": "precio" },
                            ];
                            

                             if (tablaDatos != null && tablaDatos.columns.length != data.columnas.length) {
                                    $('#tbl_notas_periodo').empty();
                             }



                                var groupColumn = 0;
                                tablaDatos = $('#tbl_notas_periodo').DataTable({
                                    "pageLength": "50",
                                    "columns": data.columnas,
                                    "columnDefs": data.titulos,
                                    "data": data.datos,
                                    "destroy": true,
                                    "paging": false,
                                    scrollX: true,
                                    scrollY: 400,
                                    "order": [[ groupColumn, 'asc',  1, 'asc' ]],
                                    dom: 'Bfrtip',
                                    buttons: [
                                        'copy', 'csv', 'excel', 'pdf'
                                    ],
                                    "drawCallback": function ( settings ) {
                                        var api = this.api();
                                        var rows = api.rows( {page:'current'} ).nodes();
                                        var last=null;
                                        var num = 0;
                                        api.column(groupColumn, {page:'current'} ).data().each( function ( group, i, num ) {
                                            
                                            if ( last !== group ) {
                                                $(rows).eq( i ).before(
                                                    '<tr class="group bg-green-soft bg-font-green-soft"><td colspan="'+data.numTitulos+'">'+group+'</td></tr>'
                                                );
                            
                                                last = group;
                                            }
                                            num++;
                                        } );
                                    }
                                });


                               
                                             
                    }
                });
                return false;
            });

        });
    </script>
@endpush