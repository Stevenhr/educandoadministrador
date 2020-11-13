
{!! Form::open(['role' => 'form', 'id' => 'form-datos-academicos', 'novalidate', 'method' => 'POST', 'url' => route('registro_academico')]) !!}
<div class="col-xs-12">
 <div class="row">
     <div class="col-md-3">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradocero')) has-error @else has-info @endif">
            <div class="input-icon">[]
                {!!Form::text('vc_grado[]', "CERO",['class'=>'form-control','placeholder'=>'Grado','disabled'])!!} 
                <label for="vc_gradocero">Grado</label>
                <span class="help-block @if ($errors->has('vc_gradocero')) help-block-error @endif">@if ($errors->has('vc_gradocero')) {{ $errors->first('vc_gradocero')}}  @endif</span>
                <i class="fa fa-address-book"></i>
            </div>                
        </div>                                
     </div>
     <div class="col-md-1">
         <div class="form-group form-md-line-input @if ($errors->has('vc_gradocero_year')) has-error @else has-info @endif">
             <div class="input-icon">
                {!!Form::text('vc_year[]', null,['class'=>'form-control datepickerY','placeholder'=>'Ingrese año de culminación','readonly'=>'readonly'])!!}                                                           
                <label for="vc_gradocero_year">Año</label>
                <span class="help-block @if ($errors->has('vc_gradocero')) help-block-error @endif">@if ($errors->has('vc_gradocero_year')) {{ $errors->first('vc_gradocero_year')}}  @endif</span>
                <i class="fa fa-calendar"></i>
            </div>                 
         </div>                 
     </div> 
     <div class="col-md-5">
         <div class="form-group form-md-line-input @if ($errors->has('vc_gradocero_institucion')) has-error @else has-info @endif">
             <div class="input-icon">    
                 {!!Form::text('vc_grado_institucion[]',null,['class'=>'form-control','placeholder'=>'Ingrese Institución donde curso'])!!}                                                             
                 <label for="vc_gradocero_institucion">Institución Educativa</label>
                 <i class="fa fa-address-book"></i>
                 <span class="help-block @if ($errors->has('vc_gradocero_institucion')) help-block-error @endif">@if ($errors->has('vc_gradocero_institucion')) {{ $errors->first('vc_gradocero_institucion')}}  @endif</span>
             </div>
         </div>                
     </div> 
     <div class="col-md-3">
         <div class="form-group form-md-line-input has-info">
             {!!Form::select('i_fk_tipo_institucion[]',$tipo_institucion, null,['class'=>'form-control selectpicker pull-right','data-live-search'=>'true','title'=>'Seleccione tipo de instituciòn'])!!}                                
             <label for="i_fk_tipoi_gradocero">Tipo de Institución</label>
             <span class="help-block"></span>
         </div>                                   
     </div>                                                   
 </div>

 <div class="row">
    <div class="col-md-3">
       <div class="form-group form-md-line-input @if ($errors->has('vc_gradouno')) has-error @else has-info @endif">
           <div class="input-icon">
               {!!Form::text('vc_grado[]', "PRIMERO",['class'=>'form-control','placeholder'=>'Grado','disabled'])!!} 
               <span class="help-block @if ($errors->has('vc_gradocero')) help-block-error @endif">@if ($errors->has('vc_gradouno')) {{ $errors->first('vc_gradouno')}}  @endif</span>
               <i class="fa fa-address-book"></i>
           </div>                
       </div>                                
    </div>
    <div class="col-md-1">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradouno_year')) has-error @else has-info @endif">
            <div class="input-icon">
                {!!Form::text('vc_year[]', null,['class'=>'form-control datepickerY','placeholder'=>'Ingrese año de culminación','readonly'=>'readonly'])!!}                                                           
               <span class="help-block @if ($errors->has('vc_gradouno_year')) help-block-error @endif">@if ($errors->has('vc_gradouno_year')) {{ $errors->first('vc_gradouno_year')}}  @endif</span>
               <i class="fa fa-calendar"></i>
           </div>                 
        </div>                 
    </div> 
    <div class="col-md-5">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradouno_institucion')) has-error @else has-info @endif">
            <div class="input-icon">    
                {!!Form::text('vc_grado_institucion[]',null,['class'=>'form-control','placeholder'=>'Ingrese Institución donde curso'])!!}                                                             
                <i class="fa fa-address-book"></i>
                <span class="help-block @if ($errors->has('vc_gradouno_institucion')) help-block-error @endif">@if ($errors->has('vc_gradouno_institucion')) {{ $errors->first('vc_gradouno_institucion')}}  @endif</span>
            </div>
        </div>                
    </div> 
    <div class="col-md-3">
        <div class="form-group form-md-line-input has-info">
            {!!Form::select('i_fk_tipo_institucion[]',$tipo_institucion, null,['class'=>'form-control selectpicker pull-right','data-live-search'=>'true','title'=>'Seleccione tipo de instituciòn'])!!}                                
            <span class="help-block"></span>
        </div>                                   
    </div>                                                   
