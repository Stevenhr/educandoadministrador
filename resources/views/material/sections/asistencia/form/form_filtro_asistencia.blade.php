<div class="form-body">

                <div class="row">
                   <input type="hidden" value="{{$docente}}" name="docente" id="docente">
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
                     {{--}} <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Asignatura(*)</label>
                           

                            {!!Form::select('asignatura',[],null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'asignatura', 
                                'title'=>'Seleccione una asignatura',                               
                                'data-live-search'=>'true',
                                'required'=>'true',

                             
                                ])!!}
                        </div>
    
                     </div>--}}

                     <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Asignatura(*)</label>
                         <select class="form-control"  data-live-search="true" name="asignatura" id="asignatura" data-value="" required>
                          <option value="">Seleccione una asignatura</option>
                      </select>


                        </div>
    
                     </div>
                      <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                             <label for="form_control_1">Fecha de la clase (*)</label>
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
