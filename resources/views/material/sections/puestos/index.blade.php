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

@section('page-title', 'Generar Puesto Academico')

@section('content')
    <div class="col-md-12">

        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Filtro Genración Puesto Académicos', 'color' => 'purple'])


            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                        {{ Form::open(['role' => 'form','id' => 'buscar', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}           
                            <div class="form-body">

                                    <div class="row">

                                        <div class="col-md-3">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <label for="form_control_1">Vigencia (*)</label>
                                                {!!Form::select('vigencia',$years,null,[
                                                    'class'=>'selectpicker form-control',
                                                    'data-live-search'=>'true',
                                                    'id'=>'vigencia', 
                                                    'title'=>'Seleccione vigencia.',                               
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
                                                    'title'=>'Seleccione un grado.',                               
                                                    'data-live-search'=>'true',
                                                    'required'=>'true',    
                                                ])!!}
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <label for="form_control_1">Grupo (*)</label>
                                                {!!Form::select('grupo',[],null,[
                                                    'class'=>'selectpicker form-control',
                                                    'data-live-search'=>'true',
                                                    'id'=>'grupo', 
                                                    'title'=>'Seleccione un grupo.',                               
                                                    'data-live-search'=>'true',
                                                    'required'=>'true',    
                                                ])!!}
                                            </div>
                                        </div>

                                        <div class="col-md-3">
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

                                        <div class="col-md-3">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <label for="form_control_1">Asignatura (*)</label>
                                                {!! Form::select('asignatura', $asignaturas, null, [
                                                    'class'=>'selectpicker form-control',
                                                    'data-live-search'=>'true',
                                                    'id'=>'asignatura', 
                                                    'title'=>'Seleccione una asignaturas.',                               
                                                    'data-live-search'=>'true',
                                                    'required'=>'true',   
                                                ])!!}
                                            </div>
                                        </div>
                                        </div>
                                    <div class="row">
                                        
                                        <div class="col-md-6 form-group form-md-line-input has-success">
                                            <div class="form-actions noborder">
                                                {{ Form::button('Actualizar Notas', [
                                                    'class' => 'btn btn-block purple', 
                                                    'id' => 'actualizar_notas']) }}
                                            </div>
                                            
                                        </div>

                                        <div class="col-md-6 form-group form-md-line-input has-success">
                                            <div class="form-actions noborder">
                                                {{ Form::button('Generar Puestos', [
                                                    'class' => 'btn btn-block yellow', 
                                                    'id' => 'generar_puestos']) }}
                                            </div>                                            
                                        </div>

                                    </div>   

                                    </div>
                            </div>

                            {{ Form::close() }}
                        
                    </form>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                <div id="contenido_mnj"></div>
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
                                <th class="text-center">Puesto</th>
                                <th class="text-center">Estudiante</th>
                                <th>Grado</th>
                                <th>Grupo</th>
                                <th>Vigencia</th>
                                <th>Periodo</th>
                                <th>Fecha</th>
                                <th>Comportamiento</th>
                                <th>Promedio Comportamiento</th>
                                <th>Numero Insignia</th>
                                <th>Estado</th>
                                <th>Actualizar notas</th>
                            </tr>
                            </thead>
                            <tbody >
                        
                            </tbody>
                            <tfoot>
                            <tr>
                                <th class="text-center">Puesto</th>
                                <th class="text-center">Estudiante</th>
                                <th>Grado</th>
                                <th>Grupo</th>
                                <th>Vigencia</th>
                                <th>Periodo</th>
                                <th>Fecha</th>
                                <th>Comportamiento</th>
                                <th>Promedio Comportamiento</th>
                                <th>Numero Insignia</th>
                                <th>Estado</th>
                                <th>Actualizar notas</th>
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.4/jspdf.min.js"></script>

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

    

    $(document).on('click','#actualizar_notas',function(e){ 

        swal({
            title: "Actualizar notas grupo",
            text: "Estas seguro de actualizar todos los estudiantes de este grupo, puede tardar varios inutos?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Si",
            confirmButtonClass: "btn-warning",
            cancelButtonText: "No",
            cancelButtonClass: "btn-danger"
        },
        function(isConfirm) {
            if (isConfirm) {

                $('#contenido_mnj').html('<div class="loader">Espere por favor</div>');
                var datos = {
                        'val_vigencia' : $("#vigencia").val(),
                        'val_grado' : $("#grado").val(),
                        'val_grupo' : $("#grupo").val(),
                        'val_periodo' : $("#periodo").val(),
                };
                $.post(
                    '{{ route('actualizar_notas_puesto') }}',
                    datos,
                    function(data)
                    {  
                        if(data){
                            $('#contenido_mnj').html('');
                            swal("Buen trabajo!", "Se genera consolidado con exito!", "success")
                        }

                    }            
                ).fail(function(data) {
                    $('#contenido_mnj').html('');
                    if(data.status == 419){
                        swal({
                            title: `¡Algo salió Mal!`,
                            html: `Ha caducado el tiempo de sesión, se recargará la página`,
                            type: `error`,
                            showConfirmButton: false,
                            timer: 3000                         
                        }); 
            
                    }else if(data.status == 500){
                        swal({
                            title: `¡Algo salió Mal!`,
                            html: `Ha ocurrido un error en el servidor, contacte al soporte de Educando`,
                            type: `error`,
                            showConfirmButton: false,
                            timer: 3000                         
                        });                     
                    }else if(data.status == 504){
                        swal({
                            title: `¡Algo salió Mal!`,
                            html: `Ha ocurrido un error en el servidor, contacte al soporte de Educando`,
                            type: `error`,
                            showConfirmButton: false,
                            timer: 3000                         
                        });                     
                    }
                }); 
            } 
        });
               	
                return false;
    });

    
    $(document).on('click','#generar_puestos',function(e){
        $('#tabla').show(1000);
        var idGrupo=$("#grupo").val();
        var idVigencia=$("#vigencia").val();
        var idPeriodo=$("#periodo").val();
        actualizarTabla(idGrupo, idVigencia, idPeriodo);
        return false;
    });

    function actualizarTabla(idGrupo, idVigencia, idPeriodo) {
        
        var ruta = '{!! url('/generar-boletin') !!}';
            var t = $('#tbl_gestor').DataTable({
                processing: true,
                serverSide: true,
                responsive: false,
                "destroy": true,
                "paging": false,
                "order": [[ 7, 'desc' ], [ 8, 'desc' ], [ 9, 'desc' ]],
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
                    "url": '{{ route('obtener_tabla_puesto') }}',
                    "type": 'GET',
                    "data": {'val_grupo': idGrupo, 'val_vigencia': idVigencia, 'val_periodo': idPeriodo,}
                },
                columns: [
                    {data: 'puesto', name: 'puesto', orderable: false, searchable: false},
                    {data: 'estudiante', name: 'estudiante', orderable: false, searchable: false},
                    {data: 'grado', name: 'grado', orderable: false, searchable: false},
                    {data: 'grupo', name: 'grupo', orderable: false, searchable: false},
                    {data: 'vigencia', name: 'vigencia', orderable: false, searchable: false},
                    {data: 'periodo', name: 'periodo', orderable: false, searchable: false},
                    {data: 'fecha', name: 'fecha', orderable: false, searchable: false},
                    {data: 'promedio', name: 'promedio'},
                    {data: 'promedio_comportamiento', name: 'promedio_comportamiento'},
                    {data: 'promedio_insignia', name: 'promedio_insignia'},
                    {data: 'estado', name: 'estado'},
                    {data: 'bton_actualizar', name: 'bton_actualizar'},
                ],
                

            });

            t.on( 'order.dt search.dt', function () {
                t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                    cell.innerHTML = i+1;
                } );
            } ).draw();
            return false;
    }

    

    $('#grupo').change(function(e) {
            var idGrupo=$("#grupo").val();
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
        return false;
    });

    $(document).on('click','.refrescar_notas',function(e){
        console.log('bien');
        $(this).attr('disabled','disabled');
        var asignaturaSeleccionada = $("#asignatura").val();
        var datos = {
        'estudiante' : $(this).data('estudiante'),
        'periodo' : $(this).data('periodo'),
        'grupo' : $(this).data('grupo'),
        'grado' : $(this).data('grado'),
        'vigencia' : $(this).data('vigencia'),
        'asignaturas': asignaturaSeleccionada,
        };
        console.log(datos);
        $.post(
            '{{ route('actualizar_notas_estudiante') }}',
            datos,
            function(data)
            {  
                
                
                if(data){

         
                    $('.refrescar_notas').prop("disabled", false);
                    swal({
                        title: `¡Bien!`,
                        html: `Estudiante actualiziado`,
                        type: `success`,
                        showConfirmButton: false,
                        timer: 3000                         
                    });  
                } 

            }            
        );    

        return false;
    });

});
</script>
@endpush