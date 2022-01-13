<div class="col-xs-12">
    <h3 style = "text-align: center">FORMULARIO DE MATRICULA <br> <b>M-{{ str_pad($matricula['i_pk_id'],3,"0",STR_PAD_LEFT) }} </b> <br> <b>GRADO {{$matricula->grados->vc_parametro_detalle}}</b> <br>   <b>ESTUDIANTE {{ ($matriculaDatos) ? $matriculaDatos->vc_primer_apellido : "" }} {{ ($matriculaDatos) ? $matriculaDatos->vc_segundo_apellido : ""}} {{ ($matriculaDatos) ? $matriculaDatos->name : ""}} <br >{{$matricula->vigencia->vc_parametro_detalle}}</b ></h3>
    <h3><p>Se encuentra <b class="text-success">APROBADA</b> por parte de la institución: </b></p></h3>
    
    <br><br>
</div>


<div class="col-md-3 text-center">
    <H3> VISUALIZAR CONTRATO CIVIL CONTRACTUAL DE COOPERACION EDUCATIVA 2022</H3>
    <br><br>
</div> 



<div class="col-md-3 text-center">
    <H3> VISUALIZAR PAGARE-Y-CARTA-DE-INSTRUCCIONES</H3>
    <br><br>
  
</div> 


<div class="col-md-3 text-center">
    <H3>VISUALIZAR POLÍTICA USO DE DATOS PERSONALES Y ADMIN BASES DE DATOS</H3>
    <br><br>
</div> 

<div class="col-md-3 text-center">
    <H3>VISUALIZAR MANUAL DE CONVIVENCIA AÑO 2022</H3>
    <br><br>
</div> 

<div class="col-md-12"></div> 

<div class="col-md-3 text-center">

    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'doc_contrato']) !!}
        <input type="hidden" name="id_matricula_revision" id="id_matricula_revision" value="{{$matricula['i_pk_id']}}">
        {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn purple']) }}
    {!! Form::close() !!}
    <br>
</div> 



<div class="col-md-3 text-center">

    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'doc_pagare']) !!}
  
        <input type="hidden" name="id_matricula_revision" id="id_matricula_revision" value="{{$matricula['i_pk_id']}}">
        {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn yellow-crusta']) }}
    {!! Form::close() !!}
    <br>
</div> 


<div class="col-md-3 text-center">
  
    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'doc_politicas']) !!}
 
        <input type="hidden" name="id_matricula_revision" id="id_matricula_revision" value="{{$matricula['i_pk_id']}}">
        {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn purple']) }}
    {!! Form::close() !!}
    <br>
</div> 

<div class="col-md-3 text-center">
  
    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'doc_manual']) !!}
 
        <input type="hidden" name="id_matricula_revision" id="id_matricula_revision" value="{{$matricula['i_pk_id']}}">
        {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn yellow-crusta']) }}
    {!! Form::close() !!}
    <br>
</div> 

<div class="col-md-12"><hr></div> 
<div class="col-md-2 text-center"></div>
<div class="col-md-4 text-center">
    <H3>DESCARGAR, IMPRIMIR Y RADICAR  HOJA DE MATRICULA</H3>
</div> 
<div class="col-md-4 text-center">
    <H3>DESCARGAR, IMPRIMIR Y RADICAR CARTA DE INTRUCCIONES Y PAGARE</H3>
</div>
<div class="col-md-2 text-center"></div>
<div class="col-md-12"></div>
<div class="col-md-2 text-center"></div>
<div class="col-md-4 text-center">
    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => route('pdf-matricula')]) !!}

        <input type="hidden" name="id_matricula_revision" id="id_matricula_revision" value="{{$matricula['i_pk_id']}}">
        {{ Form::submit('Descargar', ['class' => 'form-control btn green-meadow']) }}
    {!! Form::close() !!}
</div> 
<div class="col-md-4 text-center">
    <a href="{{asset('assets/documentos/FIRMAS FORMALIZAR MATRICULA 2022.pdf')}}" download="{{asset('assets/documentos/FIRMAS FORMALIZAR MATRICULA 2022.pdf')}}" class="form-control btn green-meadow"> Descargar</a>
</div>
<div class="col-md-2 text-center"></div>

