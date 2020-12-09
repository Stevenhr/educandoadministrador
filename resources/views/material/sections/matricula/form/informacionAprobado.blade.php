<div class="col-xs-12">
    <h3 style = "text-align: center">FORMULARIO DE MATRICULA <br> <b>M-{{ str_pad($matricula['i_pk_id'],3,"0",STR_PAD_LEFT) }} </b></h3>
    <h3><p>Se encuentra <b class="text-success">aprobada</b> por parte de la institución: </b></p></h3>
    <br><br>
</div>
<div class="col-md-4"></div> 
<div class="col-md-4 text-center">
    <H3><b>DESCARGAR MATRICULA</b></H3>

    <br><br>
    {!! Form::open(['role' => 'form', 'novalidate', 'method' => 'POST', 'url' => route('pdf-matricula')]) !!}
        @php 
        $activar ="disabled";
        if($matriculaDatosDocumentos && $matriculaDatos && $matriculaDatosAdicional) 
            $activar="";
        @endphp
        <input type="hidden" name="id_matricula_revision" id="id_matricula_revision" value="{{$matricula['i_pk_id']}}">
        {{ Form::submit('Descargar', ['class' => 'form-control btn purple', $activar]) }}
    {!! Form::close() !!}
    <br>
    <h6>Recuerde que debe hacer llegar este documento firmado a la institución, o acercarse a la institución a firmarlo.. </h6>
</div> 
<div class="col-md-4"></div> 