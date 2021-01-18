<div class="form-body">

                <div class="row">
                    <input type="hidden" class="form-control" value="{{$usuario}}" name="i_fk_id_user" id ="i_fk_id_user">
                    <input type="hidden" class="form-control" value="0" name="i_valor_descuento" id ="i_valor_descuento">
                     @if(isset($concepto))
                     <input type="hidden" class="form-control" value="{{$concepto->i_pk_id}}" name="i_pk_id" id ="i_pk_id">
                            
                            @else
                           <input type="hidden" class="form-control" value="0" name="i_pk_id" id ="i_pk_id">
                            @endif
                     
                    <div class="col-md-3">
                        <div class="form-group form-md-line-input has-success"> 
                            
                             <div class="input-icon">
                                <label for="form_control_1">Concepto</label>
                            {!!Form::text('vc_concepto', null,[
                                'class'=>'form-control',
                                'id'=>'vc_concepto', 
                                 'required'=>'true', 
                                'placeholder'=>'Escriba el concepto'])!!}
                                <span class="help-block"></span> 
                                <i class="fa fa-file-text-o"></i>
                        </div>
    

                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Grado</label>

                            {!!Form::select('i_fk_id_grado',$grados,null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_fk_id_grado',                                
                                'data-live-search'=>'true',
                                'required'=>'true',
                                'placeholder'=>'Seleccione el grado'])!!}
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Tipos</label>

                            {!!Form::select('i_fk_id_tipo',$parametro,null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_fk_id_tipo',                                
                                'data-live-search'=>'true',
                                'required'=>'true',
                                'placeholder'=>'Seleccione el tipo'])!!}
                        </div>
                    </div>


                    <div class="col-md-3 form-group form-md-line-input has-success">   
                        <div class="input-icon">
                            <label for="form_control_1">Valor total</label>
                             @if(isset($concepto))
                            <input class="form-control" type="number"
                               value="{{$concepto->i_valor}}"
                               name="i_valor" id="i_valor" min="0" max ="1000000000"required>
                               <i class="fa fa-money"></i>
                            @else
                            <input class="form-control" type="number"
                               value=""
                               name="i_valor" id="i_valor" min="0" max ="1000000000"required>
                               <i class="fa fa-money"></i>
                            @endif
                              
                        </div>
                          
                    </div>
                    

                    <div class="col-md-3">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Porcentaje descuento</label>

                            {!!Form::select('i_descuento',$descuento,null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_descuento',                                
                                'data-live-search'=>'true',
                                'required'=>'true',
                                'placeholder'=>'Seleccione el porcentaje'])!!}
                        </div>
                        <label id="label" name="label" value=""></label>
                        <div></div>
                    </div>

        
                    <div class="col-md-3">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Dias aplicacion descuento</label>

                            {!!Form::select('i_dias_descuento',$dias,null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_dias_descuento',                                
                                'data-live-search'=>'true',
                                'required'=>'true',
                                'placeholder'=>'Seleccione los Dias'])!!}
                        </div>
                    </div>
                
                    <div class="col-md-3">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Vigencia</label>

                            {!!Form::select('i_vigencia',$vigencia,null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_vigencia',                                
                                'data-live-search'=>'true',
                                'required'=>'true',
                                'placeholder'=>'Seleccione la vigencia'])!!}
                        </div>
                    </div>
                    <div class="col-md-3 form-group form-md-line-input has-success">
                        <div class="input-icon">
                            <label for="i_estado">Estado</label>  
                            {!!Form::checkbox('i_estado',null, null,
                                ['class'=>'make-switch',
                                'data-on-color'=>'success',
                                'data-on-text'=>'Activo',
                                'data-off-color'=>'danger',
                                'data-off-text'=>'Inactivo'])!!}
                                <span class="help-block"></span>  
                        </div>
                    </div> 
                    @if(isset($Concepto))

                        {{--{!! Form::hidden('_method', 'PUT' ) !!}--}}
                       {{--}} {!! Form::hidden('i_fk_id_padre_', $actividad->i_fk_id_padre,['id'=>'i_fk_id_padre_']) !!}--}}
                    @endif  

                </div>
                
               
                <div class="row">
                    
                    <div class="col-md-12 form-group form-md-line-input has-success">
                        <div class="form-actions noborder">
                            {{ Form::submit('Guardar', [
                                'class' => 'btn btn-block green', 
                                'id' => 'crear-concepto']) }}
                        </div>
                    </div>
                </div>   

    </div>