</div>


<div class="row">
    <div class="col-md-3">
       <div class="form-group form-md-line-input @if ($errors->has('vc_gradodos')) has-error @else has-info @endif">
           <div class="input-icon">
               {!!Form::text('vc_grado[]', "SEGUNDO",['class'=>'form-control','placeholder'=>'Grado','disabled'])!!} 
               <span class="help-block @if ($errors->has('vc_gradodos')) help-block-error @endif">@if ($errors->has('vc_gradodos')) {{ $errors->first('vc_gradodos')}}  @endif</span>
               <i class="fa fa-address-book"></i>
           </div>                
       </div>                                
    </div>
    <div class="col-md-1">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradodos_year')) has-error @else has-info @endif">
            <div class="input-icon">
               {!!Form::text('vc_year[]', null,['class'=>'form-control datepickerY','placeholder'=>'Ingrese año de culminación','readonly'=>'readonly'])!!}                                                           
               <span class="help-block @if ($errors->has('vc_gradodos_year')) help-block-error @endif">@if ($errors->has('vc_gradodos_year')) {{ $errors->first('vc_gradodos_year')}}  @endif</span>
               <i class="fa fa-calendar"></i>
           </div>                 
        </div>                 
    </div> 
    <div class="col-md-5">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradodos_institucion')) has-error @else has-info @endif">
            <div class="input-icon">    
                {!!Form::text('vc_grado_institucion[]',null,['class'=>'form-control','placeholder'=>'Ingrese Institución donde curso'])!!}                                                             
                <i class="fa fa-address-book"></i>
                <span class="help-block @if ($errors->has('vc_gradocero_institucion')) help-block-error @endif">@if ($errors->has('vc_gradodos_institucion')) {{ $errors->first('vc_gradodos_institucion')}}  @endif</span>
            </div>
        </div>                
    </div> 
    <div class="col-md-3">
        <div class="form-group form-md-line-input has-info">
            {!!Form::select('i_fk_tipo_institucion[]',$tipo_institucion, null,['class'=>'form-control selectpicker pull-right','data-live-search'=>'true','title'=>'Seleccione tipo de instituciòn'])!!}                                
            <span class="help-block"></span>
        </div>                                   
    </div>                                                   
</div>


<div class="row">
    <div class="col-md-3">
       <div class="form-group form-md-line-input @if ($errors->has('vc_gradotres')) has-error @else has-info @endif">
           <div class="input-icon">
               {!!Form::text('vc_grado[]', "TERCERO",['class'=>'form-control','placeholder'=>'Grado','disabled'])!!} 
               <span class="help-block @if ($errors->has('vc_gradotres')) help-block-error @endif">@if ($errors->has('vc_gradotres')) {{ $errors->first('vc_gradotres')}}  @endif</span>
               <i class="fa fa-address-book"></i>
           </div>                
       </div>                                
    </div>
    <div class="col-md-1">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradotres_year')) has-error @else has-info @endif">
            <div class="input-icon">
               {!!Form::text('vc_year[]', null,['class'=>'form-control datepickerY','placeholder'=>'Ingrese año de culminación','readonly'=>'readonly'])!!}                                                           
               <span class="help-block @if ($errors->has('vc_gradotres_year')) help-block-error @endif">@if ($errors->has('vc_gradotres_year')) {{ $errors->first('vc_gradotres_year')}}  @endif</span>
               <i class="fa fa-calendar"></i>
           </div>                 
        </div>                 
    </div> 
    <div class="col-md-5">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradotres_institucion')) has-error @else has-info @endif">
            <div class="input-icon">    
                {!!Form::text('vc_grado_institucion[]',null,['class'=>'form-control','placeholder'=>'Ingrese Institución donde curso'])!!}                                                             
                <i class="fa fa-address-book"></i>
                <span class="help-block @if ($errors->has('vc_gradotres_institucion')) help-block-error @endif">@if ($errors->has('vc_gradotres_institucion')) {{ $errors->first('vc_gradotres_institucion')}}  @endif</span>
            </div>
        </div>                
    </div> 
    <div class="col-md-3">
        <div class="form-group form-md-line-input has-info">
            {!!Form::select('i_fk_tipo_institucion[]',$tipo_institucion, null,['class'=>'form-control selectpicker pull-right','data-live-search'=>'true','title'=>'Seleccione tipo de instituciòn'])!!}                                
            <span class="help-block"></span>
        </div>                                   
    </div>                                                   
