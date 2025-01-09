<div class="row">
    <div class="col-md-2"></div>
    <div class="col-md-4">
        <div class="form-group form-md-line-input has-info"> 
            <label for="form_control_2">Vigencia (*)</label> 
            <span class="help-block"></span>
            {!!Form::select('vigencia',$years,null,[
                'class'=>'selectpicker form-control',
                'id'=>'vigencia', 
                'title'=>'Seleccione vigencia',                               
                'required'=>'true',
            ])!!}
        </div>                 
    </div>

    <div class="col-md-4">
        <div class="form-group form-md-line-input has-info"> 
            <label for="grado">Grado (*)</label>
            {!!Form::select('grado',$grados,null,[
                'class'=>'selectpicker form-control',
                'data-live-search'=>'true',
                'id'=>'grado', 
                'title'=>'Seleccione un grado',                               
                'data-live-search'=>'true',
                'required'=>'true',
            ])!!}
        </div>                   
    </div>

</div>

<div class="row">
    <div class="col-md-6 form-group form-md-line-input has-info">
        <div class="form-actions noborder">
            {{ Form::button('Buscar', [
                'class' => 'btn btn-block blue', 
                'id' => 'busqueda_cartera']) }}
                
        </div>
    </div>
    <div class="col-md-6 form-group form-md-line-input has-info">
        <div class="form-actions noborder">
                {{ Form::button('Generar Reporte xls anual', ['type' => 'submit', 'class' => 'btn btn-block purple'] )  }}
        </div>
    </div>
</div>   




