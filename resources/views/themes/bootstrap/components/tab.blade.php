<div class="tabbable-custom nav-justified">
    <ul class="nav nav-tabs nav-justified">
        <li class="active">
            <a href="#tab_0" data-toggle="tab"> Mis asignaturas </a>
        </li>
        @foreach($grupo->asignaturas as $key => $asignatura)
            @if($asignatura->pivot->i_fk_id_docente==$docente)
            <li>
                <a href="#tab_{{$asignatura->i_pk_id}}" class="grupo-asignaturas-notas" data-asign="{{$asignatura->i_pk_id}}" data-grupo="{{$grupo->i_pk_id}}" style="color: {{$asignatura->vc_color}};" data-toggle="tab"> {{$asignatura->vc_nombre}} </a>
            </li>
            @endif
        @endforeach
    </ul>
    <div class="tab-content">
            <div class="tab-pane active" id="tab_0">
                <p> LISTADO DE NOTAS </p>
                <p> El docente podrá ver en este espacio el listado de notas ingresadas durante el actual periodo. </p>
            </div>
        @foreach($grupo->asignaturas as $asignatura)
            @if($asignatura->pivot->i_fk_id_docente==$docente)
            <div class="tab-pane" id="tab_{{$asignatura->i_pk_id}}">
                <br><h3 class="uppercase" style="color: {{$asignatura->vc_color}};"> <b>LISTADO DE NOTAS </b>  {{$asignatura->vc_nombre}} </h3><br><br>
                <div id="loading{{$asignatura->i_pk_id}}"></div>
                <table class="cell-border stripe"  width="100%"  id='tablaNotas{{$asignatura->i_pk_id}}'>
                </table>

                <br><h3 class="uppercase" style="color: {{$asignatura->vc_color}};"> <b>CONVENCIÓN </b>  </h3><br>
                
                <ul>
                @if($asignatura)
                @foreach($asignatura->trabajos->where('i_fk_id_grupo',$grupo->i_pk_id) as $trabajoaAsig)
                    <li> <b>{{$trabajoaAsig->i_pk_id}}</b> {{$trabajoaAsig->vc_tarea}} : {{$trabajoaAsig->tx_observacion}}</li>
                @endforeach
                @endif
                </ul>
              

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
            $(document).on('click','.grupo-asignaturas-notas',function(e){ 
                
                var asignatura = $(this).data('asign');
                var grupo = $(this).data('grupo');
                $('#loading'+asignatura).html('<div class="loader">Loading...</div>');

                var nota = $(this).data('nota');
                    $.ajax({
                        url: '{{ route('mostrar_notas_asignatura') }}',
                        type: 'POST',
                        data: {'asignatura':asignatura, 'grupo':grupo},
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
                               

                                if ( $.fn.dataTable.isDataTable( '#tablaNotas'+asignatura ) ) {
                                    tablaDatos = $('#tablaNotas'+asignatura).DataTable();
                                }
                                else {
                                    let tablaDatos = $('#tablaNotas'+asignatura).DataTable({
                                        "pageLength": "25",
                                        "columns": data.columnas,
                                        "columnDefs": data.titulos,
                                        "data": data.datos,
                                        "paging": false
                                    });
                                }

                                $('#loading'+asignatura).html('');
                                

                                


                        }
                    });
            });


});

</script>

@endpush
