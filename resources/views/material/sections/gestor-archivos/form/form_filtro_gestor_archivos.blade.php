<div class="form-body">

                <div class="row">
                      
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
                            <label for="form_control_1">Grado(*)</label>
                           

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
                              <label for="form_control_1">Grupo(*)</label>
                             

                              {!!Form::select('grupo',[],null,[
                                  'class'=>'selectpicker form-control',
                                  'data-live-search'=>'true',
                                  'id'=>'grupo', 
                                  'title'=>'Seleccione un grupo',                               
                                  'data-live-search'=>'true',
                                  'required'=>'true',
                               
                                  ])!!}
                          </div>
    
                     </div>
                     <div class="col-md-3">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Tipo de Tarea (*)</label>
                           

                            {!!Form::select('tiposTarea',$tiposTarea,null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'tiposTarea', 
                                'title'=>'Seleccione tipo de Tarea',                               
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
                                'id' => 'busqueda_informe']) }}

                        </div>
                    </div>
                </div>   

                 </div>
</div>