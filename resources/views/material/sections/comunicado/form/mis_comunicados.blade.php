@extends('material.layouts.dashboard')


@push('styles')

<!-- Datatables Styles -->
    <link href="{{ asset('assets/global/plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css') }}" rel="stylesheet" type="text/css" />
<!-- Modal Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal-bs3patch.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal.css') }}" rel="stylesheet" type="text/css" />

<!-- Toaster Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-toastr/toastr.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- SweetAlert Styles -->
    <link href="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.css') }}" rel="stylesheet"
          type="text/css"/>

<!-- Select picker -->
    <link href="{{ asset('assets/global/plugins/bootstrap-select/css/bootstrap-select.min.css') }}" rel="stylesheet" type="text/css" />

    <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css">

    <link href="http://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css" />

@endpush

@section('page-title', 'Adelántate')

@section('content')
<div class="col-md-12">
    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-comments', 'title' => 'Mis Comunicados', 'color' => 'purple'])

        <div class="tabbable-line">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#tab_adelantate" data-toggle="tab">
                        <i class="fa fa-star" style="color:#e67e22;"></i> Adélántate
                        @if($adelantate->count() > 0)
                            <span class="badge" style="background:#e67e22; color:#fff;">{{ $adelantate->count() }}</span>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="#tab_comunicados" data-toggle="tab">
                        <i class="fa fa-envelope-o" style="color:#3498db;"></i> Comunicados
                        @if($comunicados_normales->count() > 0)
                            <span class="badge" style="background:#3498db; color:#fff;">{{ $comunicados_normales->count() }}</span>
                        @endif
                    </a>
                </li>
            </ul>

            <div class="tab-content" style="padding-top: 10px;">

                {{-- ========== TAB: ADELÁNTATE ========== --}}
                <div class="tab-pane active" id="tab_adelantate">
                    @forelse($adelantate as $item)
                        @php
                            $arrayRoles = '';
                            if ($item->docente && $item->docente->tiposPersona) {
                                foreach ($item->docente->tiposPersona as $tp) { $arrayRoles = $tp->vc_tipo; }
                            }
                        @endphp
                        <div class="mt-element-card">
                            <div class="mt-card-item">
                                <div class="mt-card-header">
                                    <h5>
                                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse_mc_{{$item->i_pk_id}}" aria-expanded="false">
                                            <span class="label label-warning" style="font-size:11px; padding:3px 8px;">Adélántate</span>
                                            @if($item->vc_titulo)
                                                &nbsp;<strong>{{$item->vc_titulo}}</strong>
                                            @endif
                                            &nbsp;|
                                            @if($item->i_remitente == auth()->id())
                                                <i class="fa fa-arrow-right text-success"></i> Enviado a: {{$item->estudiante ? $item->estudiante->full_name : ($item->docente ? $item->docente->full_name : 'N/D')}}
                                            @else
                                                <i class="fa fa-arrow-left text-info"></i> De: {{$item->docente ? $item->docente->full_name : 'N/D'}}
                                            @endif
                                            <small class="text-muted" style="margin-left:6px;"><i class="fa fa-clock-o"></i> {{$item->updated_at}}</small>
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapse_mc_{{$item->i_pk_id}}" class="collapse">
                                    <div class="card-body" style="padding:15px 20px; border-left:3px solid #e67e22;">
                                        <div style="margin-bottom:10px;">
                                            <span class="label label-warning" style="font-size:11px;">Adélántate</span>
                                            @if($item->vc_titulo)
                                                &nbsp;<strong style="font-size:14px;">{{$item->vc_titulo}}</strong>
                                            @endif
                                            <span class="text-muted" style="font-size:12px; margin-left:8px;">
                                                <i class="fa fa-user"></i> De: {{$item->docente ? $item->docente->full_name : 'N/D'}}
                                                &nbsp;&middot;&nbsp;
                                                A: {{$item->estudiante ? $item->estudiante->full_name : 'N/D'}}
                                                @if($arrayRoles) &nbsp;&middot;&nbsp; Rol: {{$arrayRoles}} @endif
                                                &nbsp;&middot;&nbsp;<i class="fa fa-clock-o"></i> {{$item->updated_at}}
                                            </span>
                                        </div>
                                        <div style="background:#fff8f0; border:1px solid #f5cba7; border-radius:4px; padding:12px 15px; line-height:1.8; margin-bottom:12px;">
                                            {!! $item->vc_comunicado !!}
                                        </div>
                                        @if($item->vc_adjunto)
                                            <div style="margin-bottom:12px;">
                                                <a href="{{ Storage::disk('public')->url($item->vc_adjunto) }}" target="_blank" class="btn btn-default btn-sm">
                                                    <i class="fa fa-paperclip"></i> Ver archivo adjunto
                                                </a>
                                            </div>
                                        @endif
                                        @if(!empty($permitirEdicionComunicado) && ($item->i_remitente == auth()->id() || $item->i_fk_id_docente == auth()->id()))
                                            <div style="margin-bottom:8px;">
                                                <a href="" class="btn btn-info btn-xs editar-comunicado" data-id="{{$item->i_pk_id}}"><i class="fa fa-edit"></i> Editar</a>
                                                <a href="" class="btn btn-danger btn-xs eliminar-comunicado" data-id="{{$item->i_pk_id}}"><i class="fa fa-trash-o"></i> Eliminar</a>
                                            </div>
                                            <div class="panel panel-default editar-comunicado-panel" id="editar-comunicado-{{$item->i_pk_id}}" style="display:none; margin-top:10px;">
                                                <div class="panel-body">
                                                    <div class="form-group">
                                                        <label>Editar comunicado</label>
                                                        <textarea class="form-control editar-comunicado-texto" rows="6">{{$item->vc_comunicado}}</textarea>
                                                    </div>
                                                    <a href="" class="btn btn-primary btn-sm guardar-comunicado" data-id="{{$item->i_pk_id}}">Guardar cambios</a>
                                                    <a href="" class="btn btn-default btn-sm cancelar-edicion-comunicado" data-id="{{$item->i_pk_id}}">Cancelar</a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-warning" style="margin:15px;">
                            <i class="fa fa-info-circle"></i> No hay comunicados de tipo Adélántate.
                        </div>
                    @endforelse
                </div>

                {{-- ========== TAB: COMUNICADOS ========== --}}
                <div class="tab-pane" id="tab_comunicados">
                    @forelse($comunicados_normales as $item)
                        @php
                            $arrayRoles = '';
                            if ($item->docente && $item->docente->tiposPersona) {
                                foreach ($item->docente->tiposPersona as $tp) { $arrayRoles = $tp->vc_tipo; }
                            }
                        @endphp
                        <div class="mt-element-card">
                            <div class="mt-card-item">
                                <div class="mt-card-header">
                                    <h5>
                                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse_mc_{{$item->i_pk_id}}" aria-expanded="false">
                                            <span class="label label-info" style="font-size:11px; padding:3px 8px;">Comunicado</span>
                                            @if($item->vc_titulo)
                                                &nbsp;<strong>{{$item->vc_titulo}}</strong>
                                            @endif
                                            &nbsp;|
                                            @if($item->i_remitente == auth()->id())
                                                <i class="fa fa-arrow-right text-success"></i> Enviado a: {{$item->estudiante ? $item->estudiante->full_name : ($item->docente ? $item->docente->full_name : 'N/D')}}
                                            @else
                                                <i class="fa fa-arrow-left text-info"></i> De: {{$item->docente ? $item->docente->full_name : 'N/D'}}
                                            @endif
                                            <small class="text-muted" style="margin-left:6px;"><i class="fa fa-clock-o"></i> {{$item->updated_at}}</small>
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapse_mc_{{$item->i_pk_id}}" class="collapse">
                                    <div class="card-body" style="padding:15px 20px; border-left:3px solid #3498db;">
                                        <div style="margin-bottom:10px;">
                                            <span class="label label-info" style="font-size:11px;">Comunicado</span>
                                            @if($item->vc_titulo)
                                                &nbsp;<strong style="font-size:14px;">{{$item->vc_titulo}}</strong>
                                            @endif
                                            <span class="text-muted" style="font-size:12px; margin-left:8px;">
                                                <i class="fa fa-user"></i> De: {{$item->docente ? $item->docente->full_name : 'N/D'}}
                                                &nbsp;&middot;&nbsp;
                                                A: {{$item->estudiante ? $item->estudiante->full_name : 'N/D'}}
                                                @if($arrayRoles) &nbsp;&middot;&nbsp; Rol: {{$arrayRoles}} @endif
                                                &nbsp;&middot;&nbsp;<i class="fa fa-clock-o"></i> {{$item->updated_at}}
                                            </span>
                                        </div>
                                        <div style="background:#f0f8ff; border:1px solid #aed6f1; border-radius:4px; padding:12px 15px; line-height:1.8; margin-bottom:12px;">
                                            {!! $item->vc_comunicado !!}
                                        </div>
                                        @if($item->vc_adjunto)
                                            <div style="margin-bottom:12px;">
                                                <a href="{{ Storage::disk('public')->url($item->vc_adjunto) }}" target="_blank" class="btn btn-default btn-sm">
                                                    <i class="fa fa-paperclip"></i> Ver archivo adjunto
                                                </a>
                                            </div>
                                        @endif
                                        @if(!empty($permitirEdicionComunicado) && ($item->i_remitente == auth()->id() || $item->i_fk_id_docente == auth()->id()))
                                            <div style="margin-bottom:8px;">
                                                <a href="" class="btn btn-info btn-xs editar-comunicado" data-id="{{$item->i_pk_id}}"><i class="fa fa-edit"></i> Editar</a>
                                                <a href="" class="btn btn-danger btn-xs eliminar-comunicado" data-id="{{$item->i_pk_id}}"><i class="fa fa-trash-o"></i> Eliminar</a>
                                            </div>
                                            <div class="panel panel-default editar-comunicado-panel" id="editar-comunicado-{{$item->i_pk_id}}" style="display:none; margin-top:10px;">
                                                <div class="panel-body">
                                                    <div class="form-group">
                                                        <label>Editar comunicado</label>
                                                        <textarea class="form-control editar-comunicado-texto" rows="6">{{$item->vc_comunicado}}</textarea>
                                                    </div>
                                                    <a href="" class="btn btn-primary btn-sm guardar-comunicado" data-id="{{$item->i_pk_id}}">Guardar cambios</a>
                                                    <a href="" class="btn btn-default btn-sm cancelar-edicion-comunicado" data-id="{{$item->i_pk_id}}">Cancelar</a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-info" style="margin:15px;">
                            <i class="fa fa-info-circle"></i> No hay comunicados regulares.
                        </div>
                    @endforelse
                </div>

            </div>{{-- /tab-content --}}
        </div>{{-- /tabbable-line --}}

    @endcomponent
