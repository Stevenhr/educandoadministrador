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
<!-- Select2 Style -->
    <link href="{{ asset('assets/global/plugins/select2material/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/select2material/css/select2-bootstrap.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/select2material/css/pmd-select2.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Bootstrap Select CSS -->
    <link href="{{ asset('assets/global/plugins/bootstrap-select/css/bootstrap-select.min.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('content')
@component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-cogs', 'title' => 'Gestión de Concepto, Items y Valores'])

<div class="row">
<div class="col-md-12">

    <div class="row mb-4">
      <div class="col-md-12">
        <div class="alert alert-info">
          <strong>Concepto:</strong> {{ $concepto->nombre }} |
          <strong>Código:</strong> {{ $concepto->codigo }} |
          <strong>Estado:</strong> 
          <span class="label label-{{ $concepto->activo  ? 'success' : 'danger' }}">
            {{ $concepto->activo  ? 'Activo' : 'Inactivo' }}
          </span>
        </div>
      </div>
    </div>
    
    <ul class="nav nav-tabs nav-justified nav-tabs-bordered">
        <li class="active">
            <a href="#items" data-toggle="tab">
                <i class="fa fa-cubes"></i> Items
            </a>
        </li>
        <li>
            <a href="#valores" data-toggle="tab">
                <i class="fa fa-money"></i> Valores
            </a>
        </li>
    </ul>

    <div class="tab-content">

        <div class="tab-pane active" id="items">
            <br>
            <button class="btn btn-primary" id="btnNuevoItem">
                <i class="fa fa-plus"></i> Nuevo Item
            </button>

            <table class="table table-bordered table-hover mt-3" id="tablaItems">
                <thead>
                    <tr>
                        <th>Ítem</th>
                        {{-- <th>Tipo de parámetro</th> --}}
                        <th width="120">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($concepto->items as $item)
                        <tr>
                            <td>{{ $item->vc_parametro_detalle }}</td>
                            {{-- <td>{{ $item->parametro->vc_parametro ?? '-' }}</td> --}}
                            <td>
                                <button class="btn btn-xs btn-danger btn-eliminar-item"
                                        data-id="{{ $item->i_pk_id }}">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>

        <div class="tab-pane" id="valores">
            <br>
            <button class="btn btn-success" id="btnNuevoValor">
                <i class="fa fa-plus"></i> Nuevo Valor
            </button>

            <table class="table table-striped table-bordered mt-3">
                <thead>
                <tr>
                    <th>Item</th>
                    <th>Vigencia</th>
                    <th>Talla</th>
                    <th>Grado</th>
                    <th>Valor</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                @foreach($concepto->valores as $valor)
                    <tr>
                        <td>{{ $valor->item->nombre }}</td>
                        <td>{{ $valor->vigencia }}</td>
                        <td>{{ $valor->talla ?? 'Todas' }}</td>
                        <td>{{ $valor->grado ?? 'Todos' }}</td>
                        <td>$ {{ number_format($valor->valor,0,',','.') }}</td>
                        <td width="120">
                            <button class="btn btn-xs btn-warning"><i class="fa fa-edit"></i></button>
                            <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>
</div>

@endcomponent

  @component('themes.bootstrap.components.modal-large', 
  [
      'id' => 'modalItems',
      'title' => 'Asignar Ítems al Concepto',
      'class'=>'modal-xl',
      'icon'=>'icon-settings font-green-haze',
  ])
  
