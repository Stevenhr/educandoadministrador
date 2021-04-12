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

@section('page-title', 'Gestion de logros')

@section('content')
<div class="col-md-12">
  @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Gestion de logros', 'color' => 'green'])
             <div class="row">
            <div class="col-md-12">
                
                    
            

                          {{ Form::open(['role' => 'form','id' => 'guardar', 'class'=> 'm-portlet', 'method' => 'POST'  ]) }}           
                           @include('material.sections.logro.form.form_filtro_gestion_logros')



                            {{ Form::close() }}

                                
                     
            </div>
        </div>
            <hr>
           

           

            
        @endcomponent


   
        <div id="tabla">
            
             @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Listado de logros', 'color' => 'green'])    
    
                        <div class="clearfix">
                            <div class="col-md-12">
                                <br><br>
                           

                                        <br><br>
                                
                                       
                                                <div class="row">
                                                    
                                                    <div class="col-xs-12 col-md-12 ">

                                                        <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_logros'>
                                                        <thead>
                                                            <tr>
                                                         

                                                            <th>Grado</th>
                                                            <th>Asignatura</th>
                                                            <th>Modulo</th>
                                                            <th>Logro</th>
                                                            <th>Vigencia</th>
                                                            <th>Tipo</th>
                                                            <th>Acciones</th>
                                                            </tr>
                                                        </thead>
                                                        <tfoot>
                                                            <tr>
                                                            
                                                         
                                                            <th>Grado</th>
                                                            <th>Asignatura</th>
                                                            <th>Modulo</th>
                                                            <th>Logro</th>
                                                            <th>Vigencia</th>
                                                            <th>Tipo</th>
                                                            <th>Acciones</th>
                                                            </tr>
                                                        </tfoot>
                                                    
                                                
                                                        </table>
                                                    </div>
                                                </div>
                                        


                               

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
    $('#cancelarEdit').hide(250);
     //actualizarTabla();
     $('#tbl_logros').DataTable();
     $('#cancelarEdit').click(function()
    {
        limpiar();

    });

     $('#guardar').on('submit', function (e) {
                  e.preventDefault();;

                   var formData = new FormData(this);
                    if($('#id').val() === "0"){

                       $.ajax({
                        url: '{{ route('nuevo_logro') }}',
                        method: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false
                    }).done(function (data) {
                       mostrarMensaje(data);
                        limpiar();
                         actualizarTabla(0);
                   
                    }); 
                    }else{
                        editar(formData);
                    }
                
        });

          function mostrarMensaje(data){
                swal({
                   title:  data.title,
                   text: data.message ,
                   buttonsStyling: false,
                   confirmButtonClass: "btn btn-success",
                   type: data.type,
                 });

          }

           function limpiar(){
            document.getElementById('guardar').reset();
            $("#grado").val('default');
            $("#grado").selectpicker("refresh");
            $("#vigencia").val('default');
            $("#vigencia").selectpicker("refresh");
            $("#modulo").val('default');
            $("#modulo").selectpicker("refresh");
            $("#tipo").val('default');
            $("#tipo").selectpicker("refresh");
            $('#id').val("0").trigger('change');
            
            $('#cancelarEdit').hide(250);
            $('#asignatura').empty();
            $('#asignatura').val(null).trigger('change');
             

      }

      function editar(formData) {

       $.ajax({
            url: '{{ route('actualizar_logro') }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false
        }).done(function (data) {
            mostrarMensaje(data);
            limpiar();
            actualizarTabla(data.grado, data.asignatura);
            
        });
    }

         function actualizarTabla(idGrado , idAsignatura) {

                $('#tbl_logros').DataTable({
                    "lengthMenu": [[ 10, 15 ,-1], [10, 15 ,"All"]],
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
                        "url": '{{ route('obtener_tabla_logros') }}',
                        "type": 'POST',
                        "data": {'idGrado' :idGrado , 'idAsignatura' :idAsignatura}
                    },
                    columns: [
                        
                        {data: 'grado', name: 'grado'},
                        {data: 'asignatura', name: 'asignatura'},
                        {data: 'modulo', name: 'modulo'},
                        {data: 'logro', name: 'logro'},
                        {data: 'vigencia', name: 'vigencia'},
                        {data: 'tipo', name: 'tipo'},
                        {data: 'acciones', name: 'acciones', orderable: false, searchable: false},                 
                    ],
                });
            }



       


                

            $('#grado').change(function(e) {
                var idGrado=$("#grado").val();
                var idVigencia=$("#vigencia").val();
     

                e.preventDefault();

               
                if(idGrado!= "" && idVigencia != "" && idGrado!= null && idVigencia != null){
                         obtenerAsignaturas(idGrado , idVigencia , 0 );
  
                       $('#asignatura').val(null).empty().change();
                       $('#asignatura').append('<option value="">Seleccione una asignatura </option>');
                       $(".selectpicker").selectpicker('refresh');
                      

                        
                }
            });


            $('#vigencia').change(function(e) {
                var idGrado=$("#grado").val();
                var idVigencia=$("#vigencia").val();
         

                e.preventDefault();

                if(idGrado!= "" && idVigencia != "" && idGrado!= null && idVigencia != null ){
                    
                      obtenerAsignaturas(idGrado , idVigencia , 0 );
                       
                        $('#asignatura').val(null).empty().change();
                        $('#asignatura').append('<option value="">Seleccione una asignatura </option>');
                        $(".selectpicker").selectpicker('refresh');
                      

                }
               
                
            });

            $('#asignatura').change(function(e) {
                var idGrado=$("#grado").val();
                var idAsignatura=$("#asignatura").val();
     

                e.preventDefault();

               
                if(idGrado!= "" && idAsignatura != "" && idGrado!= null && idAsignatura != null){
                    actualizarTabla(idGrado , idAsignatura);    
                      
                }
            });

            function obtenerAsignaturas(idGrado , idVigencia,  valorAsignar){
              
                $.get(
                    "{{ url('logro/obtener-asignaturas-grado') }}" +'/'+ idGrado +'/'+idVigencia
                        ).done(function (data) {
                            
                            if(valorAsignar != 0){

                                $('#asignatura').val(valorAsignar).change();
                            }else{
                                for (var i = 0; i < data.length; i++) {
                                if(data[i] != null){
                                    $('#asignatura').append('<option value="' + data[i].i_pk_id + '">' + data[i].vc_nombre + '</option>');

                                }

                            
                             }
                            }
                            
                        });


            }

            



     $('#tbl_logros').delegate('a[data-target="#eliminar_logro"]', 'click', function (e) {
                e.preventDefault();
                var datosRecibidos = $(this).data('accion').split(',');
                var idLogro=datosRecibidos[0];
                var idGrado =datosRecibidos[1];
                var idAsignatura = datosRecibidos[2];

                swal({
                    title: "¿Seguro de eliminar el logro ?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#E11414",
                    confirmButtonCancel: "#2AE114",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Confirmar"
                }, function (isConfirm) {
                    if (isConfirm) {
                        $.get(
                             "{{ url('/logro/eliminarLogro') }}"+'/' + idLogro
                        ).done(function (data) {
                            mostrarMensaje(data);
                            limpiar();
                            actualizarTabla(idGrado , idAsignatura);
                            
                        });



                    }
                });

            });


     $('#tbl_logros').delegate('a[data-target="#editar_logro"]', 'click', function (e) {
                e.preventDefault();
                limpiar();
                var idLogro = $(this).data('accion');

                $.get(
                    "{{ url('logro/obtenerLogroModificar') }}" + '/' + idLogro
                ).done(function (data) {
                    $('#id').val(data.i_pk_id).trigger('change');
                    $('#grado').val(data.i_fk_id_grado).trigger('change');
                    $('#vigencia').val(data.i_fk_id_vigencia).trigger('change');
                   
                    $('#modulo').val(data.i_fk_id_modulo).trigger('change');
                    $('#logro').val(data.tx_logro).trigger('change');
                    $('#tipo').val(data.i_tipo).trigger('change');

                    obtenerAsignaturas(data.i_fk_id_grado , data.i_fk_id_vigencia , data.i_fk_id_asignatura);
                    swal("Datos cargados", "Los datos fueron cargados para su edicion ", "info");
                     $('#cancelarEdit').show(250);

             
                });

            });
       


});

    </script>
@endpush