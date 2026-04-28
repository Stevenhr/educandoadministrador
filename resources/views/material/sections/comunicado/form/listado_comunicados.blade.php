<div class="row">
    <div class="col-md-12">
        <div class="tabbable-line">
            <ul class="nav nav-tabs ">
                <li class="active">
                    <a href="#portlet_tab1" data-toggle="tab">Recibidos</a>
                </li>
                <li>
                    <a href="#portlet_tab2" data-toggle="tab">Enviados</a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="portlet_tab1">
                    @if($comunicados->count() != 0)
                        @foreach($comunicados as $comunicado)
                            @php
                                $arrayRoles = '';
                            @endphp
                            @if($comunicado->docente && $comunicado->docente->tiposPersona)
                                @foreach ($comunicado->docente->tiposPersona as $tipo)
                                    @php
                                        $arrayRoles = $tipo->vc_tipo;
                                    @endphp
                                @endforeach
                            @endif
                            <div class="mt-element-card ">
                                <div class="mt-card-item">
                                    <div class="mt-card-header" id="headingTwo">
                                        <h5>
                                            <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo{{$comunicado->i_pk_id}}" aria-expanded="false" aria-controls="collapseTwo{{$comunicado->i_pk_id}}">
                                                ID: {{$comunicado->i_pk_id}} | Comunicado del : {{$comunicado->updated_at}} Por: {{$comunicado->docente ? $comunicado->docente->full_name : 'Usuario no disponible'}} Rol: {{ $arrayRoles }}
                                            </button>
                                        </h5>
                                    </div>

                                    <div id="collapseTwo{{$comunicado->i_pk_id}}" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                                        <div class="card-body">
                                            {{ Form::open(['class' => 'horizontal-form', 'id' => $comunicado->i_pk_id, 'method' => 'GET'  ]) }}
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group form-md-line-input has-success">
                                                            <label for="form_control_1">Comunicado</label><br>
                                                            <div style="line-height:1.6;">
                                                                {!! str_replace('</span><span>', '</span><br><br><span>', $comunicado['vc_comunicado']) !!}
                                                            </div>
                                                            <br>
                                                            @if(!empty($permitirEdicionComunicado) && ($comunicado->i_remitente == auth()->id() || $comunicado->i_fk_id_docente == auth()->id()))
                                                                <a href="" class="btn btn-info btn-xs editar-comunicado" data-id="{{$comunicado->i_pk_id}}">
                                                                    <i class="fa fa-edit"></i> Editar
                                                                </a>
                                                            
                                                            <a href="" class="btn btn-danger btn-xs eliminar-comunicado" data-id="{{$comunicado->i_pk_id}}">
                                                                <i class="fa fa-trash-o"></i> Eliminar
                                                            </a>
                                                            @endif

                                                            @if(!empty($permitirEdicionComunicado) && ($comunicado->i_remitente == auth()->id() || $comunicado->i_fk_id_docente == auth()->id()))
                                                                <div class="panel panel-default editar-comunicado-panel" id="editar-comunicado-{{$comunicado->i_pk_id}}" style="display:none; margin-top:15px;">
                                                                    <div class="panel-body">
                                                                        <div class="form-group">
                                                                            <label>Editar comunicado</label>
                                                                            <textarea class="form-control editar-comunicado-texto" rows="6">{{$comunicado->vc_comunicado}}</textarea>
                                                                        </div>
                                                                        <a href="" class="btn btn-primary btn-sm guardar-comunicado" data-id="{{$comunicado->i_pk_id}}">Guardar cambios</a>
                                                                        <a href="" class="btn btn-default btn-sm cancelar-edicion-comunicado" data-id="{{$comunicado->i_pk_id}}">Cancelar</a>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            {{ Form::close() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="alert alert-info">No hay comunicados para mostrar.</div>
                    @endif
                </div>
                <div class="tab-pane" id="portlet_tab2">
                    @if($comunicadosSend->count() != 0)
                        @foreach($comunicadosSend as $send)
                            @php
                                $arrayRoles = '';
                            @endphp
                            @if($send->estudiante && $send->estudiante->tiposPersona)
                                @foreach ($send->estudiante->tiposPersona as $tipo)
                                    @php
                                        $arrayRoles = $tipo->vc_tipo;
                                    @endphp
                                @endforeach
                            @endif
                            <div class="mt-element-card ">
                                <div class="mt-card-item">
                                    <div class="mt-card-header" id="headingTwoSend">
                                        <h5>
                                            <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseSend{{$send->i_pk_id}}" aria-expanded="false" aria-controls="collapseSend{{$send->i_pk_id}}">
                                                ID: {{$send->i_pk_id}} | Comunicado del : {{$send->updated_at}} Enviado a: {{$send->estudiante ? $send->estudiante->full_name : 'Usuario no disponible'}} Rol: {{ $arrayRoles }}
                                            </button>
                                        </h5>
                                    </div>

                                    <div id="collapseSend{{$send->i_pk_id}}" class="collapse" aria-labelledby="headingTwoSend" data-parent="#accordion">
                                        <div class="card-body">
                                            {{ Form::open(['class' => 'horizontal-form', 'id' => $send->i_pk_id, 'method' => 'GET'  ]) }}
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group form-md-line-input has-success">
                                                            <label for="form_control_1">Comunicado</label><br>
                                                            <span> {!! $send['vc_comunicado'] !!} </span>
                                                            <br><br>
                                                            @if(!empty($permitirEdicionComunicado) && ($send->i_remitente == auth()->id() || $send->i_fk_id_docente == auth()->id()))
                                                                <a href="" class="btn btn-info btn-xs editar-comunicado" data-id="{{$send->i_pk_id}}">
                                                                    <i class="fa fa-edit"></i> Editar
                                                                </a>
                                                            @endif
                                                            <a href="" class="btn btn-danger btn-xs eliminar-comunicado" data-id="{{$send->i_pk_id}}">
                                                                <i class="fa fa-trash-o"></i> Eliminar
                                                            </a>

                                                            @if(!empty($permitirEdicionComunicado) && ($send->i_remitente == auth()->id() || $send->i_fk_id_docente == auth()->id()))
                                                                <div class="panel panel-default editar-comunicado-panel" id="editar-comunicado-{{$send->i_pk_id}}" style="display:none; margin-top:15px;">
                                                                    <div class="panel-body">
                                                                        <div class="form-group">
                                                                            <label>Editar comunicado</label>
                                                                            <textarea class="form-control editar-comunicado-texto" rows="6">{{$send->vc_comunicado}}</textarea>
                                                                        </div>
                                                                        <a href="" class="btn btn-primary btn-sm guardar-comunicado" data-id="{{$send->i_pk_id}}">Guardar cambios</a>
                                                                        <a href="" class="btn btn-default btn-sm cancelar-edicion-comunicado" data-id="{{$send->i_pk_id}}">Cancelar</a>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            {{ Form::close() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>