<div class="tabbable-custom nav-justified">
    <ul class="nav nav-tabs nav-justified">
        <li class="active">
            <a href="#tab_0" data-toggle="tab"> Mis asignaturas </a>
        </li>
        @foreach($grupo->asignaturas as $key => $asignatura)
        <li>
            <a href="#tab_{{$asignatura->i_pk_id}}" class="grupo-asignaturas-notas" data-asign="{{$asignatura->i_pk_id}}" data-grupo="{{$grupo->i_pk_id}}" data-toggle="tab"> {{$asignatura->vc_nombre}} </a>
        </li>
        @endforeach
    </ul>
    <div class="tab-content">
            <div class="tab-pane active" id="tab_0">
                <p> LISTADO DE NOTAS </p>
                <p> El docente podrá ver en este espacio el listado de notas ingresadas durante el actual periodo. </p>
            </div>
        @foreach($grupo->asignaturas as $asignatura)
            <div class="tab-pane" id="tab_{{$asignatura->i_pk_id}}">
                <p>  {{$asignatura->vc_nombre}} </p>
                <p> Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut aliquip ex ea commodo consequat. Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie
                    consequat. Ut wisi enim ad minim veniam, quis nostrud exerci tation. </p>
                <p>
                    <a class="btn green" href="ui_tabs_accordions_navs.html#tab_1_1_2" target="_blank"> Activate this tab via URL </a>
                </p>
                <table class="stripe row-border order-column compact" width="100%" cellspacing="0" id='tablaNotas{{$asignatura->i_pk_id}}'>
                </table>
            </div>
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
                                        "data": data.datos
                                    });
                                }
                                

                                


                        }
                    });
            });


});

</script>

@endpush
