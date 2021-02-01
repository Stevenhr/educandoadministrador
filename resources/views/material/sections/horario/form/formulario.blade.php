<div class="form-body">

    <div class="row">
        <input type="hidden" class="form-control" value="" name="i_fk_id_user" id ="i_fk_id_user">
        
            <input type="hidden" class="form-control" value="" name="i_pk_id" id ="i_pk_id">
        
            <input type="hidden" class="form-control" value="0" name="i_pk_id" id ="i_pk_id">
    
            <div class="col-md-2">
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
           
            <div class="col-md-3">
                <div class="form-group form-md-line-input has-success"> 
                    <label for="form_control_1">Grado</label>

                    {!!Form::select('i_fk_id_grado',$grados,(isset($concepto))?$concepto->i_grado:null,[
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
                    <label for="form_control_1">Grupo</label>

                    {!!Form::select('i_fk_id_grupo',[],(isset($concepto))?$concepto->i_grado:null,[
                        'class'=>'selectpicker form-control',
                        'data-live-search'=>'true',
                        'id'=>'i_fk_id_grupo',                                
                        'data-live-search'=>'true',
                        'required'=>'true',
                        'placeholder'=>'Seleccione el grupo'])!!}
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group form-md-line-input has-success"> 
                    <label for="form_control_1">Hora de Inicio</label>

                    {!!Form::select('i_fk_id_horaIni',$horas,(isset($concepto))?$concepto->i_grado:null,[
                        'class'=>'selectpicker form-control',
                        'data-live-search'=>'true',
                        'id'=>'i_fk_id_horaIni',                                
                        'data-live-search'=>'true',
                        'required'=>'true',
                        'placeholder'=>'Seleccione Hora de Inicio'])!!}
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group form-md-line-input has-success"> 
                    <label for="form_control_1">Hora Final</label>

                    {!!Form::select('i_fk_id_horaFin',$horas,(isset($concepto))?$concepto->i_grado:null,[
                        'class'=>'selectpicker form-control',
                        'data-live-search'=>'true',
                        'id'=>'i_fk_id_horaFin',                                
                        'data-live-search'=>'true',
                        'required'=>'true',
                        'placeholder'=>'Seleccione Hora de Finalización'])!!}
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group form-md-line-input has-success"> 
                    <label for="form_control_1">Lunes</label>

                    {!!Form::select('i_fk_id_asiLunes',$asignaturas,(isset($concepto))?$concepto->i_grado:null,[
                        'class'=>'selectpicker form-control',
                        'data-live-search'=>'true',
                        'id'=>'i_fk_id_asiLunes',                                
                        'data-live-search'=>'true',
                        'required'=>'true',
                        'placeholder'=>'Seleccione Asignatura'])!!}
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group form-md-line-input has-success"> 
                    <label for="form_control_1">Martes</label>

                    {!!Form::select('i_fk_id_asiMartes',$asignaturas,(isset($concepto))?$concepto->i_grado:null,[
                        'class'=>'selectpicker form-control',
                        'data-live-search'=>'true',
                        'id'=>'i_fk_id_grado',                                
                        'data-live-search'=>'true',
                        'required'=>'true',
                        'placeholder'=>'Seleccione Asignatura'])!!}
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group form-md-line-input has-success"> 
                    <label for="form_control_1">Miercoles</label>

                    {!!Form::select('i_fk_id_asiMierco',$asignaturas,(isset($concepto))?$concepto->i_grado:null,[
                        'class'=>'selectpicker form-control',
                        'data-live-search'=>'true',
                        'id'=>'i_fk_id_asiMierco',                                
                        'data-live-search'=>'true',
                        'required'=>'true',
                        'placeholder'=>'Seleccione Asignatura'])!!}
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group form-md-line-input has-success"> 
                    <label for="form_control_1">Jueves</label>

                    {!!Form::select('i_fk_id_asiJueves',$asignaturas,(isset($concepto))?$concepto->i_grado:null,[
                        'class'=>'selectpicker form-control',
                        'data-live-search'=>'true',
                        'id'=>'i_fk_id_asiJueves',                                
                        'data-live-search'=>'true',
                        'required'=>'true',
                        'placeholder'=>'Seleccione Asignatura'])!!}
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group form-md-line-input has-success"> 
                    <label for="form_control_1">Viernes</label>

                    {!!Form::select('i_fk_id_asiViernes',$asignaturas,(isset($concepto))?$concepto->i_grado:null,[
                        'class'=>'selectpicker form-control',
                        'data-live-search'=>'true',
                        'id'=>'i_fk_id_asiViernes',                                
                        'data-live-search'=>'true',
                        'required'=>'true',
                        'placeholder'=>'Seleccione Asignatura'])!!}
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

    </div>
    
   
    <div class="row">
        
        <div class="col-md-12 form-group form-md-line-input has-success">
            <div class="form-actions noborder">
                {{ Form::submit('Guardar', [
                    'class' => 'btn btn-block green', 
                    'id' => 'crear-horario']) }}
            </div>
        </div>
    </div>   

</div>



