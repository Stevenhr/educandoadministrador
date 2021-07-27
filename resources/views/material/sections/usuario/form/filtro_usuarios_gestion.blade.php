<div class="form-body">

    <div class="row">

        <div class="col-md-4">
            <div class="form-group form-md-line-input has-success"> 
                <label for="form_control_1">Vigencia (*)</label>
               

                {!!Form::select('vigencia',$years,null,[
                    'class'=>'selectpicker form-control',
                    'data-live-search'=>'true',
                    'id'=>'vigencia', 
                    'title'=>'Seleccione Vigencia',                               
                    'data-live-search'=>'true',
                    'required'=>'true',
                 
                    ])!!}
            </div>

         </div>

          <div class="col-md-4">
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
        <div class="col-md-4">
            <div class="form-group form-md-line-input has-success"> 
                <label for="form_control_1">Grupo (*)</label>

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

         <div class="col-md-12">
            <div class="form-group form-md-line-input has-success"> 
                <label for="form_control_1">Estudiantes (*)</label>
               

                {!!Form::select('estudiantes',[],null,[
                    'class'=>'selectpicker form-control',
                    'data-live-search'=>'true',
                    'id'=>'estudiantes', 
                    'title'=>'Seleccione un estudiante',                               
                    'data-live-search'=>'true',
                    'required'=>'true',
                 
                    ])!!}
            </div>

         </div>

         
    
    <div class="row">
        
        <div class="col-md-12 form-group form-md-line-input has-success">
            <div class="form-actions noborder"> 
                {{ Form::submit('Reestablecer Contraseña', [
                    'class' => 'btn btn-block green', 
                    'id' => 'busqueda_reporte']) }}
            </div>
        </div>
    </div>   

     </div>
</div>