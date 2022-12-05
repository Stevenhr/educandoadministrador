@php
    use App\Modulos\Estado\Estado;
@endphp
<div class="col-xs-12">

            <ul class="feeds">
              
                @foreach($matriculas as $matricula)
                <li>
                    <a href="{{route('index_matricula', ['id' => $matricula['vc_codigo_matricula'] ])}}" >
                        <div class="col1">
                            <div class="cont">
                                <div class="cont-col1">
                                    <div class="label label-sm label-success">
                                        <i class="fa fa-user"></i> 
                                    </div>
                                </div>
                                <div class="cont-col2">
                                    <div class="desc"> Registro Estudiante Grado {{$matricula->grados->vc_parametro_detalle}}  - {{$matricula->vigencia->vc_parametro_detalle}} &nbsp;&nbsp;&nbsp;&nbsp;
                                    <span class="label label-sm label-info "> <i class="fa fa-cog"></i> Matricula {{str_pad($matricula['i_pk_id'],3,"0",STR_PAD_LEFT)}} - <b>{{$matricula['vc_nombre_estudiante']}}</b></span>&nbsp;&nbsp;&nbsp;&nbsp;
                                    @if($matricula['i_estado']==2)
                                    <span class="label label-sm label-primary "> <i class="fa fa-cog"></i> Matricula En Revisión </span>&nbsp;&nbsp;&nbsp;&nbsp;
                                    @elseif($matricula['i_estado']==3)
                                    <span class="label label-sm label-danger "> <i class="fa fa-cog"></i> Matricula Devuelta o Cancelada </span>&nbsp;&nbsp;&nbsp;&nbsp;
                                    @elseif($matricula['i_estado']==5)
                                    <span class="label label-sm label-success "> <i class="fa fa-cog"></i> Matricula Aprobada </span>&nbsp;&nbsp;&nbsp;&nbsp;
                                    @endif

                                    @if($matricula['tx_observacion']!= "" && !empty($matricula['tx_observacion']))
                                    <span class="label label-sm label-warning "> <i class="fa fa-cog"></i> Con observaciones </span>&nbsp;&nbsp;&nbsp;&nbsp;
                                    @endif

                                    @if($matricula['i_entrevista']== 1)
                                       Entrevista: {!!($matricula->entrevista) ? Estado::estadoEntrevista( $matricula->entrevista->i_estado) : '' !!}
                                    @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col2">
                            <div class="date">Vigencia {{$matricula->vigencia->vc_parametro_detalle}} &nbsp;&nbsp;&nbsp;&nbsp;</div>
                        </div>
                    </a>
                </li>
                
                @endforeach
               
            </ul>
    
</div>