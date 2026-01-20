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

    $(document).on('click', '.btn-eliminar', function () {

        let id = $(this).data('id');
        let url = window.routesConceptos.eliminar.replace(':id', id);

        swal({
            title: "¿Está seguro?",
            text: "Este concepto será eliminado",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "Cancelar",
            closeOnConfirm: false
        }, function (confirmado) {

            if (!confirmado) return;

            $.ajax({
                url: url,
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {

                    swal(
                        "Eliminado",
                        response.message,
                        "success"
                    );

                    $('#tablaConceptos').DataTable().ajax.reload();
                },
                error: function () {
                    swal(
                        "Error",
                        "No se pudo eliminar el concepto",
                        "error"
                    );
                }
            });
        });
    });

    $(document).on('click', '#btnNuevoItem', function () {
        console.log('CLICK OK')
        $('#modalItems').modal('show');
    });

    $('#parametro_tipo').change(function(){
        if(!this.value) return;

        $.get(`/parametros/${this.value}/detalles`, function(r){
            let html='';
            r.forEach(i=>{
                html+=`<option value="${i.i_pk_id}">${i.vc_nombre}</option>`;
            });
            $('#parametro_detalles').html(html);
        });
    });

    $('#guardarItems').click(function(){
        $.post(window.routesConceptos.asignarItems, 
        $('#form-asignar-items').serialize(), 
        function(){
            $('#modalItems').modal('hide');
            location.reload();
        });
    });

});
