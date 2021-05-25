<div class="form-body">

                <div class="row">

                     <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Mis Grupos (*)</label>
                           

                            {!!Form::select('grupo',$grupos,null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'grupo', 
                                'title'=>'Seleccione un grupo.',                               
                                'data-live-search'=>'true',
                                'required'=>'true',


                                
                                ])!!}
                        </div>
    
                     </div>

                     <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Modulo (*)</label>
                           

                            {!!Form::select('modulo',$modulos,null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'modulo', 
                                'title'=>'Seleccione un modulo.',                               
                                'data-live-search'=>'true',
                                'required'=>'true',


                                
                                ])!!}
                        </div>
    
                     </div>

                      <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                             <label for="form_control_1">Fecha de SEDIMO (*)</label>
                            {!!Form::date('fecha', null,[
                                'class'=>'form-control',
                                'id'=>'fecha', 
                                 'required'=>'true', 
                                'placeholder'=>'Seleccione la fecha de inicio'])!!}
                                <span class="help-block"></span> 
                      </select>


                        </div>
    
                     </div>
                
               
                <div class="row">
                    
                    <div class="col-md-12 form-group form-md-line-input has-success">
                        <div class="form-actions noborder">
                            {{ Form::submit('Buscar', [
                                'class' => 'btn btn-block green', 
                                'id' => 'busqueda_reporte']) }}
                        </div>
                    </div>
                </div>   

                 </div>
</div>
