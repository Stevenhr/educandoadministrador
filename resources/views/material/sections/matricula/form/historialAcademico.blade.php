@php 
        $matricula_pasada=  0 ;
@endphp
@if(!$matriculaDatosAcademicosBandera)

    @php 
        if(is_array($matriculaDatosAcademicosPasada)){
            $matricula_pasada= (count($matriculaDatosAcademicosPasada)>0) ? $matriculaDatosAcademicosPasada[0]->i_fk_id_matricula : 0 ;
        }else{
            $matricula_pasada= 0;
        }

    @endphp
@endif

{!! Form::open(['role' => 'form', 'id' => 'form-datos-academicos', 'novalidate', 'method' => 'POST', 'url' => route('registro_academico')]) !!}

{!!Form::hidden('id_matricula',$matricula['i_pk_id'],['class'=>'form-control','placeholder'=>'# de documento'])!!} 
{!!Form::hidden('id_matricula_pasada',$matricula_pasada,['id'=>'id_matricula_pasada','placeholder'=>'# de documento'])!!} 

<div class="col-xs-12">
 <div class="row">
     <div class="col-md-2">
        <div class="form-group form-md-line-input @if ($errors->has('i_fk_grado')) has-error @else has-info @endif">
                {!!Form::select('i_fk_grado',$grados, null,['class'=>'form-control selectpicker  pull-right','data-live-search'=>'true','data-container'=>'body','title'=>'Seleccione grado'])!!}         
                <label for="i_fk_grado">Grado</label>
                <span class="help-block"></span>     
        </div>                                
     </div>
     <div class="col-md-2">
         <div class="form-group form-md-line-input @if ($errors->has('vc_year')) has-error @else has-info @endif">
             <div class="input-icon">
                {!!Form::text('vc_year', null,['class'=>'form-control datepickerY','placeholder'=>'Ingrese año de culminación','readonly'=>'readonly'])!!}                                                           
                <label for="vc_year">Año</label>
                <span class="help-block @if ($errors->has('vc_year')) help-block-error @endif">@if ($errors->has('vc_year')) {{ $errors->first('vc_year')}}  @endif</span>
                <i class="fa fa-calendar"></i>
            </div>                 
         </div>                 
     </div> 
     <div class="col-md-5">
         <div class="form-group form-md-line-input @if ($errors->has('vc_institucion')) has-error @else has-info @endif">
             <div class="input-icon">    
                 {!!Form::text('vc_institucion',null,['class'=>'form-control','placeholder'=>'Ingrese Institución donde curso'])!!}                                                             
                 <label for="vc_institucion">Institución Educativa</label>
                 <i class="fa fa-address-book"></i>
                 <span class="help-block @if ($errors->has('vc_institucion')) help-block-error @endif">@if ($errors->has('vc_institucion')) {{ $errors->first('vc_institucion')}}  @endif</span>
             </div>
         </div>                
     </div> 
     <div class="col-md-3">
         <div class="form-group form-md-line-input has-info">
             {!!Form::select('i_fk_tipo_institucion',$tipo_institucion, null,['class'=>'form-control selectpicker pull-right','data-live-search'=>'true','data-container'=>'body','title'=>'Seleccione tipo de instituciòn'])!!}                                
             <label for="i_fk_tipo_institucion">Tipo de Institución</label>
             <span class="help-block"></span>
         </div>                                   
     </div>                                                   
 </div>
 <div class="row">
    <div class="col-md-12"><br><br></div>   
    <div class="form-actions noborder">
        {{ Form::submit('Agregar Dato Académico', ['class' => 'form-control btn yellow']) }}
    </div>         
 </div>     
  

    <div class="row">
        <div class="col-md-12">
        <br><hr><br>
        <h5><b>Datos agregados:</b></h5>
        </div> 
        <div class="col-md-12">
            <table class="table table-bordered table-responsive" id="datos_academicos" >
                <thead>
                <tr>
                    <th>#</th>
                    <th>Grado</th>
                    <th>Año</th>
                    <th>Institución</th>
                    <th>Tipo de institución</th>
                    <th>Eliminar</th>
                </tr>
                </thead>
                <tbody id="registrosAcademicos">
                    @if($matriculaDatosAcademicos)
                        @php 
                            $var=1;
                        @endphp
                        @foreach($matriculaDatosAcademicos as $registro)
                   
                        <tr data-row="fila{{$registro['i_pk_id']}}">
                            <th  scope="row" class="text-center">{{$var}}</th>
                            <td>{{$registro->grados->vc_parametro_detalle}}</td>
                            <td>{{$registro['vc_year']}}</td>
                            <td>{{$registro['vc_institucion']}}</td>
                            <td>{{$registro->tipo_institucion->vc_parametro_detalle}}</td>
                            <td><a href="javascript:;" data-funcion="eliminar" data-rel="{{$registro['i_pk_id']}}"><i class="fa fa-remove"></i> Eliminar </a></td>
                        </tr>
                        @php 
                            $var++;
                        @endphp
                        @endforeach
                    @endif

                </tbody>
            </table>
        </div> 
    </div>     

</div> 
{!! Form::close() !!}



