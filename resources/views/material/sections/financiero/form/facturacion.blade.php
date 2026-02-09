<div class="col-xs-12">
    <input type="hidden" class="form-control" name="id_matricula" id="id_matricula" >
    <input type="hidden" class="form-control" name="id_grado_fact" id="id_grado_fact" >
    <input type="hidden" class="form-control" name="i_vigencia_fact" id="i_vigencia_fact" >
    <input type="hidden" class="form-control" name="i_valor_agregado" id="i_valor_agregado" >
    <input type="hidden" class="form-control" name="flag_user_log" id="flag_user_log" >
    <input type="hidden" class="form-control" value="" name="datos_items" id="datos_items">
</div> 

{{-- <div class="col-md-12">
    <button type="button" data-toggle="modal" class="btn blue-madison" id="agregarItem">
        <i class="fa fa-plus-circle" aria-hidden="true"></i>
        Agregar Item
    </button> 
</div> --}}

<div class="col-md-12 row">
    <div class="col-md-2">
        <br>
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                @if($select_activo)
                    {!! Form::date('dt_fecha', $fecha_hoy, [
                        'class' => 'form-control',
                        'id' => 'dt_fecha',
                        'title' => 'Fecha de factura'
                    ]) !!}
                    <label for="dt_fecha">Fecha de factura</label>
                @else
                    <input type="hidden" name="dt_fecha" value="{{ $fecha_hoy }}">
                    <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($fecha_hoy)->format('d/m/Y') }}" readonly>
                    <label for="dt_fecha">Fecha de factura</label>
                @endif
               {{--  {!!Form::date('dt_fecha', null, 
                [
                    'class'=>'form-control',
                    'id' => 'dt_fecha',
                    'title'=>'Fecha de factura'
                ])!!}         
                <label for="dt_fecha">Fecha de factura</label>
                <span class="help-block"></span>  --}}
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group form-md-line-input @if ($errors->has('i_conceptos')) has-error @else has-info @endif">
            <div class="form-group form-md-line-input has-info">
                <div class="input-icon">
                    {!!Form::select('i_conceptos', 
                    [], [],
                    [
                        'id' => 'i_conceptos',
                        'class'=>'form-control selectpicker',
                        'data-live-search'=>'true',
                        'title'=>'Seleccione el concepto',
                        // 'multiple'=>'multiple',
                        // 'multiple data-actions-box'=>'false',
                    ])!!}   

                    <label for="i_conceptos">Concepto a pagar</label>
                        <span class="help-block"></span>
                        <i class="fa fa-cog" aria-hidden="true"></i>
                </div>        
            </div>
        </div>              
    </div>
    <div class="col-md-2">
        <br>
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::select('i_modo', 
                $modos, [],
                [
                    'id' => 'i_modo',
                    'class'=>'form-control selectpicker',
                    'data-live-search'=>'true',
                    'title'=>'Seleccione..',
                    // 'multiple'=>'multiple',
                    // 'multiple data-actions-box'=>'true',
                ])!!}   

                <label for="i_tipo_pago">Modo</label>
                    <span class="help-block"></span>
                    <i class="fa fa-cog" aria-hidden="true"></i>
            </div>        
        </div>
            
    </div>
    <div class="col-md-3">
        <br>
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::text('i_valor', null, 
                [
                    'class'=>'form-control',
                    'id' => 'i_valor',
                    'title'=>'Valor'
                ])!!}         
                <label for="i_valor">Valor</label>
                <span class="help-block"></span> 
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <br>
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::select('i_tipo_pago', 
                $tipo_pago, [],
                [
                    'id' => 'i_tipo_pago',
                    'class'=>'form-control selectpicker',
                    'data-live-search'=>'true',
                    'title'=>'Seleccione..',
                    // 'multiple'=>'multiple',
                    // 'multiple data-actions-box'=>'true',
                ])!!}   

                <label for="i_tipo_pago">Tipo de pago</label>
                    <span class="help-block"></span>
                    <i class="fa fa-cog" aria-hidden="true"></i>
            </div>        
        </div>
            
    </div>

    <div class="col-md-12">
        <div class="form-actions text-center" style="background-color: #74a8ea;">                                            
            {{ Form::button('Agregar Item', ['class' => 'btn purple btn-block', 'id' => 'btn_agregar_item']) }}
        </div>
    </div>

    <div class="col-md-12">
        <br><br>
    </div>

    <div class="col-md-12">

        <table class="table table-condensed table-bordered" id="tbl_items_factura" >
            <thead>
            <tr>
                <th>Nº</th>
                <th>Concepto o Producto</th>
                <th>Modo</th>
                <th>Valor</th>
                <th>Tipo de pago</th>
                <th>Eliminar</th>
            </tr>
            </thead>
            <tbody id="registros_items">
            </tbody>
        </table>

    </div>

