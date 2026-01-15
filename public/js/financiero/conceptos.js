$(function () {

    let table = $('#tablaConceptos').DataTable({
        processing: true,
        serverSide: true,
        ajax: window.routesConceptos.datatable,
        columns: [
            { data: 'id' },
            { data: 'nombre' },
            { data: 'tipo' },
            { data: 'requiere_matricula' },
            { data: 'estado' },
            { data: 'acciones', orderable: false, searchable: false }
        ]
    });

    // ELIMINAR
    $(document).on('click', '.btn-eliminar', function () {
        let id = $(this).data('id');
        let url = window.routesConceptos.eliminar.replace(':id', id);

        if (!confirm('¿Desea eliminar este concepto?')) return;

        $.ajax({
            url: url,
            type: 'DELETE',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function () {
                table.ajax.reload();
            }
        });
    });

});
