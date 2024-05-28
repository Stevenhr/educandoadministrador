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

@section('page-title', 'Generación de planillas de notas')

@section('content')
    <div class="col-md-12">

        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Generación de planillas de notas', 'color' => 'purple'])

            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                        {{ Form::open(['role' => 'form','id' => 'buscar-form', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}           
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
                                                    ]) }}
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
              <div class="row">
                <div class="col-md-8 col-md-offset-2">
                <div class="row" id="contenido_informacion_loading"></div>
                
                        <table class="table table-striped table-hover dt-responsive display nowrap" cellspacing="0" width="100%" id='tablaNotas'>
                                <thead>
                                    <tr>
                                        <th>Grupo</th>            
                                        <th>Asignatura</th>
                                        <th>Docente</th>            
                                        <th>Periodo</th>            
                                        <th>M1</th>            
                                        <th>M2</th>            
                                        <th>M3</th>
                                        <th>T. Periodo</th>                   
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Grupo</th>            
                                        <th>Asignatura</th>
                                        <th>Docente</th>   
                                        <th>Periodo</th>       
                                        <th>M1</th>       
                                        <th>M2</th>       
                                        <th>M3</th>       
                                        <th>T. Periodo</th>       
                                    </tr>
                                </tfoot>

                                
                        </table>         
                </div>  
            </div>

        </div>
          
        
        @endcomponent

        
{{-- Modal visualizador busqueda--}}

@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal_informacion_grupo_asignatura_notas',
        'title' => 'TABLERO DE CONTROL TRABAJOS',
        'class'=>'',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
        <div class="row" id="contenido_informacion_grupo_asignatura"></div>
        
        <div class="col-xs-12 col-md-3 "></div>
        <div class="col-xs-12 col-md-3 text-center">
        <b class="font-red-flamingo" id="name_grupo_g"></b>
        </div>
        <div class="col-xs-12 col-md-3 text-center">
        <b class="font-red-flamingo" id="name_asignatura_g"></b>
        </div>
        <div class="col-xs-12 col-md-12 "><hr></div>

        <div class="row">
                                    
            <div class="col-xs-12 col-md-12" id="contenido_evidencia_grupo_asignatur_n">
            
                 <table class="cell-border compact stripe" width="100%"  id='tablaNotasEspecificas'>
                 <thead>
                    <tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                </table>
                <b>s.c</b>=  Sin calificar.   <br><b>n.p</b> =  No presentado
                <br><b>n.a</b> =  No aplica
                <br><h3 class="uppercase" > <b>CONVENCIÓN </b>  </h3><br>
                <div id="idconvenciones"></div>
                
            </div>
        </div>
    @endslot 
    @slot('footer')

    @endslot 
@endcomponent 



{{-- Modal edicion nota--}}