</div>


{{-- <div class="col-md-12 row">
    <div class="col-md-2">
        <br>
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::date('dt_fecha_1', null, 
                [
                    'class'=>'form-control',
                    'id' => 'dt_fecha_1',
                    'title'=>'Fecha de factura'
                ])!!}         
                <label for="dt_fecha">Fecha de factura</label>
                <span class="help-block"></span> 
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group form-md-line-input @if ($errors->has('i_conceptos_1')) has-error @else has-info @endif">
            <div class="form-group form-md-line-input has-info">
                <div class="input-icon">
                    {!!Form::select('i_conceptos_1', 
                    [],[],
                    [
                        'id' => 'i_conceptos_1',
                        'class'=>'form-control selectpicker',
                        'data-live-search'=>'true',
                        'title'=>'Seleccione el concepto'
                    ])!!}   

                    <label for="i_conceptos_1">Concepto a pagar</label>
                        <span class="help-block"></span>
                        <i class="fa fa-cog" aria-hidden="true"></i>
                </div>        
            </div>
        </div>              
    </div>
    <div class="col-md-2">
        <br>
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::select('i_modo_1', 
                $modos, 
                [],
                [
                    'id' => 'i_modo_1',
                    'class'=>'form-control selectpicker',
                    'data-live-search'=>'true',
                    'title'=>'Seleccione..'
                ])!!}   

                <label for="i_modo_1">Modo</label>
                    <span class="help-block"></span>
                    <i class="fa fa-cog" aria-hidden="true"></i>
            </div>        
        </div>
            
    </div>
    <div class="col-md-3">
        <br>
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::text('i_valor_1', null, 
                [
                    'class'=>'form-control',
                    'id' => 'i_valor_1',
                    'title'=>'Valor'
                ])!!}         
                <label for="dt_fecha">Valor</label>
                <span class="help-block"></span> 
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <br>
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::select('i_tipo_pago_1', 
                $tipo_pago, 
                [],
                [
                    'id' => 'i_tipo_pago_1',
                    'class'=>'form-control selectpicker',
                    'data-live-search'=>'true',
                    'title'=>'Seleccione..',
                    // 'multiple'=>'multiple',
                    // 'multiple data-actions-box'=>'true',
                ])!!}   

                <label for="i_tipo_pago">Tipo de pago</label>
                    <span class="help-block"></span>
                    <i class="fa fa-cog" aria-hidden="true"></i>
            </div>        
        </div>
            
    </div>
</div>

<div class="col-md-12 row">
    <div class="col-md-2">
        <br>
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::date('dt_fecha_2', null, 
                [
                    'class'=>'form-control',
                    'id' => 'dt_fecha_2',
                    'title'=>'Fecha de factura'
                ])!!}         
                <label for="dt_fecha_2">Fecha de factura</label>
                <span class="help-block"></span> 
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group form-md-line-input @if ($errors->has('i_conceptos_2')) has-error @else has-info @endif">
            <div class="form-group form-md-line-input has-info">
                <div class="input-icon">
                    {!!Form::select('i_conceptos_2', 
                    [],[],
                    [
                        'id' => 'i_conceptos_2',
                        'class'=>'form-control selectpicker',
                        'data-live-search'=>'true',
                        'title'=>'Seleccione el concepto'
                    ])!!}   

                    <label for="i_conceptos_2">Concepto a pagar</label>
                        <span class="help-block"></span>
                        <i class="fa fa-cog" aria-hidden="true"></i>
                </div>        
            </div>
        </div>              
    </div>
    <div class="col-md-2">
        <br>
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::select('i_modo_2', 
                $modos, [],
                [
                    'id' => 'i_modo_2',
                    'class'=>'form-control selectpicker',
                    'data-live-search'=>'true',
                    'title'=>'Seleccione..'
                ])!!}   

                <label for="i_modo_2">Modo</label>
                    <span class="help-block"></span>
                    <i class="fa fa-cog" aria-hidden="true"></i>
            </div>        
        </div>
            
    </div>
    <div class="col-md-3">
        <br>
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::text('i_valor_2', null, 
                [
                    'class'=>'form-control',
                    'id' => 'i_valor_2',
                    'title'=>'Valor'
                ])!!}         
                <label for="i_valor_2">Valor</label>
                <span class="help-block"></span> 
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <br>
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::select('i_tipo_pago_2', 
                $tipo_pago, 
                [],
                [
                    'id' => 'i_tipo_pago_2',
                    'class'=>'form-control selectpicker',
                    'data-live-search'=>'true',
                    'title'=>'Seleccione..',
                    // 'multiple'=>'multiple',
                    // 'multiple data-actions-box'=>'true',
                ])!!}   

                <label for="i_tipo_pago_2">Tipo de pago</label>
                    <span class="help-block"></span>
                    <i class="fa fa-cog" aria-hidden="true"></i>
            </div>        
        </div>
            
    </div>
