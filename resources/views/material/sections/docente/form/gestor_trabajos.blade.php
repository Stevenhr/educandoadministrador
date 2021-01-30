<div class="form-body">

                <div class="row">
                    <input type="hidden" class="form-control" value="" name="i_fk_id_user" id ="i_fk_id_user">
                    <input type="hidden" class="form-control" value="0" name="i_valor_descuento" id ="i_valor_descuento">
        
                
                    <div class="col-md-12">
                        <div class="form-group form-md-line-input has-success"> 
                            
                            <div class="input-icon">
                                <label for="form_control_1">Tema</label>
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

                    <div class="col-md-12">
                        <div class="form-group form-md-line-input has-success"> 
                            
                            <div class="input-icon">
                                <label for="form_control_1">Titulo Tarea</label>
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

                    <div class="col-md-12">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Descripción Tarea</label>

                            {!!Form::textarea('tx_observaciones', null, ['class'=>'form-control','rows' => 2, 'title'=>'Registre Nombre del estudiante'])!!}  
                        </div>
                    </div>


                    <div class="col-md-12">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Tipo</label>

                            {!!Form::select('i_fk_id_tipo',['Tarea','Actividad','Pregunta'],null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_fk_id_tipo',                                
                                'data-live-search'=>'true',
                                'required'=>'true',
                                'placeholder'=>'Seleccione el tipo'])!!}
                        </div>
                    </div>


             
                    
                    <div class="col-md-12">
                        <div class="form-group form-md-line-input has-success"> 
                            
                            <div class="input-icon">
                                <label for="form_control_1">Fecha Entrega</label>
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

                    <div class="col-md-12">
                        <div class="form-group form-md-line-input has-success"> 
                            
                            <div class="input-icon">
                                <label for="form_control_1">Documento</label>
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