</div>
@endsection


@push('functions')
<!-- Toastr Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-toastr/toastr.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/ui-toastr.js') }}" type="text/javascript"></script>
<!-- Datatables Scripts -->
    <script src="{{ asset('assets/global/scripts/datatable.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/datatables/datatables.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/table-datatable.js') }}" type="text/javascript"></script>
<!-- Modal Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modalmanager.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modal.js') }}" type="text/javascript"></script>
        <!-- SweetAlert Scripts -->
    <script src="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.min.js') }}"
            type="text/javascript"></script>

<!-- Validation Scripts -->
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/jquery.validate.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/additional-methods.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/jquery-validation/js/localization/messages_es.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/global/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/form-validation-md.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/pages/scripts/general-request.js') }}" type="text/javascript"></script>
<!-- Select2 Script -->
    <script src="{{ asset('assets/global/plugins/select2/js/select2.full.min.js') }}" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/i18n/es.js"></script>

<!-- Select picker -->
    <script src="{{ asset('assets/global/plugins/bootstrap-select/js/bootstrap-select.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/actividad/actividad.js?v=2019-08-17') }}" type="text/javascript"></script> 


@endpush


@push('functions')
<script>
    $(document).ready(function() {
        @if (session('message')) 
        swal({
            title: "{{ session('title') }}",
            text: "{{ session('message') }}",
            buttonsStyling: false,
            confirmButtonClass: "btn btn-success",
            type: "{{ session('type') }}",
        });
        @endif  

        $(document).on('click', '.eliminar-comunicado', function(e) {
            e.preventDefault();
            var idEliminar = $(this).data('id');
            swal({
                title: "¿Seguro de eliminar este comunicado?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#E11414",
                cancelButtonText: "Cancelar",
                confirmButtonText: "Eliminar"
            }, function(isConfirm) {
                if (isConfirm) {
                    $.get("{{ url('/comunicado/eliminarComunicado') }}/" + idEliminar)
                        .done(function(data) {
                            swal({
                                title: data.title,
                                text: data.message,
                                buttonsStyling: false,
                                confirmButtonClass: "btn btn-success",
                                type: data.type,
                            }, function() {
                                if (data.type === 'success') { location.reload(); }
                            });
                        });
                }
            });
        });

        $(document).on('click', '.editar-comunicado', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            $('.editar-comunicado-panel').hide();
            $('#editar-comunicado-' + id).show(300);
        });

        $(document).on('click', '.cancelar-edicion-comunicado', function(e) {
            e.preventDefault();
            $('#editar-comunicado-' + $(this).data('id')).hide(300);
        });

        $(document).on('click', '.guardar-comunicado', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var comunicado = $('#editar-comunicado-' + id).find('.editar-comunicado-texto').val();
            if (!comunicado || $.trim(comunicado) === '') {
                swal('Error', 'El comunicado no puede estar vacío', 'error');
                return;
            }
            $.post("{{ url('/comunicado/actualizarComunicado') }}/" + id, {
                '_token': "{{ csrf_token() }}",
                'comunicado': comunicado
            }).done(function(data) {
                swal({ title: data.title, text: data.message, buttonsStyling: false,
                    confirmButtonClass: 'btn btn-success', type: data.type },
                    function() { if (data.type === 'success') { location.reload(); } }
                );
            }).fail(function(xhr) {
                swal('Error', (xhr.responseJSON && xhr.responseJSON.message) || 'No fue posible actualizar', 'error');
            });
        });
    });
</script>
@endpush