</div>



<div class="row">
    <div class="col-md-3">
       <div class="form-group form-md-line-input @if ($errors->has('vc_gradocuatro')) has-error @else has-info @endif">
           <div class="input-icon">
               {!!Form::text('vc_grado[]', "CUARTO",['class'=>'form-control','placeholder'=>'Grado','disabled'])!!} 
               <span class="help-block @if ($errors->has('vc_gradocuatro')) help-block-error @endif">@if ($errors->has('vc_gradocuatro')) {{ $errors->first('vc_gradocuatro')}}  @endif</span>
               <i class="fa fa-address-book"></i>
           </div>                
       </div>                                
    </div>
    <div class="col-md-1">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradocuatro_year')) has-error @else has-info @endif">
            <div class="input-icon">
               {!!Form::text('vc_year[]', null,['class'=>'form-control datepickerY','placeholder'=>'Ingrese año de culminación','readonly'=>'readonly'])!!}                                                           
               <span class="help-block @if ($errors->has('vc_gradocuatro_year')) help-block-error @endif">@if ($errors->has('vc_gradocuatro_year')) {{ $errors->first('vc_gradocuatro_year')}}  @endif</span>
               <i class="fa fa-calendar"></i>
           </div>                 
        </div>                 
    </div> 
    <div class="col-md-5">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradocuatro_institucion')) has-error @else has-info @endif">
            <div class="input-icon">    
                {!!Form::text('vc_grado_institucion[]',null,['class'=>'form-control','placeholder'=>'Ingrese Institución donde curso'])!!}                                                             
                <i class="fa fa-address-book"></i>
                <span class="help-block @if ($errors->has('vc_gradocuatro_institucion')) help-block-error @endif">@if ($errors->has('vc_gradocuatro_institucion')) {{ $errors->first('vc_gradocuatro_institucion')}}  @endif</span>
            </div>
        </div>                
    </div> 
    <div class="col-md-3">
        <div class="form-group form-md-line-input has-info">
            {!!Form::select('i_fk_tipo_institucion[]',$tipo_institucion, null,['class'=>'form-control selectpicker pull-right','data-live-search'=>'true','title'=>'Seleccione tipo de instituciòn'])!!}                                
            <span class="help-block"></span>
        </div>                                   
    </div>                                                   
</div>



