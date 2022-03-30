<?php
    use App\Modulos\Configuracion\Configuracion;
?>
<div class="row">
    {!! Form::open(['role' => 'form', 'id' => 'form-buscar', 'novalidate' => 'novalidate', 'method' => 'POST', 'url' => route('aprobacion-matricula')]) !!} 

    <div class="col-md-4">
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

                    <label for="i_fk_grado">Grado (*)</label>
                        <span class="help-block"></span>
                        <i class="fa fa-cog" aria-hidden="true"></i>
                </div>        
            </div>
        </div>              
    </div>
   
    <div class="col-md-4">
        <div class="form-group form-md-line-input @if ($errors->has('i_fk_years')) has-error @else has-info @endif">
            <br>
            {!!Form::select('i_fk_years',$years, null,['class'=>'form-control selectpicker  pull-right','data-live-search'=>'true','data-container'=>'body','title'=>'Seleccione vigencia'])!!}         
            <label for="i_fk_years">Vigencia(*)</label>
            <span class="help-block"></span>     
        </div> 
    </div>

    <div class="col-md-4">
        <div class="form-group form-md-line-input @if ($errors->has('i_fk_estado')) has-error @else has-info @endif">
            <br>
            {!!Form::select('i_fk_estado',[1 => 'Pendiente de revisión', 2 => 'En revisión', 3=>'Devuelto', 4=>'Cancelado', 5=>'Aprobado', 6=>'Todos'], null,['class'=>'form-control selectpicker  pull-right','data-live-search'=>'true','data-container'=>'body','title'=>'Seleccione Estado'])!!}         
            <label for="i_fk_estado">Estado(*)</label>
            <span class="help-block"></span>         
        </div> 
    </div>

    <div class="col-md-12">
    <br>
        <div class="form-actions text-center" style="background-color: #74a8ea;">                                            
            {{ Form::submit('Buscar', ['class' => 'btn grey', 'id' => 'btn_create']) }}
        </div>
    </div>
    </div>

    {!! Form::close() !!} 
</div>