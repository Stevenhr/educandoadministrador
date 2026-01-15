<div class="card">
    <div class="card-body">

        {{-- @if($modo === 'editar')
            {!! Form::model($concepto, [
                'route' => ['conceptos.update', $concepto->id],
                'method' => 'PUT'
            ]) !!}
        @else
            {!! Form::open(['route' => 'conceptos.store']) !!}
        @endif --}}

        <div class="row">

            {{-- NOMBRE --}}
            <div class="col-md-4 mb-3">
                {!! Form::label('nombre', 'Nombre del concepto') !!}
                {!! Form::text('nombre', null, [
                    'class' => 'form-control',
                    'required'
                ]) !!}
            </div>

            {{-- TIPO --}}
            <div class="col-md-4 mb-3">
                {!! Form::label('tipo', 'Tipo de cobro') !!}
                {!! Form::select('tipo', [
                    'unico' => 'Único',
                    'periodico' => 'Periódico',
                    'variable' => 'Variable'
                ], null, [
                    'class' => 'form-control',
                    'required'
                ]) !!}
            </div>

            {{-- REQUIERE MATRÍCULA --}}
            <div class="col-md-4 mb-3">
                {!! Form::label('requiere_matricula', '¿Requiere matrícula?') !!}
                {!! Form::select('requiere_matricula', [
                    1 => 'Sí',
                    0 => 'No'
                ], null, [
                    'class' => 'form-control'
                ]) !!}
            </div>

            {{-- DESCRIPCIÓN --}}
            <div class="col-md-12 mb-3">
                {!! Form::label('descripcion', 'Descripción') !!}
                {!! Form::textarea('descripcion', null, [
                    'class' => 'form-control',
                    'rows' => 2
                ]) !!}
            </div>

        </div>

        <div class="text-end">
            <button class="btn btn-primary">
                {{'Guardar'}}
            </button>
        </div>

        {!! Form::close() !!}
    </div>
</div>