<div class="row">
    <div class="col-md-3">
       <div class="form-group form-md-line-input @if ($errors->has('vc_gradocinco')) has-error @else has-info @endif">
           <div class="input-icon">
               {!!Form::text('vc_grado[]', "QUINTO",['class'=>'form-control','placeholder'=>'Grado','disabled'])!!} 
               <span class="help-block @if ($errors->has('vc_gradocinco')) help-block-error @endif">@if ($errors->has('vc_gradocinco')) {{ $errors->first('vc_gradocinco')}}  @endif</span>
               <i class="fa fa-address-book"></i>
           </div>                
       </div>                                
    </div>
    <div class="col-md-1">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradocinco_year')) has-error @else has-info @endif">
            <div class="input-icon">
               {!!Form::text('vc_year[]', null,['class'=>'form-control datepickerY','placeholder'=>'Ingrese año de culminación','readonly'=>'readonly'])!!}                                                           
               <span class="help-block @if ($errors->has('vc_gradocinco_year')) help-block-error @endif">@if ($errors->has('vc_gradocinco_year')) {{ $errors->first('vc_gradocinco_year')}}  @endif</span>
               <i class="fa fa-calendar"></i>
           </div>                 
        </div>                 
    </div> 
    <div class="col-md-5">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradocinco_institucion')) has-error @else has-info @endif">
            <div class="input-icon">    
                {!!Form::text('vc_grado_institucion[]',null,['class'=>'form-control','placeholder'=>'Ingrese Institución donde curso'])!!}                                                             
                <i class="fa fa-address-book"></i>
                <span class="help-block @if ($errors->has('vc_gradocinco_institucion')) help-block-error @endif">@if ($errors->has('vc_gradocinco_institucion')) {{ $errors->first('vc_gradocinco_institucion')}}  @endif</span>
            </div>
        </div>                
    </div> 
    <div class="col-md-3">
        <div class="form-group form-md-line-input has-info">
            {!!Form::select('i_fk_tipo_institucion[]',$tipo_institucion, null,['class'=>'form-control selectpicker pull-right','data-live-search'=>'true','title'=>'Seleccione tipo de instituciòn'])!!}                                
            <span class="help-block"></span>
        </div>                                   
    </div>                                                   
</div>



<div class="row">
    <div class="col-md-3">
       <div class="form-group form-md-line-input @if ($errors->has('vc_gradoseis')) has-error @else has-info @endif">
           <div class="input-icon">
               {!!Form::text('vc_grado[]', "SEXTO",['class'=>'form-control','placeholder'=>'Grado','disabled'])!!} 
               <span class="help-block @if ($errors->has('vc_gradocinco')) help-block-error @endif">@if ($errors->has('vc_gradocinco')) {{ $errors->first('vc_gradocinco')}}  @endif</span>
               <i class="fa fa-address-book"></i>
           </div>                
       </div>                                
    </div>
    <div class="col-md-1">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradosexto_year')) has-error @else has-info @endif">
            <div class="input-icon">
               {!!Form::text('vc_year[]', null,['class'=>'form-control datepickerY','placeholder'=>'Ingrese año de culminación','readonly'=>'readonly'])!!}                                                           
               <span class="help-block @if ($errors->has('vc_gradosexto_year')) help-block-error @endif">@if ($errors->has('vc_gradosexto_year')) {{ $errors->first('vc_gradosexto_year')}}  @endif</span>
               <i class="fa fa-calendar"></i>
           </div>                 
        </div>                 
    </div> 
    <div class="col-md-5">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradoseis_institucion')) has-error @else has-info @endif">
            <div class="input-icon">    
                {!!Form::text('vc_grado_institucion[]',null,['class'=>'form-control','placeholder'=>'Ingrese Institución donde curso'])!!}                                                             
                <i class="fa fa-address-book"></i>
                <span class="help-block @if ($errors->has('vc_gradoseis_institucion')) help-block-error @endif">@if ($errors->has('vc_gradoseis_institucion')) {{ $errors->first('vc_gradoseis_institucion')}}  @endif</span>
            </div>
        </div>                
    </div> 
    <div class="col-md-3">
        <div class="form-group form-md-line-input has-info">
            {!!Form::select('i_fk_tipo_institucion[]',$tipo_institucion, null,['class'=>'form-control selectpicker pull-right','data-live-search'=>'true','title'=>'Seleccione tipo de instituciòn'])!!}                                
            <span class="help-block"></span>
        </div>                                   
    </div>                                                   
</div>



