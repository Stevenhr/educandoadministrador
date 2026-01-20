@extends('material.layouts.dashboard')

@push('styles')
<link href="{{ asset('assets/global/plugins/datatables/datatables.min.css') }}" rel="stylesheet"/>
<link href="{{ asset('assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css') }}" rel="stylesheet"/>
<link href="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.css') }}" rel="stylesheet"/>
<link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal-bs3patch.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal.css') }}" rel="stylesheet" type="text/css" />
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

            <table class="table table-bordered table-hover mt-3">
                <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Aplica a</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                @foreach($concepto->items as $item)
                    <tr>
                        <td>{{ $item->nombre }}</td>
                        <td>{{ $item->aplica }}</td>
                        <td width="120">
                            <button class="btn btn-xs btn-warning"><i class="fa fa-edit"></i></button>
                            <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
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

  @component('themes.bootstrap.components.modal-new', 
  [
      'id' => 'modalItems',
      'title' => 'Asignar Ítems al Concepto',
      'class'=>'modalParametro d-none',
      'icon'=>'icon-settings font-green-haze',
  ])
  @slot('body')  

    {{ Form::open([
        'role' => 'form',
        'id' => 'form-asignar-items',
        'method' => 'POST'
    ]) }}

    <div class="row">

        {{-- Tipo de parámetro --}}
        <div class="col-md-4">
            <div class="form-group form-md-line-input">
                <label for="parametro_tipo">Tipo de Parámetro</label>

                {!! Form::select(
                    'parametro_tipo',
                    $items,
                    null,
                    [
                        'class'=>'form-control selectpicker',
                        'data-live-search'=>'true',
                        'id'=>'parametro_tipo',
                        'required'
                    ]
                ) !!}
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label>Ítems</label>

                <select id="parametro_detalles"
                        name="parametro_detalle_ids[]"
                        multiple
                        class="form-control"
                        style="min-height:200px">
                </select>
            </div>
        </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <button type="button" class="btn btn-default" data-dismiss="modal">
            Cancelar
        </button>
        <button type="button" id="guardarItems" class="btn btn-success">
            Guardar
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
<script src="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
<script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modalmanager.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modal.js') }}" type="text/javascript"></script>
@endpush

@push('functions')
<script>
  $(document).ready(function () {
    $(document).on('click', '#btnNuevoItem', function () {
      $('#modalItems').modal('show');
    });
  });

</script>
@endpush