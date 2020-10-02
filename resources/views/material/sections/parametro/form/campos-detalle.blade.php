            <div class="form-body">
                <div class="row">
                    <div class="col-md-3 form-group form-md-line-input @if ($errors->has('vc_parametro_detalle')) has-error @else has-success @endif">                  
                        <div class="input-icon">
                            <label for="form_control_1">Detalle del Parámetro</label>
                            {!! Form::hidden('i_fk_id_parametro')!!}
                            {!!Form::text('vc_parametro_detalle', null,[
                                'class'=>'form-control',
                                'placeholder'=>'Añadir'])!!} 

                            <i class="fa fa-bell-o"></i>
                            @if ($errors->has('vc_parametro_detalle'))
                            <div class="help-block help-block-error">
                                 {{ $errors->first('vc_parametro_detalle')}}  
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-3 form-group form-md-line-input @if ($errors->has('i_fk_id_padre')) has-error @else has-success @endif">                  
                        <label for="form_control_1">Anidar Parámetro Detalle</label>
                            {!!Form::select('i_fk_id_padre',$parametrosDetalle,null,[
                                'class'=>'selectpicker form-control',
                                'id'=>'i_fk_id_padre',                                
                                'data-live-search'=>'true',
                                'placeholder'=>'Parámetro Detalle'])!!}
                        
                    </div>
                    <div class="col-md-3 form-group form-md-line-input has-success">
                        <div class="input-icon">
                            <label for="i_estado">¿Activo? (*)</label>  
                            {!!Form::checkbox('i_estado',null, null,
                            ['class'=>'btn-switch',
                            'data-on-color'=>'success',
                            'data-on-text'=>'SI',
                            'data-off-color'=>'danger',
                            'data-off-text'=>'NO'])!!}
                            <span class="help-block"></span>  
                        </div>
                    </div>       
                    <div class="col-md-3 form-group form-md-line-input has-success">
                        <div class="form-actions noborder">
                            {{ Form::button('Guardar', [
                                'class' => 'btn btn-block green guardar-parametro-detalle'
                                ]) }} 
                        </div>
                    </div>
                </div>
            </div>