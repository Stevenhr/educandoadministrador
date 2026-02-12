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

@section('page-title', 'Gestión de Horarios')




@section('content')
    <div class="col-md-12">

        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Gestión de Horarios', 'color' => 'purple'])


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
                                                {{ Form::submit('Empezar a Registrar', [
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

        <div id="asignacion">
   
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-forumbee', 'title' => 'Creación de Horario'])

        
                {{ Form::open(['class' => 'horizontal-form', 'id' => 'id_form_horario', 'method' => 'POST'  ]) }}
                <div class="row">

                    {!! Field::hidden('id', 0, ['id' => 'i_pk_id']) !!}
                    
                    {{-- <div class="col-md-3">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Hora de Inicio</label>
        
                            {!!Form::select('i_fk_id_horaIni',$horas,(isset($concepto))?$concepto->i_grado:null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_fk_id_horaIni',                                
                                'data-live-search'=>'true',
                                'required'=>'true',
                                'placeholder'=>'Seleccione Hora de Inicio'])!!}
                        </div>
                    </div> --}}

                    {{-- <div class="col-md-3">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Hora Final</label>
        
                            {!!Form::select('i_fk_id_horaFin',$horas,(isset($concepto))?$concepto->i_grado:null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_fk_id_horaFin',                                
                                'data-live-search'=>'true',
                                'required'=>'true',
                                'placeholder'=>'Seleccione Hora de Finalización'])!!}
                        </div>
                    </div> --}}
        
                    <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Day 1</label>
        
                            {!!Form::select('i_fk_id_asiLunes',$asignaturas,(isset($concepto))?$concepto->i_grado:null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_fk_id_asiLunes',                                
                                'data-live-search'=>'true',
                                'required'=>'true',
                                'placeholder'=>'Seleccione Asignatura'])!!}
                        </div>
                    </div>
        
                    <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Day 2</label>
        
                            {!!Form::select('i_fk_id_asiMartes',$asignaturas,(isset($concepto))?$concepto->i_grado:null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_fk_id_asiMartes',                                
                                'data-live-search'=>'true',
                                'required'=>'true',
                                'placeholder'=>'Seleccione Asignatura'])!!}
                        </div>
                    </div>
        
                    <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Day 3</label>
        
                            {!!Form::select('i_fk_id_asiMierco',$asignaturas,(isset($concepto))?$concepto->i_grado:null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_fk_id_asiMierco',                                
                                'data-live-search'=>'true',
                                'required'=>'true',
                                'placeholder'=>'Seleccione Asignatura'])!!}
                        </div>
                    </div>
        
                    <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Day 4</label>
        
                            {!!Form::select('i_fk_id_asiJueves',$asignaturas,(isset($concepto))?$concepto->i_grado:null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_fk_id_asiJueves',                                
                                'data-live-search'=>'true',
                                'required'=>'true',
                                'placeholder'=>'Seleccione Asignatura'])!!}
                        </div>
                    </div>
        
                    <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Day 5</label>
        
                            {!!Form::select('i_fk_id_asiViernes',$asignaturas,(isset($concepto))?$concepto->i_grado:null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_fk_id_asiViernes',                                
                                'data-live-search'=>'true',
                                'required'=>'true',
                                'placeholder'=>'Seleccione Asignatura'])!!}
                        </div>
                    </div>


                    <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Day 6</label>
        
                            {!!Form::select('i_fk_id_day6',$asignaturas,(isset($concepto))?$concepto->i_grado:null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_fk_id_asiVDay6',                                
                                'data-live-search'=>'true',
                                'required'=>'true',
                                'placeholder'=>'Seleccione Asignatura'])!!}
                        </div>
                    </div>
        
                    <div class="col-md-3 form-group form-md-line-input has-success">
                        <div class="input-icon">
                            <label for="i_estado">Estado</label>  
                            {!!Form::checkbox('i_estado',null, null,
                                ['class'=>'make-switch',
                                'data-on-color'=>'success',
                                'data-on-text'=>'Activo',
                                'data-off-color'=>'danger',
                                'data-off-text'=>'Inactivo'])!!}
                                <span class="help-block"></span>  
                        </div>
                    </div> 
        
            </div>
            
           
            <div class="row">
                
                <div class="col-md-12 form-group form-md-line-input has-success">
                    <div class="form-actions noborder">
                        {{ Form::submit('Crear', ['class' => 'btn green', 'id' => 'btn_submit_2']) }}
                    </div>
                </div>
            </div>   
        
        </div>

                    <div class="col-md-2"></div>
                    <div class="col-md-8 col-md-offset-2">
                            
                            <div class="form-body">
                                <input type="hidden" name="id_vigencia" id="id_vigencia" value="0">
                                <input type="hidden" name="id_grupo" id="id_grupo" value="0">  
                            </div>                                

                            

                    </div>
                </div>                              
                {{ Form::close() }}
                                
            @endcomponent

       </div>

           <div id="tabla">
              @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Horario de Clase', 'color' => 'green'])    

             <div class="row">
                                    
                <div class="col-xs-12 col-md-12 ">

                    <table id="tbl_gestor" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                        <tr>
                            <th class="text-center">Grupo</th>
                            {{-- <th class="text-center">Hora Inicio</th>
                            <th class="text-center">Hora Finalización</th> --}}
                            <th class="text-center">1</th>
                            <th class="text-center">2</th>
                            <th class="text-center">3</th>
                            <th class="text-center">4</th>
                            <th class="text-center">5</th>
                            <th class="text-center">6</th>
                            <th class="text-center">Eliminar</th>
                            <th class="text-center">Editar</th>
                        </tr>
                        </thead>
                        <tbody >
                    
                        </tbody>
                        <tfoot>
                        <tr>
                            <th class="text-center">Grupo</th>
                            {{-- <th class="text-center">Hora Inicio</th>
                            <th class="text-center">Hora Finalización</th> --}}
                            <th class="text-center">1</th>
                            <th class="text-center">2</th>
                            <th class="text-center">3</th>
                            <th class="text-center">4</th>
                            <th class="text-center">5</th>
                            <th class="text-center">6</th>
                            <th class="text-center">Eliminar</th>
                            <th class="text-center">Editar</th>
                        </tr>
                        </tfoot>
                    </table>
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
                    $('#tabla').show(1000);
                    $('#asignacion').show(1000);
                    actualizarTabla(idGrupo);    
                
        });

       function actualizarTabla(grupo) {
          var idGrupo=grupo;   

                $('#tbl_gestor').DataTable({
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
                        "url": '{{ route('obtener_tabla_horarios') }}',
                        "type": 'POST',
                        "data": {'idGrupo': idGrupo }
                    },
                    columns: [
                        //{data: 'i_pk_id', name: 'i_pk_id'},
                        {data: 'grupo', name: 'grupo'},
                        // {data: 'i_fk_id_horaIni', name: 'i_fk_id_horaIni'},
                        // {data: 'i_fk_id_horaFin', name: 'i_fk_id_horaFin'},
                        {data: 'i_fk_id_asiLunes', name: 'i_fk_id_asiLunes'}, 
                        {data: 'i_fk_id_asiMartes', name: 'i_fk_id_asiMartes'},
                        {data: 'i_fk_id_asiMierco', name: 'i_fk_id_asiMierco'},
                        {data: 'i_fk_id_asiJueves', name: 'i_fk_id_asiJueves'},
                        {data: 'i_fk_id_asiViernes', name: 'i_fk_id_asiViernes'},
                        {data: 'i_fk_id_asignatura_day6', name: 'i_fk_id_asiVDay6'},
                        {data: 'eliminar', name: 'eliminar', orderable: false, searchable: false},
                        {data: 'editar', name: 'editar'},
                    ],
                });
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

            
             $('#id_form_horario').on('submit', function (e) {
                e.preventDefault();
                
                var grupo =$("#grupo").val();
                var vigencia =$("#vigencia").val();
                
                $("#id_grupo").val(grupo);
                $("#id_vigencia").val(vigencia);

                var formData = new FormData(document.getElementById('id_form_horario'));
                $.ajax({
                    url: '{{ route('horarios.store') }}',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    dataType: "json",
                    success: function (data) {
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

            $('#tbl_gestor').delegate('a[data-target="#eliminar_horario"]', 'click', function (e) {
                e.preventDefault();
                let idEstado = $(this).data('gram');
                let grupo = $(this).data('grupo');
                
                swal({
                    title: "¿Seguro de eliminar esta franja de horario?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#E11414",
                    confirmButtonCancel: "#2AE114",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Eliminar"
                }, function (isConfirm) {
                    if (isConfirm) {
                        $.get(
                            "{{ url('horario/eliminarHorario') }}"+'/' + idEstado
                        ).done(function (data) {
                            swal({
                            title:  data.title,
                            text: data.message ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: data.type,
                            });
                            
                            actualizarTabla(grupo);
                        });
                    }
                });

            });

            $('#tbl_gestor').delegate('a[data-target="#editar_horario"]', 'click', function (e) {
                e.preventDefault();

                let idEstado = $(this).data('gram');
                let grupo = $(this).data('grupo');
                
                swal({
                    title: "¿Seguro de editar esta franja de horario?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#E11414",
                    confirmButtonCancel: "#2AE114",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Editar"
                }, function (isConfirm) {
                    if (isConfirm) {
                        $.get(
                            "{{ url('horario/editarHorario') }}"+'/' + idEstado
                        ).done(function (data) {

                            $('#i_pk_id').val(data.i_pk_id);

                            $('#i_fk_id_horaIni').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val(data.i_fk_id_hora_ini).trigger('change');

                            $('#i_fk_id_horaFin').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val(data.i_fk_id_hora_fin).trigger('change');

                            $('#i_fk_id_asiLunes').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val(data.i_fk_id_asignatura_lun).trigger('change');

                            $('#i_fk_id_asiMartes').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val(data.i_fk_id_asignatura_mar).trigger('change');

                            $('#i_fk_id_asiMierco').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val(data.i_fk_id_asignatura_mier).trigger('change');

                            $('#i_fk_id_asiJueves').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val(data.i_fk_id_asignatura_jue).trigger('change');

                            $('#i_fk_id_asiViernes').select2({width: null, placeholder: "Seleccionar", data: [{id: '', text: 'Seleccionar'},]}).val(data.i_fk_id_asignatura_vie).trigger('change');

                        });
                    }
                });

            });

});
</script>
@endpush