@component('themes.bootstrap.components.modal', 
    [
        'id' => 'modal_edicion_nota',
        'title' => 'EDITAR NOTA',
        'class'=>'',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
       <div class="row">
                <div class="col-md-8 col-md-offset-2">
                        {{ Form::open(['role' => 'form','id' => 'guardar_edicion', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}           
                            <div class="form-body">

                                    <div class="row">
                                        <input type="hidden" name="idEdit" id="idEdit">
                                        <input type="hidden" name="idGrupo" id="idGrupo">
                                        <input type="hidden" name="idAsignatura" id="idAsignatura">
                                        <input type="hidden" name="idModulo" id="idModulo">
                                        <input type="hidden" name="idTrabajo" id="idTrabajo">
                                        <input type="hidden" name="idEstudiante" id="idEstudiante">
                                        <input type="hidden" name="idPeriodo" id="idPeriodo">


                                          <div class="col-md-6">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <label for="form_control_2">Nota</label> 
                                                <input type="number" step="any" class="form-control" name="notaEdit" id="notaEdit" required>
                                    
                                            </div>                        
                                         </div>

                                         <div class="col-md-6">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <label for="form_control_2">Estado de Aplicacion</label> 

                                                {!!Form::select('aplicacionEdit',$aplicacion,null,[
                                                    'class'=>'selectpicker form-control',
                                                    'data-live-search'=>'true',
                                                    'id'=>'aplicacionEdit', 
                                                    'title'=>'Seleccione un Estado',                               
                                                    'data-live-search'=>'true',
                                                    'required'=>'true',
                                                 
                                                    ])!!}
                                            </div>                        
                                         </div>

                                          
                         
                                    
                                   
                                    <div class="row">
                                        
                                        <div class="col-md-12 form-group form-md-line-input has-success">
                                            <div class="form-actions noborder">
                                                {{ Form::submit('Actualizar', [
                                                    'class' => 'btn btn-block green', 
                                                    ]) }}
                                            </div>
                                        </div>
                                    </div>   

                                     </div>
                                </div>

                        {{ Form::close() }}
                        
                  
                </div>
            </div>
    @endslot 
    @slot('footer')

    @endslot 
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

            $('#buscar-form').on('submit', function (e) {
                e.preventDefault();
                $('#contenido_informacion_loading').html('<div class="loader">Loading...</div>');
               
                    
                var vigencia = $("#vigencia").val();
                var grado = $("#grado").val();
                var grupo = $("#grupo").val();
                var periodo = $("#periodo").val();

                actualizarTabla(vigencia,grado,grupo,periodo);
                $('#tabla').show(500);

            });


            function actualizarTabla(vigencia,grado,grupo,periodo){
                
                $('#tablaNotas').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: false,
                    "paging": false,
                    "destroy": true,
                    "order": [[ 1, "desc" ]],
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
                        "url": '{{ route('descarga_planilla') }}',
                        "type": 'POST',
                        "data": {'vigencia':vigencia, 'grado':grado,'grupo':grupo,'periodo':periodo}
                    },
                    columns: [
                        {data: 'grupo', name: 'grupo'},
                        {data: 'asignatura', name: 'asignatura'},
                        {data: 'docente', name: 'docente'} ,
                        {data: 'periodo', name: 'periodo'} ,
                        {data: 'M1', name: 'M1'} ,
                        {data: 'M2', name: 'M2'} ,
                        {data: 'M3', name: 'M3'} ,
                        {data: 'Periodo', name: 'Periodo'} ,
                    ],
                     dom: 'Bfrtip',
                     buttons: [ 'copy', 'csv', 'excel', 'pdf'],
                });
                $('#contenido_informacion_loading').html('');

            }

            var table = $('#tablaNotasEspecificas').DataTable();

            $(document).on('click','.ver_notas',function(e){ 
                e.preventDefault();

                var asignatura = $(this).data('asignatura');
                var grupo = $(this).data('grupo');
                var modulo = $(this).data('modulo');
                var nomgrupo = $(this).data('nomgrupo');
                var nomasignatura = $(this).data('nomasignatura');
                $('#name_grupo_g').html('GRUPO:'+nomgrupo);
                $('#name_asignatura_g').html('ASIGNATURA:'+nomasignatura);
               
               // $('#loading'+asignatura).html('<div class="loader">Loading...</div>');
                var periodo = $(this).data('periodo');
                actualizarTablaNotasEspecificas(asignatura , grupo , modulo , periodo);


            });



            function actualizarTablaNotasEspecificas(asignatura , grupo , modulo , periodo){

                $('#contenido_informacion_grupo_asignatura').html('<div class="loader">Loading...</div>');
                $('#modal_informacion_grupo_asignatura_notas').modal('show'); 

                table.destroy();
                $('#tablaNotasEspecificas').empty(); // empty in case the columns change
                $('#idconvenciones').html('');

                  $.ajax({
                        url: '{{ route('mostrar_notas_asignatura') }}',
                        type: 'POST',
                        data: {'asignatura':asignatura, 'grupo':grupo , 'modulo':modulo , 'periodo' : periodo},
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
                               

                             
                        
                                table = $('#tablaNotasEspecificas').DataTable({
                                        "pageLength": "50",
                                        "columns": data.columnas,
                                        "columnDefs": data.titulos,
                                        "data": data.datos,
                                        "scrollX": true,
                                        "scrollY": 400,
                                        "paging": false ,
                                         dom: 'Bfrtip',
                                        buttons: [
                                            'copy', 'csv', 'excel', 'pdf'
                                        ],
                                    });
                                
                                $('#idconvenciones').html(data.convenhtml);
                                $('#contenido_informacion_grupo_asignatura').html('');
                                 

                        }
                    });
            }


             $('#tablaNotasEspecificas').delegate('a[data-target="#editar_nota"]', 'click', function (e) {
                e.preventDefault();
                var datos = $(this).data('datos').split(',');
                var id = datos[0];

                if( id != 0){
                var nota=datos[1];
                var aplicacion =datos[2];
                var grupo = datos[3];
                var asignatura =datos[4];
                var modulo =datos[5];
                var periodo = datos[6];

                $('#idEdit').val(id);
                $('#notaEdit').val(nota);
                $('#idGrupo').val(grupo);
                $('#idAsignatura').val(asignatura);
                $('#idPeriodo').val(periodo);
            
                modulo == ''  ? $('#idModulo').val(undefined) : $('#idModulo').val(modulo) ;
                
                     if (aplicacion == null || aplicacion == ''){
                        $('#aplicacionEdit').val(0).trigger('change');
                    }else{

                       $('#aplicacionEdit').val(aplicacion).trigger('change'); 
                    }


                }else{
                        var trabajo=datos[1];
                        var estudiante =datos[2];
                        var grupo = datos[3];
                        var asignatura =datos[4];
                        var modulo =datos[5];
                        var periodo = datos[6]; 

                        $('#idEdit').val(0);
                        $('#idTrabajo').val(trabajo);
                        $('#idEstudiante').val(estudiante);

                        $('#notaEdit').val(0);
                        $('#idGrupo').val(grupo);
                        $('#idAsignatura').val(asignatura);
                        $('#idPeriodo').val(periodo);
            
                         modulo == ''  ? $('#idModulo').val(undefined) : $('#idModulo').val(modulo) ;
                        $('#aplicacionEdit').val(0).trigger('change');

                }
                

                

                 $('#modal_edicion_nota').modal('show');  


            });


             function mostrarMensaje(data){

                swal({
                    title:  data.title,
                   text: data.message ,
                   buttonsStyling: false,
                   confirmButtonClass: "btn btn-success",
                   type: data.type,
                }, function (isConfirm) {
                    if (isConfirm) {

                    actualizarTablaNotasEspecificas(data.asignatura , data.grupo , data.modulo , data.periodo);

                    }
                });

          }

             $('#guardar_edicion').on('submit', function (e) {
                e.preventDefault();
                var formData = new FormData(this);

                $.ajax({
                    url: '{{ route('actualizar_nota') }}',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false
                }).done(function (data) {
                    $('#modal_informacion_grupo_asignatura_notas').modal('toggle');
                    $('#modal_edicion_nota').modal('toggle');
                    mostrarMensaje(data);

                    
                });
            });


            $(document).on('blur', '.califica_nota_sin_evidencia', function(e) {
                var trabajo = $(this).data('trabajo');
                var estudiante = $(this).data('estudiante');
                var calificacion = $(this).val();

                if (calificacion === "" || calificacion === null || calificacion <= 5) {
                    fetch('{{ route('guardar_nota_sin_evidencia') }}', {
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        method: 'POST',
                        body: JSON.stringify({ 'trabajo': trabajo, 'calificacion': calificacion, 'estudiante': estudiante })
                    })
                    .then((response) => {
                        if (!response.ok) {
                            return response.json().then(err => { throw err; });
                        }
                        return response.json();
                    })
                    .then(function(data) {
                        document.getElementById(data.i_fk_id_usu_estudiante + "_label").style.display = "block";
                        setTimeout(function() {
                            document.getElementById(data.i_fk_id_usu_estudiante + "_label").style.display = "none";
                        }, 2000);
                    })
                    .catch(function(error) {
                        console.log('Error:', error); // Aquí se muestra el error en la consola
                        $('#modal_lista_evidencia').modal('hide');
                        swal("Error!", "Error de conexión de internet: " + JSON.stringify(error), "error");
                    });
                } else {
                    $(this).val("");
                }
            });


        });
    </script>
@endpush