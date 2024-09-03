{!! Form::open(['role' => 'form', 'id' => 'form-datos-personales', 'novalidate', 'method' => 'POST', 'url' => route('datosmatricula.store')]) !!}
@php 
$edit=0;
$imagen_foto="";
@endphp

@if($matriculaDatos)
    @php 
        $edit= ($matriculaDatosBandera) ? $matriculaDatos['i_pk_id'] : 0 ;
        $imagen_foto= ($matriculaDatosBandera) ? $matriculaDatos->vc_imagen_foto : (($matriculaDatosPasada) ? $matriculaDatosPasada->vc_imagen_foto : "") ;
    @endphp
@endif

{!!Form::hidden('id',$edit,['class'=>'form-control'])!!} 
{!!Form::hidden('idimagen',$imagen_foto,['class'=>'form-control'])!!} 
{!!Form::hidden('id_matricula',$matricula['i_pk_id'],['class'=>'form-control','placeholder'=>'# de documento'])!!} 

@php 
//dd($matriculaDatos);
@endphp
<div class="col-xs-12">

 <div class="row">
    <div class="col-md-12">
    <h5><b>1.1 Datos Personales del estudiante:</b></h5><hr>
    </div>                                                   
 </div>
 <div class="row">
     <div class="col-md-3 " >
         <div class="form-group form-md-line-input has-info ">
             {!!Form::select('i_fk_tipo_documento',$tipoDocumentos, ($matriculaDatos)?$matriculaDatos->i_fk_tipo_documento:null,['class'=>'form-control selectpicker dropup','data-live-search'=>'true','title'=>'Indique el tipo de documento'])!!}                                
             <label for="i_fk_tipo_documento">Tipo de documento (*)</label>
             <span class="help-block  @if ($errors->has('i_fk_tipo_documento')) help-block-error @endif">@if ($errors->has('i_fk_tipo_documento')) {{ $errors->first('i_fk_tipo_documento')}}  @endif</span>
         </div>                                   
     </div>
     <div class="col-md-3 ">
         <div class="form-group form-md-line-input has-info ">
             <div class="input-icon">
                 {!!Form::text('vc_num_documento', ($matriculaDatos)?$matriculaDatos->vc_num_documento:null,['class'=>'form-control','placeholder'=>'# de documento'])!!} 
                 <label for="vc_num_documento">Número de documento (*)</label>
                 <span class="help-block @if ($errors->has('vc_num_documento')) help-block-error @endif">@if ($errors->has('vc_num_documento')) {{ $errors->first('vc_num_documento')}}  @endif</span>
                 <i class="fa fa-user-o"></i>
             </div>                
         </div>                 
     </div> 
     <div class="col-md-3">
         <div class="form-group form-md-line-input has-info">
             {!!Form::select('i_fk_departamento',$departamentos, ($matriculaDatos)?$matriculaDatos->i_fk_departamento:null,['class'=>'form-control selectpicker','id'=>'i_fk_departamento','data-live-search'=>'true','title'=>'Seleccione la departamento','data-size'=>'7'])!!}                                
             <label for="i_fk_departamento">Departamento Expidición (*)</label>
             <span class="help-block"></span>
         </div>                                   
     </div> 
     <div class="col-md-3">
         <div class="form-group form-md-line-input has-info">
             {!!Form::select('i_fk_municipio', $municipio_expedi, ($matriculaDatos)?$matriculaDatos->i_fk_municipio:null,['class'=>'form-control selectpicker','data-live-search'=>'true','id'=>'i_fk_municipio','title'=>'Seleccione la municipio','data-size'=>'7'])!!}                                
             <label for="i_fk_municipio">Municipio Expedición(*)</label>
             <span class="help-block"></span>
         </div>      
        
                             
     </div>                                                   
 </div>

 <div class="row">
     <div class="col-md-3">
         <div class="form-group form-md-line-input @if ($errors->has('name')) has-error @else has-info @endif">
             <div class="input-icon">
                 {!!Form::text('name',($matriculaDatos)?$matriculaDatos->name:null,['class'=>'form-control mayuscula','placeholder'=>'Primer nombre'])!!} 
                 <label for="name">Primer nombre (*)</label>  
                 <i class="fa fa-address-book"></i>                                                
                 <span class="help-block @if ($errors->has('name')) help-block-error @endif">@if ($errors->has('name')) {{ $errors->first('name')}}  @endif</span>
             </div>
         </div>                                
     </div>
     <div class="col-md-3">
         <div class="form-group form-md-line-input has-info">
             <div class="input-icon">
                 {!!Form::text('vc_segundo_nombre',($matriculaDatos)?$matriculaDatos->vc_segundo_nombre:null,['class'=>'form-control mayuscula','placeholder'=>'Segundo nombre'])!!} 
                 <label for="vc_segundo_nombre">Segundo nombre</label>                                                
                 <i class="fa fa-address-book"></i>  
                 <span class="help-block"></span>
             </div>
         </div>                 
     </div>
     <div class="col-md-3">
         <div class="form-group form-md-line-input @if ($errors->has('vc_primer_apellido')) has-error @else has-info @endif">
             <div class="input-icon">
                 {!!Form::text('vc_primer_apellido',($matriculaDatos)?$matriculaDatos->vc_primer_apellido:null,['class'=>'form-control mayuscula','placeholder'=>'Primer Apellido (*)'])!!} 
                 <label for="vc_primer_apellido">Primer Apellido (*)</label>                                                
                 <i class="fa fa-address-book"></i>  
                 <span class="help-block @if ($errors->has('vc_primer_apellido')) help-block-error @endif">@if ($errors->has('vc_primer_apellido')) {{ $errors->first('vc_primer_apellido')}}  @endif</span>
             </div>
         </div>                    
     </div>
     <div class="col-md-3">
         <div class="form-group form-md-line-input has-info">
             <div class="input-icon">
                 {!!Form::text('vc_segundo_apellido',($matriculaDatos)?$matriculaDatos->vc_segundo_apellido:null,['class'=>'form-control mayuscula','placeholder'=>'Segundo Apellido'])!!} 
                 <label for="vc_segundo_apellido">Segundo Apellido</label>                                                
                 <i class="fa fa-address-book"></i>  
                 <span class="help-block"></span>
             </div>
         </div>                  
     </div>                                    
 </div>   

 <div class="row">
    <div class="col-md-3">
         <div class="form-group form-md-line-input @if ( $errors->has('i_fk_genero')) has-error @else has-info @endif">
             {!!Form::select('i_fk_genero',$generos,($matriculaDatos)?$matriculaDatos->i_fk_genero:null,['class'=>'form-control selectpicker','data-live-search'=>'true','title'=>'Genero'])!!}                                
             <label for="i_fk_genero">Genero (*)</label>
             <span class="help-block @if ($errors->has('i_fk_genero')) help-block-error @endif">@if ($errors->has('i_fk_genero')) {{ $errors->first('i_fk_genero')}}  @endif</span>
         </div>                  
     </div>
     <div class="col-md-3">
         <div class="form-group form-md-line-input @if ($errors->has('dt_fecha_nacimiento')) has-error @else has-info @endif">
             <div class="input-icon">    
                 {!!Form::text('dt_fecha_nacimiento',($matriculaDatos)?$matriculaDatos->dt_fecha_nacimiento:null,['class'=>'form-control datepicker', 'readonly'=>'readonly'])!!}                                                             
                 <label for="dt_fecha_nacimiento">Fecha de Nacimiento (*) </label>
                 <i class="fa fa-calendar"></i>
                 <span class="help-block @if ($errors->has('dt_fecha_nacimiento')) help-block-error @endif">@if ($errors->has('dt_fecha_nacimiento')) {{ $errors->first('dt_fecha_nacimiento')}}  @endif</span>
             </div>
         </div>                
     </div> 
     <div class="col-md-3">
         <div class="form-group form-md-line-input has-info">
             {!!Form::select('i_fk_departamento_naci',$departamentos, ($matriculaDatos)?$matriculaDatos->i_fk_departamento_naci:null,['class'=>'form-control selectpicker','id'=>'i_fk_departamento_naci','data-live-search'=>'true','title'=>'Seleccione la departamento','data-size'=>'7'])!!}                                
             <label for="i_fk_departamento_naci">Departamento Nacimiento (*)</label>
             <span class="help-block"></span>
         </div>                                   
     </div> 
     <div class="col-md-3">
         <div class="form-group form-md-line-input has-info">
             {!!Form::select('i_fk_municipio_naci',$municipio_naci, ($matriculaDatos)?$matriculaDatos->i_fk_municipio_naci:null,['class'=>'form-control selectpicker','id'=>'i_fk_municipio_naci','data-live-search'=>'true','title'=>'Seleccione la municipio','data-size'=>'7'])!!}                                
             <label for="i_fk_municipio_naci">Municipio Nacimiento(*)</label>
             <span class="help-block"></span>
         </div>                                   
     </div>                                                   
 </div>

 <div class="row">
    <div class="col-md-12">
    <h5><b>1.2 Dirección de Residencia del estudiante:</b></h5><hr>
    </div>                                                   
 </div>

 <div class="row">
     <div class="col-md-6">
         <div class="form-group form-md-line-input has-info">
             <div class="input-icon">
                 {!!Form::text('vc_direccion',($matriculaDatos)?$matriculaDatos->vc_direccion:null,['class'=>'form-control mayuscula','placeholder'=>'Dirección'])!!} 
                 <label for="vc_direccion">Dirección (*)</label>                              
                 <i class="fa fa-info"></i>                                           
                 <span class="help-block"></span>
             </div>
         </div>                   
     </div> 
     <div class="col-md-3">
         <div class="form-group form-md-line-input has-info">
        
             {!!Form::select('i_fk_departamento_resi',$departamentos, ($matriculaDatos)?$matriculaDatos->i_fk_departamento_resi:null,['class'=>'form-control selectpicker','id'=>'i_fk_departamento_resi','data-live-search'=>'true','title'=>'Seleccione la departamento','data-size'=>'7'])!!}                                
             <label for="i_fk_departamento_resi">Departamento Residencia (*)</label>
             <span class="help-block"></span>
         </div>                                   
     </div> 
     <div class="col-md-3">
         <div class="form-group form-md-line-input has-info">
             {!!Form::select('i_fk_municipio_resi',$municipio_resi, ($matriculaDatos) ? $matriculaDatos->i_fk_municipio_resi : null ,['class'=>'form-control selectpicker','id'=>'i_fk_municipio_resi','data-live-search'=>'true','title'=>'Seleccione la municipio','data-size'=>'7'])!!}                                
             <label for="i_fk_municipio_resi">Municipio Residencia(*)</label>
             <span class="help-block"></span>
         </div>                                   
     </div>       
                                      
 </div> 
 <div class="row">
     <div class="col-md-3">
         <div class="form-group form-md-line-input has-info">
             <div class="input-icon">
                 {!!Form::text('vc_barrio',($matriculaDatos)?$matriculaDatos->vc_barrio:null,['class'=>'form-control mayuscula','placeholder'=>'Barrio'])!!} 
                 <label for="vc_barrio">Barrio (*)</label>                              
                 <i class="fa fa-info"></i>                                           
                 <span class="help-block"></span>
             </div>
         </div>                   
     </div>   
     <div class="col-md-3">
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!!Form::text('vc_torre',($matriculaDatos)?$matriculaDatos->vc_torre:null,['class'=>'form-control','placeholder'=>'Torre'])!!} 
                <label for="vc_telefono">Torre (*)</label>   
                <i class="fa fa-building"></i>                                               
                <span class="help-block"></span>
            </div>
        </div>              
    </div>
    <div class="col-md-3">
        <div class="form-group form-md-line-input has-info">
            <div class="input-icon">
                {!! Form::text('vc_apartamento', ($matriculaDatos && $matriculaDatos->vc_apartamento) ? $matriculaDatos->vc_apartamento : 'N/A', ['class' => 'form-control', 'placeholder' => 'Apartamento']) !!}
                <label for="vc_apartamento">Apartamento (*)</label>
                <i class="fa fa-map-signs"></i>
                <span class="help-block"></span>
            </div>
        </div>
                  
    </div>
     <div class="col-md-3">
         <div class="form-group form-md-line-input has-info">
             <div class="input-icon">
                 {!!Form::text('vc_zona',($matriculaDatos)?$matriculaDatos->vc_zona:null,['class'=>'form-control','placeholder'=>'Zona'])!!} 
                 <label for="vc_zona">Zona</label> 
                 <i class="fa fa-map-marker"></i>                                               
                 <span class="help-block"></span>
             </div>
         </div>                 
     </div>
                  
     <div class="col-md-3">
         <div class="form-group form-md-line-input has-info">
             <div class="input-icon">
                 {!!Form::text('vc_telefono',($matriculaDatos)?$matriculaDatos->vc_telefono:null,['class'=>'form-control','placeholder'=>'Teléfono'])!!} 
                 <label for="vc_telefono">Teléfono</label>   
                 <i class="fa fa-phone"></i>                                               
                 <span class="help-block"></span>
             </div>
         </div>              
     </div>

                                          
 </div> 

 <div class="row">
    <div class="col-md-12">
    <h5><b>1.3 Afiliación sistema de salud del estudiante:</b></h5><hr>
    </div>                                                   
 </div>

 <div class="row">

     <div class="col-md-3">
         <div class="form-group form-md-line-input @if ( $errors->has('i_fk_id_eps')) has-error @else has-info @endif">
             {!!Form::select('i_fk_id_eps',$eps,($matriculaDatos)?$matriculaDatos->i_fk_id_eps:null,['class'=>'form-control selectpicker dropup','data-live-search'=>'true','title'=>'EPS','data-size'=>'3'])!!}                           
             <label for="i_fk_id_eps">EPS (*)</label>  
             <span class="help-block @if ($errors->has('i_fk_id_eps')) help-block-error @endif">@if ($errors->has('i_fk_id_eps')) {{ $errors->first('i_fk_id_eps')}}  @endif</span>
         </div>                                
     </div>  
     <div class="col-md-3">
         <div class="form-group form-md-line-input @if ( $errors->has('vc_ips')) has-error @else has-info @endif">
             {!!Form::text('vc_ips',($matriculaDatos)?$matriculaDatos->vc_ips:null,['class'=>'form-control','placeholder'=>'IPS'])!!} 
             <label for="vc_ips">IPS (*)</label>  
             <span class="help-block @if ($errors->has('vc_ips')) help-block-error @endif">@if ($errors->has('vc_ips')) {{ $errors->first('vc_ips')}}  @endif</span>
         </div>                                
     </div>  
     <div class="col-md-3">
         <div class="form-group form-md-line-input @if ( $errors->has('vc_ars')) has-error @else has-info @endif">
            {!!Form::text('vc_ars',($matriculaDatos)?$matriculaDatos->vc_ars:null,['class'=>'form-control','placeholder'=>'ARS'])!!} 
             <label for="vc_ars">ARS </label>  
             <span class="help-block @if ($errors->has('vc_ars')) help-block-error @endif">@if ($errors->has('vc_ars')) {{ $errors->first('vc_ars')}}  @endif</span>
         </div>                                
     </div>  
     <div class="col-md-3">
         <div class="form-group form-md-line-input @if ( $errors->has('i_fk_id_tipo_sangre')) has-error @else has-info @endif">
             {!!Form::select('i_fk_id_tipo_sangre',$tipo_sangre,($matriculaDatos)?$matriculaDatos->i_fk_id_tipo_sangre:null,['class'=>'form-control selectpicker dropup','data-live-search'=>'true','title'=>'Tipo de sangre','data-size'=>'3'])!!}                           
             <label for="i_fk_id_tipo_sangre">Tipo de Sangre (*)</label>  
             <span class="help-block @if ($errors->has('i_fk_id_tipo_sangre')) help-block-error @endif">@if ($errors->has('i_fk_id_tipo_sangre')) {{ $errors->first('i_fk_id_tipo_sangre')}}  @endif</span>
         </div>                                
     </div>  
                                          
 </div> 

 <div class="row">
    <div class="col-md-12">
    <h5><b>1.4 Desplazamiento del estudiante:</b></h5><hr>
    </div>                                                   
 </div>

 <div class="row">

     <div class="col-md-3">
         <div class="form-group form-md-line-input @if ( $errors->has('i_poblacion_victima')) has-error @else has-info @endif">
             {!!Form::select('i_poblacion_victima',['Si','No'],($matriculaDatos)?$matriculaDatos->i_poblacion_victima:null,['class'=>'form-control selectpicker dropup','data-live-search'=>'true','title'=>'Tipo ','data-size'=>'3'])!!}                           
             <label for="i_poblacion_victima">Poblacion victima del conflicto? (*)</label>  
             <span class="help-block @if ($errors->has('i_poblacion_victima')) help-block-error @endif">@if ($errors->has('i_poblacion_victima')) {{ $errors->first('i_poblacion_victima')}}  @endif</span>
         </div>                                
     </div>  
     <div class="col-md-3">
         <div class="form-group form-md-line-input @if ($errors->has('dt_fecha_expulsion')) has-error @else has-info @endif">
             <div class="input-icon">    
                 {!!Form::text('dt_fecha_expulsion',($matriculaDatos)?$matriculaDatos->dt_fecha_expulsion:null,['class'=>'form-control datepicker', 'readonly'=>'readonly'])!!}                                                             
                 <label for="dt_fecha_expulsion">Fecha de Expulsión </label>
                 <i class="fa fa-calendar"></i>
                 <span class="help-block @if ($errors->has('dt_fecha_expulsion')) help-block-error @endif">@if ($errors->has('dt_fecha_expulsion')) {{ $errors->first('dt_fecha_expulsion')}}  @endif</span>
             </div>
         </div>                
     </div> 
     <div class="col-md-3">
         <div class="form-group form-md-line-input has-info">
             {!!Form::select('i_fk_departamento_expul',$departamentos, ($matriculaDatos)?$matriculaDatos->i_fk_departamento_expul:null,['class'=>'form-control selectpicker','id'=>'i_fk_departamento_expul','data-live-search'=>'true','title'=>'Seleccione la departamento','data-size'=>'7'])!!}                                
             <label for="i_fk_departamento_expul">Departamento Expulsión</label>
             <span class="help-block"></span>
         </div>                                   
     </div> 
     <div class="col-md-3">
         <div class="form-group form-md-line-input has-info">
             {!!Form::select('i_fk_municipio_expul',$municipio_expul, ($matriculaDatos)?$matriculaDatos->i_fk_municipio_expul:null, ['class'=>'form-control selectpicker','id'=>'i_fk_municipio_expul','data-live-search'=>'true','title'=>'Seleccione la municipio','data-size'=>'7'])!!}                                
             <label for="i_fk_municipio_expul">Municipio Expulsión </label>
             <span class="help-block"></span>
         </div>                                   
     </div>   
                                          
 </div> 


 <div class="row">
    <div class="col-md-12">
    <h5><b>1.5 Situación Socioeconomica del estudiante:</b></h5><hr>
    </div>                                                   
 </div>

 <div class="row">

     <div class="col-md-2">
         <div class="form-group form-md-line-input @if ( $errors->has('i_sisben')) has-error @else has-info @endif">
             {!!Form::select('i_sisben',['Si','No'],($matriculaDatos)?$matriculaDatos->i_sisben:null,['class'=>'form-control selectpicker dropup','data-live-search'=>'true','title'=>'Tipo ','data-size'=>'3'])!!}                           
             <label for="i_sisben">Tiene SISBEN (*)</label>  
             <span class="help-block @if ($errors->has('i_sisben')) help-block-error @endif">@if ($errors->has('i_sisben')) {{ $errors->first('i_sisben')}}  @endif</span>
         </div>                                
     </div>  
     <div class="col-md-3">
         <div class="form-group form-md-line-input @if ($errors->has('vc_num_sisben')) has-error @else has-info @endif">
             <div class="input-icon">    
                 {!!Form::text('vc_num_sisben',($matriculaDatos)?$matriculaDatos->vc_num_sisben:null,['class'=>'form-control','placeholder'=>'Categoria del sisben'])!!}                                                             
                 <label for="vc_num_sisben">Categoria del sisben </label>
                 <span class="help-block @if ($errors->has('vc_num_sisben')) help-block-error @endif">@if ($errors->has('vc_num_sisben')) {{ $errors->first('vc_num_sisben')}}  @endif</span>
             </div>
         </div>                
     </div> 
     <div class="col-md-3">
         <div class="form-group form-md-line-input @if ($errors->has('vc_num_carnet_sisben')) has-error @else has-info @endif">
             <div class="input-icon">    
                 {!!Form::text('vc_num_carnet_sisben',($matriculaDatos)?$matriculaDatos->vc_num_carnet_sisben:null,['class'=>'form-control','placeholder'=>'Numero de carnet'])!!}                                                             
                 <label for="vc_num_carnet_sisben">Numero de carnet </label>
                 <span class="help-block @if ($errors->has('vc_num_carnet_sisben')) help-block-error @endif">@if ($errors->has('vc_num_carnet_sisben')) {{ $errors->first('vc_num_carnet_sisben')}}  @endif</span>
             </div>
         </div>                
     </div> 
     <div class="col-md-2">
         <div class="form-group form-md-line-input has-info">
             {!!Form::select('i_nivel_sisben',[1,2,3], ($matriculaDatos)?$matriculaDatos->i_nivel_sisben:null,['class'=>'form-control selectpicker','data-live-search'=>'true','title'=>'Seleccione Nivel SISBEN ','data-size'=>'7'])!!}                                
             <label for="i_nivel_sisben">Nivel SISBEN </label>
             <span class="help-block"></span>
         </div>                                   
     </div>  
     <div class="col-md-2">
         <div class="form-group form-md-line-input has-info">
             {!!Form::select('i_estrato',[1,2,3,4,5,6,7,8], ($matriculaDatos)?$matriculaDatos->i_estrato:null,['class'=>'form-control selectpicker','data-live-search'=>'true','title'=>'Seleccione estrato','data-size'=>'7'])!!}                                
             <label for="i_estrato">Estrato (*) </label>
             <span class="help-block"></span>
         </div>                                   
     </div>   
                                          
 </div> 

 <div class="row">

    <div class="col-md-3">
        <div class="form-group form-md-line-input @if ( $errors->has('i_p1_alumno_madre')) has-error @else has-info @endif">
            {!!Form::select('i_p1_alumno_madre',[null=>'Please Select'] +['Si','No'],($matriculaDatos)?$matriculaDatos->i_p1_alumno_madre:null,['class'=>'form-control selectpicker dropup','data-live-search'=>'true','title'=>'Tipo ','data-size'=>'3'])!!}                           
            <label for="i_p1_alumno_madre">Alumno madre cabeza de familia (*)</label>  
            <span class="help-block @if ($errors->has('i_p1_alumno_madre')) help-block-error @endif">@if ($errors->has('i_p1_alumno_madre')) {{ $errors->first('i_p1_alumno_madre')}}  @endif</span>
        </div>                                
    </div>  
    <div class="col-md-3">
        <div class="form-group form-md-line-input @if ( $errors->has('i_p2_beneficiario_madre')) has-error @else has-info @endif">
            {!!Form::select('i_p2_beneficiario_madre',[null=>'Please Select'] +['Si','No'],($matriculaDatos)?$matriculaDatos->i_p2_beneficiario_madre:null,['class'=>'form-control selectpicker dropup','data-live-search'=>'true','title'=>'Tipo ','data-size'=>'3'])!!}                           
            <label for="i_p2_beneficiario_madre">Beneficiarios hijos dependientes madre cabeza de familia (*)</label>  
            <span class="help-block @if ($errors->has('i_p2_beneficiario_madre')) help-block-error @endif">@if ($errors->has('i_p2_beneficiario_madre')) {{ $errors->first('i_p2_beneficiario_madre')}}  @endif</span>
        </div>                                
    </div>
    <div class="col-md-3">
        <div class="form-group form-md-line-input @if ( $errors->has('i_p2_beneficiario_vetera')) has-error @else has-info @endif">
            {!!Form::select('i_p2_beneficiario_vetera',[null=>'Please Select'] +['Si','No'],($matriculaDatos)?$matriculaDatos->i_p2_beneficiario_vetera:null,['class'=>'form-control selectpicker dropup','data-live-search'=>'true','title'=>'Tipo ','data-size'=>'3'])!!}                           
            <label for="i_p2_beneficiario_vetera">Beneficiarios veteranos fuerza publica (*)</label>  
            <span class="help-block @if ($errors->has('i_p2_beneficiario_vetera')) help-block-error @endif">@if ($errors->has('i_p2_beneficiario_vetera')) {{ $errors->first('i_p2_beneficiario_vetera')}}  @endif</span>
        </div>                                
    </div>
    <div class="col-md-3">
        <div class="form-group form-md-line-input @if ( $errors->has('i_p2_beneficiario_heroe')) has-error @else has-info @endif">
            {!!Form::select('i_p2_beneficiario_heroe',[null=>'Please Select'] +['Si','No'],($matriculaDatos)?$matriculaDatos->i_p2_beneficiario_heroe:null,['class'=>'form-control selectpicker dropup','data-live-search'=>'true','title'=>'Tipo ','data-size'=>'3'])!!}                           
            <label for="i_p2_beneficiario_heroe">Beneficiarios héroe nación (*)</label>  
            <span class="help-block @if ($errors->has('i_p2_beneficiario_heroe')) help-block-error @endif">@if ($errors->has('i_p2_beneficiario_heroe')) {{ $errors->first('i_p2_beneficiario_heroe')}}  @endif</span>
        </div>                                
    </div> 
                                     
 </div> 


 <div class="row">
    <div class="col-md-12">
    <h5><b>1.6 Territorialidad del estudiante:</b></h5><hr>
    </div>                                                   
 </div>

 <div class="row">

    <div class="col-md-3">
        <div class="form-group form-md-line-input @if ( $errors->has('i_resguardo')) has-error @else has-info @endif">
            {!!Form::select('i_resguardo',['Si','No'],($matriculaDatos)?$matriculaDatos->i_resguardo:null,['class'=>'form-control selectpicker dropup','data-live-search'=>'true','title'=>'Tipo ','data-size'=>'3'])!!}                           
            <label for="i_resguardo">Resguardo</label>  
            <span class="help-block @if ($errors->has('i_resguardo')) help-block-error @endif">@if ($errors->has('i_resguardo')) {{ $errors->first('i_resguardo')}}  @endif</span>
        </div>                                
    </div>  
    <div class="col-md-3">
        <div class="form-group form-md-line-input @if ( $errors->has('i_etnia')) has-error @else has-info @endif">
            {!!Form::select('i_etnia',$etnias,($matriculaDatos)?$matriculaDatos->i_etnia:null,['class'=>'form-control selectpicker dropup','data-live-search'=>'true','title'=>'Tipo ','data-size'=>'3'])!!}                           
            <label for="i_etnia">Etnia</label>  
            <span class="help-block @if ($errors->has('i_etnia')) help-block-error @endif">@if ($errors->has('i_etnia')) {{ $errors->first('i_etnia')}}  @endif</span>
        </div>                                
    </div>

 </div>

 <div class="form-actions noborder">
     {{ Form::submit('Guardar Datos Estudiante', ['class' => 'form-control btn green']) }}
 </div>     
     
</div>     
{!! Form::close() !!}
