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
  @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Gestor de archivos', 'color' => 'green'])
             <div class="row">
            <div class="col-md-12">

                          {{ Form::open(['role' => 'form','id' => 'buscar', 'class'=> 'm-portlet', 'method' => 'POST'  ]) }}           
                           @include('material.sections.gestor-archivos.form.form_filtro_gestor_archivos')

                            {{ Form::close() }}

            </div>
        </div>
            <hr>
           

           

            
        @endcomponent


   
        <div id="tabla">
            
             @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Resultados Busqueda', 'color' => 'green'])    
    
                        <div class="clearfix">
                            <div class="col-md-12">
                                <br><br>
                           

                                        <br><br>
                                
                                       
                                                <div class="row">
                                                    
                                                    <div class="col-xs-12 col-md-12 ">

                                                        <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tbl_gestor_archivos'>
                                                        <thead>
                                                            <tr>
                                                         

                                                            <th>Id</th>
                                                            <th>Nombre del estudiante</th>
                                                            <th>Nombre del trabajo</th>
                                                            <th>Nombre archivo</th>
                                                            <th>Acciones</th>
                                                            </tr>
                                                        </thead>
                                                        <tfoot>
                                                            <tr>
                                                            
                                                         
                                                            <th>Id</th>
                                                            <th>Nombre del estudiante</th>
                                                            <th>Nombre del trabajo</th>
                                                            <th>Nombre archivo</th>
                                                            <th>Acciones</th>
                                                            </tr>
                                                        </tfoot>
                                                    
                                                
                                                        </table>
                                                    </div>
                                                </div>
                                                
                                                    
                                                   <div id="eliminar" class="col-md-12 form-group form-md-line-input has-success">
                                                    <input type="hidden" name="notas" id="notas" value="0">
                                                    <button type="button" class="btn btn-block red">Eliminar seleccionados</button>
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


      $('#eliminar').click(function()
         {
          valor_checkbox();

              var datos = {
                 'notas':$("#notas").val(),
                 };

            console.log($("#notas").val());

            if($("#notas").val() === null || $("#notas").val() === ''){

                var data ={
               'message':'No se puede realizar la operacion',
                'title':'No ha seleccionado ningun archivo para ser eliminado',
                'type':'error'

                }

                mostrarMensaje(data);
            }else{
                swal({
                    title: "¿Seguro de eliminar los archivos a los registros seleccionados ?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#E11414",
                    confirmButtonCancel: "#2AE114",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Confirmar"
                }, function (isConfirm) {
                    if (isConfirm) {
                        $.get(
                        "{{ url('trabajo/eliminar-archivos-notas') }}" ,
                        datos,
                        function(data)
                        {  
                            mostrarMensaje(data);
                            if(data.type !== 'error'){
                                actualizarTabla(data.grupo , data.tipoTarea);
                            }
                            
                          

                        }            
                    );

                    }
                });
            }
           

        });


    



            function valor_checkbox() {
                 var notas= [];
                
                     $('input[type=checkbox]:checked').each(function() {
                            if($(this).val()!= 'on'){
                                    notas.push($(this).val());
                            }
                  
                     });

             $("#notas").val(notas);

            }


     $('#tabla').hide(250);

        $('#buscar').on('submit', function (e) {
             e.preventDefault();
             console.log($("#grado").val());
             console.log($("#vigencia").val());
             console.log($("#grupo").val());
             console.log($("#tiposTarea").val());

             actualizarTabla($("#grupo").val() , $("#tiposTarea").val());
             $('#tabla').show(250);

                
                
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

    

         function actualizarTabla(idGrupo , TipoTarea) {
                $('#tbl_gestor_archivos').DataTable({
                    "lengthMenu": [[ 30, 10,15 ,-1], [30, 10 ,15 ,"All"]],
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
                        "url": '{{ route('obtener_tabla_gestor_archivos') }}',
                        "type": 'POST',
                        "data": {'idGrupo' :idGrupo , 'tipoTarea' :TipoTarea}
                    },
                    columns: [
                        
                        {data: 'id', name: 'id'},
                        {data: 'estudiante', name: 'estudiante'},
                        {data: 'trabajo', name: 'trabajo'},
                        {data: 'archivo', name: 'archivo'},
                        {data: 'accion', name: 'accion', orderable: false, searchable: false},                 
                    ],
                });
            }



       


                

            $('#grado').change(function(e) {
                 llenarGrupos();
            });


            $('#vigencia').change(function(e) {
                 llenarGrupos();
            });


            function llenarGrupos(){
                var datos = {
                 'grado':$("#grado").val(),
                 'vigencia' :$("#vigencia").val()
                 };

                if(datos.grado !='' && datos.grado!= null && datos.vigencia !='' && datos.vigencia!= null ){
                    $.post(
                        "{{ url('trabajo/obtener-grupos') }}" ,
                        datos,
                        function(data)
                        {  
                          $optionsGrupos='';
                          $.each(data.grupos,function(index,grupo){
                            $optionsGrupos+='<option value="'+grupo.i_pk_id+'">'+grupo.vc_grupo+'</option>';
                          });
                          $("#grupo").html($optionsGrupos);
                          $(".selectpicker").selectpicker('refresh');
                          $(".selectpicker").selectpicker('refresh');
                          

                        }            
                    ); 
                 }
                 
            }


            
       


});

    </script>
@endpush