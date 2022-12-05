<div class="col-xs-12">
    <h3 style = "text-align: center">FORMULARIO DE MATRICULA <br> <b>M-{{ str_pad($matricula['i_pk_id'],3,"0",STR_PAD_LEFT) }} </b> <br> <b>GRADO {{$matricula->grados->vc_parametro_detalle}}</b> <br>   <b>ESTUDIANTE {{ ($matriculaDatos) ? $matriculaDatos->vc_primer_apellido : "" }} {{ ($matriculaDatos) ? $matriculaDatos->vc_segundo_apellido : ""}} {{ ($matriculaDatos) ? $matriculaDatos->name : ""}}</b ></h3>
    <h3><p>Se encuentra <b class="text-success">APROBADA</b> por parte de la institución: </b></p></h3>
    <br><br>
</div>





<div class="col-md-4 text-center">
    <H3> VISUALIZAR PAGARE-Y-CARTA-DE-INSTRUCCIONES</H3>
    <br><br>
  
</div> 


<div class="col-md-4 text-center">
    <H3>VISUALIZAR POLÍTICA USO DE DATOS PERSONALES Y ADMIN BASES DE DATOS</H3>
    <br><br>
</div> 

<div class="col-md-4 text-center">
    <H3>VISUALIZAR MANUAL DE CONVIVENCIA AÑO 2021</H3>
    <br><br>
</div> 

<div class="col-md-12"></div> 





<div class="col-md-4 text-center">

    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'doc_pagare']) !!}
  
        <input type="hidden" name="id_matricula_revision" id="id_matricula_revision" value="{{$matricula['i_pk_id']}}">
        {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn yellow-crusta']) }}
    {!! Form::close() !!}
    <br>
</div> 


<div class="col-md-4 text-center">
  
    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'doc_politicas']) !!}
 
        <input type="hidden" name="id_matricula_revision" id="id_matricula_revision" value="{{$matricula['i_pk_id']}}">
        {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn purple']) }}
    {!! Form::close() !!}
    <br>
</div> 

<div class="col-md-4 text-center">
  
    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'doc_manual']) !!}
 
        <input type="hidden" name="id_matricula_revision" id="id_matricula_revision" value="{{$matricula['i_pk_id']}}">
        {{ Form::submit('VISUALIZAR', ['class' => 'form-control btn yellow-crusta']) }}
    {!! Form::close() !!}
    <br>
</div> 

<div class="col-md-12"><hr></div> 
<div class="col-md-1 text-center"></div>
<div class="col-md-2 text-center">
    <H3>DESCARGAR, IMPRIMIR Y RADICAR <br> <b>HOJA DE MATRICULA</b</H3>
</div> 
<div class="col-md-2 text-center">
    <H3>DESCARGAR, IMPRIMIR Y RADICAR <br> <b>PAGARE Y CARTA DE INSTRUCCIONES </H3>
</div>
<div class="col-md-2 text-center">
    <H3>DESCARGAR, IMPRIMIR Y RADICAR <br> <b>CONTRATO DE MATRICULA</b></H3>
</div>
<div class="col-md-3 text-center">
    <H3>DESCARGAR, IMPRIMIR Y RADICAR <br> <b>NORMAS BÁSICAS ANTES DE SOLICITAR ADMISIÓN Y MATRÍCULA A LA INSTITUCIÓN 2023</b></H3>
</div>
<div class="col-md-1 text-center"></div>
<div class="col-md-12"></div>
<div class="col-md-1 text-center"></div>
<div class="col-md-2 text-center">
    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => route('pdf-matricula')]) !!}

        <input type="hidden" name="id_matricula_revision" id="id_matricula_revision" value="{{$matricula['i_pk_id']}}">
        {{ Form::submit('Descargar', ['class' => 'form-control btn green-meadow']) }}
    {!! Form::close() !!}
</div> 
<div class="col-md-2 text-center">
    <a href="{{asset('assets/documentos/F-GAM-02 PAGARE-Y-CARTA-DE-INSTRUCCIONES 2023.pdf')}}" download="{{asset('assets/documentos/F-GAM-02 PAGARE-Y-CARTA-DE-INSTRUCCIONES 2023.pdf')}}" class="form-control btn green-meadow"> Descargar</a>
</div>
<div class="col-md-2 text-center">
    <a href="{{asset('assets/documentos/F-GAM-01 CONTRATO CIVIL CONTRACTUAL DE COOPERACION EDUCATIVA 2023.pdf')}}" download="{{asset('assets/documentos/F-GAM-01 CONTRATO CIVIL CONTRACTUAL DE COOPERACION EDUCATIVA 2023.pdf')}}" class="form-control btn green-meadow"> Descargar</a>
</div>


<div class="col-md-3 text-center">
    <a href="{{asset('assets/documentos/F-GAM-03 NORMAS BÁSICAS ANTES DE SOLICITAR ADMISIÓN Y MATRÍCULA A LA INSTITUCIÓN 2023_1.pdf')}}" download="{{asset('assets/documentos/F-GAM-01 CONTRATO CIVIL CONTRACTUAL DE COOPERACION EDUCATIVA 2023.pdf')}}" class="form-control btn green-meadow"> Descargar</a>
</div>

<div class="col-xs-12" style = "text-align: center">
    <br><br>
    <h3 style = "text-align: center"><b>¡RECUERDE PARA FINALIZAR PROCESO! </b><br> </h3>
    <h4 style = "text-align: center">Recuerde que debe descargar e imprimir los archivos que se generan de los 3 botones de color verde y hacer llegar estos documentos firmados a la oficina de secretaria en la institución. </h4>
    <img src="{{asset('assets/global/img/proceso.jpeg')}}"  with="80%" alt="">
    <h2 style = "text-align: center"><b>MUCHAS GRACIAS!! </b><br> </h2>
    <br><br>
</div>




{{-- Modal visualizador busqueda--}}

@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal-visualizador-doc',
        'title' => 'Descargar Documento CONTRATO CIVIL CONTRACTUAL DE COOPERACION EDUCATIVA 2022',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
     
            <embed src="{{asset('assets/documentos/CONTRATO 2022.pdf')}}" type="application/pdf" width="100%" height="600px" /> 
            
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
       <embed src="{{asset('assets/documentos/CONTRATO 2022 FINLANDES.pdf')}}" type="application/pdf" width="100%" height="600px" />  -->
       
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
        
            <iframe width="100%" height="100%" src="https://docs.google.com/document/d/e/2PACX-1vS6Gg2ccULXmn9yj1GeqzkEndm1REesk0w51vB7HhGsRo40NlYTL415r_x8BpjSpeO9gn5LquQa6atO/pub?embedded=true"></iframe>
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