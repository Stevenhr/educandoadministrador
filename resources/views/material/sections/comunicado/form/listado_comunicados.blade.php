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
                                                ID: {{$comunicado->i_pk_id}} | 
                                                @if($comunicado->vc_tipo == 1)
                                                    <span class="label label-info">Comunicado</span>
                                                @else
                                                    <span class="label label-warning">Adelántate</span>
                                                @endif
                                                @if($comunicado->vc_titulo)
                                                    <strong>{{$comunicado->vc_titulo}}</strong> |
                                                @endif
                                                {{$comunicado->updated_at}} Por: {{$comunicado->docente ? $comunicado->docente->full_name : 'Usuario no disponible'}} Rol: {{ $arrayRoles }}
                                            </button>
                                        </h5>
                                    </div>

                                    <div id="collapseTwo{{$comunicado->i_pk_id}}" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                                        <div class="card-body" style="padding: 15px 20px; border-left: 3px solid {{ $comunicado->vc_tipo == 1 ? '#3498db' : '#e67e22' }};">

                                            {{-- Tipo + Título + Meta --}}
                                            <div style="margin-bottom: 12px;">
                                                @if($comunicado->vc_tipo == 1)
                                                    <span class="label label-info" style="font-size: 12px; padding: 3px 8px;">Comunicado</span>
                                                @else
                                                    <span class="label label-warning" style="font-size: 12px; padding: 3px 8px;">Adelántate</span>
                                                @endif
                                                @if($comunicado->vc_titulo)
                                                    &nbsp;<strong style="font-size: 14px;">{{$comunicado->vc_titulo}}</strong>
                                                @endif
                                                <span class="text-muted" style="font-size: 12px; margin-left: 8px;">
                                                    <i class="fa fa-user"></i> {{$comunicado->docente ? $comunicado->docente->full_name : 'N/D'}}
                                                    &nbsp;&middot;&nbsp;
                                                    <i class="fa fa-clock-o"></i> {{$comunicado->updated_at}}
                                                </span>
                                            </div>

                                            {{-- Contenido del mensaje --}}
                                            <div style="background:#f8f9fa; border:1px solid #e9ecef; border-radius:4px; padding:12px 15px; line-height:1.8; margin-bottom:12px;">
                                                {!! str_replace('</span><span>', '</span><br><br><span>', $comunicado['vc_comunicado']) !!}
                                            </div>

                                            {{-- Adjunto --}}
                                            @if($comunicado->vc_adjunto)
                                                <div style="margin-bottom: 12px;">
                                                    <a href="{{ Storage::disk('public')->url($comunicado->vc_adjunto) }}" target="_blank" class="btn btn-default btn-sm">
                                                        <i class="fa fa-paperclip"></i> Ver archivo adjunto
                                                    </a>
                                                </div>
                                            @endif

                                            {{-- Acciones --}}
                                            @if(!empty($permitirEdicionComunicado) && ($comunicado->i_remitente == auth()->id() || $comunicado->i_fk_id_docente == auth()->id()))
                                                <div style="margin-bottom: 8px;">
                                                    <a href="" class="btn btn-info btn-xs editar-comunicado" data-id="{{$comunicado->i_pk_id}}">
                                                        <i class="fa fa-edit"></i> Editar
                                                    </a>
                                                    <a href="" class="btn btn-danger btn-xs eliminar-comunicado" data-id="{{$comunicado->i_pk_id}}">
                                                        <i class="fa fa-trash-o"></i> Eliminar
                                                    </a>
                                                </div>
                                                <div class="panel panel-default editar-comunicado-panel" id="editar-comunicado-{{$comunicado->i_pk_id}}" style="display:none; margin-top:10px;">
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
                                                ID: {{$send->i_pk_id}} |
                                                @if($send->vc_tipo == 1)
                                                    <span class="label label-info">Comunicado</span>
                                                @else
                                                    <span class="label label-warning">Adelántate</span>
                                                @endif
                                                @if($send->vc_titulo)
                                                    <strong>{{$send->vc_titulo}}</strong> |
                                                @endif
                                                {{$send->updated_at}} Enviado a: {{$send->estudiante ? $send->estudiante->full_name : 'Usuario no disponible'}} Rol: {{ $arrayRoles }}
                                            </button>
                                        </h5>
                                    </div>

                                    <div id="collapseSend{{$send->i_pk_id}}" class="collapse" aria-labelledby="headingTwoSend" data-parent="#accordion">
                                        <div class="card-body" style="padding: 15px 20px; border-left: 3px solid {{ $send->vc_tipo == 1 ? '#3498db' : '#e67e22' }};">

                                            {{-- Tipo + Título + Meta --}}
                                            <div style="margin-bottom: 12px;">
                                                @if($send->vc_tipo == 1)
                                                    <span class="label label-info" style="font-size: 12px; padding: 3px 8px;">Comunicado</span>
                                                @else
                                                    <span class="label label-warning" style="font-size: 12px; padding: 3px 8px;">Adelántate</span>
                                                @endif
                                                @if($send->vc_titulo)
                                                    &nbsp;<strong style="font-size: 14px;">{{$send->vc_titulo}}</strong>
                                                @endif
                                                <span class="text-muted" style="font-size: 12px; margin-left: 8px;">
                                                    <i class="fa fa-user"></i> {{$send->estudiante ? $send->estudiante->full_name : 'N/D'}}
                                                    &nbsp;&middot;&nbsp;
                                                    <i class="fa fa-clock-o"></i> {{$send->updated_at}}
                                                </span>
                                            </div>

                                            {{-- Contenido del mensaje --}}
                                            <div style="background:#f8f9fa; border:1px solid #e9ecef; border-radius:4px; padding:12px 15px; line-height:1.8; margin-bottom:12px;">
                                                {!! $send['vc_comunicado'] !!}
                                            </div>

                                            {{-- Adjunto --}}
                                            @if($send->vc_adjunto)
                                                <div style="margin-bottom: 12px;">
                                                    <a href="{{ Storage::disk('public')->url($send->vc_adjunto) }}" target="_blank" class="btn btn-default btn-sm">
                                                        <i class="fa fa-paperclip"></i> Ver archivo adjunto
                                                    </a>
                                                </div>
                                            @endif

                                            {{-- Acciones --}}
                                            @if(!empty($permitirEdicionComunicado) && ($send->i_remitente == auth()->id() || $send->i_fk_id_docente == auth()->id()))
                                                <div style="margin-bottom: 8px;">
                                                    <a href="" class="btn btn-info btn-xs editar-comunicado" data-id="{{$send->i_pk_id}}">
                                                        <i class="fa fa-edit"></i> Editar
                                                    </a>
                                                    <a href="" class="btn btn-danger btn-xs eliminar-comunicado" data-id="{{$send->i_pk_id}}">
                                                        <i class="fa fa-trash-o"></i> Eliminar
                                                    </a>
                                                </div>
                                                <div class="panel panel-default editar-comunicado-panel" id="editar-comunicado-{{$send->i_pk_id}}" style="display:none; margin-top:10px;">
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
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>