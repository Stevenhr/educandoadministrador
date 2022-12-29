<div class="row">
    <div class="col-md-4">
        <div class="form-group form-md-line-input has-info"> 
            <label for="fecha_ini">Fecha Inicio (*)</label> 
            <span class="help-block"></span>
            {!!Form::date('fecha_ini', null,[
                'class'=>'form-control',
                'id'=>'fecha_ini', 
                'required'=>'true', 
                'placeholder'=>'Seleccione la fecha de inicio'
            ])!!}
        </div>                        
    </div>

    <div class="col-md-4">
        <div class="form-group form-md-line-input has-info"> 
            <label for="fecha_fin">Fecha Fin (*)</label> 
            <span class="help-block"></span>
            {!!Form::date('fecha_fin', null,[
                'class'=>'form-control',
                'id'=>'fecha_fin', 
                'required'=>'true', 
                'placeholder'=>'Seleccione la fecha de fin'
            ])!!}
        </div>                        
    </div>

    <div class="col-md-4">
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon"> 
                <label for="i_tipo">Tipo de Pago (*)</label>
                <span class="help-block"></span>
                <i class="fa fa-cube" aria-hidden="true"></i>
                {!!Form::select('i_tipo',$tipo_pago,null,[
                    'class'=>'selectpicker form-control',
                    'data-live-search'=>'true',
                    'id'=>'i_tipo', 
                    'title'=>'Seleccione el Tipo de Pago.',                               
                    'data-live-search'=>'true',
                    'required'=>'required',    
                ])!!}
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 form-group form-md-line-input has-info">
        <div class="form-actions noborder">
            {{ Form::button('Buscar', [
                'class' => 'btn btn-block blue', 
                'id' => 'busqueda_cierre']) }}
        </div>
    </div>
</div>   




