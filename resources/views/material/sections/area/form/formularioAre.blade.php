<div class="form-body">

    <div class="row">
        <input type="hidden" class="form-control" value="{{$usuario}}" name="i_fk_id_user" id ="i_fk_id_user">
        @if(isset($areas))
            <input type="hidden" class="form-control" value="{{$areas->i_pk_id}}" name="i_pk_id" id ="i_pk_id">
        @else
            <input type="hidden" class="form-control" value="0" name="i_pk_id" id ="i_pk_id">
        @endif
    
        <div class="col-md-3">
            <div class="form-group form-md-line-input has-success"> 
                
                 <div class="input-icon">
                    <label for="form_control_1">Nombre Area</label>
                {!!Form::text('vc_nombre', null,[
                    'class'=>'form-control',
                    'id'=>'vc_nombre', 
                    'required'=>'true', 
                    'placeholder'=>'Escriba la Area'])!!}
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
                    'placeholder'=>'Escriba la Descripción del Area'])!!}
                    <span class="help-block"></span> 
                    <i class="fa fa-file-text-o"></i>
            </div>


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
                    'id' => 'crear-asignatura']) }}
            </div>
        </div>
    </div>   

</div>



