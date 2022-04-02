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

@section('page-title', 'Observaciones para boletines Y ENFERMERIA')

@section('content')
    <div class="col-md-12">

        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Gestor Observaciones para Boletín y enfermeria ', 'color' => 'purple'])


            <div class="row">
                {!! Field::hidden('id', 0, ['id' => 'i_pk_id']) !!}
                <div class="col-md-8 col-md-offset-2">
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
                                                <label for="form_control_1">Grupo (*)</label>
                                                {!!Form::select('grupo',$grupos,null,[
                                                    'class'=>'selectpicker form-control',
                                                    'data-live-search'=>'true',
                                                    'id'=>'grupo', 
                                                    'title'=>'Seleccione un grupo.',                               
                                                    'data-live-search'=>'true',
                                                    'required'=>'true',
                                                ])!!}
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <label for="form_control_1">Periodo (*)</label>
                                                {!!Form::select('periodo',$periodos,null,[
                                                    'class'=>'selectpicker form-control',
                                                    'data-live-search'=>'true',
                                                    'id'=>'periodo', 
                                                    'title'=>'Seleccione un periodo.',                               
                                                    'data-live-search'=>'true',
                                                    'required'=>'true',
                                                ])!!}
                                            </div>
                                        </div>
                                    
                                        <div class="col-md-12">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <label for="form_control_1">Estudiantes (*)</label>
                                                {!!Form::select('estudiante',[],null,[
                                                    'class'=>'selectpicker form-control',
                                                    'data-live-search'=>'true',
                                                    'id'=>'estudiante', 
                                                    'title'=>'Seleccione estudiantes.',                               
                                                    'data-live-search'=>'true',
                                                    'required'=>'true',
                                                    'multiple'=>'multiple',
                                                    'multiple data-actions-box'=>'true',
                                                ])!!}
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <label for="form_control_1">Observación</label>
                                                {!!Form::select('observacion', $observacion ,null,[
                                                    'class'=>'selectpicker form-control',
                                                    'data-live-search'=>'true',
                                                    'id'=>'observacion', 
                                                    'title'=>'Seleccione observación.',                               
                                                    'data-live-search'=>'true',
                                                    'required'=>'true',
                                                ])!!}
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            {!!Form::textarea('tx_observaciones',"" ,['class'=>'form-control','id'=>'tx_observaciones','disabled'=>'true', 'placeholder'=>'Observaciones enfermeria: ','rows'=>2])!!}  
                                            <br>
                                        </div>

                                    <div class="row">
                                        
                                        <div class="col-md-12 form-group form-md-line-input has-success">
                                            <div class="form-actions noborder">
                                                {{ Form::submit('Crear Observaciones', [
                                                    'class' => 'btn btn-block green', 
                                                    'id' => 'busqueda']) }}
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

        <div id="tablaObservacion">
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Resultados observaciones de estudiantes', 'color' => 'green'])    

           <div class="row">
                                  
              <div class="col-xs-12 col-md-12 ">

                  <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_observaciones'>
                    <thead>
                        <tr>
                            <th class="text-center">Estudiante</th>
                            <th class="text-center">Grado</th>
                            <th class="text-center">Grupo</th>
                            <th class="text-center">Vigencia</th>
                            <th class="text-center">Fecha de Observación</th>
                            <th class="text-center">Observación</th>
                            <th class="text-center">Periodo</th>
                            <th class="text-center">Tipo</th>
                            <th class="text-center">Editar</th>
                            <th class="text-center">Eliminar</th>
                        </tr>
                        </thead>
                        <tbody >
                    
                        </tbody>
                        <tfoot>
                        <tr>
                            <th class="text-center">Estudiante</th>
                            <th class="text-center">Grado</th>
                            <th class="text-center">Grupo</th>
                            <th class="text-center">Vigencia</th>
                            <th class="text-center">Fecha de Observación</th>
                            <th class="text-center">Observación</th>
                            <th class="text-center">Periodo</th>
                            <th class="text-center">Tipo</th>
                            <th class="text-center">Editar</th>
                            <th class="text-center">Eliminar</th>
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

    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/locales/bootstrap-datepicker.es.min.js') }}" type="text/javascript"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/i18n/defaults-*.min.js"></script>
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
     $('#tablaObservacion').show(1000);
     //actualizarTablaObser();

    /*$(document).on("change", "#grado", function(event) {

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
    });*/

    $(document).on("change", "#observacion", function(event) {
        var option = $(this).val();

        if(option==2655){
            $('#tx_observaciones').prop('disabled', false);
            $('#tx_observaciones').val('');
        }
        else{
            $('#tx_observaciones').prop('disabled', true);
            $('#tx_observaciones').val('');
        }

    });


    $(document).on("change", "#grupo", function(event) {
        var idGrupo = $("#grupo").val();
        var periodo = $("#periodo").val();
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

                $("#estudiante").html($options);
                $(".selectpicker").selectpicker('refresh');  
                //actualizarTablaObser(idGrupo, periodo);
            }            
        );        

    });

    $(document).on("change", "#periodo", function(event) {
        var idGrupo = $("#grupo").val();
        var periodo = $("#periodo").val();
        var vigencia = $("#vigencia").val();
        console.log(vigencia);
        actualizarTablaObser(idGrupo, periodo, vigencia);

    });

    $('#buscar').on('submit', function (e) {
        e.preventDefault();

        var grupo = $("#grupo").val();
        var estudiante = $("#estudiante").val();
        var observacion = $("#observacion").val();
        var vigencia = $("#vigencia").val();
        var periodo = $("#periodo").val();
        var tx_observaciones = $("#tx_observaciones").val();
        
                    $.ajax({
                        url: '{{ route('create_observacion_boletin') }}',
                        type: 'POST',
                        data: {
                            'vigencia':vigencia, 
                            'grupo':grupo,
                            'estudiante':estudiante,
                            'observacion':observacion,
                            'periodo':periodo,
                            'tx_observaciones':tx_observaciones,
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
                            }else{
                                swal("Buen trabajo!", "Observación registrada con éxito!", "success")
                                $('#tablaObservacion').show(1000);
                                actualizarTablaObser(grupo, periodo, vigencia);
                            }
                        }
                    });
    });

    function actualizarTablaObser(grupo, periodo, vigencia) {
        
        var idGrupo=grupo;
        var idPeriodo=periodo;
        var idVigencia=vigencia;

                $('#tbl_observaciones').DataTable({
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
                        "url": '{{ route('obtener_tabla_observaciones_bole') }}',
                        "type": 'POST',
                        "data": {'idGrupo': idGrupo, 'idPeriodo': idPeriodo, 'idVigencia':vigencia}
                    },
                    columns: [
                        {data: 'estudiante', name: 'estudiante'},
                        {data: 'grado', name: 'grado'},
                        {data: 'grupo', name: 'grupo'}, 
                        {data: 'vigencia', name: 'vigencia'}, 
                        {data: 'fecha', name: 'fecha'},
                        {data: 'observacion', name: 'observacion'},
                        {data: 'periodo', name: 'periodo'},
                        {data: 'tipo', name: 'tipo'},
                        {data: 'editar', name: 'editar', orderable: false, searchable: false},
                        {data: 'eliminar', name: 'eliminar', orderable: false, searchable: false},
                    ],
                });
    }

    $('.datepicker').datepicker();

    $('#tbl_observaciones').delegate('a[data-target="#eliminar_observacion_bol"]', 'click', function (e) {
        let idObservacion = $(this).data('gram');

                swal({
                    title: "¿Seguro de eliminar esta Observación?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#E11414",
                    confirmButtonCancel: "#2AE114",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Eliminar"
                }, function (isConfirm) {
                    if (isConfirm) {
                        $.get(
                            "{{ url('/eliminarObservacionBoletin') }}"+'/' + idObservacion
                        ).done(function (data) {
                            swal({
                            title:  data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                            });

                            actualizarTablaObser();

                        });
                    }
                });
    });

    $('#tbl_observaciones').delegate('a[data-target="#editar_observacion_bol"]', 'click', function (e) {
                e.preventDefault();

                let idObservacion = $(this).data('gram');
                
                swal({
                    title: "¿Seguro de editar esta observación?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#E11414",
                    confirmButtonCancel: "#2AE114",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Editar"
                }, function (isConfirm) {
                    if (isConfirm) {
                        $.get(
                            "{{ url('/editarObservacionBol') }}"+'/' + idObservacion
                        ).done(function (data) {
                            
                            $('#i_pk_id').val(data.i_pk_id);

                            $('#vigencia').select({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val(data.vc_year).trigger('change');

                            $('#grupo').select({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val(data.i_fk_id_grupo).trigger('change');

                            $('#periodo').select({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val(data.i_fk_id_periodo).trigger('change');

                            $('#estudiante').select({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val(data.i_fk_id_estudiante).trigger('change');

                            $('#observacion').select({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val(data.i_observacion).trigger('change');

                        });
                    }
                });

            });
       
});
</script>
@endpush