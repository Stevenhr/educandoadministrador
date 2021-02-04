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

@section('page-title', 'Observador Digital')

@section('content')
<div class="col-xs-12">
    <div class="portlet light " id="main" data-url="{{URL::to('/')}}">
     <div class="portlet-title">
        <div class="caption font-red-sunglo">
            <span class="caption-subject bold uppercase">Observador de Estudiante</span>
        </div>
    </div>
     <div class="portlet-body form"> 

        @if(isset($observacion))
            {!!Form::model($observacion,['route'=>['save_observacion',$observacion->i_pk_id],'method'=>'PUT','role'=>'form','id'=>'form-editar-observacion'])!!} 
        @else
            {{ Form::open(['role' => 'form','id' => 'form-crear-observacion', 'class'=> 'm-portlet', 'method' => 'POST' , 'url' => route('create_observacion')]) }}
        @endif              

           @include('material.sections.observador.form.formulario')
        {{ Form::close() }}

             
        
        <div class="tab-pane" id="portlet_tab2">
            <div class="portlet light">
                <div class="portlet-title">
                    <div class="caption font-green">
                        <i class="icon-settings font-green"></i>
                        <span class="caption-subject bold uppercase"> Consulta de anotaciones al observador</span>
                    </div>
                </div>
                <div class="portlet-body form"> 
                 
                 @include('material.sections.observador.form.tablaObservaciones')
              
                 
                 <h6>Lo sentimos no existen registros que mostrar</h6>
                 
                      
                </div>
                
            </div>
        </div>
     </div>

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
var vURL = null;
$(document).ready(function() {

    actualizarTablaGestor();

     function actualizarTablaGestor() {
                
            var usuario = $('#i_fk_id_user').val();
                $('#tbl_gestor').DataTable({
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
                        "url": '{{ route('obtener_tabla_observaciones') }}',
                        "type": 'POST',
                        "data": {'i_fk_id_user': usuario}
                    },
                    columns: [
                        {data: 'i_pk_id', name: 'i_pk_id'},
                        {data: 'vc_concepto', name: 'vc_concepto'},
                        {data: 'vc_parametro_detalle', name: 'vc_parametro_detalle'},
                        {data: 'vc_parametro_detalle_grado', name: 'vc_parametro_detalle_grado'},
                        {data: 'i_valor', name: 'i_valor'},
                        {data: 'i_descuento', name: 'i_descuento'},
                        {data: 'i_valor_descuento', name: 'i_valor_descuento'},
                        {data: 'i_dias_descuento', name: 'i_dias_descuento'},
                        {data: 'vc_parametro_detalle_2', name: 'vc_parametro_detalle_2'},
                        {data: 'editar', name: 'editar', orderable: false, searchable: false},
                        {data: 'eliminar', name: 'eliminar', orderable: false, searchable: false},
                        {data: 'i_estado', name: 'i_estado'},
                 
                        
                    ],
                });
            }
     @if (session('message')) 
        swal({
            title: "{{ session('title') }}",
            text: "{{ session('message') }}",
            buttonsStyling: false,
            confirmButtonClass: "btn btn-success",
            type: "{{ session('type') }}",
        });
    @endif  
     
      $('#tbl_gestor').delegate('a[data-target="#eliminar_concepto"]', 'click', function (e) {
                e.preventDefault();
                let idEstado = $(this).data('gram');
                console.log(idEstado);
                swal({
                    title: "¿Seguro de eliminar este Concepto?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#E11414",
                    confirmButtonCancel: "#2AE114",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Eliminar"
                }, function (isConfirm) {
                    if (isConfirm) {
                        $.get(
                            "{{ url('/financiero/eliminarGestionConceptos') }}"+'/' + idEstado
                        ).done(function (data) {
                            //console.log(data.mensaje);
                            if(data.mensaje === 'Lo sentimos no se puede eliminar el siguiente concepto ya que tiene pagos enlazados a el'){
                                actualizarTablaGestor();
                             toastr.info(data.mensaje);

                            }else{

                                 var id =$("#i_pk_id").val(); 
                                   if(id === '0'){
                                     actualizarTablaGestor();
                                     //toastr.info(data.mensaje);
                                       swal({
                                        title:  data.title,
                                        text: data.message ,
                                        buttonsStyling: false,
                                        confirmButtonClass: "btn btn-success",
                                        type: data.type,
                                        });

                                   }else{
                                   actualizarTablaGestor();            
                                    //toastr.info(data.mensaje);
                                    swal({
                                        title:  data.title,
                                        text: data.message ,
                                        buttonsStyling: false,
                                        confirmButtonClass: "btn btn-success",
                                        type: data.type,
                                        });

                                        function redireccion() {
                                           location.href="{{ url('/financiero/gestion-de-conceptos')}}";
                                        }

                                    setInterval(redireccion, 2000);
                                   }  
                            }
                           
                          


                        });
                    }
                });

            });
    
            $(document).on("change", "#grupo", function(event) {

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
                                $options += '<option value="' + dato.id + '">' + dato.full_name + '</option>';
                            });

                            $("#estudiante").html($options);
                            $(".selectpicker").selectpicker('refresh');  

                        }            
                    );        

            });
                    

});

</script>

@endpush

