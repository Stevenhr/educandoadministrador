<div class="card">
    <div class="card-body">
        
        @if($modo === 'editar' && !empty($conceptoEditar))
            {!! Form::model($conceptoEditar, [
                'route' => ['conceptos.update', $conceptoEditar->id],
                'method' => 'PUT'
            ]) !!}
        @else
            {!! Form::open(['route' => 'conceptos.store']) !!}
        @endif

        <div class="row">

            <div class="col-md-4 mb-3">
                {!! Form::label('nombre', 'Nombre del concepto') !!}
                {!! Form::text('nombre', null, [
                    'class' => 'form-control',
                    'required'
                ]) !!}
            </div>

            <div class="col-md-4 mb-3">
                {!! Form::label('tipo', 'Tipo de cobro') !!}
                {!! Form::select('tipo', [
                    'unico'     => 'Único',
                    'mensual' => 'Periódico',
                    'variable'  => 'Variable'
                ], null, [
                    'class' => 'form-control',
                    'placeholder' => 'Seleccione',
                    'required'
                ]) !!}
            </div>

            <div class="col-md-4 mb-3">
                {!! Form::label('requiere_matricula', '¿Requiere matrícula?') !!}
                {!! Form::select('requiere_matricula', [
                    1 => 'Sí',
                    0 => 'No'
                ], null, [
                    'class' => 'form-control',
                    'required'
                ]) !!}
            </div>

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
                {{ $modo === 'editar' ? 'Actualizar' : 'Guardar' }}
            </button>

            @if($modo === 'editar')
                <a href="{{ route('conceptos.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
            @endif
        </div>

        {!! Form::close() !!}
    </div>
</div>