<div class="row">
    <div class="col-md-3">
       <div class="form-group form-md-line-input @if ($errors->has('vc_gradosiete')) has-error @else has-info @endif">
           <div class="input-icon">
               {!!Form::text('vc_grado[]', "SEPTIMO",['class'=>'form-control','placeholder'=>'Grado','disabled'])!!} 
               <span class="help-block @if ($errors->has('vc_gradosiete')) help-block-error @endif">@if ($errors->has('vc_gradosiete')) {{ $errors->first('vc_gradosiete')}}  @endif</span>
               <i class="fa fa-address-book"></i>
           </div>                
       </div>                                
    </div>
    <div class="col-md-1">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradosiete_year')) has-error @else has-info @endif">
            <div class="input-icon">
               {!!Form::text('vc_year[]', null,['class'=>'form-control datepickerY','placeholder'=>'Ingrese año de culminación','readonly'=>'readonly'])!!}                                                           
               <span class="help-block @if ($errors->has('vc_gradosiete_year')) help-block-error @endif">@if ($errors->has('vc_gradosiete_year')) {{ $errors->first('vc_gradosiete_year')}}  @endif</span>
               <i class="fa fa-calendar"></i>
           </div>                 
        </div>                 
    </div> 
    <div class="col-md-5">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradosiete_institucion')) has-error @else has-info @endif">
            <div class="input-icon">    
                {!!Form::text('vc_grado_institucion[]',null,['class'=>'form-control','placeholder'=>'Ingrese Institución donde curso'])!!}                                                             
                <i class="fa fa-address-book"></i>
                <span class="help-block @if ($errors->has('vc_gradosiete_institucion')) help-block-error @endif">@if ($errors->has('vc_gradosiete_institucion')) {{ $errors->first('vc_gradosiete_institucion')}}  @endif</span>
            </div>
        </div>                
    </div> 
    <div class="col-md-3">
        <div class="form-group form-md-line-input has-info">
            {!!Form::select('i_fk_tipo_institucion[]',$tipo_institucion, null,['class'=>'form-control selectpicker pull-right','data-live-search'=>'true','title'=>'Seleccione tipo de instituciòn'])!!}                                
            <span class="help-block"></span>
        </div>                                   
    </div>                                                   
</div>


<div class="row">
    <div class="col-md-3">
       <div class="form-group form-md-line-input @if ($errors->has('vc_gradoocho')) has-error @else has-info @endif">
           <div class="input-icon">
               {!!Form::text('vc_grado[]', "OCTAVO",['class'=>'form-control','placeholder'=>'Grado','disabled'])!!} 
               <span class="help-block @if ($errors->has('vc_gradoocho')) help-block-error @endif">@if ($errors->has('vc_gradoocho')) {{ $errors->first('vc_gradoocho')}}  @endif</span>
               <i class="fa fa-address-book"></i>
           </div>                
       </div>                                
    </div>
    <div class="col-md-1">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradoocho_year')) has-error @else has-info @endif">
            <div class="input-icon">
               {!!Form::text('vc_year[]', null,['class'=>'form-control datepickerY','placeholder'=>'Ingrese año de culminación','readonly'=>'readonly'])!!}                                                           
               <span class="help-block @if ($errors->has('vc_gradoocho_year')) help-block-error @endif">@if ($errors->has('vc_gradoocho_year')) {{ $errors->first('vc_gradoocho_year')}}  @endif</span>
               <i class="fa fa-calendar"></i>
           </div>                 
        </div>                 
    </div> 
    <div class="col-md-5">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradoocho_institucion')) has-error @else has-info @endif">
            <div class="input-icon">    
                {!!Form::text('vc_grado_institucion[]',null,['class'=>'form-control','placeholder'=>'Ingrese Institución donde curso'])!!}                                                             
                <i class="fa fa-address-book"></i>
                <span class="help-block @if ($errors->has('vc_gradoocho_institucion')) help-block-error @endif">@if ($errors->has('vc_gradoocho_institucion')) {{ $errors->first('vc_gradoocho_institucion')}}  @endif</span>
            </div>
        </div>                
    </div> 
    <div class="col-md-3">
        <div class="form-group form-md-line-input has-info">
            {!!Form::select('i_fk_tipo_institucion[]',$tipo_institucion, null,['class'=>'form-control selectpicker pull-right','data-live-search'=>'true','title'=>'Seleccione tipo de instituciòn'])!!}                                
            <span class="help-block"></span>
        </div>                                   
    </div>                                                   
</div>


