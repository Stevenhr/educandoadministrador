<div class="col-xs-12">
    <h3 style = "text-align: center">FORMULARIO DE MATRICULA <br> <b>M-{{ str_pad($matricula['i_pk_id'],3,"0",STR_PAD_LEFT) }} </b> <br> <b>GRADO {{$matricula->grados->vc_parametro_detalle}}</b> <br>   <b>ESTUDIANTE {{$matriculaDatos->vc_primer_apellido}} {{$matriculaDatos->vc_segundo_apellido}} {{$matriculaDatos->name}}</b ></h3>
    <h3><p>Se encuentra <b class="text-success">APROBADA</b> por parte de la institución: </b></p></h3>
    <br><br>
</div>


<div class="col-md-3 text-center">
    <H3> VISUALIZAR CONTRATO CIVIL CONTRACTUAL DE COOPERACION EDUCATIVA 2021</H3>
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
    <H3>VISUALIZAR MANUAL DE CONVIVENCIA AÑO 2021</H3>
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



<div class="col-xs-12">
    <h3 style = "text-align: center"><b>RECUERDE, PARA FINALIZAR PROCESO!! </b><br> </h3>
    <h4 style = "text-align: center">Recuerde que debe hacer llegar estos documentos firmados a la institución, o acercarse a la institución a firmarlos. </h4>
    <h2 style = "text-align: center"><b>MUCHAS GRACIAS!! </b><br> </h2>
    <br><br>
</div>




{{-- Modal visualizador busqueda--}}

@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal-visualizador-doc',
        'title' => 'Visualización Documento',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
     
            <iframe width="100%" height="100%" src="{{asset('assets/documentos/F-GD-01 CONTRATO CIVIL CONTRACTUAL DE COOPERACION EDUCATIVA 2021.pdf')}}" frameborder="0"></iframe>
            <!--  <embed src="{{asset('assets/documentos/F-GD-01 CONTRATO CIVIL CONTRACTUAL DE COOPERACION EDUCATIVA 2021.pdf')}}" type="application/pdf" width="100%" height="600px" />  -->

    @endslot 
    @slot('footer')

    @endslot 
@endcomponent 




{{-- Modal visualizador busqueda--}}

@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal-visualizador-pagare',
        'title' => 'Visualización Documento',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
       
            <iframe width="100%" height="100%" src="{{asset('assets/documentos/F-GD-02 PAGARE-Y-CARTA-DE-INSTRUCCIONES.pdf')}}" frameborder="0"></iframe>
            <!--  <embed src="{{asset('assets/documentos/F-GD-01 CONTRATO CIVIL CONTRACTUAL DE COOPERACION EDUCATIVA 2021.pdf')}}" type="application/pdf" width="100%" height="600px" />  -->
       
    @endslot 
    @slot('footer')

    @endslot 
@endcomponent 



{{-- Modal visualizador busqueda--}}

@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal-visualizador-politicas',
        'title' => 'Visualización Documento',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
        
            <iframe width="100%" height="100%" src="{{asset('assets/documentos/POLÍTICA USO DE DATOS PERSONALES Y ADMIN BASES DE DATOS.pdf')}}" frameborder="0"></iframe>
            <!--  <embed src="{{asset('assets/documentos/F-GD-01 CONTRATO CIVIL CONTRACTUAL DE COOPERACION EDUCATIVA 2021.pdf')}}" type="application/pdf" width="100%" height="600px" />  -->
       
    @endslot 
    @slot('footer')

    @endslot 
@endcomponent 


@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal-visualizador-manual',
        'title' => 'Visualización Documento',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
       
            <iframe width="100%" height="100%" src="{{asset('assets/documentos/MANUAL DE CONVIVENCIA COLEGIO FINLANDÉS JUAN PABLO II  AÑO 2021.pdf')}}" frameborder="0"></iframe>
         
    @endslot 
    @slot('footer')

    @endslot 
@endcomponent 






