<div class="form-body">

                <div class="row">
                  <input type="hidden"  id="id" name="id" value="0">
                      <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Estudiante (*)</label>
                           

                            {!!Form::select('estudiante',$estudiantes,null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'estudiante', 
                                'title'=>'Seleccione un estudiante',                               
                                'data-live-search'=>'true',
                                'required'=>'true',
                             
                                ])!!}
                        </div>
                       
                     </div>
                      
                      <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                             <label for="form_control_1">Fecha del permiso (*)</label>
                            {!!Form::date('fecha', null,[
                                'class'=>'form-control',
                                'id'=>'fecha', 
                                 'required'=>'true', 
                                'placeholder'=>'Seleccione la fecha de permiso'])!!}
                                <span class="help-block"></span> 
                         </div>
                       </div>
                      
                      <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                              <label for="form_control_1">Asignaturas(*)</label>
                             

                              {!!Form::select('asignaturas[]',[],null,[
                                  'class'=>'selectpicker form-control',
                                  'data-live-search'=>'true',
                                  'id'=>'asignaturas', 
                                  'title'=>'Seleccione una asignatura',                               
                                  'data-live-search'=>'true',
                                  'required'=>'true',
                                  'multiple'=>'multiple'
                               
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
                                'title'=>'Seleccione un modulo',                               
                                'data-live-search'=>'true',
                                'required'=>'true',
                             
                                ])!!}
                        </div>
    
                     </div>


                  
                        <div class="col-md-4">
                          <div class="form-group form-md-line-input has-success"> 
                              <label for="form_control_1">Tipo de permiso(*)</label>
                             

                              {!!Form::select('tipoPermiso',$tiposPermiso,null,[
                                  'class'=>'selectpicker form-control',
                                  'data-live-search'=>'true',
                                  'id'=>'tipoPermiso', 
                                  'title'=>'Seleccione un tipo de permiso',                               
                                  'data-live-search'=>'true',
                                  'required'=>'true',
                               
                                  ])!!}
                          </div>
      
                       </div>
                       
    
                     
                
                  <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success">
                        <label for="form_control_1">Descripcion del permiso(*)</label> 
                          <input type="text" class="form-control" name="descripcion" id="descripcion" required>
                        
              
                        </div>
    
                     </div>
                     <br>
                     <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="control-label col-md-3">Cargar evidencia</label>
                                            <div class="col-md-3">
                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                    <div class="input-group input-large">
                                                        <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                                            <i class="fa fa-file fileinput-exists"></i>
                                                            <span class="fileinput-filename"> </span>
                                                        </div>
                                                        <span class="input-group-addon btn default btn-file">
                                                            <span class="fileinput-new"> Seleccione el archivo </span>
                                                            <span class="fileinput-exists"> Cambiar </span>
                                                            <input type="file" name="archivo" id="archivo" accept=".pdf"> </span>
                                                        <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> <Em>Eliminar</Em> </a>
                                                    </div>
                                                    <br>
                                                    <br>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                     
                
               
                <div class="row">
                    
                    <div class="col-md-12 form-group form-md-line-input has-success">
                        <div class="form-actions noborder">
                            {{ Form::submit('Enviar solicitud', [
                                'class' => 'btn btn-block green', 
                                'id' => 'busqueda_informe']) }}


                        </div>
                    </div>
                </div>   

                 </div>
</div>