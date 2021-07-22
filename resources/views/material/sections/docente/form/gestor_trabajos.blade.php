{!! Form::open(['role' => 'form', 'id' => 'form-trabajo', 'novalidate' => 'novalidate', 'method' => 'POST', 'enctype'=>'multipart/form-data' ]) !!} 
<div class="form-body">

                <div class="row">
                 
                
                    <div class="col-md-6">
                        <div class="form-group form-md-line-input has-success"> 
                            
                            <div class="input-icon">
                                <label for="form_control_1">Tema</label>
                            {!!Form::text('vc_tema', null,[
                                'class'=>'form-control',
                                'id'=>'vc_tema', 
                                 'required'=>'true', 
                                'placeholder'=>'Escriba el tema'])!!}
                                <span class="help-block"></span> 
                                <i class="fa fa-file-text-o"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Grupos Adicionales</label>

                            {!!Form::select('i_grupos_adicional[]',[],null,[
                                'class'=>'selectpicker  form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_grupos_adicional',            
                                'data-size'=>"5",
                                'data-actions-box'=>'true',    
                                'multiple'=>'multiple',                
                                'required'=>'true',
                                'placeholder'=>'Seleccione el grupos adicionales'])!!}
                        </div>
                    </div>

                  
                    <div class="col-md-3">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Módulo</label>

                            {!!Form::select('i_modulo',$modulos,null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_modulo',            
                                'data-size'=>"5",
                                'data-actions-box'=>'true',                    
                                'required'=>'true',
                                'placeholder'=>'Seleccione el módulo'])!!}
                        </div>
                    </div>


                    <div class="col-md-12">
                        <div class="form-group form-md-line-input has-success"> 
                            
                            <div class="input-icon">
                                <label for="form_control_1">Subtema</label>
                            {!!Form::text('vc_titulo', null,[
                                'class'=>'form-control',
                                'id'=>'vc_titulo', 
                                 'required'=>'true', 
                                'placeholder'=>'Escriba el titulo'])!!}
                                <span class="help-block"></span> 
                                <i class="fa fa-file-text-o"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Mecanismo de evaluación</label>

                            {!!Form::textarea('tx_descripcion', null, ['class'=>'form-control','name'=>'tx_descripcion','rows' => 4, 'title'=>'Registre la descripción '])!!}  
                        </div>
                    </div>


                    <div class="col-md-6">
                        <div class="form-group form-md-line-input has-success"> 
                            <label for="form_control_1">Saber</label>

                            {!!Form::select('i_fk_id_tipo',$tipo_trabajo,null,[
                                'class'=>'selectpicker form-control',
                                'data-live-search'=>'true',
                                'id'=>'i_fk_id_tipo',                                
                                'required'=>'true',
                                'data-size'=>"5",
                                'data-actions-box'=>'true',
                                'placeholder'=>'Seleccione el tipo'])!!}
                        </div>
                    </div>


                    <div class="col-md-2">
                        <div class="form-group form-md-line-input has-success"> 
                            <div class="input-icon">
                                <br>
                                    <div class="md-checkbox-list">
                                        <div class="md-checkbox">
                                            <input type="checkbox" id="checkbox1" name="evidencia" class="md-check" checked>
                                            <label for="checkbox1">
                                                <span></span>
                                                <span class="check"></span>
                                                <span class="box"></span> Evidencia </label>
                                        </div>
                                    
                                    </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group form-md-line-input has-success"> 
                            
                            <div class="input-icon">
                                <br>
                                <label for="form_control_1">Fecha Entrega</label>
                                
                                {!!Form::text('dt_fecha_entrega', null,[
                                'class'=>'form-control datepicker',
                                'readonly'=>'readonly',
                                 'required'=>'true', 
                                'placeholder'=>'Fecha de entrega'])!!}

                                <span class="help-block"></span> 
                                <i class="fa fa-file-text-o"></i>
                            </div>
                        </div>
                    </div>

                   


                    <div class="col-md-12">
                       
                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                <div class="input-group input-large">
                                    <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                        <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                        <span class="fileinput-filename"> </span>
                                    </div>
                                            <span class="input-group-addon btn default btn-file">
                                                <span class="fileinput-new"> Seleccionar archivo </span>
                                                <span class="fileinput-exists"> Cambiar </span>
                                                <input type="file" name="documento"  accept=".pdf"> 
                                            </span>
                                            <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> Eliminar </a>                                 
                                </div>         
                            </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group form-md-line-input has-success"> 
                            <div class="input-icon">
                                <br>
                                    <div class="md-checkbox-list">
                                        <div class="md-checkbox">
                                            <input type="checkbox" id="nivelacion" name="nivelacion" class="md-check" value="0" >
                                            <label for="nivelacion">
                                                <span></span>
                                                <span class="check"></span>
                                                <span class="box"></span> Nivelación</label>
                                        </div>
                                    
                                    </div>
                            </div>
                        </div>
                    </div>

                    <div id="selector_estudiantes" class="col-md-10">
                        <input type="hidden" id="id_grupo_temp" name="id_grupo_temp" value="0">
                        <input type="hidden" id="id_asignatura_temp" name="id_asignatura_temp" value="0">

                            <div class="form-group form-md-line-input has-success"> 
                                <label for="form_control_1">Estudiantes para nivelación</label>
                                     {!!Form::select('estudiantes[]',[],null,[
                                         'class'=>'selectpicker form-control',
                                         'data-live-search'=>'true',
                                         'id'=>'estudiantes', 
                                         'title'=>'Seleccione los estudiantes',                               
                                         'data-live-search'=>'true',
                                         'required'=>'true',
                                         'multiple'=>'true',
                                                    ])!!}
                            </div>
                        
                    </div>


                </div>
                
               
                <div class="row">
                    <input type="hidden" class="form-control" value="0" name="i_id_trabajo"       id ="i_id_trabajo">
                    <input type="hidden" class="form-control" value="0" name="form_id_grupo"      id ="form_id_grupo">
                    <input type="hidden" class="form-control" value="0" name="form_id_asignatura" id ="form_id_asignatura">
        
                    <div class="col-md-12 form-group form-md-line-input has-success">
                        <div class="form-actions noborder">
                            {{ Form::submit('Guardar', [
                                'class' => 'btn btn-block green', 
                                'id' => 'crear-concepto']) }}
                        </div>
                    </div>
                </div>   

    </div>

    {!! Form::close() !!} 