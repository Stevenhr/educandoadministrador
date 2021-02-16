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

@section('page-title', 'Generación de planillas de notas')

@section('content')
    <div class="col-md-12">

        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Generación de planillas de notas', 'color' => 'purple'])

            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                        {{ Form::open(['role' => 'form','id' => 'buscar', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}           
                            <div class="form-body">

                                    <div class="row">

                                          <div class="col-md-3">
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

                                          <div class="col-md-3">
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

                                         <div class="col-md-3">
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

                                         <div class="col-md-3">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <label for="form_control_2">Periodo (*)</label> 

                                                {!!Form::select('periodo',$periodos,null,[
                                                    'class'=>'selectpicker form-control',
                                                    'data-live-search'=>'true',
                                                    'id'=>'periodo', 
                                                    'title'=>'Seleccione periodo',                               
                                                    'data-live-search'=>'true',
                                                    'required'=>'true',
                                                 
                                                    ])!!}
                                            </div>
                        
                                         </div>
                         
                                    
                                   
                                    <div class="row">
                                        
                                        <div class="col-md-12 form-group form-md-line-input has-success">
                                            <div class="form-actions noborder">
                                                {{ Form::submit('Generar Planilla', [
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

            <div id="tabla">
                <div class="tab-content">
                    <table class="cell-border stripe"  width="100%"  id='tablaNotas'>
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

            $('#buscar').on('submit', function (e) {
                e.preventDefault();
                    $('#tabla').show(1000);
                    
                var vigencia = $("#vigencia").val();;
                var grado = $("#grado").val();
                var grupo = $("#grupo").val();
                var periodo = $("#periodo").val();
                    $.ajax({
                        url: '{{ route('descarga_planilla') }}',
                        type: 'POST',
                        data: {
                            'vigencia':vigencia, 
                            'grado':grado,
                            'grupo':grupo,
                            'periodo':periodo,
                        },
                        dataType: "json",
                        success: function (data) {
                            
                                if ( $.fn.dataTable.isDataTable( '#tablaNotas') ) {
                                    tablaDatos = $('#tablaNotas').DataTable();
                                }
                                else {
                                    let tablaDatos = $('#tablaNotas').DataTable({
                                        "pageLength": "25",
                                        "columns": data.columnas,
                                        "columnDefs": data.titulos,
                                        "data": data.datos
                                    });
                                }

                                $('#loading').html('');
                                
                        }
                    });
            });

        });
    </script>
@endpush