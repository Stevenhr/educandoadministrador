{!! Form::open(['role' => 'form', 'id' => 'form-datos-adicionales', 'novalidate', 'method' => 'POST', 'url' => ""]) !!}
@php 
$edit2=0;
@endphp
@php 
//dd(json_decode($matriculaDatosAdicional->i_limitaciones));
@endphp

@if($matriculaDatosAdicional)
    @php 
        $edit2=$matriculaDatosAdicional['i_pk_id'];
    @endphp
@endif
{!!Form::hidden('id',$edit2,['class'=>'form-control'])!!} 
{!!Form::hidden('id_matricula',$matricula['i_pk_id'],['class'=>'form-control','placeholder'=>'# de documento'])!!} 


<div class="col-xs-12">
    
    <div class="row">
        <div class="col-md-12">
        <br><br>
        <h5><b>3.1 Discapacidad  o Capacidades Excepcionales (Anexar soporte médico – especialista):</b></h5><hr>
        </div>                                                   
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group form-md-line-input has-info">
                {!!Form::select('i_limitaciones[]',$limitaciones,  ($matriculaDatosAdicional)?json_decode($matriculaDatosAdicional->i_limitaciones):null,['class'=>'selectpicker form-control','data-live-search'=>'true','data-container'=>'body','id'=>'i_limitaciones','multiple'=>'multiple','data-actions-box'=>'true','data-deselect-all-text'=>'Ninguno','data-select-all-text'=>'Todos','data-live-search'=>'true','title'=>'Seleccione Limitaciones','data-size'=>'4'])!!} 
                <label for="i_limitaciones">Limitaciones</label>
            </div>                                   
        </div> 
        <div class="col-md-6">
            <div class="form-group form-md-line-input has-info">
                {!!Form::select('i_capacidades[]',$capacidades, ($matriculaDatosAdicional)?json_decode($matriculaDatosAdicional->i_capacidades):null,['class'=>'selectpicker form-control','data-live-search'=>'true','data-container'=>'body','id'=>'i_capacidades','multiple'=>'multiple','data-actions-box'=>'true','data-deselect-all-text'=>'Ninguno','data-select-all-text'=>'Todos','data-live-search'=>'true','title'=>'Seleccione Capacidades Excepcionales','data-size'=>'4'])!!} 
                <label for="i_capacidades">Capacidades</label>
                <span class="help-block"></span>
            </div>                                   
        </div>                                                   
    </div>

    <div class="row">
        <div class="col-md-12">
        <h5><b>3.2 Información de Salud :</b></h5><hr>
        </div>                                                   
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="form-group form-md-line-input has-info">
                {!!Form::textarea('tx_problematicas', ($matriculaDatosAdicional)?$matriculaDatosAdicional->tx_problematicas:null,['class'=>'form-control','placeholder'=>'Problemáticas: '])!!}           
                <label for="tx_problematicas">Problemáticas de salud presentadas por el estudiante (Anexar soporte médico)</label>
                <span class="help-block"></span>
            </div>                                   
        </div>                                                   
    </div>

    <div class="row">
        <div class="col-md-12">
        <h5><b>3.3 Información adcional de la matricula :</b></h5><hr>
        </div>                                                   
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="form-group form-md-line-input has-info">
                <label for="vc_sector_privado">Proviene del un colegio privado:</label>
                <div class="icheck-inline">
                    @php 
                    if($matriculaDatosAdicional){
                        $vc_sector_p1 = ($matriculaDatosAdicional->vc_sector_privado=='1')?'checked':'';
                        $vc_sector_p0 = ($matriculaDatosAdicional->vc_sector_privado=='0')?'checked':'';
                    }else{
                        $vc_sector_p1 = 'checked';
                        $vc_sector_p0 = '';
                    }
                    @endphp
                    <label>
                        <input type="radio" value="1" name="vc_sector_privado" {{$vc_sector_p1}} class="icheck" data-radio="iradio_square-grey"> Si</label>
                    <label>
                        <input type="radio" value="0" name="vc_sector_privado"  {{$vc_sector_p0}} class="icheck" data-radio="iradio_square-grey"> No</label>
                </div>
                {!!Form::text('vc_sector_privado_cual', ($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_sector_privado_cual:null,['class'=>'form-control','placeholder'=>'Cual'])!!}           
            </div>                                   
        </div>   

        <div class="col-md-3">
            <div class="form-group form-md-line-input has-info">
                <label for="vc_otro_municipio">Proviene de otro municipio:</label>
                <div class="icheck-inline">
                    @php  
                        if($matriculaDatosAdicional){
                            $vc_otro_municipio1 = ($matriculaDatosAdicional->vc_otro_municipio=='1')?'checked':'';
                            $vc_otro_municipio0 = ($matriculaDatosAdicional->vc_otro_municipio=='0')?'checked':'';
                        }else{
                            $vc_otro_municipio1 = 'checked';
                            $vc_otro_municipio0 = '';
                        }
                        
                    @endphp
                    <label>
                        <input type="radio" value="1" name="vc_otro_municipio" {{$vc_otro_municipio1}} class="icheck" data-radio="iradio_square-grey"> Si</label>
                    <label>
                        <input type="radio" value="0" name="vc_otro_municipio" {{$vc_otro_municipio0}} class="icheck" data-radio="iradio_square-grey"> No</label>
                </div>
                {!!Form::text('vc_otro_municipio_cual', ($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_otro_municipio_cual:null,['class'=>'form-control','placeholder'=>'Cual'])!!}           
            </div>                                   
        </div>   

        <div class="col-md-3">
            <div class="form-group form-md-line-input has-info">
                <label for="vc_institu_bienestar">Institucion de bienestar:</label>
                <div class="icheck-inline">
                    @php  
                        if($matriculaDatosAdicional){
                            $vc_institu_bienestar1 = ($matriculaDatosAdicional->vc_institu_bienestar=='1')?'checked':'';
                            $vc_institu_bienestar0 = ($matriculaDatosAdicional->vc_institu_bienestar=='0')?'checked':'';
                        }else{
                            $vc_institu_bienestar1 = 'checked';
                            $vc_institu_bienestar0 = '';
                        }
                    @endphp
                    <label>
                        <input type="radio" value="1" name="vc_institu_bienestar" {{$vc_institu_bienestar1}}  class="icheck" data-radio="iradio_square-grey"> Si</label>
                    <label>
                        <input type="radio" value="0" name="vc_institu_bienestar" {{$vc_institu_bienestar0}}  class="icheck" data-radio="iradio_square-grey"> No</label>
                </div>
                {!!Form::text('vc_institu_bienestar_cual', ($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_institu_bienestar_cual:null,['class'=>'form-control','placeholder'=>'Cual'])!!}           
            </div>                                   
        </div>   

        <div class="col-md-3">
            <div class="form-group form-md-line-input has-info">
                <label for="vc_situa_anterior">Situación academica (*):</label>
                {!!Form::select('vc_situa_anterior',$situacion_academica,($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_situa_anterior:null,['class'=>'form-control selectpicker','data-live-search'=>'true','id'=>'vc_situa_anterior','title'=>'Indique la sitiación'])!!}                                
                <span class="help-block  @if ($errors->has('vc_situa_anterior')) help-block-error @endif">@if ($errors->has('vc_situa_anterior')) {{ $errors->first('vc_situa_anterior')}}  @endif</span>
            </div>                                   
        </div>                                                   
    </div>


    <div class="row">
        <div class="col-md-12">
        <h5><b>3.4 Familiar 1:</b></h5><hr>
        </div>                                                   
    </div>
    <div class="row">
        <div class="col-md-3 " >
            <div class="form-group form-md-line-input has-info ">
                {!!Form::select('i_fk_tipo_documento_f1',$tipoDocumentos,($matriculaDatosAdicional)?$matriculaDatosAdicional->i_fk_tipo_documento_f1:null,['class'=>'form-control selectpicker','data-live-search'=>'true','title'=>'Indique el tipo de documento'])!!}                                
                <label for="i_fk_tipo_documento_f1">Tipo de documento (*)</label>
                <span class="help-block  @if ($errors->has('i_fk_tipo_documento_f1')) help-block-error @endif">@if ($errors->has('i_fk_tipo_documento_f1')) {{ $errors->first('i_fk_tipo_documento_f1')}}  @endif</span>
            </div>                                   
        </div>
        <div class="col-md-3 ">
            <div class="form-group form-md-line-input has-info ">
                <div class="input-icon">
                    {!!Form::text('vc_num_documento_f1', ($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_num_documento_f1:null,['class'=>'form-control','placeholder'=>'# de documento'])!!} 
                    <label for="vc_num_documento_f1">Número de documento (*)</label>
                    <span class="help-block @if ($errors->has('vc_num_documento_f1')) help-block-error @endif">@if ($errors->has('vc_num_documento_f1')) {{ $errors->first('vc_num_documento_f1')}}  @endif</span>
                    <i class="fa fa-user-o"></i>
                </div>                
            </div>                 
        </div> 
        <div class="col-md-3">
            <div class="form-group form-md-line-input has-info">
                {!!Form::select('i_fk_departamento_f1',$departamentos,  ($matriculaDatosAdicional)?$matriculaDatosAdicional->i_fk_departamento_f1:null,['class'=>'form-control selectpicker pull-right','id'=>'i_fk_departamento_f1','data-live-search'=>'true','title'=>'Seleccione la departamento','data-size'=>'7'])!!}                                
                <label for="i_fk_departamento">Departamento Expidición (*)</label>
                <span class="help-block"></span>
            </div>                                   
        </div> 
        <div class="col-md-3">
            <div class="form-group form-md-line-input has-info">
                {!!Form::select('i_fk_municipio_f1',[],($matriculaDatosAdicional)?$matriculaDatosAdicional->i_fk_municipio_f1:null,['class'=>'form-control selectpicker pull-right','data-live-search'=>'true','id'=>'i_fk_municipio_f1','title'=>'Seleccione la municipio','data-size'=>'7'])!!}                                
                <label for="i_fk_municipio_f1">Municipio Expidición(*)</label>
                <span class="help-block"></span>
            </div>                                   
        </div>                                                   
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="form-group form-md-line-input @if ($errors->has('name_f1')) has-error @else has-info @endif">
                <div class="input-icon">
                    {!!Form::text('name_f1',($matriculaDatosAdicional)?$matriculaDatosAdicional->name_f1:null,['class'=>'form-control mayuscula','placeholder'=>'Primer nombre'])!!} 
                    <label for="name_f1">Primer nombre (*)</label>  
                    <i class="fa fa-address-book"></i>                                                
                    <span class="help-block @if ($errors->has('name_f1')) help-block-error @endif">@if ($errors->has('name_f1')) {{ $errors->first('name_f1')}}  @endif</span>
                </div>
            </div>                                
        </div>
        <div class="col-md-3">
            <div class="form-group form-md-line-input has-info">
                <div class="input-icon">
                    {!!Form::text('vc_segundo_nombre_f1',($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_segundo_nombre_f1:null,['class'=>'form-control mayuscula','placeholder'=>'Segundo nombre'])!!} 
                    <label for="vc_segundo_nombre_f1">Segundo nombre</label>                                                
                    <i class="fa fa-address-book"></i>  
                    <span class="help-block"></span>
                </div>
            </div>                 
        </div>
        <div class="col-md-3">
            <div class="form-group form-md-line-input @if ($errors->has('vc_primer_apellido_f1')) has-error @else has-info @endif">
                <div class="input-icon">
                    {!!Form::text('vc_primer_apellido_f1',($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_primer_apellido_f1:null,['class'=>'form-control mayuscula','placeholder'=>'Primer Apellido (*)'])!!} 
                    <label for="vc_primer_apellido_f1">Primer Apellido (*)</label>                                                
                    <i class="fa fa-address-book"></i>  
                    <span class="help-block @if ($errors->has('vc_primer_apellido_f1')) help-block-error @endif">@if ($errors->has('vc_primer_apellido_f1')) {{ $errors->first('vc_primer_apellido_f1')}}  @endif</span>
                </div>
            </div>                    
        </div>
        <div class="col-md-3">
            <div class="form-group form-md-line-input has-info">
                <div class="input-icon">
                    {!!Form::text('vc_segundo_apellido_f1',($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_segundo_apellido_f1:null,['class'=>'form-control mayuscula','placeholder'=>'Segundo Apellido'])!!} 
                    <label for="vc_segundo_apellido_f1">Segundo Apellido</label>                                                
                    <i class="fa fa-address-book"></i>  
                    <span class="help-block"></span>
                </div>
            </div>                  
        </div>                                    
    </div>   

    <div class="row">
        <div class="col-md-3">
            <div class="form-group form-md-line-input @if ($errors->has('vc_direccion_f1')) has-error @else has-info @endif">
                <div class="input-icon">    
                    {!!Form::text('vc_direccion_f1',($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_direccion_f1:null,['class'=>'form-control'])!!}                                                             
                    <label for="vc_direccion_f1">Dirección Residencia (*) </label>
                    <i class="fa fa-calendar"></i>
                    <span class="help-block @if ($errors->has('vc_direccion_f1')) help-block-error @endif">@if ($errors->has('vc_direccion_f1')) {{ $errors->first('vc_direccion_f1')}}  @endif</span>
                </div>
            </div>                
        </div> 
        <div class="col-md-3">
            <div class="form-group form-md-line-input @if ($errors->has('vc_telefono_f1')) has-error @else has-info @endif">
                <div class="input-icon">    
                    {!!Form::text('vc_telefono_f1',($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_telefono_f1:null,['class'=>'form-control'])!!}                                                             
                    <label for="vc_telefono_f1">Numero telefonico </label>
                    <i class="fa fa-calendar"></i>
                    <span class="help-block @if ($errors->has('vc_telefono_f1')) help-block-error @endif">@if ($errors->has('vc_telefono_f1')) {{ $errors->first('vc_telefono_f1')}}  @endif</span>
                </div>
            </div>                
        </div> 
        <div class="col-md-3">
            <div class="form-group form-md-line-input @if ($errors->has('vc_celular_f1')) has-error @else has-info @endif">
                <div class="input-icon">    
                    {!!Form::text('vc_celular_f1',($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_celular_f1:null,['class'=>'form-control'])!!}                                                             
                    <label for="vc_celular_f1">Numero Celular (*) </label>
                    <i class="fa fa-calendar"></i>
                    <span class="help-block @if ($errors->has('vc_celular_f1')) help-block-error @endif">@if ($errors->has('vc_celular_f1')) {{ $errors->first('vc_celular_f1')}}  @endif</span>
                </div>
            </div>                
        </div> 
        <div class="col-md-3">
            <div class="form-group form-md-line-input @if ($errors->has('vc_parentesco_f1')) has-error @else has-info @endif">
                <div class="input-icon">    
                    {!!Form::text('vc_parentesco_f1',($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_parentesco_f1:null,['class'=>'form-control'])!!}                                                             
                    <label for="vc_parentesco_f1">Parentesco (*) </label>
                    <i class="fa fa-address-book"></i>
                    <span class="help-block @if ($errors->has('vc_parentesco_f1')) help-block-error @endif">@if ($errors->has('vc_parentesco_f1')) {{ $errors->first('vc_parentesco_f1')}}  @endif</span>
                </div>
            </div>                
        </div>                                              
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="form-group form-md-line-input @if ($errors->has('vc_pais_f1')) has-error @else has-info @endif">
                <div class="input-icon">    
                    {!!Form::text('vc_pais_f1',($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_pais_f1:null,['class'=>'form-control'])!!}                                                             
                    <label for="vc_pais_f1">Pais (Si es extranjero) </label>
                    <i class="fa fa-calendar"></i>
                    <span class="help-block @if ($errors->has('vc_pais_f1')) help-block-error @endif">@if ($errors->has('vc_pais_f1')) {{ $errors->first('vc_pais_f1')}}  @endif</span>
                </div>
            </div>                
        </div> 
        <div class="col-md-3">
            <div class="form-group form-md-line-input @if ($errors->has('d_fecha_vencimiento_f1')) has-error @else has-info @endif">
                <div class="input-icon">    
                    {!!Form::text('d_fecha_vencimiento_f1',($matriculaDatosAdicional)?$matriculaDatosAdicional->d_fecha_vencimiento_f1:null,['class'=>'form-control datepicker', 'readonly'=>'readonly'])!!}                                                             
                    <label for="d_fecha_vencimiento_f1">Fecha de vencimiento (Si es extranjero) </label>
                    <i class="fa fa-calendar"></i>
                    <span class="help-block @if ($errors->has('d_fecha_vencimiento_f1')) help-block-error @endif">@if ($errors->has('d_fecha_vencimiento_f1')) {{ $errors->first('d_fecha_vencimiento_f1')}}  @endif</span>
                </div>
            </div>                
        </div> 
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="form-group form-md-line-input @if ($errors->has('vc_acudiente_f1')) has-error @else has-info @endif">
                <div class="input-icon">    
                    <label for="vc_acudiente_f1">Acudiente (*) </label>
                    {!! Field::checkbox('vc_acudiente_f1', old('remember'), ['label' => 'Si / no', (isset($matriculaDatosAdicional->vc_acudiente_f1)) ? 'checked' : '']) !!}                                                             
                </div>
            </div>                
        </div>                            
    </div>




    
    <div class="row">
        <div class="col-md-12">
        <h5><b>3.5 Familiar 2:</b></h5><hr>
        </div>                                                   
    </div>
    <div class="row">
        <div class="col-md-3 " >
            <div class="form-group form-md-line-input has-info ">
                {!!Form::select('i_fk_tipo_documento_f2',$tipoDocumentos,($matriculaDatosAdicional)?$matriculaDatosAdicional->i_fk_tipo_documento_f2:null,['class'=>'form-control selectpicker','data-live-search'=>'true','title'=>'Indique el tipo de documento'])!!}                                
                <label for="i_fk_tipo_documento_f2">Tipo de documento (*)</label>
                <span class="help-block  @if ($errors->has('i_fk_tipo_documento_f2')) help-block-error @endif">@if ($errors->has('i_fk_tipo_documento_f2')) {{ $errors->first('i_fk_tipo_documento_f2')}}  @endif</span>
            </div>                                   
        </div>
        <div class="col-md-3 ">
            <div class="form-group form-md-line-input has-info ">
                <div class="input-icon">
                    {!!Form::text('vc_num_documento_f2',($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_num_documento_f2:null,['class'=>'form-control','placeholder'=>'# de documento'])!!} 
                    <label for="vc_num_documento_f2">Número de documento (*)</label>
                    <span class="help-block @if ($errors->has('vc_num_documento_f2')) help-block-error @endif">@if ($errors->has('vc_num_documento_f2')) {{ $errors->first('vc_num_documento_f2')}}  @endif</span>
                    <i class="fa fa-user-o"></i>
                </div>                
            </div>                 
        </div> 
        <div class="col-md-3">
            <div class="form-group form-md-line-input has-info">
                {!!Form::select('i_fk_departamento_f2',$departamentos, ($matriculaDatosAdicional)?$matriculaDatosAdicional->i_fk_departamento_f2:null,['class'=>'form-control selectpicker pull-right','id'=>'i_fk_departamento_f2','data-live-search'=>'true','title'=>'Seleccione la departamento','data-size'=>'7'])!!}                                
                <label for="i_fk_departamento">Departamento Expidición (*)</label>
                <span class="help-block"></span>
            </div>                                   
        </div> 
        <div class="col-md-3">
            <div class="form-group form-md-line-input has-info">
                {!!Form::select('i_fk_municipio_f2',[],($matriculaDatosAdicional)?$matriculaDatosAdicional->i_fk_municipio_f2:null,['class'=>'form-control selectpicker pull-right','data-live-search'=>'true','id'=>'i_fk_municipio_f2','title'=>'Seleccione la municipio','data-size'=>'7'])!!}                                
                <label for="i_fk_municipio_f2">Municipio Expidición(*)</label>
                <span class="help-block"></span>
            </div>                                   
        </div>                                                   
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="form-group form-md-line-input @if ($errors->has('name_f2')) has-error @else has-info @endif">
                <div class="input-icon">
                    {!!Form::text('name_f2',($matriculaDatosAdicional)?$matriculaDatosAdicional->name_f2:null,['class'=>'form-control mayuscula','placeholder'=>'Primer nombre'])!!} 
                    <label for="name_f2">Primer nombre (*)</label>  
                    <i class="fa fa-address-book"></i>                                                
                    <span class="help-block @if ($errors->has('name_f2')) help-block-error @endif">@if ($errors->has('name_f2')) {{ $errors->first('name_f2')}}  @endif</span>
                </div>
            </div>                                
        </div>
        <div class="col-md-3">
            <div class="form-group form-md-line-input has-info">
                <div class="input-icon">
                    {!!Form::text('vc_segundo_nombre_f2',($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_segundo_nombre_f2:null,['class'=>'form-control mayuscula','placeholder'=>'Segundo nombre'])!!} 
                    <label for="vc_segundo_nombre_f2">Segundo nombre</label>                                                
                    <i class="fa fa-address-book"></i>  
                    <span class="help-block"></span>
                </div>
            </div>                 
        </div>
        <div class="col-md-3">
            <div class="form-group form-md-line-input @if ($errors->has('vc_primer_apellido_f2')) has-error @else has-info @endif">
                <div class="input-icon">
                    {!!Form::text('vc_primer_apellido_f2',($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_primer_apellido_f2:null,['class'=>'form-control mayuscula','placeholder'=>'Primer Apellido (*)'])!!} 
                    <label for="vc_primer_apellido_f2">Primer Apellido (*)</label>                                                
                    <i class="fa fa-address-book"></i>  
                    <span class="help-block @if ($errors->has('vc_primer_apellido_f2')) help-block-error @endif">@if ($errors->has('vc_primer_apellido_f2')) {{ $errors->first('vc_primer_apellido_f2')}}  @endif</span>
                </div>
            </div>                    
        </div>
        <div class="col-md-3">
            <div class="form-group form-md-line-input has-info">
                <div class="input-icon">
                    {!!Form::text('vc_segundo_apellido_f2',($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_segundo_apellido_f2:null,['class'=>'form-control mayuscula','placeholder'=>'Segundo Apellido'])!!} 
                    <label for="vc_segundo_apellido_f2">Segundo Apellido</label>                                                
                    <i class="fa fa-address-book"></i>  
                    <span class="help-block"></span>
                </div>
            </div>                  
        </div>                                    
    </div>   

    <div class="row">
        <div class="col-md-3">
            <div class="form-group form-md-line-input @if ($errors->has('vc_direccion_f2')) has-error @else has-info @endif">
                <div class="input-icon">    
                    {!!Form::text('vc_direccion_f2',($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_direccion_f2:null,['class'=>'form-control'])!!}                                                             
                    <label for="vc_direccion_f2">Direccion Recidencia (*) </label>
                    <i class="fa fa-calendar"></i>
                    <span class="help-block @if ($errors->has('vc_direccion_f2')) help-block-error @endif">@if ($errors->has('vc_direccion_f2')) {{ $errors->first('vc_direccion_f2')}}  @endif</span>
                </div>
            </div>                
        </div> 
        <div class="col-md-3">
            <div class="form-group form-md-line-input @if ($errors->has('vc_telefono_f2')) has-error @else has-info @endif">
                <div class="input-icon">    
                    {!!Form::text('vc_telefono_f2',($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_telefono_f2:null,['class'=>'form-control'])!!}                                                             
                    <label for="vc_telefono_f2">Numero telefonico </label>
                    <i class="fa fa-calendar"></i>
                    <span class="help-block @if ($errors->has('vc_telefono_f2')) help-block-error @endif">@if ($errors->has('vc_telefono_f2')) {{ $errors->first('vc_telefono_f2')}}  @endif</span>
                </div>
            </div>                
        </div> 
        <div class="col-md-3">
            <div class="form-group form-md-line-input @if ($errors->has('vc_celular_f2')) has-error @else has-info @endif">
                <div class="input-icon">    
                    {!!Form::text('vc_celular_f2',($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_celular_f2:null,['class'=>'form-control'])!!}                                                             
                    <label for="vc_celular_f2">Numero Celular (*) </label>
                    <i class="fa fa-calendar"></i>
                    <span class="help-block @if ($errors->has('vc_celular_f2')) help-block-error @endif">@if ($errors->has('vc_celular_f2')) {{ $errors->first('vc_celular_f2')}}  @endif</span>
                </div>
            </div>                
        </div> 
        <div class="col-md-3">
            <div class="form-group form-md-line-input @if ($errors->has('vc_parentesco_f2')) has-error @else has-info @endif">
                <div class="input-icon">    
                    {!!Form::text('vc_parentesco_f2',($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_parentesco_f2:null,['class'=>'form-control'])!!}                                                             
                    <label for="vc_parentesco_f2">Parentesco (*) </label>
                    <i class="fa fa-address-book"></i>
                    <span class="help-block @if ($errors->has('vc_parentesco_f2')) help-block-error @endif">@if ($errors->has('vc_parentesco_f2')) {{ $errors->first('vc_parentesco_f2')}}  @endif</span>
                </div>
            </div>                
        </div>                                              
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="form-group form-md-line-input @if ($errors->has('vc_pais_f2')) has-error @else has-info @endif">
                <div class="input-icon">    
                    {!!Form::text('vc_pais_f2',($matriculaDatosAdicional)?$matriculaDatosAdicional->vc_pais_f2:null,['class'=>'form-control'])!!}                                                             
                    <label for="vc_pais_f2">Pais (Si es extranjero) </label>
                    <i class="fa fa-calendar"></i>
                    <span class="help-block @if ($errors->has('vc_pais_f2')) help-block-error @endif">@if ($errors->has('vc_pais_f2')) {{ $errors->first('vc_pais_f2')}}  @endif</span>
                </div>
            </div>                
        </div> 
        <div class="col-md-3">
            <div class="form-group form-md-line-input @if ($errors->has('d_fecha_vencimiento_f2')) has-error @else has-info @endif">
                <div class="input-icon">    
                    {!!Form::text('d_fecha_vencimiento_f2',($matriculaDatosAdicional)?$matriculaDatosAdicional->d_fecha_vencimiento_f2:null,['class'=>'form-control datepicker', 'readonly'=>'readonly'])!!}                                                             
                    <label for="d_fecha_vencimiento_f2">Fecha de vencimiento (Si es extranjero) </label>
                    <i class="fa fa-calendar"></i>
                    <span class="help-block @if ($errors->has('d_fecha_vencimiento_f2')) help-block-error @endif">@if ($errors->has('d_fecha_vencimiento_f2')) {{ $errors->first('d_fecha_vencimiento_f2')}}  @endif</span>
                </div>
            </div>                
        </div> 
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="form-group form-md-line-input @if ($errors->has('vc_acudiente_f2')) has-error @else has-info @endif">
                <div class="input-icon">    
                    <label for="vc_acudiente_f2">Acudiente (*) </label>
                    {!! Field::checkbox('vc_acudiente_f2', old('remember'), ['label' => 'Si / no', (isset($matriculaDatosAdicional->vc_acudiente_f2)) ? 'checked' : '' ]) !!}                                                             
                </div>
            </div>                
        </div>                            
    </div>

    <div class="row mb-3"></div>
    <div class="form-actions noborder">
        {{ Form::submit('Guardar Información Adicional', ['class' => 'form-control btn blue']) }}
    </div>     
    <div class="row mb-3"></div>        
</div>     
{!! Form::close() !!}
