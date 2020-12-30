<div class="col-xs-12">
    <h3 style = "text-align: center">FORMULARIO DE MATRICULA <br> <b>M-{{ str_pad($matricula['i_pk_id'],3,"0",STR_PAD_LEFT) }} </b> <br> <b><p>GRADO {{$matricula->grados->vc_parametro_detalle}}</p></b></h3>
    <h3><p>Se encuentra <b class="text-success">aprobada</b> por parte de la institución: </b></p></h3>
    <br><br>
</div>


<div class="col-md-4 text-center">
    <H3>DESCARGAR MATRICULA</H3>

    <br><br>
    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => route('pdf-matricula')]) !!}

        <input type="hidden" name="id_matricula_revision" id="id_matricula_revision" value="{{$matricula['i_pk_id']}}">
        {{ Form::submit('Descargar', ['class' => 'form-control btn purple']) }}
    {!! Form::close() !!}
    <br>
</div> 



<div class="col-md-4 text-center">
    <H3>CONTRATO DE MATRICULA</H3>

    <br><br>
    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => route('pdf-matricula')]) !!}
        @php 
        $activar ="disabled";
        if($matriculaDatosDocumentos && $matriculaDatos && $matriculaDatosAdicional) 
            $activar="";
        @endphp
        <input type="hidden" name="id_matricula_revision" id="id_matricula_revision" value="{{$matricula['i_pk_id']}}">
        {{ Form::submit('Descargar', ['class' => 'form-control btn yellow-crusta']) }}
    {!! Form::close() !!}
    <br>
</div> 


<div class="col-md-4 text-center">
    <H3>DESCARGAR MATRICULA</H3>

    <br><br>
    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => route('pdf-matricula')]) !!}
        @php 
        $activar ="disabled";
        if($matriculaDatosDocumentos && $matriculaDatos && $matriculaDatosAdicional) 
            $activar="";
        @endphp
        <input type="hidden" name="id_matricula_revision" id="id_matricula_revision" value="{{$matricula['i_pk_id']}}">
        {{ Form::submit('Descargar', ['class' => 'form-control btn purple']) }}
    {!! Form::close() !!}
    <br>
</div> 


<div class="col-xs-12">
    <h3 style = "text-align: center"><b>RECUERDE, PARA FINALIZAR PROCESO!! </b><br> </h3>
    <h4 style = "text-align: center">Recuerde que debe hacer llegar estos documentos firmados a la institución, o acercarse a la institución a firmarlos. </h4>
    <h2 style = "text-align: center"><b>MUCHAS GRACIAS!! </b><br> </h2>
    <br><br>
</div>



