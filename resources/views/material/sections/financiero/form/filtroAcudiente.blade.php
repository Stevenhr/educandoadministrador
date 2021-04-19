<div class="form-body">
    {!! Form::open(['role' => 'form', 'id' => 'busqueda-estudiante', 'novalidate' => 'novalidate', 'method' => 'POST', 'url' => '']) !!} 
    <div class="row">

        <div class="col-md-2">
        </div>

        <div class="col-md-4">
            <div class="form-group form-md-line-input has-success"> 
                <label for="form_control_2">Vigencia (*)</label> 

                {!!Form::select('vigencia',$years,null,[
                    'class'=>'selectpicker form-control',
                    'data-live-search'=>'true',
                    'id'=>'vigencia', 
                    'title'=>'Seleccione una vigencia',                               
                    'data-live-search'=>'true',
                    'required'=>'true',
                 
                    ])!!}
            </div>                        
        </div>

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
               
    <div class="row">
        
        <div class="col-md-12">
            <div class="form-actions text-center" style="background-color: #74a8ea;">                                            
                {{ Form::submit('Buscar Estudiante', ['class' => 'btn grey', 'id' => 'btn_create']) }}
            </div>
        </div>

    </div>   
    {!! Form::close() !!} 
</div>