<div class="col-xs-12" style = "text-align: center">
    <br><br>
    <h3 style = "text-align: center"><b>¡RECUERDE PARA FINALIZAR PROCESO! </b><br> </h3>
    <h4 style = "text-align: center">Recuerde que debe descargar e imprimir los archivos que se generan de los 2 botones de color verde y hacer llegar estos documentos firmados a la oficina de secretaria ubicada en la Vereda Boyero Lote, Cra. 1a Este, Madrid, Cundinamarca. </h4>
    <img src="{{asset('assets/global/img/proceso.jpeg')}}"  with="80%" alt="">
    <h2 style = "text-align: center"><b>MUCHAS GRACIAS!! </b><br> </h2>
    <br><br>
</div>




{{-- Modal visualizador busqueda--}}

@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal-visualizador-doc',
        'title' => 'Visualización Documento CONTRATO CIVIL CONTRACTUAL DE COOPERACION EDUCATIVA',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
     
            <!--<iframe width="100%" height="100%" src="https://docs.google.com/document/d/e/2PACX-1vRJcAeBksxlIT2citXKvfgW2YmZXjoUiKe2v-4xlcTHz-FJ4WwBha2YRYQTte3c-A/pub?embedded=true" frameborder="0"></iframe>-->
            <iframe  width="100%" height="100%"  src="https://docs.google.com/document/d/e/2PACX-1vQ7Qt5q518acNa_9OzgiL30ci3R1qICTwY0zsHN69OQIBPrgAmOODSBC0ijYFcQSqawJB3e9mkGLiKc/pub?embedded=true"></iframe>
            <!--<embed src="{{asset('assets/documentos/F-GD-01 CONTRATO CIVIL CONTRACTUAL DE COOPERACION EDUCATIVA 2021.pdf')}}" type="application/pdf" width="100%" height="600px" /> 
            <iframe  width="100%" height="100%" src="http://docs.google.com/gview?url=https://drive.google.com/file/d/1qC8hxcxAl44lQJwmnF-VOxOrGuaQ40Il/view?usp=sharing&embedded=true"  frameborder="0"></iframe> -->

    @endslot 
    @slot('footer')

    @endslot 
@endcomponent 




{{-- Modal visualizador busqueda--}}

@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal-visualizador-pagare',
        'title' => 'Visualización Documento PAGARE-Y-CARTA-DE-INSTRUCCIONES',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  

            <iframe  width="100%" height="100%"  src="https://docs.google.com/document/d/e/2PACX-1vSBLxC0j9aW03IwAdowY2TrzaX0ZE1_s0MI3t1OI0HxmTTsSz69f3EASk4y2kJaQn6VQA-SuOXqmkGb/pub?embedded=true"></iframe>
       
           <!--<iframe width="100%" height="100%"  src="https://docs.google.com/document/d/e/2PACX-1vSpuOg9J8oaAWhq3HB9lWvYaAotItm_btUPctDka-x8W0ohK_i7Se_8brikCalJoA/pub?embedded=true" frameborder="0"></iframe>
            <embed src="{{asset('assets/documentos/F-GD-01 CONTRATO CIVIL CONTRACTUAL DE COOPERACION EDUCATIVA 2021.pdf')}}" type="application/pdf" width="100%" height="600px" />  -->
       
    @endslot 
    @slot('footer')

    @endslot 
@endcomponent 



{{-- Modal visualizador busqueda--}}

@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal-visualizador-politicas',
        'title' => 'Visualización Documento POLÍTICA USO DE DATOS PERSONALES',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
        
            <iframe width="100%" height="100%" src="https://docs.google.com/document/d/e/2PACX-1vQFkJEDx9S4u-O87wxVV0uBgwFcNGmOoM9LcZ8PsGCuvOuDbJB0zjoDt6S9oWHpbw/pub?embedded=true" frameborder="0"></iframe>
            <!--  <embed src="{{asset('assets/documentos/F-GD-01 CONTRATO CIVIL CONTRACTUAL DE COOPERACION EDUCATIVA 2021.pdf')}}" type="application/pdf" width="100%" height="600px" />  -->
       
    @endslot 
    @slot('footer')

    @endslot 
@endcomponent 


@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal-visualizador-manual',
        'title' => 'Visualización Documento MANUAL DE CONVIVENCIA',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
       
            
            <iframe  width="100%" height="100%"  src="https://docs.google.com/document/d/e/2PACX-1vSYgC2bIVsB00vBewMJy6Zv3a6-iEsJeOZjH3ByhrPKG7sZFpvFVvIOnXHozRHtxQ/pub?embedded=true"  frameborder="0"></iframe>
         
    @endslot 
    @slot('footer')

    @endslot 
@endcomponent 






