<div class="form-body">

                <div class="row">

                      <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Grado (*)</label>
                           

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
                      <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Grupo (*)</label>
                         <select class="form-control" data-live-search="true" name="grupo" id="grupo" data-value="" required>
                          <option value="">Seleccione un grupo</option>
                      </select>


                        </div>
    
                     </div>

                     <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Modulo (*)</label>
                           

                            {!!Form::select('modulo',$modulos,null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'modulo', 
                                'title'=>'Seleccione un modulo',                               
                                'data-live-search'=>'true',
                                'required'=>'true',
                             
                                ])!!}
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