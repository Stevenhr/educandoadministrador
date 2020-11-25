jQuery(document).ready(function() {
    var URL = $('#main_registro').data('url');
    var URL_techo = $('#main_techo').data('url');

    var rows_selected = [];

    $(".pmd-select2").select2({
        width: null,
        placeholder: "Seleccionar",
    });

    $('.counter-up').counterUp({
        delay: 10,
        time: 1000
    });

    function formatCurrency(input) {
        var num = input.value.replace(/\./g, '');
        if (!isNaN(num)) {
            num = num.toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g, '$1.');
            num = num.split('').reverse().join('').replace(/^[\.]/, '');
            input.value = num;
        } else {
            input.value = input.value.replace(/[^\d\.]*/g, '');
        }
    }

    $('input[name="bg_couta"]').on('keyup', function(e) {
        formatCurrency(this);
    });

    $('#tbl_aprob_registro_presu tfoot th').each(function() {
        var title = $(this).text();
        if (title != "Menu" && title != "N°") {
            $(this).html('<input type="text" placeholder="Buscar"/>');
        }
    });

    var t = $('#tbl_aprob_registro_presu').DataTable({
        dom: 'Bfrtip',
        scrollX: true,
        scrollCollapse: true,
        paging: true,
        columnDefs: [
            { width: 10, targets: 0 }
        ],
        buttons: [
            'copy', 'csv', 'excel', 'pdf'
        ],
        pageLength: 10,
        columnDefs: [{
            targets: 0,
            searchable: false,
            orderable: false,
            width: '1%',
            className: 'dt-body-center',
            render: function(data, type, row) {
                return '<input type="checkbox" class="icheck" data-checkbox="icheckbox_flat-grey" name="aproba_check" >';
            }
        }],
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

        }
    });

    t.columns().every(function() {
        var that = this;
        $('input', this.footer()).on('keyup change', function() {
            if (that.search() !== this.value) {
                that
                    .search(this.value)
                    .draw();
            }
        });
    });

    $('#example-select-all').on('click', function() {
        // Check/uncheck all checkboxes in the table
        var rows = t.rows({ 'search': 'applied' }).nodes();

        $('input[type="checkbox"]', rows).prop('checked', this.checked).change();

    });


    $('#tbl_aprob_registro_presu tbody').on('change', 'input[type="checkbox"]', function(e) {
        var $row = $(this).closest('tr');

        // Get row data
        var data = t.row($row).data();

        // Get row ID
        var rowId = $row.data('row');
        
        // Determine whether row ID is in the list of selected row IDs 
        var index = $.inArray(rowId, rows_selected);

        // If checkbox is checked and row ID is not in list of selected row IDs
        if (this.checked && index === -1) {
            rows_selected.push(rowId);
            // Otherwise, if checkbox is not checked and row ID is in list of selected row IDs
        } else if (!this.checked && index !== -1) {
            rows_selected.splice(index, 1);
        }

        if (this.checked) {
            $row.addClass('selected');
        } else {
            $row.removeClass('selected');
        }

        $('#form-registro-concepto input[name="paas"]').val(rows_selected.join());
        // Prevent click event from propagating to parent
        e.stopPropagation();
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

    $("#form-registro-concepto input[type=button]").click(function() {

        var num_check = $('#form-registro-concepto input[name="paas"]').val();
        var estado = $('#i_estado_aprobacion_registrar').val();
        var observacion = $('#tx_observacion_estado_aprobacion').val();
        var i_tipo_persona = $('#i_tipo_persona').val();
        var i_grado_busc = $('#i_grado_busc').val();
        var i_vigencia_busc = $('#i_vigencia_busc').val();
        var botonEnviar = document.getElementById('btn_env_subd');

        if (!num_check) {
            swal({
                title: "ERROR",
                text: "No se ha realizado ningún check en la tabla de matrícula para la asignación de un estado.",
                buttonsStyling: false,
                confirmButtonClass: "btn btn-success",
                type: "error",
            });
            return false;
        }


        if (estado == "" || observacion == "") {
            swal({
                title: "ERROR",
                text: "Campos vacios: Estado y observacion obligatorio.",
                buttonsStyling: false,
                confirmButtonClass: "btn btn-success",
                type: "error",
            });
            return false;
        }
        botonEnviar.disabled = true;
        botonEnviar.value = 'Espere por favor...';
        $.post(
            URL_techo + '/service/registrarAprobacion', { paas: num_check, tx_observacion_estado_aprobacion: observacion, i_estado_aprobacion_registrar: estado, i_tipo_persona: i_tipo_persona, i_vigencia_busc, i_grado_busc },
            function(data) {
              
                if (data) {
                    if (data.proceso.mensaje) {

                        swal({
                            title: "Error",
                            text: data.proceso.mensaje,
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-warning",
                            type: "warning",
                        });
                        botonEnviar.value = 'Enviar';
                        botonEnviar.disabled = false;
                        return false;
                    }

                    var text = '';
                    var color = '';
                    var color2 = '';
                    switch (estado) {
                        case '5':
                            text = "-Aprobado";
                            color = "badge-success";
                            color2 = "#bbf4f9";
                            break;
                        case '3':
                            text = "-Devuelto"
                            color = "badge-warning";
                            color2 = "#f7e8aa";
                            break;
                        case '4':
                            text = "-Cancelado";
                            color = "badge-danger";
                            color2 = "#f1c6c9";
                            break;
                        default:
                            break;
                    }
                    var tipo_persona = i_tipo_persona.split(',');
                    
                    num_check.split(',').forEach(element => {
                        document.getElementById('tr_' + element).style.background = color2;
                        console.log(tipo_persona);
                        /*if (tipo_persona.includes('1')) {
                            $('#label_5_' + element).removeClass('badge-danger badge-success badge-warning');
                            $('#label_5_' + element).text(text);
                            $('#label_5_' + element).addClass(color);
                            $('#mjs_estado_5_' + element).text(data.mensaje_aprobacion);
                        }

                        if (tipo_persona.includes('1')) {
                            $('#label_4_' + element).removeClass('badge-danger badge-success badge-warning');
                            $('#label_4_' + element).text(text);
                            $('#label_4_' + element).addClass(color);
                            $('#mjs_estado_4_' + element).text(data.mensaje_aprobacion);
                        }

                        if (tipo_persona.includes('1')) {
                            $('#label_3_' + element).removeClass('badge-danger badge-success badge-warning');
                            $('#label_3_' + element).text(text);
                            $('#label_3_' + element).addClass(color);
                            $('#mjs_estado_3_' + element).text(data.mensaje_aprobacion);
                        }

                        if (tipo_persona.includes('1')) {
                            $('#label_2_' + element).removeClass('badge-danger badge-success badge-warning');
                            $('#label_2_' + element).text(text);
                            $('#label_2_' + element).addClass(color);
                            $('#mjs_estado_2_' + element).text(data.mensaje_aprobacion);
                        }
*/
                        if (tipo_persona.includes('1')) {
                            $('#label_1_' + element).removeClass('badge-danger badge-success badge-warning');
                            $('#label_1_' + element).text(text);
                            $('#label_1_' + element).addClass(color);
                            $('#mjs_estado_1_' + element).text(data.mensaje_aprobacion);
                        }
                        document.querySelector('.icheck:checked') !== null;

                        const cbs = document.querySelectorAll('input[name="aproba_check"]');
                        cbs.forEach((cb) => {
                            if (!cb.disabled)
                                cb.checked = false;

                        });
                        $('#form-registro-concepto input[name="paas"]').val("");
                        rows_selected = [];

                        swal({
                            title: "Bien",
                            text: "Cambios realizados con exito.",
                            buttonsStyling: false,
                            confirmButtonClass: "btn btn-success",
                            type: "success",
                        });
                        botonEnviar.value = 'Enviar';
                        botonEnviar.disabled = false;
                        return false;

                    });
                }
            }, 'json');


    });

    var validateMessages = {};
    var validateForm = $('#form-registro-concepto');
    var validateRules = {
        'i_estado_aprobacion': { required: true }
    };
    FormValidationMd.init(validateForm, validateRules, validateMessages, false);

    var validateMessages2 = {};
    var validateForm2 = $('#form-buscar');
    var validateRules2 = {
        'i_rubro': { required: true }
    };
    FormValidationMd.init(validateForm2, validateRules2, validateMessages2, false);

});