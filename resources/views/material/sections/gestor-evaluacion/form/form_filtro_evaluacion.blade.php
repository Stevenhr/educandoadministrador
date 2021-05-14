<div class="form-body">

                <div class="row">
                    <input type="hidden" name="docente" value="{{$docente}}" id="docente">
                     <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Grupo (*)</label>
                           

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
                              <label for="form_control_1">Asignatura(*)</label>
                             

                              {!!Form::select('asignatura', [],null,[
                                  'class'=>'selectpicker form-control',
                                  'data-live-search'=>'true',
                                  'id'=>'asignatura', 
                                  'title'=>'Seleccione una asignatura',                               
                                  'data-live-search'=>'true',
                                  'required'=>'true',

                               
                                  ])!!}
                          </div>
    
                     </div>


                      <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                              <label for="form_control_1">Trabajo(*)</label>
                             

                              {!!Form::select('trabajo',[],null,[
                                  'class'=>'selectpicker form-control',
                                  'data-live-search'=>'true',
                                  'id'=>'trabajo', 
                                  'title'=>'Seleccione un trabajo',                               
                                  'data-live-search'=>'true',
                                  'required'=>'true',

                               
                                  ])!!}
                          </div>
    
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
