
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

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

@endpush


<div class="col-md-3 col-sm-3 col-xs-3">
    <ul class="nav nav-tabs tabs-left">
        <li class="active">
            <a href="#tab_0" data-toggle="tab"> <b>Mis asignaturas </b></a>
        </li>
        @php
        //dd($grupo->asignaturas->where('i_vigencia',2471));
        use App\Modulos\Configuracion\Configuracion;
        @endphp

        @foreach($grupo->asignaturas->where('i_vigencia',Configuracion::VIGENCIA_ACTUAL_NEW) as $key => $asignatura)
            @if($docente)
                @if($asignatura->pivot->i_fk_id_docente==$docente)
                <li>
                    <a href="#tab_{{$asignatura->i_pk_id}}_{{$periodo->i_pk_id}}" class="grupo-asignaturas-notas-{{$periodo->i_pk_id}}" data-periodo="{{$periodo->i_pk_id}}"  data-modulo="{{$modulo->i_pk_id}}" data-asign="{{$asignatura->i_pk_id}}" data-grupo="{{$grupo->i_pk_id}}" data-estudiante="" style="color: {{$asignatura->vc_color}};" data-toggle="tab"> {{$asignatura->vc_nombre}} </a>
                </li>
                @endif
            @endif

            @if($estudiante)
              
                <li>
                    <a href="#tab_{{$asignatura->i_pk_id}}_{{$periodo->i_pk_id}}" class="grupo-asignaturas-notas-{{$periodo->i_pk_id}}" data-periodo="{{$periodo->i_pk_id}}"  data-asign="{{$asignatura->i_pk_id}}" data-grupo="{{$grupo->i_pk_id}}" data-estudiante="{{$estudiante}}" style="color: {{$asignatura->vc_color}};" data-toggle="tab"> {{$asignatura->vc_nombre}} </a>
                </li>
               
            @endif

        @endforeach
    </ul>
</div>
<div class="col-md-9 col-sm-9 col-xs-9">
    <div class="tab-content">
             
            <div class="tab-pane active" id="tab_0">
                <p> LISTADO DE NOTAS </p>
                @if($estudiante) 
                    <p> El estudiante podrá ver en este espacio el listado de notas ingresadas durante el actual <b>{{$periodo->vc_parametro_detalle}}.</b> </p>
                @else
                    <p> El docente podrá ver en este espacio el listado de notas ingresadas durante el actual <b>{{$periodo->vc_parametro_detalle}}. </b> </p>
                @endif
            </div>
        @foreach($grupo->asignaturas as $asignatura)
            @if($asignatura->pivot->i_fk_id_docente==$docente || $estudiante>0)
            <div class="tab-pane" id="tab_{{$asignatura->i_pk_id}}_{{$periodo->i_pk_id}}">
                <br><h3 class="uppercase" style="color: {{$asignatura->vc_color}};"> <b>LISTADO DE NOTAS </b>  {{$asignatura->vc_nombre}} </h3><br><br>
                <div id="loading{{$asignatura->i_pk_id}}_{{$periodo->i_pk_id}}"></div>
                
                
                <table class="table cell-border compact stripe" width="100%"  id='tablaNotas{{$asignatura->i_pk_id}}_{{$periodo->i_pk_id}}'>
                </table>
                <b>s.c</b>=  Sin calificar.   <br><b>n.p</b> =  No presentado <br><b>n.a</b> =  No aplica
                <br><h3 class="uppercase" style="color: {{$asignatura->vc_color}};"> <b>CONVENCIÓN </b>  </h3><br>
                
               

                <div id="convencionTablaTrabajo_{{$asignatura->i_pk_id}}_{{$periodo->i_pk_id}}"></div>
              

            </div>
            
            @endif
        @endforeach
    </div>
</div>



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

    
@endpush


@push('functions')

<script> 
var vURL = null;
$(document).ready(function() {
    
            $('.datepicker').datepicker();

            let tablaDatos = null;
            $(document).on('click','.grupo-asignaturas-notas-{{$periodo->i_pk_id}}',function(e){ 
                
                var asignatura = $(this).data('asign');
                var grupo = $(this).data('grupo');
                var estudiante = $(this).data('estudiante');
                var periodo = $(this).data('periodo');
                var modulo = $(this).data('modulo');
                
                
                if ( $.fn.dataTable.isDataTable( '#tablaNotas'+asignatura+'_'+periodo) ) {
                    $('#tablaNotas'+asignatura+'_'+periodo).empty();
                    $('#tablaNotas'+asignatura+'_'+periodo).dataTable().fnClearTable(); 
                    $('#tablaNotas'+asignatura+'_'+periodo).DataTable().clear().destroy();
                   
                }
                

                $('#loading'+asignatura+'_'+periodo).html('<div class="loader">Loading...</div>');

                var nota = $(this).data('nota');
                    $.ajax({
                        url: '{{ route('mostrar_notas_asignatura') }}',
                        type: 'POST',
                        data: {'asignatura':asignatura, 'grupo':grupo, 'estudiante':estudiante, 'periodo':periodo, 'modulo':modulo},
                        dataType: "json",
                        success: function (data) {
                                
                                $('#convencionTablaTrabajo_'+asignatura+'_'+periodo).html(data.convenhtml);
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
                               

                                if ( $.fn.dataTable.isDataTable( '#tablaNotas'+asignatura+'_'+periodo ) ) {
                                    tablaDatos = $('#tablaNotas'+asignatura+'_'+periodo).DataTable();
                                }
                                else {
                                    var groupColumn = 0;
                                    let tablaDatos = $('#tablaNotas'+asignatura+'_'+periodo).DataTable({
                                        "pageLength": "50",
                                        "columns": data.columnas,
                                        "columnDefs": data.titulos,
                                        "data": data.datos,
                                        "destroy": true,
                                        "paging": false,
                                        scrollX: true,
                                        scrollY: 400,
                                        "order": [[ groupColumn, 'asc',  1, 'asc' ]]
                                    });
                                }

                                $('#loading'+asignatura+'_'+periodo).html('');
                                

                                


                        }
                    
                    });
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


});

</script>

@endpush
