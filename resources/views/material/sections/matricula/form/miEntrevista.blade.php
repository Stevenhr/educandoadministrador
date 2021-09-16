@php
    use App\Modulos\Estado\Estado;
@endphp
<table id="tbl_mis_entrevistas" class="table table-striped table-bordered" style="width:100%">
    <thead>
    <tr>
        <th class="text-center">Grado</th>
        <th class="text-center">Matricula</th>
        <th class="text-center">Estudiante</th>
        <th class="text-center">Fecha Entrevista</th>
        <th class="text-center">Hora Entrevista</th>
        <th class="text-center">Observaciones</th>
        <th class="text-center">Anexos</th>
        <th class="text-center">Estado Entrevista</th>
    </tr>
    </thead>
    <tbody >
        @foreach($matriculas as $matricula)
        <tr>
            <td class="text-center">{{$matricula->grados->vc_parametro_detalle}}</td>
            <td class="text-center">{{str_pad($matricula['i_pk_id'],3,"0",STR_PAD_LEFT)}}</td>
            <td class="text-center"> {{$matricula['vc_nombre_estudiante']}}</td>
            <td class="text-center"> {{($matricula->entrevista) ? $matricula->entrevista->d_fecha_entrevista : ''}}</td>
            <td class="text-center"> {{($matricula->entrevista) ? $matricula->entrevista->d_hora_entrevista : ''}}</td>
            <td class="text-center"> {{($matricula->entrevista) ? $matricula->entrevista->tx_observacion : ''}}</td>
            <td class="text-center"> {{($matricula->entrevista) ? $matricula->entrevista->vc_form_documento_entrevista : ''}}</td>
            <td class="text-center"> {!!($matricula->entrevista) ? Estado::estadoEntrevista( $matricula->entrevista->i_estado) : '' !!}</td>       
        </tr>
        @endforeach
    </tbody>
    <tfoot>
    <tr>
    <th class="text-center">Grado</th>
        <th class="text-center">Matricula</th>
        <th class="text-center">Estudiante</th>
        <th class="text-center">Fecha Entrevista</th>
        <th class="text-center">Hora Entrevista</th>
        <th class="text-center">Observaciones</th>
        <th class="text-center">Anexos</th>
        <th class="text-center">Estado Entrevista</th>
    </tr>
    </tfoot>
</table>