@slot('body')

    {{ Form::open([
        'role' => 'form',
        'id' => 'form-asignar-items',
        'method' => 'POST'
    ]) }}

    <div class="row">
        <div class="col-md-12">
            <div class="portlet light bordered">
                <div class="portlet-title">
                    <div class="caption">
                        <i class="fa fa-filter font-green-haze"></i>
                        <span class="caption-subject bold">Tipo de parámetro</span>
                    </div>
                </div>
                <div class="portlet-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group form-md-line-input">
                                <label for="parametro_tipo">
                                    Seleccione el tipo de ítem a asignar
                                </label>

                                {!! Form::select(
                                    'parametro_tipo',
                                    $parametros,
                                    null,
                                    [
                                        'class'=>'form-control selectpicker',
                                        'data-live-search'=>'true',
                                        'id'=>'parametro_tipo',
                                        'required',
                                        'title' => 'Seleccione un tipo'
                                    ]
                                ) !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="portlet light bordered">
                <div class="portlet-title">
                    <div class="caption">
                        <i class="fa fa-list font-blue"></i>
                        <span class="caption-subject bold">Ítems disponibles</span>
                    </div>
                </div>
                <div class="portlet-body">

                    <p class="text-muted">
                        Seleccione uno o varios ítems para asociarlos al concepto.
                    </p>

                    <div class="form-group">
                        {!! Form::select(
                            'parametro_detalle_ids[]',
                            [],
                            null,
                            [
                                'id' => 'parametro_detalles',
                                'class' => 'form-control selectpicker',
                                'multiple' => true,
                                'data-live-search' => 'true',
                                'data-actions-box' => 'true',
                                'data-select-all-text' => 'Todos',
                                'data-deselect-all-text' => 'Ninguno',
                                'title' => 'Seleccione ítems'
                            ]
                        ) !!}
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 text-right">
            <hr>
            <button type="button" class="btn btn-default" data-dismiss="modal">
                <i class="fa fa-times"></i> Cancelar
            </button>
            <button type="button" id="guardarItems" class="btn btn-success">
                <i class="fa fa-save"></i> Guardar
            </button>
        </div>
    </div>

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
    <script src="{{ asset('assets/global/plugins/select2/js/i18n/es.js') }}" type="text/javascript"></script>
<!-- DatePicker --> 
    <script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
<!-- Bootstrap Select JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-select/js/bootstrap-select.min.js') }}" type="text/javascript">
    </script>
@endpush

@push('functions')
<script>

window.routesConceptos = {
    guardarItems: "{{ route('conceptos.items.store', $concepto->id) }}"
};

$(document).ready(function () {

    $('.selectpicker').selectpicker();

    recargarTablaItems();

    $(document).on('click', '#btnNuevoItem', function () {
        $('#modalItems').modal('show');
    });

    $(document).on('shown.bs.modal', '#modalItems', function () {
        $('#parametro_tipo').selectpicker('refresh');
        $('#parametro_detalles').selectpicker('refresh');
    });

    $(document).on('change', '#parametro_tipo', function () {

        let tipo = $(this).val();
        let $detalles = $('#parametro_detalles');

        $detalles.empty();

        if (!tipo) {
            $detalles.selectpicker('refresh');
            return;
        }

        $.get(`/concepto/parametros/${tipo}/items`, function (data) {

            $detalles.empty();

            Object.entries(data).forEach(([id, nombre]) => {
                $detalles.append(`<option value="${id}">${nombre}</option>`);
            });

            $detalles.selectpicker('refresh');

        });
    });

    $(document).on('click', '#guardarItems', function () {

        let conceptoId = "{{ $concepto->id }}";
        let items = $('#parametro_detalles').val();

        if (!items || items.length === 0) {
            swal("Atención", "Debe seleccionar al menos un ítem", "warning");
            return;
        }

        $.ajax({
            url: window.routesConceptos.guardarItems,
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                parametro_detalle_ids: items
            },
            success: function (response) {

                swal({
                    title: "Éxito",
                    text: response.message,
                    type: "success",
                    timer: 2000,
                    showConfirmButton: false
                });

                $('#modalItems').modal('hide');

                recargarTablaItems();
            },
            error: function () {
                swal("Error", "No se pudo guardar la información", "error");
            }
        });
    });

    function recargarTablaItems() {

        let conceptoId = "{{ $concepto->id }}";

        $.get(`/concepto/conceptos/${conceptoId}/itemsListar`, function (items) {

            let tbody = '';

            items.forEach(item => {
                tbody += `
                    <tr>
                        <td>${item.vc_parametro_detalle}</td>
                        <td>
                            <button class="btn btn-xs btn-danger btn-eliminar-item"
                                    data-id="${item.i_pk_id}">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            $('#tablaItems tbody').html(tbody);
        });
    }

    $(document).on('click', '.btn-eliminar-item', function () {

        let itemId = $(this).data('id');
        let conceptoId = "{{ $concepto->id }}";

        swal({
            title: "¿Eliminar?",
            text: "Este ítem dejará de estar asociado al concepto",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "Cancelar"
        }, function (isConfirm) {

            if (!isConfirm) return;

            $.ajax({
                url: `/conceptos/${conceptoId}/items/${itemId}`,
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function () {
                    swal("Eliminado", "Ítem removido correctamente", "success");
                    recargarTablaItems();
                }
            });
        });
    });


});
</script>
@endpush