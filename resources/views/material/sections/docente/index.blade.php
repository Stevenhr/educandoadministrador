@extends('material.layouts.dashboard')


@push('styles')
<!-- Datatables Styles -->
    <link href="{{ asset('assets/global/plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css') }}" rel="stylesheet" type="text/css" />
<!-- Modal Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal-bs3patch.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal.css') }}" rel="stylesheet" type="text/css" />
<!-- SweetAlert Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.css') }}" rel="stylesheet" type="text/css" />
<!-- Toaster Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-toastr/toastr.min.css') }}" rel="stylesheet" type="text/css" />
<!-- BEGIN PAGE LEVEL PLUGINS -->
    <link href="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css') }}" rel="stylesheet" type="text/css" />
<!-- END PAGE LEVEL PLUGINS -->
    <link href="{{ asset('assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet" type="text/css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css">

@endpush

@section('page-title', 'Gestión de mis grupos')


@section('content')

    <div class="col-xs-12">
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'MIS GRUPOS'])
        <div class="row" >

            @include('material.sections.docente.vista.misGrupos')
             
        </div>
        @endcomponent
    </div>
@endsection

{{-- Modal visualizador busqueda--}}

@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal_informacion_grupo_asignatura',
        'title' => 'TABLERO DE CONTROL TRABAJOS',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
        <div class="row" id="contenido_informacion_grupo_asignatura"></div>
        
        
        <div class="col-xs-12 col-md-4 text-center">
        <b class="font-red-flamingo" id="name_grupo_g"></b>
        </div>
        <div class="col-xs-12 col-md-4 text-center">
        <b class="font-red-flamingo" id="name_asignatura_g"></b>
        </div>
        <div class="col-xs-12 col-md-4 text-center">
        <b class="font-red-flamingo" id="name_periodo_g"></b>
        </div>
        <div class="col-xs-12 col-md-12 "><hr></div>

        <div class="row">
                                    
            <div class="col-xs-12 col-md-12">
               
                    <table class="table table-striped table-hover  display nowrap" cellspacing="0" width="100%" id='tbl_trabajo'>
                            <thead>
                            <tr>
                                <th>Id</th>            
                                <th>Tema</th>            
                                <th>Tipo</th>            
                                <th>Con <br>Evidencia</th>            
                                <th>Módulo</th>            
                                <th>Módulo</th>            
                                <th>Fecha <br>Registro</th>            
                                <th>Fecha <br>Entrega</th>            
                                <th>Pdf</th>  
                                <th>Solu<br>Reg</th> 
                                <th>Menu</th>               
                            </tr>
                        </thead>
                            <tfoot>
                            <tr>
                                <th>Id</th>            
                                <th>Tema</th>            
                                <th>Tipo</th>   
                                <th>Con Evidencia</th>  
                                <th>Módulo</th>                     
                                <th>Módulo</th>                     
                                <th>Fecha <br>Registro</th>            
                                <th>Fecha <br>Entrega</th>          
                                <th>Pdf</th>    
                                <th>Solu<br>Reg</th> 
                                <th>Menu</th>    
                            </tr>
                        </tfoot>

                                
                    </table>
                
            </div>
        </div>
    @endslot 
    @slot('footer')

    @endslot 
@endcomponent 


@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal_add_grupo_asignatura',
        'title' => 'GESTOR DE TRABAJOS',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
        <div class="row" id="contenido_add_grupo_asignatura"></div>
        <div class="col-xs-12 col-md-12" id="titulo_edit_cont">
            <div class="bg-yellow-crusta bg-font-yellow-crusta" id="titulo_edit"></div>
            <a role="button" href=""  class="volverEditar btn red glyphicon glyphicon-arrow-left"  title="volver"> Volver a trabajos</a><br><br>
        </div>
        <div class="col-xs-12 col-md-3 "></div>
        <div class="col-xs-12 col-md-3 text-center">
        <b class="font-red-flamingo" id="name_grupo"></b>
        </div>
        <div class="col-xs-12 col-md-3 text-center">
        <b class="font-red-flamingo" id="name_asignatura"></b>
        </div>
        <div class="col-xs-12 col-md-12 "><hr></div>

        <div class="col-xs-12 col-md-12 ">
        @include('material.sections.docente.form.gestor_trabajos')
        </div>
    @endslot 
    @slot('footer')

    @endslot 
