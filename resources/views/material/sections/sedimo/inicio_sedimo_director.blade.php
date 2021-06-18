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

@section('page-title', 'Sedimo')

@section('content')
<div class="col-md-12">
  @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Filtros de busqueda', 'color' => 'green'])
             <div class="row">
            <div class="col-md-12">
                <div class="tabbable-line">
                    <ul class="nav nav-tabs ">
                        <li class="active">
                            <a href="#tab_filtro" data-toggle="tab"> Filtros </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab_filtro">

                          {{ Form::open(['role' => 'form','id' => 'buscar', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}           
                          @include('material.sections.sedimo.form.form_filtro_director_grupo')
                            {{ Form::close() }}

                                
                        </div>
                    </div>

                </div>
            </div>
        </div>
           

</div>
   
@endcomponent
<div class="col-xs-12" id="tabla">

    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Resultados busqueda', 'color' => 'green'])    
    
    <div class="clearfix">
            <div class="col-md-12">
                <br><br>
                <div class="tabbable-custom">

                    <div class="tab-content">
                        <br><br>
                
                        <div class="tab-pane active" id="tab_tabla_registro">
                                <div class="row">
                                    
                                    <div class="col-xs-12 col-md-12 ">

                                        <table class="stripe row-border order-column compact table-bordered responsive" width="100%" cellspacing="0" id='tablaSedimo'>
                                        <thead>
                                            <tr>
                                         

                                            <th>Fecha</th>
                                            <th>Estudiante</th>
                                            <th>Calificacion(Imagen/Nota)</th>
                                            <th>Observacion Docente</th>
                                            <th>Nota</th>
                                            <th>Estado visualizacion acudiente</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                            
                                             <th>Fecha</th>
                                            <th>Estudiante</th>
                                            <th>Calificacion Imagen / Nota</th>
                                            <th>Observacion Docente</th>
                                            <th>Nota</th>
                                            <th>Estado visualizacion acudiente</th>
                                            </tr>
                                        </tfoot>

                                
                                        </table>
                                    </div>
                                </div>
                        </div>

                    </div>

                </div>

            </div>
        </div> 



       
    @endcomponent



    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-forumbee', 'title' => 'Guardar calificaciones'])

            
        <div class="row">

            <div class="col-md-6 col-md-offset-3">
                {{ Form::open(['class' => 'horizontal-form', 'id' => 'form_guardar_calificaciones', 'method' => 'POST'  ]) }}
                    {!! csrf_field() !!}       
                        <input type="hidden" name="estudiantes" id="estudiantes" value="0">
                        <input type="hidden" name="calificaciones" id="calificaciones" value="0">
                        <input type="hidden" name="idGrupo" id="idGrupo" value="0">
                        <input type="hidden" name="fecha_calificacion" id="fecha_calificacion" value="0">
                        <!--<input type="hidden" name="id_modulo" id="id_modulo" value="0">-->
                        <input type="hidden" name="observaciones" id="observaciones" value="0">

                        <div class="form-actions text-center">
                            {{ Form::submit('Guardar calificaciones', ['class' => 'btn green', 'id' => 'btn_submit_2']) }}
                        </div>
                        {{ Form::close() }}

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
  

    $('#tabla').hide(250);
     $('#buscar').on('submit', function (e) {
                e.preventDefault();
                  var idGrupo=$("#grupo").val();
                  var fecha=$("#fecha").val();
                  //var modulo=$("#modulo").val();   
                  $("#idGrupo").val(idGrupo);
                  $("#fecha_calificacion").val(fecha);
                  //$("#id_modulo").val(modulo);
                  actualizarTablaSedimo(idGrupo ,fecha);
                  $('#tabla').show(250);
                
        });



       function actualizarTablaSedimo(grupo , fecha) {
          var idGrupo=grupo;
          var fecha=fecha;
          //var modulo=modulo   

                $('#tablaSedimo').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: false,
                    "paging": false,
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
                        "url": '{{ route('sedimo_estudiantes_grupo') }}',
                        "type": 'POST',
                        "data": {'idGrupo': idGrupo ,'fecha': fecha}
                    },
                    columns: [
                        {data: 'fecha', name: 'fecha'},
                        {data: 'estudiante', name: 'estudiante'},
                        {data: 'calificacion', name: 'calificacion'},
                        {data: 'observacionDocente', name: 'observacionDocente'},
                        {data: 'nota', name: 'nota'},
                        {data: 'firmado', name: 'firmado'},


                 
                        
                    ],
                });
            }

             $('#form_guardar_calificaciones').on('submit', function (e) {
                
                e.preventDefault();
                valor_checkbox();
                var formData = new FormData(document.getElementById('form_guardar_calificaciones'));
                $.ajax({
                    url: '{{ route('guardar_calificacion_estudiante') }}',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    dataType: "json",
                    success: function (data) {
                        console.log(data);
                          swal({
                            title:  data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                            });

                            if(data.type ==='error'){
                                return  false;
                            }else{
                                actualizarTablaSedimo($("#idGrupo").val() , $("#fecha_calificacion").val());
                            }

                    }
                });

            });


             valor_checkbox();

            function valor_checkbox() {
                 var calificaciones = [];
                 var observaciones= [];
                 var estudiantes= [];
                 $('input[type=checkbox]:checked').each(function() {
                        console.log($(this).val());
                            if($(this).val()!= 'on'){
                                  var arrayDeCadenas = $(this).val().split('_');
                                    calificaciones.push($(this).val());
                                    var idEstudiantes=arrayDeCadenas[1].split('/');
                                   estudiantes.push(idEstudiantes[0]);
                            }
                  
                    });

                    $("#calificaciones").val(calificaciones);
                    var unique = estudiantes.filter( onlyUnique ); 
                    $("#estudiantes").val(unique);
                    
                    

                    unique.forEach(element => 
                    observaciones.push($("#o"+element).val().replace(/,/g, " ") +'#*'+element));
                    $("#observaciones").val(observaciones);


            }

            
            function onlyUnique(value, index, self) { 
                 return self.indexOf(value) === index;
            }



});

    </script>
@endpush