<div class="row">
    <div class="col-md-3">
       <div class="form-group form-md-line-input @if ($errors->has('vc_gradonueve')) has-error @else has-info @endif">
           <div class="input-icon">
               {!!Form::text('vc_grado[]', "NOVENO",['class'=>'form-control','placeholder'=>'Grado','disabled'])!!} 
               <span class="help-block @if ($errors->has('vc_gradonueve')) help-block-error @endif">@if ($errors->has('vc_gradonueve')) {{ $errors->first('vc_gradonueve')}}  @endif</span>
               <i class="fa fa-address-book"></i>
           </div>                
       </div>                                
    </div>
    <div class="col-md-1">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradonueve_year')) has-error @else has-info @endif">
            <div class="input-icon">
               {!!Form::text('vc_year[]', null,['class'=>'form-control datepickerY','placeholder'=>'Ingrese año de culminación','readonly'=>'readonly'])!!}                                                           
               <span class="help-block @if ($errors->has('vc_gradonueve_year')) help-block-error @endif">@if ($errors->has('vc_gradonueve_year')) {{ $errors->first('vc_gradonueve_year')}}  @endif</span>
               <i class="fa fa-calendar"></i>
           </div>                 
        </div>                 
    </div> 
    <div class="col-md-5">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradonueve_institucion')) has-error @else has-info @endif">
            <div class="input-icon">    
                {!!Form::text('vc_grado_institucion[]',null,['class'=>'form-control','placeholder'=>'Ingrese Institución donde curso'])!!}                                                             
                <i class="fa fa-address-book"></i>
                <span class="help-block @if ($errors->has('vc_gradonueve_institucion')) help-block-error @endif">@if ($errors->has('vc_gradonueve_institucion')) {{ $errors->first('vc_gradonueve_institucion')}}  @endif</span>
            </div>
        </div>                
    </div> 
    <div class="col-md-3">
        <div class="form-group form-md-line-input has-info">
            {!!Form::select('i_fk_tipo_institucion[]',$tipo_institucion, null,['class'=>'form-control selectpicker pull-right','data-live-search'=>'true','title'=>'Seleccione tipo de instituciòn'])!!}                                
            <span class="help-block"></span>
        </div>                                   
    </div>                                                   
</div>


<div class="row">
    <div class="col-md-3">
       <div class="form-group form-md-line-input @if ($errors->has('vc_gradodiez')) has-error @else has-info @endif">
           <div class="input-icon">
               {!!Form::text('vc_grado[]', "DECIMO",['class'=>'form-control','placeholder'=>'Grado','disabled'])!!} 
               <span class="help-block @if ($errors->has('vc_gradodiez')) help-block-error @endif">@if ($errors->has('vc_gradodiez')) {{ $errors->first('vc_gradodiez')}}  @endif</span>
               <i class="fa fa-address-book"></i>
           </div>                
       </div>                                
    </div>
    <div class="col-md-1">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradodiez_year')) has-error @else has-info @endif">
            <div class="input-icon">
               {!!Form::text('vc_year[]', null,['class'=>'form-control datepickerY','placeholder'=>'Ingrese año de culminación','readonly'=>'readonly'])!!}                                                           
               <span class="help-block @if ($errors->has('vc_gradodiez_year')) help-block-error @endif">@if ($errors->has('vc_gradodiez_year')) {{ $errors->first('vc_gradodiez_year')}}  @endif</span>
               <i class="fa fa-calendar"></i>
           </div>                 
        </div>                 
    </div> 
    <div class="col-md-5">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradodiez_institucion')) has-error @else has-info @endif">
            <div class="input-icon">    
                {!!Form::text('vc_grado_institucion[]',null,['class'=>'form-control','placeholder'=>'Ingrese Institución donde curso'])!!}                                                             
                <i class="fa fa-address-book"></i>
                <span class="help-block @if ($errors->has('vc_gradodiez_institucion')) help-block-error @endif">@if ($errors->has('vc_gradodiez_institucion')) {{ $errors->first('vc_gradodiez_institucion')}}  @endif</span>
            </div>
        </div>                
    </div> 
    <div class="col-md-3">
        <div class="form-group form-md-line-input has-info">
            {!!Form::select('i_fk_tipo_institucion[]',$tipo_institucion, null,['class'=>'form-control selectpicker pull-right','data-live-search'=>'true','title'=>'Seleccione tipo de instituciòn'])!!}                                
            <span class="help-block"></span>
        </div>                                   
    </div>                                                   
</div>


