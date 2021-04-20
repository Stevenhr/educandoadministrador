<div class="col-xs-12">
    <input type="hidden" class="form-control" name="id_matricula" id="id_matricula" >
    <input type="hidden" class="form-control" name="id_grado_fact" id="id_grado_fact" >
    <input type="hidden" class="form-control" name="i_vigencia_fact" id="i_vigencia_fact" >
    <input type="hidden" class="form-control" name="i_valor" id="i_valor" >
    <input type="hidden" class="form-control" name="i_valor_agregado" id="i_valor_agregado" >
    <input type="hidden" class="form-control" name="flag_user_log" id="flag_user_log" >
</div> 

<div class="col-md-6">
    <div class="form-group form-md-line-input @if ($errors->has('i_conceptos')) has-error @else has-info @endif">
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::select('i_conceptos[]', 
                [], 
                [ 'required'],
                [
                    'id' => 'i_conceptos',
                    'class'=>'form-control selectpicker',
                    'data-live-search'=>'true',
                    'title'=>'Seleccione los conceptos.',
                    'required'=>'required',
                    'multiple'=>'multiple',
                    'multiple data-actions-box'=>'false',
                ])!!}   

                <label for="i_conceptos"> Conceptos a pagar</label>
                    <span class="help-block"></span>
                    <i class="fa fa-cog" aria-hidden="true"></i>
            </div>        
        </div>
    </div>              
</div>

<div class="col-md-3">
    <div class="form-group form-md-line-input has-info">
        <div class="input-icon">
            <label for="i_fk_years">Valor</label>
            <span class="help-block"></span> 
            <h4><b>$<label id="valorGlobal">0</label></h4></b>
        </div>
    </div>
</div>
<div class="col-md-12">
    
</div>
<div class="col-md-3">
   
    <div class="form-group form-md-line-input has-info">
        <div class="input-icon">
            {!!Form::select('i_tipo_pago', 
            $grados, 
            [ 'required'],
            [
                'id' => 'i_tipo_pago',
                'class'=>'form-control selectpicker',
                'data-live-search'=>'true',
                'title'=>'Seleccione los conceptos.',
                'required'=>'required',
                'multiple'=>'multiple',
                'multiple data-actions-box'=>'true',
            ])!!}   

            <label for="i_tipo_pago"> Tipo de pago</label>
                <span class="help-block"></span>
                <i class="fa fa-cog" aria-hidden="true"></i>
        </div>        
    </div>
         
</div>

<div class="col-md-12">
    <div class="form-actions text-center" style="background-color: #74a8ea;">                                            
        {{ Form::submit('Crear Factura', ['class' => 'btn  green-meadow  btn-block', 'id' => 'btn_create_factura']) }}
    </div>
</div>