@endcomponent 


@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal_lista_evidencia',
        'title' => 'GESTOR DE CALIFICACIONES',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
        <div class="row" ></div>
        <div class="col-xs-6 col-md-6 ">
           <a role="button" href=""  class="volver btn red glyphicon glyphicon-arrow-left"  title="volver"> Volver a trabajos</a><br><br>
        </div>
        <div class="col-xs-6 col-md-6">
        <label id="tit_tarea"></label>
        </div>

        <div class="row">
                                    
            <div class="col-xs-12 col-md-12 ">
            
            <p class="font-grey-cascade font-s">* Docente recuerde que las calificaciones no deben ser mayores a 5,0 , si la nota requiere decimal, debe incluir la coma. Ejemplo 4,5  - 3,2  - 2,2<br>* Docente si requiere habilitar el trabajo a alguno de sus estudiantes que por fecha de caducidad no pudo subir, y este tiene Excusa,  debe chequear en la columna de permiso. <br>* Docente si requiere que su observación sea visualizada como notificación al estudiante en forma destacada,  debe chequear en la columna de notificación.  </p>
            <div id="contenido_evidencia_grupo_asignatura"></div>
                <table class="stripe row-border order-column display  compact" width="100%" cellspacing="0" id='tbl_evidencia_trabajo'>
                        <thead>
                        <tr>
                            <th>Codigo</th>            
                            <th>Estudiante</th>
                            <th>observación estudiante</th>
                            <th>Fecha</th>
                            <th>Nota</th>
                            <th>observación docente</th>
                            <th>Evidencia</th>               
                            <th>Permiso</th>
                            <th>Notificación</th>             
                        </tr>
                    </thead>
                        <tfoot>
                        <tr>
                        <th>Codigo</th>            
                            <th>Estudiante</th>
                            <th>observación estudiante</th>
                            <th>Fecha</th>
                            <th>Nota</th>
                            <th>observación docente</th>
                            <th>Evidencia</th>               
                            <th>Permiso</th>
                            <th>Notificación</th>      
                        </tr>
                    </tfoot>

                            
                    </table>
            </div>
        </div>
    @endslot 
    @slot('footer')

    @endslot 
@endcomponent 


@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal-visualizador-evidencia',
        'title' => 'Visualización Documento Evidencia',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
       
            
            <iframe  width="100%" height="100%"  src=""  frameborder="0" id="myIframe"></iframe>
         
    @endslot 
    @slot('footer')

    @endslot 
@endcomponent 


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
    <script src="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.min.js') }}" type="text/javascript"></script>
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
<!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js') }}" type="text/javascript"></script>
<!-- END PAGE LEVEL PLUGINS -->
    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/locales/bootstrap-datepicker.es.min.js') }}" type="text/javascript"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
    
    
@endpush



@push('functions')

