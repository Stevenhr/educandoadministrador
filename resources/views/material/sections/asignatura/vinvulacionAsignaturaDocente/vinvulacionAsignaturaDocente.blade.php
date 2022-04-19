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

@section('page-title', 'Vincular asignaturas a docentes y sus grupos')




@section('content')
    <div class="col-md-12">

        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Vincular asignaturas a docentes y grupos', 'color' => 'purple'])


            <div class="row">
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
                                                    'title'=>'Seleccione una vigencia',                               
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
                                                    'title'=>'Seleccione un grado',                               
                                                    'data-live-search'=>'true',
                                                    'required'=>'true',
                                                 
                                                    ])!!}
                                            </div>
                        
                                         </div>

                                         <div class="col-md-4">
                                            <div class="form-group form-md-line-input has-success"> 
                                                <label for="form_control_2">Grupo (*)</label> 

                                                {!!Form::select('val_grupo',[],null,[
                                                    'class'=>'selectpicker form-control',
                                                    'data-live-search'=>'true',
                                                    'id'=>'grupo', 
                                                    'title'=>'Seleccione un grupo',                               
                                                    'data-live-search'=>'true',
                                                    'required'=>'true',
                                                 
                                                    ])!!}
                                            </div>
                        
                                         </div>
                         
                                    
                                   
                                    <div class="row">
                                        
                                        <div class="col-md-12 form-group form-md-line-input has-success">
                                            <div class="form-actions noborder">
                                                {{ Form::submit('Buscar Asignaturas', [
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

                    <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_asignaturas_docente_grupo'>
                         <thead>
                            <tr>
                               <th>Acciones</th>            
                               <th>Grupo</th>
                               <th>Asignatura</th>
                               <th>Descripción Asignatura</th>
                               <th>Docente </th>
                               <th>IHS</th>            
                               <th>%</th>
                               <th>Eliminar</th>            
                            </tr>
                        </thead>
                         <tfoot>
                            <tr>
                                <th>Acciones</th>            
                               <th>Grupo</th>
                               <th>Asignatura</th>
                               <th>Descripción Asignatura</th>
                               <th>Docente </th>
                               <th>IHS</th>            
                               <th>%</th> 
                               <th>Eliminar</th>  
                            </tr>
                        </tfoot>

                                
                     </table>
                </div>
            </div>
                       

            @endcomponent  
           </div>



           <div id="asignacion">
   
                @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-forumbee', 'title' => 'Asignacion de Docente y Intencidad Horaria'])

            
                    {{ Form::open(['class' => 'horizontal-form', 'id' => 'id_form_docente_grup_asig', 'method' => 'POST'  ]) }}
                    <div class="row">
                        
                        <div class="col-md-2"></div>
                        <div class="col-md-4">
                            <div class="form-group form-md-line-input has-success"> 
                                <label for="form_control_2">Docente (*)</label> 

                                {!!Form::select('docente',$docentes,null,[
                                    'class'=>'selectpicker form-control',
                                    'data-live-search'=>'true',
                                    'id'=>'docente', 
                                    'title'=>'Seleccione un docente',                               
                                    'data-live-search'=>'true',
                                    'required'=>'true',
                                    
                                    ])!!}
                            </div>                        
                        </div>


                        <div class="col-md-2">
                            <div class="form-group form-md-line-input has-success"> 
                                <label for="form_control_2">IHS (*)</label> 

                                {!!Form::text('ihs',null,[
                                    'class'=>' form-control',
                                    'id'=>'ihs', 
                                    'title'=>'Registre un intencidad horaria',                               
                                    'required'=>'true',
                                    
                                    ])!!}
                            </div>                        
                        </div>

                        <div class="col-md-2">
                            <div class="form-group form-md-line-input has-success"> 
                                <label for="form_control_2">% (*)</label> 

                                {!!Form::text('porcentaje',null,[
                                    'class'=>' form-control',
                                    'id'=>'porcentaje', 
                                    'title'=>'Registre un porcentaje',                               
                                    'required'=>'true',
                                    
                                    ])!!}
                            </div>                        
                        </div>
                        <div class="col-md-2"></div>
                        <div class="col-md-8 col-md-offset-2">
                                
                                <div class="form-body">
                                    <input type="hidden" name="id_asignaturas" id="id_asignaturas" value="0">
                                    <input type="hidden" name="id_grupo" id="id_grupo" value="0">  
                                </div>                                

                                <div class="form-actions text-center">
                                    {{ Form::submit('Asignar asignaturas', ['class' => 'btn green', 'id' => 'btn_submit_2']) }}
                                </div>

                        </div>
                    </div>                              
                    {{ Form::close() }}
                                    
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
     $('#asignacion').hide(500);




    $('#buscar').on('submit', function (e) {
                e.preventDefault();
                    var idGrupo=$("#grupo").val();
                    var idvigencia=$("#vigencia").val();

                    $('#tabla').show(1000);
                    $('#asignacion').show(1000);
                    actualizarTabla(idGrupo,idvigencia );    
                
    });

       function actualizarTabla(grupo, idvigencia) {
          var idGrupo=grupo;   

                $('#tbl_asignaturas_docente_grupo').DataTable({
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
                        "url": '{{ route('obtener_tabla_asignaturas_grupo') }}',
                        "type": 'GET',
                        "data": {'idGrupo': idGrupo, 'idvigencia': idvigencia }
                    },
                    columns: [
                        {data: 'check', name: 'check', orderable: false, searchable: false},
                        {data: 'grupo', name: 'grupo'},
                        {data: 'nombre', name: 'nombre'},
                        {data: 'descripcion', name: 'descripcion'}, 
                        {data: 'docente', name: 'docente'} ,
                        {data: 'ihs', name: 'ihs'} ,
                        {data: 'porcentaje', name: 'porcentaje'},
                        {data: 'eliminar', name: 'eliminar', orderable: false, searchable: false},

                    ],
                });
            }

             valor_checkbox();

            function valor_checkbox() {
                 var id = [];
                     $('input[type=checkbox]:checked').each(function() {
                            if($(this).val()!= 'on'){
                                  id.push($(this).val());
                            }
                  
                     });

                $("#id_asignaturas").val(id);
            }


            $('#grupo').change(function(e) {
                 var idGrupo=$("#grupo").val();
                 actualizarTabla(idGrupo);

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

            });

            
             $('#id_form_docente_grup_asig').on('submit', function (e) {
                e.preventDefault();
                valor_checkbox();
                var idasignaturas =$("#id_asignaturas").val();
                var grupo =$("#grupo").val();
                $("#id_grupo").val(grupo);

                var formData = new FormData(document.getElementById('id_form_docente_grup_asig'));
                $.ajax({
                    url: '{{ route('asignar_asignaturas_docente_grupo') }}',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    dataType: "json",
                    success: function (data) {
                        console.log(data.message);
                        //  toastr.info(data.mensaje);
                          actualizarTabla(grupo);
                          swal({
                            title:  data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                            });
                    }
                });
            });

             $('#tbl_asignaturas_docente_grupo').delegate('a[data-target="#eliminar_asociacion"]', 'click', function (e) {
                e.preventDefault();
                var datosRecibidos = $(this).data('accion').split(',');
                var idEliminar=datosRecibidos[0];
                var idGrupo =datosRecibidos[1];

                swal({
                    title: "¿Seguro de eliminar la asociacion entre asignatura con el docente?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#E11414",
                    confirmButtonCancel: "#2AE114",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Confirmar"
                }, function (isConfirm) {
                    if (isConfirm) {
                        $.get(
                             "{{ url('/eliminarAsignaturaDocente') }}"+'/' + idEliminar
                        ).done(function (data) {
                           swal({
                            title:  data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                            });

                            actualizarTabla(idGrupo);
                            
                        });



                    }
                });

            });

             $('#tbl_asignaturas_docente_grupo').delegate('a[data-target="#eliminar_asignatura"]', 'click', function (e) {
                e.preventDefault();
                 let array = $(this).data('g');
                 var arrayDeCadenas = array.split(',');
                 var grado = arrayDeCadenas[0];
                 var asignatura= arrayDeCadenas[1];



                swal({
                    title: "¿Seguro de eliminar esta asignatura del grado?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#E11414",
                    confirmButtonCancel: "#2AE114",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Eliminar"
                }, function (isConfirm) {
                    if (isConfirm) {
                        $.get(
                            "{{ url('/eliminarasignaturaGrado') }}"+'/' + grado +'/'+ asignatura
                        ).done(function (data) {
                            console.log(data.message);
                            
                             //toastr.info(data.mensaje);
                            swal({
                            title:  data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                            });

                            actualizarTabla(grado);

                        });
                    }
                });

            });

});
</script>
@endpush