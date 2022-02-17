<div class="col-xs-12">
    <h3 style = "text-align: center">FORMULARIO DE MATRICULA <br> <b>M-{{ str_pad($matricula['i_pk_id'],3,"0",STR_PAD_LEFT) }} </b> <br> <b>GRADO {{$matricula->grados->vc_parametro_detalle}}</b> <br>   <b>ESTUDIANTE {{$matriculaDatos->vc_primer_apellido}} {{$matriculaDatos->vc_segundo_apellido}} {{$matriculaDatos->name}}</b ></h3>
    <h3><p>Se encuentra <b class="text-success">APROBADA</b> por parte de la institución: </b></p></h3>
    <br><br>
</div>


<div class="col-md-3 text-center">
    <H3> CONTRATO DE MATRICULA 2022 PREESCOLAR 1,2,3</H3>
    <br><br>
</div> 

<div class="col-md-3 text-center">
    <H3> CONTRATO DE MATRICULA 2022 4 Y 5</H3>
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

    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'doc_contrato_1']) !!}
        <input type="hidden" name="id_matricula_revision" id="id_matricula_revision" value="{{$matricula['i_pk_id']}}">
        {{ Form::submit('VISUALIZAR PREESCOLAR, 1,2,3 ', ['class' => 'form-control btn purple']) }}
    {!! Form::close() !!}
    <br>
</div> 


<div class="col-md-3 text-center">

    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => '', 'id' => 'doc_contrato_2']) !!}
        <input type="hidden" name="id_matricula_revision" id="id_matricula_revision" value="{{$matricula['i_pk_id']}}">
        {{ Form::submit('VISUALIZAR 4,5', ['class' => 'form-control btn purple']) }}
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
<div class="col-md-12 text-center">
    <H3>DESCARGAR, IMPRIMIR Y RADICAR  HOJA DE MATRICULA</H3>
</div> 

<div class="col-md-2 text-center"></div>
<div class="col-md-12"></div>
<div class="col-md-2 text-center"></div>
<div class="col-md-12 text-center">
    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => route('pdf-matricula')]) !!}

        <input type="hidden" name="id_matricula_revision" id="id_matricula_revision" value="{{$matricula['i_pk_id']}}">
        {{ Form::submit('Descargar', ['class' => 'form-control btn green-meadow']) }}
    {!! Form::close() !!}
</div> 

<div class="col-md-2 text-center"></div>

<div class="col-xs-12" style = "text-align: center">
    <br><br>
    <h3 style = "text-align: center"><b>¡RECUERDE PARA FINALIZAR PROCESO! </b><br> </h3>
    <h4 style = "text-align: center">Recuerde que debe descargar e imprimir los archivos que se generan de los 2 botones de color verde y hacer llegar estos documentos firmados a la oficina de la institución.. </h4>
    
    <h2 style = "text-align: center"><b>MUCHAS GRACIAS!! </b><br> </h2>
    <br><br>
</div>




{{-- Modal visualizador busqueda--}}

@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal-visualizador-doc-1',
        'title' => 'Visualización Documento CONTRATO DE MATRICULA PREESCOLAR, 1,2 o 3 ',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  
            
            <iframe width="100%" height="100%"  src="https://docs.google.com/document/d/e/2PACX-1vTsSppJHfXBbwj0c7Ix-dh25XaxFjznjYiwEPXPuyjCLCOM9GBQUM35V9-eOoAf6A/pub?embedded=true" frameborder="0">></iframe>
            <!--<embed src="{{asset('assets/documentos/F-GD-01 CONTRATO CIVIL CONTRACTUAL DE COOPERACION EDUCATIVA 2021.pdf')}}" type="application/pdf" width="100%" height="600px" /> 
            <iframe  width="100%" height="100%" src="http://docs.google.com/gview?url=https://drive.google.com/file/d/1qC8hxcxAl44lQJwmnF-VOxOrGuaQ40Il/view?usp=sharing&embedded=true"  frameborder="0"></iframe> -->

    @endslot 
    @slot('footer')

    @endslot 
@endcomponent 


{{-- Modal visualizador busqueda--}}

@component('themes.bootstrap.components.modal-large', 
    [
        'id' => 'modal-visualizador-doc-2',
        'title' => 'Visualización Documento CONTRATO DE MATRICULA 4,5',
        'class'=>'modalParametro',
        'icon'=>'icon-settings font-green-haze'
    ])
    @slot('body')  

            <iframe  width="100%" height="100%" src="https://docs.google.com/document/d/e/2PACX-1vQ9J_fOe_vAxOT95KkIGs57Vq49_y34BvZAf9H3vXmIZMUjmnuVOVM9xkvX74EAqw/pub?embedded=true" frameborder="0"></iframe>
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
       
            <iframe width="100%" height="100%"  src="https://docs.google.com/document/d/e/2PACX-1vSpuOg9J8oaAWhq3HB9lWvYaAotItm_btUPctDka-x8W0ohK_i7Se_8brikCalJoA/pub?embedded=true" frameborder="0"></iframe>
                
            <!--  <embed src="{{asset('assets/documentos/F-GD-01 CONTRATO CIVIL CONTRACTUAL DE COOPERACION EDUCATIVA 2021.pdf')}}" type="application/pdf" width="100%" height="600px" />  -->
       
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
        
             <!--<iframe width="100%" height="100%" src="https://docs.google.com/document/d/e/2PACX-1vQFkJEDx9S4u-O87wxVV0uBgwFcNGmOoM9LcZ8PsGCuvOuDbJB0zjoDt6S9oWHpbw/pub?embedded=true" frameborder="0"></iframe>-->
            <iframe width="100%" height="100%"  src="https://docs.google.com/document/d/e/2PACX-1vSbvSmmb8SObXvZCVtLebks33zh7G5azyjryQVwq49fla-cElCJg801tN7Pgt8kTg/pub?embedded=true" frameborder="0"></iframe>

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
            <iframe  width="100%" height="100%" src="https://docs.google.com/document/d/e/2PACX-1vSa1ob2SHNbIL2xvyBD9iOSwQYa5AGxrrFfiyB14ibbpAQEqNkMGhO-q3jnFbenBpMewQEIxfgAVmWx/pub?embedded=true" frameborder="0"></iframe>
    @endslot 
    @slot('footer')

    @endslot 
@endcomponent 






