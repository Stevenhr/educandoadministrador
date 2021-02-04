<div class="form-body">
    @php
        //dd($observacion)  
    @endphp
    <div class="row">
        <input type="hidden" class="form-control" value="{{$docente}}" name="i_fk_id_user" id ="i_fk_id_user">
        @if(isset($observacion))
            <input type="hidden" class="form-control" value="{{$observacion->i_pk_id}}" name="i_pk_id" id ="i_pk_id">
        @else
            <input type="hidden" class="form-control" value="0" name="i_pk_id" id ="i_pk_id">
        @endif
    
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
                <label for="form_control_1">Estudiante (*)</label>
                {!!Form::select('estudiante',[],null,[
                    'class'=>'selectpicker form-control',
                    'data-live-search'=>'true',
                    'id'=>'estudiante', 
                    'title'=>'Seleccione un estudiante.',                               
                    'data-live-search'=>'true',
                    'required'=>'true',    
                ])!!}
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group form-md-line-input has-success"> 
                 <label for="form_control_1">Fecha de la observación (*)</label>
                {!!Form::date('fecha', null,[
                    'class'=>'form-control',
                    'id'=>'fecha', 
                    'required'=>'true', 
                    'placeholder'=>'Seleccione la fecha'])!!}
                    <span class="help-block"></span> 
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group form-md-line-input has-success"> 
                <label for="form_control_1">Observación</label>
                {!!Form::textarea('observacion',null,
                [
                    'class'=>'form-control',
                    'id'=>'observacion', 
                    'required'=>'true', 
                    'row'=>'2',
                    'style'=> 'margin: 0px 46.5px 0px 0px; width: 522px; height: 126px;',   
                ])!!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group form-md-line-input has-success"> 
                <label for="form_control_1">Acciones Pedagógicas</label>
                {!!Form::textarea('acciones',null,
                [
                    'class'=>'form-control',
                    'id'=>'acciones', 
                    'required'=>'true', 
                    'row'=>'2',
                    'style'=> 'margin: 0px 46.5px 0px 0px; width: 522px; height: 126px;',         
                ])!!}
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group form-md-line-input has-success"> 
                <label for="form_control_1">Seguimiento</label>
                {!!Form::textarea('seguimiento',null,
                [
                    'class'=>'form-control',
                    'id'=>'seguimiento', 
                    'required'=>'true', 
                    'row'=>'2',
                    'style'=> 'margin: 0px 46.5px 0px 0px; width: 522px; height: 126px;',
                ])!!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group form-md-line-input has-success"> 
                <label for="form_control_1">Resultado Obtenido</label>
                {!!Form::textarea('obtenido',null,
                [
                    'class'=>'form-control',
                    'id'=>'obtenido', 
                    'required'=>'true', 
                    'row'=>'2',
                    'style'=> 'margin: 0px 46.5px 0px 0px; width: 522px; height: 126px;',
                ])!!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group form-md-line-input has-success"> 
                <label for="form_control_1">Descargos del Estudiante</label>
                {!!Form::textarea('descargos',null,
                [
                    'class'=>'form-control',
                    'id'=>'descargos', 
                    'required'=>'true', 
                    'row'=>'2',
                    'style'=> 'margin: 0px 46.5px 0px 0px; width: 522px; height: 126px;',
                    'disabled' => 'disabled',
                ])!!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group form-md-line-input has-success"> 
                <label for="form_control_1">Compromisos del Estudiante</label>
                {!!Form::textarea('compromisos',null,
                [
                    'class'=>'form-control',
                    'id'=>'compromisos', 
                    'required'=>'true', 
                    'row'=>'2',
                    'style'=> 'margin: 0px 46.5px 0px 0px; width: 522px; height: 126px;',
                    'disabled' => 'disabled',
                ])!!}
            </div>
        </div>


   
    <div class="row">
        
        <div class="col-md-12 form-group form-md-line-input has-success">
            <div class="form-actions noborder">
                {{ Form::submit('Guardar', [
                    'class' => 'btn btn-block green', 
                    'id' => 'crear-concepto']) }}
            </div>
        </div>
    </div>   

</div>



