<div class="form-body">

                <div class="row">
                  <input type="hidden"  id="id" name="id" value="0">
                      <div class="col-md-3">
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
                      <div class="col-md-3">
                          <div class="form-group form-md-line-input has-success"> 
                              <label for="form_control_1">Vigencia(*)</label>
                             

                              {!!Form::select('vigencia',$vigencias,null,[
                                  'class'=>'selectpicker form-control',
                                  'data-live-search'=>'true',
                                  'id'=>'vigencia', 
                                  'title'=>'Seleccione una vigencia',                               
                                  'data-live-search'=>'true',
                                  'required'=>'true',
                               
                                  ])!!}
                          </div>
      
                       </div>
                      <div class="col-md-3">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Asignatura (*)</label>
                         <select class="form-control" data-live-search="true" name="asignatura" id="asignatura" data-value="" required>
                          <option value="">Seleccione una asignatura</option>
                      </select>


                        </div>
    
                     </div>
                     <div class="col-md-3">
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
                  <div class="col-md-12">
                        <div class="form-group form-md-line-input has-success">
                        <label for="form_control_1">Logro(*)</label> 
                            
                         <textarea class="form-control" id="logro" name="logro" value="0"rows="3" cols="23" required></textarea>
              
                        </div>
    
                     </div>

                <div class="col-md-6">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Tipo (*)</label>
                           

                            {!!Form::select('tipo',$tipos,null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'tipo', 
                                'title'=>'Seleccione un tipo',                               
                                'data-live-search'=>'true',
                                'required'=>'true',
                             
                                ])!!}
                        </div>
    
                     </div>

                     
                
               
                <div class="row">
                    
                    <div class="col-md-12 form-group form-md-line-input has-success">
                        <div class="form-actions noborder">
                            {{ Form::submit('Guardar', [
                                'class' => 'btn btn-block green', 
                                'id' => 'busqueda_informe']) }}

                          <div id="cancelarEdit" class="col-md-12 form-group form-md-line-input has-success">
                                        <button type="button" class="btn btn-block red">Cancelar Edicion</button>
                                    </div>
                        </div>
                    </div>
                </div>   

                 </div>
</div>