</div>

<div class="col-md-12 row">
    <div class="col-md-2">
        <br>
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::date('dt_fecha_3', null, 
                [
                    'class'=>'form-control',
                    'id' => 'dt_fecha_3',
                    'title'=>'Fecha de factura'
                ])!!}         
                <label for="dt_fecha_3">Fecha de factura</label>
                <span class="help-block"></span> 
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group form-md-line-input @if ($errors->has('i_conceptos_3')) has-error @else has-info @endif">
            <div class="form-group form-md-line-input has-info">
                <div class="input-icon">
                    {!!Form::select('i_conceptos_3', 
                    [],[],
                    [
                        'id' => 'i_conceptos_3',
                        'class'=>'form-control selectpicker',
                        'data-live-search'=>'true',
                        'title'=>'Seleccione el concepto'
                    ])!!}   

                    <label for="i_conceptos_3">Concepto a pagar</label>
                        <span class="help-block"></span>
                        <i class="fa fa-cog" aria-hidden="true"></i>
                </div>        
            </div>
        </div>              
    </div>
    <div class="col-md-2">
        <br>
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::select('i_modo_3', 
                $modos, 
                [ 'required'],
                [
                    'id' => 'i_modo_3',
                    'class'=>'form-control selectpicker',
                    'data-live-search'=>'true',
                    'title'=>'Seleccione..'
                ])!!}   

                <label for="i_modo_3">Modo</label>
                    <span class="help-block"></span>
                    <i class="fa fa-cog" aria-hidden="true"></i>
            </div>        
        </div>
            
    </div>
    <div class="col-md-3">
        <br>
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::text('i_valor_3', null, 
                [
                    'class'=>'form-control',
                    'id' => 'i_valor_3',
                    'title'=>'Valor'
                ])!!}         
                <label for="i_valor_3">Valor</label>
                <span class="help-block"></span> 
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <br>
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::select('i_tipo_pago_3', 
                $tipo_pago, 
                [],
                [
                    'id' => 'i_tipo_pago_3',
                    'class'=>'form-control selectpicker',
                    'data-live-search'=>'true',
                    'title'=>'Seleccione..',
                    // 'multiple'=>'multiple',
                    // 'multiple data-actions-box'=>'true',
                ])!!}   

                <label for="i_tipo_pago_3">Tipo de pago</label>
                    <span class="help-block"></span>
                    <i class="fa fa-cog" aria-hidden="true"></i>
            </div>        
        </div>
            
    </div>
</div> --}}


<div class="col-md-12"></div>

{{-- <div class="col-md-3">
   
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
             
</div> --}}
{{-- <div class="col-md-6">
    <div class="form-group form-md-line-input has-info">
        <div class="input-icon">
            {!!Form::text('dt_referencia', null, ['class'=>'form-control', 'title'=>'N°. Referencia'])!!}         
            <label for="dt_referencia">4. N°. Referencia</label>
            <span class="help-block"></span>
                    
        </div>
    </div>
</div> --}}



{{-- <div class="col-md-3">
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
</div> --}}
{{-- <div class="col-md-12">
</div> --}}
<div class="col-md-12">
    <br><br>
</div>

<div class="col-md-12">
    <div class="form-group form-md-line-input @if ($errors->has('i_fk_years')) has-error @else has-info @endif">
        <br>
        {!!Form::textarea('tx_observaciones', null, ['class'=>'form-control','rows' => 2, 'title'=>'Registre Nombre del estudiante'])!!}         
        <label for="i_fk_years">Observaciones</label>
        <span class="help-block"></span>     
    </div> 
</div>


<div class="col-md-12">
    <div class="form-actions text-center" style="background-color: #74a8ea;">                                            
        {{ Form::submit('Crear Factura', ['class' => 'btn  green-meadow  btn-block', 'id' => 'btn_create_factura']) }}
    </div>
</div>