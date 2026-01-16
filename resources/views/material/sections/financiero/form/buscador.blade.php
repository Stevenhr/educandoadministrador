<?php
    use App\Modulos\Configuracion\Configuracion;
?>

    {!! Form::open(['role' => 'form', 'id' => 'busqueda-estudiante', 'novalidate' => 'novalidate', 'method' => 'POST', 'url' => '']) !!} 


    <div class="col-md-6">
        <div class="form-group form-md-line-input @if ($errors->has('i_fk_years')) has-error @else has-info @endif">
            <br>
            {!!Form::number('i_num_acudiente', null, ['class'=>'form-control', 'title'=>'Registre numero de identificación del estudiante'])!!}         
            <label for="i_fk_years">1. N° Documento acudiente</label>
            <span class="help-block"></span>     
        </div> 
    </div>
    <div class="col-md-6">
        <div class="form-group form-md-line-input @if ($errors->has('i_fk_years')) has-error @else has-info @endif">
            <br>
            {!!Form::text('vc_nombre_acudiente', null, ['class'=>'form-control','title'=>'Registre Nombre del acudiente'])!!}         
            <label for="i_fk_years">2. Nombre del acudiente</label>
            <span class="help-block"></span>     
        </div> 
    </div>
    <div class="col-md-12">
    </div>

    <div class="col-md-6">
        <div class="form-group form-md-line-input @if ($errors->has('i_fk_years')) has-error @else has-info @endif">
            <br>
            {!!Form::number('i_num_estudiante', null, ['class'=>'form-control', 'title'=>'Registre numero de identificación del estudiante'])!!}         
            <label for="i_fk_years">3. N° Documento estudiante</label>
            <span class="help-block"></span>     
        </div> 
    </div>
    <div class="col-md-6">
        <div class="form-group form-md-line-input @if ($errors->has('i_fk_years')) has-error @else has-info @endif">
            <br>
            {!!Form::text('vc_nombre_estudiante', null, ['class'=>'form-control','title'=>'Registre Nombre del estudiante'])!!}         
            <label for="i_fk_years">4. Nombre del estudiante</label>
            <span class="help-block"></span>     
        </div> 
    </div>

    <div class="col-md-6">
        <div class="form-group form-md-line-input @if ($errors->has('i_fk_grado')) has-error @else has-info @endif">
            <div class="form-group form-md-line-input has-info">
                <div class="input-icon">
                    {!!Form::select('i_fk_grado[]', 
                    $grados, 
                    [ 'required'],
                    [
                        'id' => 'i_fk_grado',
                        'class'=>'form-control selectpicker',
                        'data-live-search'=>'true',
                        'title'=>'Seleccione el grado.',
                        'required'=>'required',
                        'multiple'=>'multiple',
                        'multiple data-actions-box'=>'true',
                    ])!!}   

                    <label for="i_fk_grado">3. Grado</label>
                        <span class="help-block"></span>
                        <i class="fa fa-cog" aria-hidden="true"></i>
                </div>        
            </div>
        </div>              
    </div>
    <div class="col-md-6">
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                <label for="i_fk_years">Vigencia</label>
                <span class="help-block"></span>  

                <div class="input-group">
                    <div class="icheck-inline">
                      
                        {{-- <label>
                            <input type="radio" name="i_vigencia" checked class="icheck" data-radio="iradio_square-blue" value="2022"> 2022 </label>
                        <label>
                            <input type="radio" name="i_vigencia" class="icheck" data-radio="iradio_square-blue" value="2023"> 2023 </label> 
                        <label>
                            <input type="radio" name="i_vigencia" class="icheck" data-radio="iradio_square-blue" value="2024"> 2024 </label>
                        <label>
                            <input type="radio" name="i_vigencia" class="icheck" data-radio="iradio_square-blue" value="2025"> 2025 </label> --}}
                        <label>
                            <input type="radio" name="i_vigencia" class="icheck" data-radio="iradio_square-blue" value="2026"> 2026 </label>
                    </div>
                </div>

                  
            </div>

        </div>
    </div>


    <div class="col-md-12">
        <div class="form-actions text-center" style="background-color: #74a8ea;">                                            
            {{ Form::submit('Buscar Estudiante', ['class' => 'btn grey', 'id' => 'btn_create']) }}
        </div>
    </div>
 

    {!! Form::close() !!} 
