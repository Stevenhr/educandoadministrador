{{ Form::open(['role' => 'form','id' => 'createProductos', 'class'=> 'm-portlet', 'method' => 'POST' ]) }}
    
    {{-- <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <div class="form-group form-md-line-input has-info">
                <div class="input-icon"> 
                    <label for="i_vigencia">Vigencia (*)</label>
                    <span class="help-block"></span>
                    <i class="fa fa-calendar-check-o" aria-hidden="true"></i>
                    {!!Form::select('i_vigencia',$vigencia,null,[
                        'class'=>'selectpicker form-control',
                        'data-live-search'=>'true',
                        'id'=>'i_vigencia', 
                        'title'=>'Seleccione la Vigencia.',                               
                        'data-live-search'=>'true',
                        'required'=>'required',    
                    ])!!}
                </div>
            </div>
        </div>
        <div class="col-md-2"></div>
    </div> --}}

    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <div class="form-group form-md-line-input has-info">
                <div class="input-icon"> 
                    <label for="vc_producto">Producto (*)</label>
                    <span class="help-block"></span>
                    <i class="fa fa-file-o" aria-hidden="true"></i>
                    {!!
                        Form::text('vc_producto', null,[
                        'class'=>'form-control',
                        'id'=>'vc_producto', 
                        'required'=>'true', 
                        'placeholder'=>'Escriba el Producto',
                        'style' => 'text-transform: uppercase;'
                    ])!!}
                </div>
            </div>
        </div>
        <div class="col-md-2"></div>
    </div>

    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <div class="form-group form-md-line-input has-info">
                <div class="input-icon"> 
                    <label for="i_fk_id_tipo">Tipo de Producto (*)</label>
                    <span class="help-block"></span>
                    <i class="fa fa-cubes" aria-hidden="true"></i>
                    {!!Form::select('i_fk_id_tipo',$tipos,null,[
                        'class'=>'selectpicker form-control',
                        'data-live-search'=>'true',
                        'id'=>'i_fk_id_tipo', 
                        'title'=>'Seleccione el tipo.',                               
                        'data-live-search'=>'true',
                        'required'=>'required',
                        // 'multiple'=>'multiple',
                        // 'multiple data-actions-box'=>'true',
                        // 'data-deselect-all-text'=>'Ninguno',
                        // 'data-select-all-text'=>'Todos',    
                    ])!!}
                </div>
            </div>
        </div>
        <div class="col-md-2"></div>
    </div>

    {{-- <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <div class="form-group form-md-line-input has-info">
                <div class="input-icon"> 
                    <label for="i_fk_id_grado">Grados (*)</label>
                    <span class="help-block"></span>
                    <i class="fa fa-cubes" aria-hidden="true"></i>
                    {!!Form::select('i_fk_id_grado[]',$grados,null,[
                        'class'=>'selectpicker form-control',
                        'data-live-search'=>'true',
                        'id'=>'i_fk_id_grado', 
                        'title'=>'Seleccione los grados.',                               
                        'data-live-search'=>'true',
                        'required'=>'required',
                        'multiple'=>'multiple',
                        'multiple data-actions-box'=>'true',
                        'data-deselect-all-text'=>'Ninguno',
                        'data-select-all-text'=>'Todos',    
                    ])!!}
                </div>
            </div>
        </div>
        <div class="col-md-2"></div>
    </div> --}}

    {{-- <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <div class="form-group form-md-line-input has-info">
                <div class="input-icon"> 
                    <label for="fa fa-money">Valor Con Descuento (*)</label>
                    <span class="help-block"></span>
                    <i class="fa fa-money" aria-hidden="true"></i>
                    {!!Form::text('i_valor',null,[
                        'class'=>'form-control',
                        'id'=>'i_valor',
                        'min'=>'1',
                        'title'=>'Indique el valor con descuento.',                               
                        'required'=>'required',    
                    ])!!}
                </div>
            </div>
        </div>
        <div class="col-md-2"></div>
    </div>

    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <div class="form-group form-md-line-input has-info">
                <div class="input-icon"> 
                    <label for="fa fa-money">Valor Sin Descuento (*)</label>
                    <span class="help-block"></span>
                    <i class="fa fa-money" aria-hidden="true"></i>
                    {!!Form::text('i_valor_full',null,[
                        'class'=>'form-control',
                        'id'=>'i_valor_full',
                        'min'=>'1',
                        'title'=>'Indique el valor sin descuento.',                               
                        'required'=>'required',    
                    ])!!}
                </div>
            </div>
        </div>
        <div class="col-md-2"></div>
    </div> --}}

    <div class="form-body">
        <input type="hidden" name="i_pk_id" id="i_pk_id" value="0">  
    </div>  
    <div class="col-md-12"><br></div>
    <div class="row">
                    
        <div class="col-md-12 form-group" style="text-align: center;">
            {{ Form::button('Cancelar', ['class' => 'btn red', 'data-dismiss' =>"modal", 'id' => 'btn_cancel_create']) }}
            {{ Form::submit('Crear', ['class' => 'btn green', 'id' => 'busqueda']) }}
        </div>
    </div> 

{{ Form::close() }}