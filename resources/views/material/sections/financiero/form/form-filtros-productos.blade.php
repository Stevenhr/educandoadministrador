<div class="row">
    <br><br>
    <div class="col-md-2"></div>

    <div class="col-md-4">
        <div class="form-group form-md-line-input has-success"> 
            <label for="vigencia">Vigencia (*)</label> 
            {!!Form::select('vigencia',$vigencia,null,[
                'class'=>'selectpicker form-control',
                'data-live-search'=>'true',
                'id'=>'vigencia', 
                'title'=>'Seleccione vigencia',                               
                'required'=>'true',
            ])!!}

        </div>                        
    </div>

    <div class="col-md-4">
        <div class="form-group form-md-line-input has-success"> 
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
    <div class="col-md-12 form-group form-md-line-input has-success">
        <div class="form-actions noborder">
            {{ Form::button('Buscar', [
                'class' => 'btn btn-block green', 
                'id' => 'busqueda_productos']) }}
        </div>
    </div>
</div>   




