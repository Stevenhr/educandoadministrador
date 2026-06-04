

@section('styles')
<style>
    .nav-tabs.tabs-left {
        background: linear-gradient(135deg, #ffffff, #f2f2f2); /* Degradado elegante */
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 15px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Sombra sutil */
        max-height: 500px;
        overflow-y: auto;
    }

    .nav-tabs .nav-link {
        color: #444;
        padding: 12px 15px;
        border-radius: 5px;
        transition: all 0.3s ease-in-out;
        font-weight: 500;
    }

    .nav-tabs .nav-link:hover {
        background: linear-gradient(135deg, #007bff, #0056b3); /* Efecto de hover con degradado */
        color: #fff;
        text-decoration: none;
    }

    .nav-tabs .nav-link.active {
        background: linear-gradient(135deg, #0056b3, #003f88); /* Fondo activo más oscuro */
        color: #fff;
        font-weight: bold;
    }

    .nav-tabs .nav-item {
        margin-bottom: 8px;
    }

    .nav-tabs .nav-link i {
        margin-right: 8px;
    }

    /* Fondo general del contenedor */
    .nav-container {
        background: linear-gradient(to bottom, #e6e9f0, #eef1f5); /* Fondo suave general */
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15); /* Sombra alrededor */
    }
</style>
@endsection

<div class="nav-container">
<div class="col-md-3 col-sm-3 col-xs-3">
    <ul class="nav nav-tabs tabs-left nav-stacked">
        <li class="nav-item active">
            <a href="#tab_0" class="nav-link active" data-toggle="tab">
                <b>Mis asignaturas</b>
            </a>
        </li>

        @php
        use App\Modulos\Configuracion\Configuracion;
        @endphp

        @foreach($grupo->asignaturas->where('i_vigencia', Configuracion::VIGENCIA_ACTUAL_NEW) as $key => $asignatura)
            @if($docente && $asignatura->pivot->i_fk_id_docente == $docente)
                <li class="nav-item ">
                    <a href="#tab_{{$asignatura->i_pk_id}}_{{$periodo->i_pk_id}}" 
                       class="nav-link grupo-asignaturas-notas-{{$periodo->i_pk_id}} item-actualzar" 
                       data-periodo="{{$periodo->i_pk_id}}" 
                       data-modulo="{{$modulo->i_pk_id}}" 
                       data-asign="{{$asignatura->i_pk_id}}" 
                       data-grupo="{{$grupo->i_pk_id}}" 
                       style="color: {{$asignatura->vc_color}};" 
                       data-toggle="tab">
                       <i class="fa fa-book"></i> {{$asignatura->vc_nombre}}
                    </a>
                </li>
            @endif

            @if($estudiante)
                <li class="nav-item">
                    <a href="#tab_{{$asignatura->i_pk_id}}_{{$periodo->i_pk_id}}" 
                       class="nav-link grupo-asignaturas-notas-{{$periodo->i_pk_id}}" 
                       data-periodo="{{$periodo->i_pk_id}}" 
                       data-asign="{{$asignatura->i_pk_id}}" 
                       data-grupo="{{$grupo->i_pk_id}}" 
                       data-estudiante="{{$estudiante}}" 
                       style="color: {{$asignatura->vc_color}};" 
                       data-toggle="tab">
                       <i class="fa fa-graduation-cap"></i> {{$asignatura->vc_nombre}}
                    </a>
                </li>
            @endif
        @endforeach
    </ul>
</div>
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
                
                <div id="convencionTablaTrabajo_{{$asignatura->i_pk_id}}_{{$periodo->i_pk_id}}"></div>

                
                <table class="table cell-border compact stripe" width="100%"  id='tablaNotas{{$asignatura->i_pk_id}}_{{$periodo->i_pk_id}}'>
                </table>

                @if($asignatura->pivot->i_fk_id_docente==$docente)
                <div class="text-center" >
                    <button id="guardar-todas-notas" class="btn btn-primary guardar-todas-notas">Guardar todas las notas</button>
                </div>
                @endif
                <b>s.c</b>=  Sin calificar.   <br><b>n.p</b> =  No presentado <br><b>n.a</b> =  No aplica
                <br><h3 class="uppercase" style="color: {{$asignatura->vc_color}};"> <b>CONVENCIÓN </b>  </h3><br>
                
               

               
              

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
<!-- Validation Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js') }}" type="text/javascript"></script>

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

                                console.log(data.titulos);
                                console.log(data.columnas);
                                console.log(data.datos);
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

/*            $(document).on('blur','.califica_nota_sin_evidencia',function(e){ 
                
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
*/

            let notasPendientes = {}; // Almacena las notas temporalmente

            $(document).on('blur', '.califica_nota_sin_evidencia', function(e) {
                const trabajo = $(this).data('trabajo');
                const estudiante = $(this).data('estudiante');
                const calificacion = $(this).val();

                if (calificacion <= 5 && calificacion !== "") {
                    // Guardar la nota en el objeto
                    notasPendientes[`${trabajo}_${estudiante}`] = {
                        trabajo: trabajo,
                        estudiante: estudiante,
                        calificacion: calificacion
                    };
                } else {
                    $(this).val(""); // Resetear si la calificación no es válida
                }
            });

            $('.guardar-todas-notas').on('click', function() {
                if (Object.keys(notasPendientes).length === 0) {
                  
                        swal({
                            title:  "Advertencia",
                            text: "No hay notas pendientes para guardar." ,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: "warning",
                        });
                    return;
                }

                const botonGuardar = $(this);
                botonGuardar.prop('disabled', true);
                botonGuardar.html('<i class="fa fa-spinner fa-spin"></i> Guardando...');
/*
                $.ajax({
                        url: '{{ route('guardar_notas_bulk') }}',
                        type: 'POST',
                        data: {'notas': Object.values(notasPendientes)},
                        dataType: "json",
                        success: function (data) {
                                console.log(data);
                        }
                    
                });
*/        
                fetch('{{ route('guardar_notas_bulk') }}', {
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    method: 'POST',
                    body: JSON.stringify({ notas: Object.values(notasPendientes) })
                })
                
                .then((response) => {
                    return response.ok ? response.json() : Promise.reject(response);
                })
                .then(function(data) {
                    // Manejar la respuesta del servidor
                    swal("Éxito", "Todas las notas se han guardado correctamente.", "success");
                    notasPendientes = {}; // Limpiar las notas pendientes
                    
                    const activeLink = document.querySelector('a.item-actualzar[aria-expanded="true"]');

                    // Verificar si existe el elemento y disparar el clic
                    if (activeLink) {
                        activeLink.click();
                    }
                })
                .catch(function(error) {
                    swal("Error!", "Error de conexión de internet: " + error, "error");
                })
                .finally(function() {
                    // Restaurar el estado del botón
                    botonGuardar.prop('disabled', false);
                    botonGuardar.html('Guardar todas las notas');
                });
                
            });


});

</script>

@endpush