<script> 
var vURL = null;
$(document).ready(function() {
            $('.datepicker').datepicker();
            $(document).on('click','.grupo_asignatura',function(e){ 
            
                $('#modal_informacion_grupo_asignatura').modal('show');
                $('#contenido_informacion_grupo_asignatura').html('<div class="loader">Loading...</div>');
                
                var id_grupo = $(this).data('grupo');
                var id_asignatura = $(this).data('asignatura');
                var id_periodo = $(this).data('periodo');

  
                var grupoName = $(this).data('gruponame');
                $('#name_grupo_g').html(grupoName);
                var asignaturaName = $(this).data('asignaturaname');
                $('#name_asignatura_g').html(asignaturaName);
                var periodoName = $(this).data('periodoname');
                $('#name_periodo_g').html(periodoName);
                
            
                actualizarTabla(id_grupo,id_asignatura,id_periodo);
                $("#selector_estudiantes").hide(500);
                $("#nivelacion").val(0);
                        
            });

            function actualizarTabla(id_grupo,id_asignatura,id_periodo) {


                var groupColumn =5;
                   
                
                $('#tbl_trabajo').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: false,
                    scrollX: true,
                    scrollY: 350,
                    "destroy": true,
                    "columnDefs": [
                            { "visible": false, "targets": groupColumn }
                        ],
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
                        "url": '{{ route('data_asignaturas_grupo') }}',
                        "type": 'POST',
                        "data": {'id_grupo':id_grupo,'id_asignatura':id_asignatura,'id_periodo':id_periodo}
                    },
                    columns: [
                        {data: 'id', name: 'id'},
                        {data: 'tema', name: 'tema'},
                        {data: 'tipo', name: 'tipo'} ,
                        {data: 'evidencia', name: 'evidencia'} ,
                        {data: 'modulo', name: 'modulo'} ,
                        {data: 'modulo', name: 'modulo'} ,
                        {data: 'fecha_registro', name: 'fecha_registro'} ,
                        {data: 'fecha_entrega', name: 'fecha_entrega'} ,
                        {data: 'documento', name: 'documento'} ,
                        {data: 'soluciones', name: 'soluciones'} ,
                        {data: 'menu', name: 'menu'} 
                    ],
                    "order": [[ groupColumn, 'desc' ], [ 6, "desc" ]],
                    "drawCallback": function ( settings ) {
                        var api = this.api();
                        var rows = api.rows( {page:'current'} ).nodes();
                        var last=null;
            
                        api.column(groupColumn, {page:'current'} ).data().each( function ( group, i ) {
                            if ( last !== group ) {
                                $(rows).eq( i ).before(
                                    '<tr class="group bg-green-soft bg-font-green-soft"><td colspan="12">'+group+'</td></tr>'
                                );
            
                                last = group;
                            }
                        } );
                    }
                });
                $('#contenido_informacion_grupo_asignatura').html('');

            }

            


            $(document).on('click','.add_grupo_asignatura',function(e){ 

               

                
                $("#crear-concepto").val( "GUARDAR" );
                var button = document.getElementById("crear-concepto");
                button.style.background = "#32c5d2";
                document.getElementById("form-trabajo").reset();

                $('#form-trabajo select[name=i_modulo]').val();
                $('#form-trabajo select[name=i_fk_id_tipo]').val();
                $('.selectpicker').selectpicker('refresh');
                $('#form-trabajo textarea[name=tx_descripcion]').text("");
                $('#titulo_edit').html("");
                var titulo_edit = document.getElementById("titulo_edit_cont");
                titulo_edit.style.display = "none";

                var id_grupo = $(this).data('grupo');
                $('#form-trabajo input[name=form_id_grupo]').val(id_grupo);
                var grupoName = $(this).data('gruponame');
                $('#name_grupo').html(grupoName);
                
                var id_asignatura = $(this).data('asignatura');
                console.log("click crear"+id_asignatura);
                $('#form-trabajo input[name=form_id_asignatura]').val(id_asignatura);
                var asignaturaName = $(this).data('asignaturaname');
                $('#name_asignatura').html(asignaturaName);


                    $.ajax({
                        url: '{{ route('grupos_adicionales') }}',
                        type: 'POST',
                        data: {'grupo':id_grupo},
                        dataType: "json",
                        success: function (data) {
                            $optionsGrupoAdic='';

                            $.each(data,function(index,grupoAdi){

                            $optionsGrupoAdic+='<option value="'+index+'">'+grupoAdi+'</option>';
                            });
                            
                            $("#i_grupos_adicional").html($optionsGrupoAdic);
                            $(".selectpicker").selectpicker('refresh');
                        }
                    });


                $('#id_grupo_temp').val($(this).data('grupo'));
                $('#id_asignatura_temp').val($(this).data('asignatura'));
                
                $('#i_id_trabajo').val(0);
                $('#modal_add_grupo_asignatura').modal('show');
                $("#selector_estudiantes").hide(500);
                $("#nivelacion").val(0);
                
                        
            });


            $(document).on('click','.eliminar_tarea',function(e){ 
                e.preventDefault();
                $('#modal_informacion_grupo_asignatura').modal('hide');
                var id_trabajo = $(this).data('id');
                var id_grupo = $(this).data('grupo');
                var id_asignatura = $(this).data('asignatura');
                var id_periodo = $(this).data('periodo');
                var contador = $('#contador_'+id_asignatura).html();

                swal({
                    title: "Estas seguro?",
                    text: "Vas a eliminar el trabajo, estas seguro!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Si, eliminar!",
                    closeOnConfirm: true
                    },
                function(isConfirm){
                    if (isConfirm) {        
                        var url = '{{ route("delete_trabajo", ":id") }}';
                        url = url.replace(':id', id_trabajo);
                        $.get(
                            url,
                            function(data)
                            {
                                
                                if(data!="Error"){
                                    $('#contador_'+id_asignatura).html(Number(contador)-1);
                                    //enviar el periodo para
                                    console.log("actualizar tabla con periodo "+id_periodo + " " + id_grupo + " " + id_asignatura);
                                    actualizarTabla(id_grupo,id_asignatura,id_periodo)
                                    $('#modal_informacion_grupo_asignatura').modal('show');
                                }else{
                                    swal("Cancelado", "El trabajo no ha sido eliminado, tiene tareas registradas. ", "error");
                                }
                            }
                        );
                        
                    } else {
                        swal("Cancelado", "El trabajo no ha sido eliminado :)", "error");
                    }
                   
                });
                
                
            });
            var table = null;

            $(document).on('click','.ver_tarea',function(e){ 
                e.preventDefault();
                $('#contenido_evidencia_grupo_asignatura').html('<h1>Espere por favor... </h1>');
                var id_trabajo = $(this).data('id');
                var trabajo = $(this).data('tarea');
                
                if(table!=null)
                table.clear();

                if(table2!=null)
                table2.clear();

                actualizarTablaEvidencia(id_trabajo,trabajo);
                $('#modal_informacion_grupo_asignatura').modal('hide');      
                $('#modal_lista_evidencia').modal('show');         
                
            });

            $(document).on('click','.volver',function(e){ 
                e.preventDefault();
                $('#modal_lista_evidencia').modal('hide');         
                $('#modal_informacion_grupo_asignatura').modal('show');      
                
            });

            $(document).on('click','.volverEditar',function(e){ 
                e.preventDefault();
                $('#modal_add_grupo_asignatura').modal('hide');         
                $('#modal_informacion_grupo_asignatura').modal('show');      
                
            });

    
            function actualizarTablaEvidencia(id_trabajo,trabajo) {
                
                table = $('#tbl_evidencia_trabajo').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: false,
                    "destroy": true,
                    "paging": false,
                    "order": [[ 1, "ASC" ]],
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
                        "url": '{{ route('data_evidencia') }}',
                        "type": 'POST',
                        "data": {'id_trabajo':id_trabajo}
                    },
                    columns: [
                        {data: 'id', name: 'id', orderable: false, searchable: false},
                        {data: 'estudiante', name: 'estudiante'},
                        {data: 'observacion', name: 'observacion'} ,
                        {data: 'fecha', name: 'fecha'} ,
                        {data: 'nota', name: 'nota'} ,
                        {data: 'observacion_docente', name: 'observacion_docente'} ,
                        {data: 'evidencia', name: 'evidencia'} ,
                        {data: 'permiso', name: 'permiso'},
                        {data: 'notificacion', name: 'notificacion'}

                    ],
                });
                $('#tit_tarea').html('<b>TAREA: </b>'+trabajo);
                $('#contenido_evidencia_grupo_asignatura').html('');
                
            }

            var table2 = null;
            $(document).on('click','.ver_tarea_sin_evidencia',function(e){ 
                e.preventDefault();
                $('#contenido_evidencia_grupo_asignatura').html('<div class="loader">Loading...</div>');
                var id_trabajo = $(this).data('id');
                var trabajo = $(this).data('tarea');

                if(table2!=null)
                table2.clear();

                if(table!=null)
                table.clear();

                actualizarTablaSinEvidencia(id_trabajo,trabajo);
                $('#modal_informacion_grupo_asignatura').modal('hide');      
                $('#modal_lista_evidencia').modal('show');         
                
            });

            function actualizarTablaSinEvidencia(id_trabajo,trabajo) {
                
                table2 = $('#tbl_evidencia_trabajo').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: true,
                    "destroy": true,
                    "paging": false,
                    "order": [[ 1, "ASC" ]],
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
                        "url": '{{ route('data_sin_evidencia') }}',
                        "type": 'POST',
                        "data": {'id_trabajo':id_trabajo}
                    },
                    columns: [
                        {data: 'id', name: 'id', orderable: false, searchable: false},
                        {data: 'estudiante', name: 'estudiante'},
                        {data: 'observacion', name: 'observacion'} ,
                        {data: 'fecha', name: 'fecha'} ,
                        {data: 'nota', name: 'nota'} ,
                        {data: 'observacion_docente', name: 'observacion_docente'} ,
                        {data: 'evidencia', name: 'evidencia'} ,
                        {data: 'permiso', name: 'permiso'},
                        {data: 'notificacion', name: 'notificacion'}

                    ],
                });
                $('#tit_tarea').html('<b>TAREA: </b>'+trabajo);
                $('#contenido_evidencia_grupo_asignatura').html('');
                
            }

         
            $(document).on('blur','.califica_nota',function(e){ 
                var nota = $(this).data('nota');
                var trabajo = $(this).data('trabajo');
                var estudiante = $(this).data('estudiante');
                var calificacion = $(this).val();
                
                    if(calificacion<=5 && calificacion>=0 && calificacion!=""){

                        /*$.ajax({
                            url: '{{ route('guardar_nota') }}',
                            type: 'POST',
                            data: {'nota':nota,'trabajo':trabajo,'estudiante':estudiante,'calificacion':calificacion},
                            dataType: "json",
                            success: function (data) {
                                console.log(data);
                            }
                        });*/

                        fetch('{{ route('guardar_nota') }}', {
                            headers:{
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            method:'POST',
                            body: JSON.stringify({'nota':nota,'trabajo':trabajo,'estudiante':estudiante,'calificacion':calificacion})
                        })
                        .then((response) => {
                            return response.ok ?  response.json(): Promise.reject(response);
                        })
                        .then(function(data){

                            console.log(data);
                            
                                if(trabajo>0)
                                data.i_pk_id = estudiante;
                                


                                if(data){

                                    document.getElementById(data.i_pk_id+"_label").style.display="block";
                                    setTimeout(function() {
                                        document.getElementById(data.i_pk_id+"_label").style.display="none";
                                    },2000);
                                }
                        })
                        .catch(function (error) {
                            $('#modal_lista_evidencia').modal('hide');
                            swal("Error!", "Error de conexión de internet: "+error, "error")
                        });

                    }else{
                        $(this).val("");
                    }
            });

            $(document).on('blur','.califica_nota_sin_evidencia',function(e){ 
                
                var trabajo = $(this).data('trabajo');
                var estudiante = $(this).data('estudiante');
                var calificacion = $(this).val();
                    if(calificacion<=5){

                        
                        fetch('{{ route('guardar_nota_sin_evidencia') }}', {
                            headers:{
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            method:'POST',
                            body: JSON.stringify({'trabajo':trabajo,'calificacion':calificacion,'estudiante':estudiante})
                        })
                        .then((response) => {
                            return response.ok ?  response.json(): Promise.reject(response);
                        })
                        .then(function(data){
                                document.getElementById(data.i_fk_id_usu_estudiante+"_label").style.display="block";
                                setTimeout(function() {
                                    document.getElementById(data.i_fk_id_usu_estudiante+"_label").style.display="none";
                                },2000);
                        })
                        .catch(function (error) {
                            $('#modal_lista_evidencia').modal('hide');
                            swal("Error!", "Error de conexión de internet: "+error, "error")
                        });


                    }else{
                                $(this).val("");
                    }
            });


            $(document).on('blur','.observacion_nota',function(e){ 
                var observacion = $(this).val();
                var nota = $(this).data('nota');
                    $.ajax({
                        url: '{{ route('guardar_observacion') }}',
                        type: 'POST',
                        data: {'observacion':observacion, 'nota':nota},
                        dataType: "json",
                        success: function (data) {
                            document.getElementById(data.i_pk_id+"_label_t").style.display="block";
                            setTimeout(function() {
                                document.getElementById(data.i_pk_id+"_label_t").style.display="none";
                            },2000);
                        }
                    });
            });


            $(document).on('blur','.observacion_nota_sin_evidencia',function(e){ 
                var observacion = $(this).val();
                var trabajo = $(this).data('trabajo');
                var estudiante = $(this).data('estudiante');
                    $.ajax({
                        url: '{{ route('guardar_observacion_sin_evidencia') }}',
                        type: 'POST',
                        data: {'trabajo':trabajo, 'estudiante':estudiante, 'observacion':observacion},
                        dataType: "json",
                        success: function (data) {
                            document.getElementById(data.i_pk_id+"_label_t").style.display="block";
                            setTimeout(function() {
                                document.getElementById(data.i_pk_id+"_label_t").style.display="none";
                            },2000);
                        }
                    });
            });


            $('#form-trabajo').on('submit', function (e) {
                e.preventDefault();
                    var id_grupo = $("#form-trabajo input[name=form_id_grupo] ").val();
                    var id_asignatura = $("#form-trabajo input[name=form_id_asignatura]").val();
                    
                    
                    $("#crear-concepto").prop( "disabled", true);
                    $("#crear-concepto").val( "Espere por favor..");

                    var i_id_trabajo = $("#i_id_trabajo").val();
                    
                    var contador = $('#contador_'+id_asignatura+'_'+id_grupo).html();
                    console.log('#contador_'+id_asignatura+'_'+id_grupo);
                    var formData = new FormData(document.getElementById('form-trabajo'));
                    $.ajax({
                        url: '{{ route('guardar_trabajo') }}',
                        type: 'POST',
                        data: formData,
                        contentType: false,
                        cache: false,
                        processData: false,
                        dataType: "json",
                        success: function (data) {
                            

                            if(data.status == 'error')
                            {
                                validador(data.errors);                                
                                $("#crear-concepto").prop( "disabled", false);
                                $("#crear-concepto").val( "Guardar");
                            } 
                            else 
                            {
                                
                                validador(data.errors);
                                $("#crear-concepto").prop( "disabled", false);
                                $('#modal_add_grupo_asignatura').modal('hide');
                                $("#crear-concepto").val( "Guardar");
                                document.getElementById("form-trabajo").reset();
                                console.log(contador);
                                if(i_id_trabajo==0)
                                $('#contador_'+id_asignatura+'_'+id_grupo).html(Number(contador)+1);
                                else
                                $('#contador_'+id_asignatura+'_'+id_grupo).html(Number(contador));

                                swal({
                                    title:  data.title,
                                    text: data.message ,
                                    buttonsStyling: false,
                                    confirmButtonClass: "btn btn-success",
                                    type: data.type,
                                    });
                            }
                        }
                    });
                
            });


            var validador = function(data)
            {

                $('#form-trabajo .form-group').removeClass('has-error');
                var selector = '';
                for (var error in data){
                    if (typeof data[error] !== 'function') {
                        switch(error)
                        {

                            case 'vc_tema':
                            case 'vc_titulo':
                            case 'tx_descripcion':
                            case 'dt_fecha_entrega':
                         
                                selector = 'input';
                            break;

                            case 'i_modulo':
                            case 'i_fk_id_tipo':
                                selector = 'select';
                            break;


                            case 'cades':
                                selector = 'radio';
                            break;
                        }
                        $('#form-trabajo '+selector+'[name="'+error+'"]').closest('.form-group').addClass('has-error');
                    }
                }
            }


            $(document).on('click','.visualizador-evidencia',function(e){ 
                e.preventDefault();
                var url = $(this).data('url');
                console.log(url);
                var myIframe = document.getElementById('myIframe');
                myIframe.setAttribute("src", url);

                $('#modal-visualizador-evidencia').modal('show');
            });


            $(document).on('click','.permiso_trabajo',function(e){ 

                var idEstu = $(this).data('idestu');
                var idTrab = $(this).data('idtrab');
                var permiso = '';
                if(this.checked){
                    permiso = '1';//registrar
                }else{
                    permiso = '0';//eliminar
                }


                    $.ajax({
                        url: '{{ route('guardar_permiso_trabajo') }}',
                        type: 'POST',
                        data: {'idEstu':idEstu,'idTrab':idTrab,'permiso':permiso},
                        dataType: "json",
                        success: function (data) {
                            document.getElementById(data+"_label_permiso").style.display="block";
                            setTimeout(function() {
                                document.getElementById(data+"_label_permiso").style.display="none";
                            },2000);
                        }
                    });
            });
            $("#selector_estudiantes").hide(500);
            $("#nivelacion").on( 'change', function() {
                if( $(this).is(':checked') ) {
                    llenarEstudiantes($("#id_grupo_temp").val() , $("#id_asignatura_temp").val());
                    $("#nivelacion").val(1);
                     $("#selector_estudiantes").show(500);
                } else {
                     $("#nivelacion").val(0);
                     $("#selector_estudiantes").hide(500);
                }
            });

            function llenarEstudiantes(idGrupo , idAsignatura){
                var datos = {
                    'grupo' : idGrupo,
                    'asignatura':idAsignatura
                };

                $.get(
                        '{{ route('obtener-estudiantes') }}',
                        datos,
                        function(data)
                        {  

                          $optionsEstudiantes='';

                          $.each(data.estudiantes,function(index,estudiante){

                            $optionsEstudiantes+='<option value="'+estudiante.id+'">'+estudiante.vc_primer_apellido+' '+estudiante.name+'</option>';
                          });
                          $("#estudiantes").html($optionsEstudiantes);
                          $(".selectpicker").selectpicker('refresh');
                          $(".selectpicker").selectpicker('refresh');
                          

                        }            
                    ); 

            }

            $(document).on('click','.editar_tarea',function(e){ 
                e.preventDefault();
                $('#modal_informacion_grupo_asignatura').modal('hide');
                var id_trabajo = $(this).data('id');
                var id_grupo = $(this).data('grupo');
                var id_asignatura = $(this).data('asignatura');

                $("#crear-concepto").val( "Modificar Trabajo Id "+id_trabajo );
                var button = document.getElementById("crear-concepto");
                button.style.background = "#F3C200";
                
                var grupoName = $(this).data('gruponame');
                $('#name_grupo').html(grupoName);
                var asignaturaName = $(this).data('asignaturaname');
                $('#name_asignatura').html(asignaturaName);

                $('#titulo_edit').html("Esta editando el trabajo con id: " + id_trabajo);
                var titulo_edit = document.getElementById("titulo_edit_cont");
                titulo_edit.style.display = "block";

                $('#contenido_add_grupo_asignatura').html('<div class="loader">Loading...</div>');
                $('#modal_add_grupo_asignatura').modal('show');
                
                        var url = '{{ route("info_trabajo_editar", ":id") }}';
                        url = url.replace(':id', id_trabajo);
                        $.get(
                            url,
                            function(data)
                            {
                                console.log(data);
                                if (data.trabajo.i_evidencia=='1')
                                $('#form-trabajo input[name=evidencia]').prop("checked", true);
                                else
                                $('#form-trabajo input[name=evidencia]').prop("checked", false);


                                if (data.trabajo.i_nivelacion=='1'){
                                        $('#form-trabajo input[name=nivelacion]').prop("checked", true);
                                        $('#form-trabajo input[name=nivelacion]').val(1);
                                        $("#selector_estudiantes").show();

                                        $optionsEstudiantes='';

                                        $.each(data.estudiantes,function(index,estudiante){
                                            $optionsEstudiantes+='<option value="'+estudiante.id+'">'+estudiante.vc_primer_apellido+' '+estudiante.name+'</option>';
                                        });
                                        $("#estudiantes").html($optionsEstudiantes);
                                        $('#estudiantes').selectpicker('val', data.estudiantesid);
                                        $(".selectpicker").selectpicker('refresh');

                                }
                                else{
                                    $('#form-trabajo input[name=nivelacion]').prop("checked", false);
                                    $('#form-trabajo input[name=nivelacion]').val(0);
                                    $("#selector_estudiantes").hide();
                                }
                                
                                
                                $('#form-trabajo input[name=i_id_trabajo]').val(data.trabajo.i_pk_id);
                                $('#form-trabajo input[name=form_id_grupo]').val(data.trabajo.i_fk_id_grupo);

                                
                                $('#form-trabajo input[name=form_id_asignatura]').val(data.trabajo.i_fk_id_asignatura);
                               
                                
                                $('#form-trabajo input[name=id_grupo_temp]').val(data.trabajo.i_fk_id_grupo);
                                $('#form-trabajo input[name=id_asignatura_temp]').val(data.trabajo.i_fk_id_asignatura);
                               

                                $('#form-trabajo input[name=vc_tema]').val(data.trabajo.i_fk_id_tema);
                                $('#form-trabajo select[name=i_modulo]').val(data.trabajo.i_fk_id_modulo);
                                $('#form-trabajo input[name=vc_titulo]').val(data.trabajo.vc_tarea);
                                $('#form-trabajo textarea[name=tx_descripcion]').text(data.trabajo.tx_observacion);
                                $('#form-trabajo select[name=i_fk_id_tipo]').val(data.trabajo.i_fk_id_tipo);
                                $('#form-trabajo input[name=dt_fecha_entrega]').val(data.trabajo.dt_fecha_entrega);

                                $('.selectpicker').selectpicker('refresh');

                                $('#contenido_add_grupo_asignatura').html('');
                                
                            }
                        );
                   
                
            });

            $(document).on('click','.notificacion_trabajo',function(e){ 

                var idEstu = $(this).data('idestu');
                var idTrab = $(this).data('idtrab');
                var notificacion = '';
                if(this.checked){
                    notificacion = '1';//registrar
                }else{
                    notificacion = '0';//eliminar
                }

                    $.ajax({
                        url: '{{ route('guardar_notificacion_trabajo') }}',
                        type: 'POST',
                        data: {'idEstu':idEstu,'idTrab':idTrab,'notificacion':notificacion},
                        dataType: "json",
                        success: function (data) {
                            document.getElementById(data+"_label_notificacion").style.display="block";
                            setTimeout(function() {
                                document.getElementById(data+"_label_notificacion").style.display="none";
                            },2000);
                        }
                    });
            });

});

</script>

@endpush