<div class="row">
    <div class="col-md-3">
       <div class="form-group form-md-line-input @if ($errors->has('vc_gradoonce')) has-error @else has-info @endif">
           <div class="input-icon">
               {!!Form::text('vc_grado[]', "ONCE",['class'=>'form-control','placeholder'=>'Grado','disabled'])!!} 
               <span class="help-block @if ($errors->has('vc_gradoonce')) help-block-error @endif">@if ($errors->has('vc_gradoonce')) {{ $errors->first('vc_gradoonce')}}  @endif</span>
               <i class="fa fa-address-book"></i>
           </div>                
       </div>                                
    </div>
    <div class="col-md-1">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradoonce_year')) has-error @else has-info @endif">
            <div class="input-icon">
               {!!Form::text('vc_year[]', null,['class'=>'form-control datepickerY','placeholder'=>'Ingrese año de culminación','readonly'=>'readonly'])!!}                                                           
               <span class="help-block @if ($errors->has('vc_gradoonce_year')) help-block-error @endif">@if ($errors->has('vc_gradoonce_year')) {{ $errors->first('vc_gradoonce_year')}}  @endif</span>
               <i class="fa fa-calendar"></i>
           </div>                 
        </div>                 
    </div> 
    <div class="col-md-5">
        <div class="form-group form-md-line-input @if ($errors->has('vc_gradoonce_institucion')) has-error @else has-info @endif">
            <div class="input-icon">    
                {!!Form::text('vc_grado_institucion[]',null,['class'=>'form-control','placeholder'=>'Ingrese Institución donde curso'])!!}                                                             
                <i class="fa fa-address-book"></i>
                <span class="help-block @if ($errors->has('vc_gradoonce_institucion')) help-block-error @endif">@if ($errors->has('vc_gradoonce_institucion')) {{ $errors->first('vc_gradoonce_institucion')}}  @endif</span>
            </div>
        </div>                
    </div> 
    <div class="col-md-3">
        <div class="form-group form-md-line-input has-info">
            {!!Form::select('i_fk_tipo_institucion[]',$tipo_institucion, null,['class'=>'form-control selectpicker pull-right','data-live-search'=>'true','title'=>'Seleccione tipo de instituciòn'])!!}                                
            <span class="help-block"></span>
        </div>                                   
    </div>                                                   
</div>



<div class="row">
    <div class="col-md-5">
        <div class="form-group form-md-line-input has-info">
            {!!Form::select('i_limitaciones[]',$limitaciones, null,['class'=>'selectpicker form-control','data-live-search'=>'true','id'=>'i_limitaciones','multiple'=>'multiple','data-actions-box'=>'true','data-deselect-all-text'=>'Ninguno','data-select-all-text'=>'Todos','data-live-search'=>'true','title'=>'Seleccione Limitaciones','data-size'=>'4'])!!} 
            <label for="i_limitaciones">LIMITACIONES</label> 
        </div>                                   
    </div> 
    <div class="col-md-5">
        <div class="form-group form-md-line-input has-info">
            {!!Form::select('i_capacidades[]',$capacidades, null,['class'=>'selectpicker form-control','data-live-search'=>'true','id'=>'i_capacidades','multiple'=>'multiple','data-actions-box'=>'true','data-deselect-all-text'=>'Ninguno','data-select-all-text'=>'Todos','data-live-search'=>'true','title'=>'Seleccione Capacidades Excepcionales','data-size'=>'4'])!!} 
            <label for="i_capacidades">CAPACIDADES</label> 
            <span class="help-block"></span>
        </div>                                   
    </div>                                                   

    <div class="col-md-2">
        <div class="form-group form-md-line-input @if ($errors->has('i_puntaje')) has-error @else has-info @endif">
            <div class="input-icon">    
                {!!Form::number('vc_puntaje', null,['class'=>'form-control ','placeholder'=>'Ingrese puntaje'])!!}                                                           
                <label for="i_puntaje">PUNTAJE DEL COEFICIENTE INTELECTUAL</label>                                                            
                <span class="help-block @if ($errors->has('i_puntaje')) help-block-error @endif">@if ($errors->has('i_puntaje')) {{ $errors->first('i_puntaje')}}  @endif</span>
            </div>
        </div>                                          
    </div>                                           
</div>

<div class="form-actions noborder">
    {{ Form::submit('Guardar Datos Estudiante', ['class' => 'form-control btn yellow']) }}
 </div>     
     
</div>     
{!! Form::close() !!}



