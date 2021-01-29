<div class="form-body">

    <div class="row">
        <input type="hidden" class="form-control" value="{{$usuario}}" name="i_fk_id_user" id ="i_fk_id_user">
        @if(isset($asignatura))
            <input type="hidden" class="form-control" value="{{$asignatura->i_pk_id}}" name="i_pk_id" id ="i_pk_id">
        @else
            <input type="hidden" class="form-control" value="0" name="i_pk_id" id ="i_pk_id">
        @endif
    
        <div class="col-md-3">
            <div class="form-group form-md-line-input has-success"> 
                
                 <div class="input-icon">
                    <label for="form_control_1">Nombre Asignatura</label>
                {!!Form::text('vc_nombre', null,[
                    'class'=>'form-control',
                    'id'=>'vc_nombre', 
                    'required'=>'true', 
                    'placeholder'=>'Escriba la Asignatura'])!!}
                    <span class="help-block"></span> 
                    <i class="fa fa-file-text-o"></i>
            </div>


            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group form-md-line-input has-success"> 
                
                 <div class="input-icon">
                    <label for="form_control_1">Descripción</label>
                {!!Form::text('vc_descripcion', null,[
                    'class'=>'form-control',
                    'id'=>'vc_descripcion', 
                    'required'=>'true', 
                    'placeholder'=>'Escriba la Descripción de la Asignatura'])!!}
                    <span class="help-block"></span> 
                    <i class="fa fa-file-text-o"></i>
            </div>


            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group form-md-line-input has-success"> 
                <label for="form_control_1">Areas o Dimensiones</label>

                {!!Form::select('i_fk_id_areas[]',$areas,(isset($asignatura))?$asignatura->i_grado:null,[
                    'class'=>'selectpicker form-control',
                    'data-live-search'=>'true',
                    'id'=>'i_fk_id_areas',                                
                    'data-live-search'=>'true',
                    'required'=>'true',
                    'multiple'=>'multiple',
                    'multiple data-actions-box'=>'true'])!!}
            </div>
        </div>

        <div class="col-md-3">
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
                <label for="form_control_1">Porcentaje Saber Ser</label>
                {!!Form::number('i_ser', null,[
                    'class'=>'form-control',
                    'id'=>'i_ser',
                    'step'=>'any',
                    'required'=>'true', 
                    'min' =>"0",
                    'max' =>"100",
                    'placeholder'=>'Escriba el porcentaje Saber ser'])!!}
            </div>
            <label id="label" name="label" value=""></label>
            <div></div>
        </div>

        <div class="col-md-3">
            <div class="form-group form-md-line-input has-success"> 
                <label for="form_control_1">Porcentaje Saber Saber</label>
                {!!Form::number('i_saber', null,[
                    'class'=>'form-control',
                    'id'=>'i_saber',
                    'step'=>'any',
                    'required'=>'true', 
                    'min' =>"0",
                    'max' =>"100",
                    'placeholder'=>'Escriba el porcentaje Saber saber'])!!}
            </div>
            <label id="label" name="label" value=""></label>
            <div></div>
        </div>

        <div class="col-md-3">
            <div class="form-group form-md-line-input has-success"> 
                <label for="form_control_1">Porcentaje Saber Hacer</label>
                {!!Form::number('i_hacer', null,[
                    'class'=>'form-control',
                    'id'=>'i_hacer',
                    'step'=>'any',
                    'required'=>'true', 
                    'min' =>"0",
                    'max' =>"100",
                    'placeholder'=>'Escriba el porcentaje Saber hacer'])!!}
            </div>
            <label id="label" name="label" value=""></label>
            <div></div>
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
        @if(isset($Concepto))

            {{--{!! Form::hidden('_method', 'PUT' ) !!}--}}
           {{--}} {!! Form::hidden('i_fk_id_padre_', $actividad->i_fk_id_padre,['id'=>'i_fk_id_padre_']) !!}--}}
        @endif  

    </div>
    
   
    <div class="row">
        
        <div class="col-md-12 form-group form-md-line-input has-success">
            <div class="form-actions noborder">
                {{ Form::submit('Guardar', [
                    'class' => 'btn btn-block green', 
                    'id' => 'crear-asignatura']) }}
            </div>
        </div>
    </div>   

</div>



