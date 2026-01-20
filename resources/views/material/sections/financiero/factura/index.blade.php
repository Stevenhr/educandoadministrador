@extends('material.layouts.dashboard')


@push('styles')
<!-- Datatables Styles -->
    <link href="{{ asset('assets/global/plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css') }}" rel="stylesheet" type="text/css" />
<!-- Modal Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal-bs3patch.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal.css') }}" rel="stylesheet" type="text/css" />
<!-- SweetAlert Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.css') }}" rel="stylesheet" type="text/css" />
<!-- Toaster Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-toastr/toastr.min.css') }}" rel="stylesheet" type="text/css" />
<!-- BEGIN PAGE LEVEL PLUGINS -->
    <link href="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css') }}" rel="stylesheet" type="text/css" />
<!-- END PAGE LEVEL PLUGINS -->
    <link href="{{ asset('assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css">
<!-- END PAGE icheck -->
    <link href="{{ asset('assets/global/plugins/icheck/skins/all.css') }}" rel="stylesheet" type="text/css" />

@endpush

@section('page-title', 'Gestión de Facturación')
@php
    use App\Modulos\Estado\Estado;
@endphp

@section('page-description', 'gestor de facturación')

@section('content')
    <div class="content" id="main" class="row" data-url="servicio" ></div>
    <div class="col-xs-12">
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'BUSCADOR ESTUDIANTE'])
        <div class="row">
            @include('material.sections.financiero.form.buscador')
        </div>
        @endcomponent
    </div>


    <div class="col-xs-12" id="div-gestor-factura" style="display:none">
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-user', 'title' => 'GESTOR FACTURACIÓN'])
        <div class="row">
            @include('material.sections.financiero.form.Gestor-factura')
        </div>
        @endcomponent
    </div>
   
        {{-- Modal visualizador busqueda--}}

        @component('themes.bootstrap.components.modal-large', 
            [
                'id' => 'modal-busqueda',
                'title' => 'Visualización Búsqueda',
                'class'=>'modalParametro',
                'icon'=>'icon-settings font-green-haze',
                'width'=>'90',
            ])
            @slot('body')  
                {{ Form::open(['role' => 'form','id' => 'form-crear-parametro', 'class'=> 'm-portlet', 'method' => 'POST' , 'url' => route('parametro.store')]) }}                         
                    @include('material.sections.financiero.form.tbl_busqueda')
                {{ Form::close() }}  
            @endslot 
            @slot('footer')

            @endslot 
        @endcomponent 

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
    <script src="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.min.js') }}" type="text/javascript"></script>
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
<!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js') }}" type="text/javascript"></script>
<!-- END PAGE LEVEL PLUGINS -->
    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/locales/bootstrap-datepicker.es.min.js') }}" type="text/javascript"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
    

    <script src="{{ asset('assets/global/plugins/icheck/icheck.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/form-icheck.min.js') }}" type="text/javascript"></script>

    
@endpush


