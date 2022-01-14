<div class="col-xs-12">
    <input type="hidden" class="form-control" name="id_matricula" id="id_matricula" >
    <input type="hidden" class="form-control" name="id_grado_fact" id="id_grado_fact" >
    <input type="hidden" class="form-control" name="i_vigencia_fact" id="i_vigencia_fact" >
    <input type="hidden" class="form-control" name="i_valor_agregado" id="i_valor_agregado" >
    <input type="hidden" class="form-control" name="flag_user_log" id="flag_user_log" >
</div> 

<div class="col-md-3">
    <div class="form-group form-md-line-input has-info">
        <div class="input-icon">
            <br>
            {!!Form::date('dt_fecha', null, 
            [
                'class'=>'form-control',
                'id' => 'dt_fecha',
                'required'=>'required',
                'title'=>'Fecha de factura'
            ])!!}         
            <label for="dt_fecha">1. Fecha de factura</label>
            <span class="help-block"></span> 
        </div>
    </div>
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

                <label for="i_conceptos">2. Conceptos a pagar</label>
                    <span class="help-block"></span>
                    <i class="fa fa-cog" aria-hidden="true"></i>
            </div>        
        </div>
    </div>              
</div>

<div class="col-md-3">
    <div class="form-group form-md-line-input has-info">
        <div class="input-icon">
            <br>
            {!!Form::text('i_valor', null, 
            [
                'class'=>'form-control',
                'id' => 'i_valor',
                'required'=>'required',
                'title'=>'Valor'
            ])!!}         
            <label for="dt_fecha">3. Valor de la factura</label>
            <span class="help-block"></span> 
        </div>
    </div>
</div>


<div class="col-md-12"></div>

<div class="col-md-3">
   
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::select('i_tipo_pago', 
                $tipo_pago, 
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

                <label for="i_tipo_pago">3. Tipo de pago</label>
                    <span class="help-block"></span>
                    <i class="fa fa-cog" aria-hidden="true"></i>
            </div>        
        </div>
             
</div>
<div class="col-md-6">
    <div class="form-group form-md-line-input has-info">
        <div class="input-icon">
            {!!Form::text('dt_referencia', null, ['class'=>'form-control', 'title'=>'N°. Referencia'])!!}         
            <label for="dt_referencia">4. N°. Referencia</label>
            <span class="help-block"></span>
                    
        </div>
    </div>
</div>



<div class="col-md-3">
    <div class="form-group form-md-line-input has-info">
        <div class="input-icon">

            <label for="i_fk_years">5. Estado</label>
            <span class="help-block"></span>  
            <div class="input-group">
                <div class="icheck-inline">
                    @if($select_activo)
                    <label><input type="radio" name="i_estado"  class="icheck" data-radio="iradio_square-blue" value="1"> APROBADO </label>
                    @endif

                    <label>
                        <input type="radio" name="i_estado"  checked class="icheck" data-radio="iradio_square-blue" value="0"> PENDIENTE </label>
                </div>
            </div>

              
        </div>

    </div>
</div>
<div class="col-md-12">
</div>
<div class="col-md-12">
    <div class="form-group form-md-line-input @if ($errors->has('i_fk_years')) has-error @else has-info @endif">
        <br>
        {!!Form::textarea('tx_observaciones', null, ['class'=>'form-control','rows' => 2, 'title'=>'Registre Nombre del estudiante'])!!}         
        <label for="i_fk_years">4. Observaciones</label>
        <span class="help-block"></span>     
    </div> 
</div>


<div class="col-md-12">
    <div class="form-actions text-center" style="background-color: #74a8ea;">                                            
        {{ Form::submit('Crear Factura', ['class' => 'btn  green-meadow  btn-block', 'id' => 'btn_create_factura']) }}
    </div>
</div>