@push('functions')
<script>
jQuery(document).ready(function () {
        vURL = $('#main').data('url');
        $('.datepicker').datepicker();

        $(".datepickerY").datepicker({
            format: "yyyy",
            viewMode: "years", 
            minViewMode: "years"
        });
        
        vector_datos = new Array();
        
        let tabla_p =   $('#tbl_busqueda').DataTable({
            
            "destroy": true,
            buttons: [
                'copy', 'csv', 'excel', 'pdf'
            ],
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
                
            });

        $('#busqueda-estudiante').submit(function(e) {

            e.preventDefault();
            var formData = new FormData(this);
            $('#div-gestor-factura').hide();
            $.ajax({
                url: vURL+'/busquedaEstudiante',
                method: 'post',
                data: formData,
                processData: false,
                contentType: false
            }).done(function (data) {

                if (data){
                    tabla_p.clear().draw();
                    $.each(data, function(i, registro) {
                            
                            tabla_arm = '<tr id="' + registro.id + '">' +
                                            '<td><b>' + registro.id + '</b></td>' +
                                            '<td>' + registro.full_name + '</td>' +
                                            '<td>' + registro.i_cedula + '</td>' +
                                            '<td><b>' + registro.codigo + '<b></td>' +
                                            '<td>' +registro.grado + '</td>' +
                                            '<td>' +registro.doc_estudiante + '</td>' +
                                            '<td>' +registro.estudiante + '</td>' +
                                            '<td><a href="#" class="btn btn-xs purple"  style="width: 100%;    margin-top: 5px;" data-rel="' + registro.id + '"  data-nombre="' + registro.full_name + '" data-identificacion="' + registro.i_cedula + '" data-estudiante="' + registro.estudiante  + '"  data-identificacionest="' + registro.doc_estudiante + '"  data-i_grado="' + registro.i_grado + '" data-grado="' + registro.grado + '"data-codigo="' + registro.codigo + '" data-id_matricula="' + registro.id_matricula + '" data-vigencia="' + registro.vigencia + '"data-funcion="Seleccionar"><span class="glyphicon glyphicon-check" aria-hidden="true" ></span> Seleccionar</a></td>'+
                                        '</tr>';

                            var tr = $(tabla_arm);
                            tabla_p.row.add(tr).draw(false);
                        });

                    $('#modal-busqueda').modal('show');
                }
                else{
                    swal("Error!", "Imagen no se cargo con éxito!", "error")
                }
            }).fail(function () {
                swal("Error!", "Error en la carga, intente con otra imagen", "error")
            });

        });

        $('#tbl_busqueda').delegate('a[data-funcion="Seleccionar"]', 'click', function(e) {
            var id_estudiante = $(this).data('rel');
            var nombre_acudiente = $(this).data('nombre');
            var identificacion = $(this).data('identificacion');

            var nombre_estudiante = $(this).data('estudiante');
            var identificacionest = $(this).data('identificacionest');
            var grado = $(this).data('grado');
            var i_grado = $(this).data('i_grado');
            var codigo = $(this).data('codigo');
            var id_matricula = $(this).data('id_matricula');
            var vigencia = $(this).data('vigencia');

            //var id_plan_accion = $(this).data('accion');
            $('#ttl_nombre').text(nombre_acudiente);
            $('#ttl_identificacion').text(identificacion);
            $('#ttl_grado').text(grado);
            $('#ttl_codigo').text(codigo);
            $('#id_matricula').val(id_matricula);
            $('#id_grado_fact').val(i_grado);
            $('#i_vigencia_fact').val(vigencia);
            $('#ttl_nombre_estudiante').text(nombre_estudiante);
            $('#ttl_identificacion_estudiante').text(identificacionest);
            
            actualizarTablas(id_matricula,i_grado,vigencia);
            
            $('#modal-busqueda').modal('hide');
            $('#div-gestor-factura').show();
            return false;
        });

        let tbl_conceptos_estudiante =   $('#tbl_conceptos_estudiante').DataTable({
            dom: 'Bfrtip',
            scrollX: true,
            scrollY: 500,
            scrollCollapse: true,
            "destroy": true,
            "paging": false,
            buttons: [
                'copy', 'csv', 'excel', 'pdf'
            ],
            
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
                
                "footerCallback": function(row, data, start, end, display) {
                    var api = this.api(),
                        data;

                    // Remove the formatting to get integer data for summation
                    var intVal = function(i) {
                        return typeof i === 'string' ?
                            i.replace(/[\$,]/g, '') * 1 :
                            typeof i === 'number' ?
                            i : 0;
                    };

                    
                    total2 = api
                        .column(2)
                        .data()
                        .reduce(function(a, b) {

                            return intVal(a) + intVal(b);
                        }, 0);

                    // Total over this page


                    pageTotal2 = api
                        .column(2, { filter: 'applied' })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    $(api.column(2).footer()).html(
                       '<b>TOTAL: <br>$' + number_format(total2) + '</b>'
                    );


                    total2 = api
                        .column(3)
                        .data()
                        .reduce(function(a, b) {

                            return intVal(a) + intVal(b);
                        }, 0);

                    // Total over this page


                    pageTotal2 = api
                        .column(3, { filter: 'applied' })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    $(api.column(3).footer()).html(
                       '<b>TOTAL: <br>$' + number_format(total2) + '</b>'
                    );
                }
                
            });


            let tbl_conceptos_estudiante_otros =   $('#tbl_conceptos_estudiante_otros').DataTable({
            responsive: false,
            "destroy": true,
            "paging": false,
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
                
                "footerCallback": function(row, data, start, end, display) {
                    var api = this.api(),
                        data;

                    // Remove the formatting to get integer data for summation
                    var intVal = function(i) {
                        return typeof i === 'string' ?
                            i.replace(/[\$,]/g, '') * 1 :
                            typeof i === 'number' ?
                            i : 0;
                    };


                    total2 = api
                        .column(4)
                        .data()
                        .reduce(function(a, b) {

                            return intVal(a) + intVal(b);
                        }, 0);

                    // Total over this page


                    pageTotal2 = api
                        .column(4, { filter: 'applied' })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    $(api.column(4).footer()).html(
                       '<b>TOTAL: <br>$' + number_format(total2) + '</b>'
                    );
                }
                
            });


        let tbl_facturas_estudiante =   $('#tbl_facturas_estudiante').DataTable({
            dom: 'Bfrtip',
            scrollX: true,
            scrollY: 500,
            scrollCollapse: true,
            "destroy": true,
            "paging": false,
            buttons: [
                'copy', 'csv', 'excel', 'pdf'
            ],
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
                
                "footerCallback": function(row, data, start, end, display) {
                    var api = this.api(),
                        data;

                    // Remove the formatting to get integer data for summation
                    var intVal = function(i) {
                        return typeof i === 'string' ?
                            i.replace(/[\$,]/g, '') * 1 :
                            typeof i === 'number' ?
                            i : 0;
                    };


                    total2 = api
                        .column(3)
                        .data()
                        .reduce(function(a, b) {

                            return intVal(a) + intVal(b);
                        }, 0);

                    // Total over this page


                    pageTotal2 = api
                        .column(3, { filter: 'applied' })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    $(api.column(3).footer()).html(
                       '<b>TOTAL: <br>$' + number_format(total2) + '</b>'
                    );
                }
                
                
            });

            $('.ver_facturacion').click(function(e){

                e.preventDefault();

                var id_matricula = $("#id_matricula").val();
                var html;
                valorGlobal=0;
                var validateForm = $('#form-crear-facturacion');
                validateForm[0].reset();
                $('#dt_fecha').attr('readonly', false);
                $('#i_tipo_pago').attr('disabled', false);
                $('#registros_items').html("");
                $('#datos_items').val('');
                vector_datos.shift();
                $("#selectpicker").selectpicker('refresh');

                $.post(
                vURL+'/datosFacturas',
                {id_matricula},
                function(data){
                    
                        if (data){

                            // console.log(data);

                                $.each(data.dataConceptosContantes, function(index, dato) {
                                    var disabl ='';
                                    if(dato.estado!=''){
                                        disabl ='';
                                    }

                                    html += '<option '+disabl+'  value="' + dato.i_pk_id + '"  fechaCobro="' + dato.d_fecha_cobro + '"  valor="' + dato.i_valor + '" valordes="' + dato.i_valor_descuento + '" diasdes="' + dato.i_dias_descuento + '">' + dato.vc_concepto + '</option>';
                                });

                                
                                $.each(data.dataConceptosOtros, function(index, dato) {
                                    var disabl ='';
                                    if(dato.estado!=''){
                                        disabl ='disabled';
                                    }

                                    html += '<option '+disabl+'  value="' + dato.i_pk_id + '"   fechaCobro="' + dato.d_fecha_cobro + '"  valor="' + dato.i_valor + '" valordes="' + dato.i_valor_descuento + '" diasdes="' + dato.i_dias_descuento + '">' + dato.vc_concepto + '</option>';
                                });

                            

                            $("#i_conceptos").html(html);
                            $("#i_conceptos_1").html(html);
                            $("#i_conceptos_2").html(html);
                            $("#i_conceptos_3").html(html);
                            $(".selectpicker").selectpicker('refresh');

                            $('#modal-facturacion').modal('show');

                        }
                        else{
                            swal("Error!", "Datos no encontrados!", "error")
                        }
                    
                    }
                );
                
                    

            });
    

            let valorGlobal= 0;
            let valor_agregado = [];

            // $("#i_conceptos").on("changed.bs.select", function(e, clickedIndex, isSelected, oldValue) {
                    
            //             let id, fecha, valor, valorDescu, dias;
            //             id = e.target.options[clickedIndex].getAttribute("value");
            //             fecha = e.target.options[clickedIndex].getAttribute("fechaCobro");
            //             valor = e.target.options[clickedIndex].getAttribute("valor");
            //             valorDescu = e.target.options[clickedIndex].getAttribute("valordes");
            //             dias = parseInt(e.target.options[clickedIndex].getAttribute("diasdes"));
                        
            //             var datearray = fecha.split("-");
            //             var fecha1 = new Date(parseInt(datearray[0]), parseInt(datearray[1]-1), parseInt(datearray[2]));
            //             fecha1.setDate(fecha1.getDate() + dias);
            //             var hoy = new Date();


            //         if(e.target.options[clickedIndex].selected){

            //             if(hoy>fecha1){
            //                 valorGlobal+=parseFloat(valor);
            //                 valor_agregado.push({id:id, valor: valor});
            //             }else{
            //                 valorGlobal+=parseFloat(valorDescu);
            //                 valor_agregado.push({id:id, valor: valorDescu});
            //             }
            //             $('#i_valor').val(valorGlobal);
            //             $('#valorGlobal').text(number_format(valorGlobal));
                        
            //             $('#i_valor_agregado').val(JSON.stringify(valor_agregado)); //store array

			//         }else{
                        

            //             if(hoy>fecha1){
            //                 valorGlobal-=parseFloat(valor);
            //             }else{
            //                 valorGlobal-=parseFloat(valorDescu);
            //             }

            //             let valor_agregado_copia = valor_agregado;
            //             valor_agregado=[];
            //             valor_agregado_copia.forEach(element => {
                            
            //                 if(element.id != id)
            //                 valor_agregado.push(element);

            //             });

            //             $('#i_valor_agregado').val(JSON.stringify(valor_agregado)); 


            //             $('#i_valor').val(valorGlobal);
            //             $('#valorGlobal').text(number_format(valorGlobal));
            //         }

                
            // });

            $(document).on("change", "#i_modo", function(e) {
                const idProducto = $("#i_conceptos").val();
                const idModo = $(this).val();
                $.ajax({

                    url: '{{ route('get_valor_producto') }}',
                    type: 'POST',
                    data: {'idProducto':idProducto, 'idModo':idModo},
                    dataType: "json",
                    success: function (resp) {
                        if (idModo == 2663 || idModo == 2664) {
                            $('#i_valor').attr('readonly', 'readonly');
                        }
                        if(resp == false){
                            $('#i_valor').attr('readonly', false);
                        }
                        $('#i_valor').val(number_format(resp));
                    }

                });
            });

            $(document).on("change", "#i_modo_1", function(e) {

                const idProducto = $("#i_conceptos_1").val();
                const idModo = $(this).val();
                $.ajax({

                    url: '{{ route('get_valor_producto') }}',
                    type: 'POST',
                    data: {'idProducto':idProducto, 'idModo':idModo},
                    dataType: "json",
                    success: function (resp) {
                        if (idModo === 2663 || idModo === 2664) {
                            $('#i_valor_1').attr('disabled', 'disabled');
                        }
                        if(resp == false){
                            $('#i_valor_1').attr('readonly', false);
                        }
                        $('#i_valor_1').val(number_format(resp));
                    }

                });
            });

            $(document).on("change", "#i_modo_2", function(e) {

                const idProducto = $("#i_conceptos_2").val();
                const idModo = $(this).val();
                $.ajax({

                    url: '{{ route('get_valor_producto') }}',
                    type: 'POST',
                    data: {'idProducto':idProducto, 'idModo':idModo},
                    dataType: "json",
                    success: function (resp) {
                        if (idModo === 2663 || idModo === 2664) {
                            $('#i_valor_2').attr('disabled', 'disabled');
                        }
                        if(resp == false){
                            $('#i_valor_2').attr('readonly', false);
                        }
                        $('#i_valor_2').val(number_format(resp));
                    }

                });
            });

            $(document).on("change", "#i_modo_3", function(e) {

                const idProducto = $("#i_conceptos_3").val();
                const idModo = $(this).val();
                $.ajax({

                    url: '{{ route('get_valor_producto') }}',
                    type: 'POST',
                    data: {'idProducto':idProducto, 'idModo':idModo},
                    dataType: "json",
                    success: function (resp) {
                        if (idModo === 2663 || idModo === 2664) {
                            $('#i_valor_3').attr('disabled', 'disabled');
                        }
                        if(resp == false){
                            $('#i_valor_3').attr('readonly', false);
                        }
                        $('#i_valor_3').val(number_format(resp));
                    }

                });
            });

            function convert(current_datetime){                
                let formatted_date = current_datetime.getFullYear() + "-" + current_datetime.getMonth() + "-" + current_datetime.getDate();
                return formatted_date;
            }


            $('#form-crear-facturacion').submit(function(e) {

                e.preventDefault();
                var formData = new FormData(this);
                var id_matricula = formData.get('id_matricula'); 
                var id_grado_fact = formData.get('id_grado_fact'); 
                var i_vigencia_fact = formData.get('i_vigencia_fact'); 
                
                if ($('#dt_fecha_1').val() != "") {
                    if ($('#i_conceptos_1').val() == "" ||  $('#i_modo_1').val() == "" ||  $('#i_valor_1').val() == "" ||  $('#i_tipo_pago_1').val() == "") {
                        $('#modal-facturacion').modal('hide');
                        swal("Error Campos vacios!");
                        return false
                    }
                }

                if ($('#dt_fecha_2').val() != "") {
                    if ($('#i_conceptos_2').val() == "" ||  $('#i_modo_2').val() == "" ||  $('#i_valor_2').val() == "" ||  $('#i_tipo_pago_2').val() == "") {
                        $('#modal-facturacion').modal('hide');
                        swal("Error Campos vacios!");
                        return false
                    }
                }

                if ($('#dt_fecha_3').val() != "") {
                    if ($('#i_conceptos_3').val() == "" ||  $('#i_modo_3').val() == "" ||  $('#i_valor_3').val() == "" ||  $('#i_tipo_pago_3').val() == "") {
                        $('#modal-facturacion').modal('hide');
                        swal("Error Campos vacios!");
                        return false
                    }
                }

                // console.log(id_grado_fact);

                $.ajax({
                    url: vURL+'/crearFactura',
                    method: 'post',
                    data: formData,
                    processData: false,
                    contentType: false
                }).done(function (data) {
                    
                    if (data){
                 
                            actualizarTablas(id_matricula,id_grado_fact,i_vigencia_fact);

                            swal("Buen trabajo!", "Factura generada con exito!", "success")
                            $('#modal-facturacion').modal('hide');
                            var validateForm = $('#form-crear-facturacion');
                            validateForm[0].reset();
                            $("#selectpicker").selectpicker('refresh');
                    }
                    else{
                        swal("Error!", "Error en la carga, intente de nuevo, o comuníquese con soporte!", "error")
                    }
                }).fail(function () {
                    swal("Error!", "Error en la carga, intente de nuevo, o comuníquese con soporte", "error")
                });

                

            });

            

            function number_format(amount, decimals) {

                amount += ''; // por si pasan un numero en vez de un string
                amount = parseFloat(amount.replace(/[^0-9\.]/g, '')); // elimino cualquier cosa que no sea numero o punto

                decimals = decimals || 0; // por si la variable no fue fue pasada

                // si no es un numero o es igual a cero retorno el mismo cero
                if (isNaN(amount) || amount === 0)
                    return parseFloat(0).toFixed(decimals);

                // si es mayor o menor que cero retorno el valor formateado como numero
                amount = '' + amount.toFixed(decimals);

                var amount_parts = amount.split('.'),
                    regexp = /(\d+)(\d{3})/;

                while (regexp.test(amount_parts[0]))
                    amount_parts[0] = amount_parts[0].replace(regexp, '$1' + ',' + '$2');

                return amount_parts.join('.');
            }


            function actualizarTablas(id_matricula,i_grado,vigencia){


                $.post(
                    vURL+'/datosFinancieroMatricula',
                    {id_matricula,i_grado,vigencia},
                    function(data){
                        
                        if (data){
                            tbl_conceptos_estudiante.clear().draw();
                            $.each(data.dataConceptosContantes, function(i, dataConcepto) {
                                    
                                    tabla_arm = '<tr id="' + dataConcepto.i_pk_id + '">' +
                                                    '<td class="text-center">' + (i+1) + '</td>' +
                                                    '<td><div  class="campoArea"><b>' + dataConcepto.vc_concepto + '</b></div></td>' +
                                                    '<td class="text-center">' + number_format(dataConcepto.i_valor) + '</td>' +
                                                    '<td class="text-center">' + number_format(dataConcepto.i_valor_descuento) + '</td>' +
                                                    //'<td class="text-center"> ' + number_format(dataConcepto.valor_aplicado) + '</td>' +
                                                    '<td class="text-center">' + dataConcepto.i_dias_descuento + '</td>' +
                                                    '<td class="text-center font-purple-studio"><div  class="campoArea">' + dataConcepto.id_factura + '</div></td>' +
                                                    //'<td class="text-center">' + dataConcepto.estado_pago + '</td>' +
                                                '</tr>';

                                    var tr = $(tabla_arm);
                                    tbl_conceptos_estudiante.row.add(tr).draw(false);
                            });


                            tbl_conceptos_estudiante_otros.clear().draw();
                            $.each(data.dataConceptosOtros, function(i, dataConcepto) {
                                    
                                    tabla_arm = '<tr id="' + dataConcepto.i_pk_id + '">' +
                                                    '<td class="text-center">' + (i+1) + '</td>' +
                                                    '<td><div  class="campoArea"><b>' + dataConcepto.vc_concepto + '</b></div></td>' +
                                                    '<td class="text-center">' + number_format(dataConcepto.i_valor) + '</td>' +
                                                    '<td class="text-center">' + number_format(dataConcepto.i_valor_descuento) + '</td>' +
                                                    '<td class="text-center">' + number_format(dataConcepto.i_valor_descuento) + '</td>' +
                                                    '<td class="text-center">' + dataConcepto.i_dias_descuento + '</td>' +
                                                    '<td class="text-center font-purple-studio"><b>' + dataConcepto.id_factura + '</b></td>' +
                                                    '<td class="text-center">' + dataConcepto.estado_pago + '</td>' +
                                                    
                                                '</tr>';

                                    var tr = $(tabla_arm);
                                    tbl_conceptos_estudiante_otros.row.add(tr).draw(false);
                            });
                            

                            tbl_facturas_estudiante.clear().draw();
                            $.each(data.dataFacturas, function(i, dataFactura) {
                                $.each(dataFactura.conceptospagos, function(j, concepto){
                                    // console.log(dataFactura)
                                    tabla_arm = '<tr id="' + dataFactura.i_pk_id + '">' +
                                                    '<td class="text-center">' + (i+1) + '</td>' +
                                                    '<td class="text-center font-purple-studio"><b>' + dataFactura.i_pk_id + '</b></td>' +
                                                    '<td><div class="campoArea"><b>' + concepto.vc_concepto + '</b></div></td>' +
                                                    '<td class="text-center">' + dataFactura.tt_fecha + '</td>' +
                                                    '<td class="text-center">' + number_format(dataFactura.valor) + '</td>' +
                                                    '<td class="text-center">' + dataFactura.tipo + '</td>' +
                                                    '<td class="text-center">' + dataFactura.modo + '</td>' +
                                                    '<td class="text-center">' + dataFactura.observacion + '</td>' +
                                                    '<td class="text-center">' + dataFactura.estado + '</td>' +
                                                    '<td class="text-center">' + dataFactura.btonDescarga + '</td>' +
                                                    '<td class="text-center">' + dataFactura.btonEliminar + '</td>' +
                                                    '<td class="text-center">' + dataFactura.user + '</td>' +
                                                '</tr>';

                                    var tr = $(tabla_arm);
                                    tbl_facturas_estudiante.row.add(tr).draw(false);
                                });
                            });

                        }
                        else{
                            swal("Error!", "Imagen no se cargo con éxito!", "error")
                        }
                    
                    }
                );
            }


            $('#tbl_facturas_estudiante').delegate('a[data-funcion="estado"]', 'click', function(e) {

                var id_factura = $(this).data('id');
                var grado =$(this).data('grado');
                var matricula =$(this).data('matricula');
                var vigencia =  $(this).data('vigencia');
                
                    swal({
                        title: "Estas seguro?",
                        text: "Vas a cambiar de estado a aprobado esta factura con ID "+ id_factura +"!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonClass: "btn-warning",
                        confirmButtonText: "Si, Cambiar!",
                        closeOnConfirm: false
                    },
                    function(){

                        $.ajax({
                            url: vURL+'/cambiar-estado-facturacion/'+id_factura,
                            method: 'get',
                            processData: false,
                            contentType: false
                        }).done(function (data) {

                            if (data){
                                    
                                    actualizarTablas(matricula,grado,vigencia);
                                    swal("Cambiado!", "El estado fue cambiado con éxito.", "success");
                            }
                          
                        }).fail(function () {
                            swal("Error!", "Error en el cambio.", "error")
                        });

                        
                    });
                return false;
            });


    $('#tbl_facturas_estudiante').delegate('a[data-funcion="eliminar"]', 'click', function(e) {

            var id_factura = $(this).data('id');
            var grado =$(this).data('grado');
            var matricula =$(this).data('matricula');
            var vigencia =  $(this).data('vigencia');

                swal({
                    title: "Estas seguro?",
                    text: "Vas a eliminar la factura con ID "+ id_factura +"!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Si, Eliminar!",
                    closeOnConfirm: false
                },
                function(){

                    $.ajax({
                        url: vURL+'/eliminar-facturacion/'+id_factura,
                        method: 'get',
                        processData: false,
                        contentType: false
                    }).done(function (data) {

                        if (data){
                                
                                actualizarTablas(matricula,grado,vigencia);
                                swal("Eliminado!", "Factura eliminada con éxito.", "success");
                        }
                    
                    }).fail(function () {
                        swal("Error!", "Error en el cambio.", "error")
                    });

                    
                });
            return false;
    });


    $('#btn_agregar_item').on('click', function(e){
            
        var fecha = $('input[name="dt_fecha"]').val();
        var producto = $('select[name="i_conceptos"]').find(':selected').val();
        var productoTexto = $('select[name="i_conceptos"]').find(':selected').text();
        var modo = $('select[name="i_modo"]').find(':selected').val();
        var modoTexto = $('select[name="i_modo"]').find(':selected').text()
        var valor = $('input[name="i_valor"]').val();
        var tipo_pago = $('select[name="i_tipo_pago"]').find(':selected').val();
        var tipo_pagoTexto = $('select[name="i_tipo_pago"]').find(':selected').text();
        
        if(producto!="" && modo!="" && tipo_pago!=""){
            vector_datos.push({"fecha": fecha, "producto":producto, "textProducto":productoTexto, "modo": modo, "textModo":modoTexto, "valor":valor, "tipo_pago": tipo_pago, "textTipo":tipo_pagoTexto});
        }
        
        var html = '';
        if(vector_datos.length > 0)
        {
            var num=1;
            $.each(vector_datos, function(i, e){
                html += '<tr class="warning"><th scope="row" class="text-center">'+num+'</th>'+
                    '<td>'+e['textProducto']+'</td>'+
                    '<td>'+e['textModo']+'</td>'+
                    '<td>'+e['valor']+'</td>'+
                    '<td>'+e['textTipo']+'</td>'+
                    '<td class="text-center"><button type="button" data-rel="'+i+'" data-funcion="eliminar" class="eliminar_dato"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button></td></tr>';
                num++;
            });
        }
        $('#registros_items').html(html);

        var datos_acti = JSON.stringify(vector_datos);
        $('input[name="datos_items"]').val(datos_acti);
        limpiarCampos();
        return false;
    });

    $('#tbl_items_factura').delegate('button[data-funcion="eliminar"]','click',function (e) {
            var id = $(this).data('rel');
            vector_datos.splice(id, 1);

            var html = '';
           if(vector_datos.length > 0)
            {
                var num=1;
                $.each(vector_datos, function(i, e){
                    html += '<tr class="warning"><th scope="row" class="text-center">'+num+'</th>'+
                        '<td>'+e['textProducto']+'</td>'+
                        '<td>'+e['textModo']+'</td>'+
                        '<td>'+e['valor']+'</td>'+
                        '<td>'+e['textTipo']+'</td>'+
                        '<td class="text-center"><button type="button" data-rel="'+i+'" data-funcion="eliminar" class="eliminar_dato_actividad"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button></td></tr>';
                    num++;
                });
            }
            $('#registros_items').html(html);

            var datos_acti = JSON.stringify(vector_datos);
            $('input[name="datos_items"]').val(datos_acti);

    });

    function limpiarCampos(){

        $('#dt_fecha').attr('readonly', true);
        $("#i_conceptos").val('default');
        $("#i_modo").val('default');
        $("#i_valor").val('');
        $('#i_valor').attr('readonly', false);
        $('#i_tipo_pago').attr('disabled', 'disabled');
        $(".selectpicker").selectpicker('refresh');

    }
        

});
</script>
@endpush