@extends('material.layouts.dashboard')


@push('styles')

<!-- Datatables Styles -->
<link href="{{ asset('assets/global/plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css') }}" rel="stylesheet" type="text/css" />
<!-- Modal Styles -->
<link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal-bs3patch.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal.css') }}" rel="stylesheet" type="text/css" />
<!-- SweetAlert Styles -->
<link href="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.css') }}" rel="stylesheet" type="text/css" />
<!-- Toaster Styles -->
<link href="{{ asset('assets/global/plugins/bootstrap-toastr/toastr.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Select2 Style -->
<link href="{{ asset('assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Select picker -->
<link href="{{ asset('assets/global/plugins/bootstrap-select/css/bootstrap-select.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Estilo general -->
<link href="{{ asset('css/general.css') }}" rel="stylesheet" type="text/css" />
<!-- Modal Styles -->
<link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal-bs3patch.css') }}" rel="stylesheet" type="text/css"/>
<link href="{{ asset('assets/global/plugins/bootstrap-modal/css/bootstrap-modal.css') }}" rel="stylesheet" type="text/css"/>

@endpush

@section('page-title', 'Reporte General')


@section('page-description', 'Reporte general por conceptos')

@section('content')

    <div class="col-md-12">
        {!! Form::open(['role' => 'form', 'id' => 'form-reporte-general', 'novalidate' => 'novalidate', 'method' => 'POST', 'url' => route('excel_general') ]) !!} 
 
            @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Reporte General', 'color' => 'blue'])
                <div class="row">

                    <div class="col-md-12">
                        <div class="col-md-4"></div>
                        <div class="col-md-4">
                            <div class="form-group form-md-line-input has-info"> 
                                <label for="form_control_2">Vigencia (*)</label> 
                                <span class="help-block"></span>
                                {!!Form::select('vigencia',$years,null,[
                                    'class'=>'selectpicker form-control',
                                    'id'=>'vigencia', 
                                    'title'=>'Seleccione vigencia',                               
                                    'required'=>'true',
                                ])!!}
                            </div>                        
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="col-md-4"></div>
                        <div class="col-md-4">
                            <div class="form-group form-md-line-input has-info"> 
                                <label for="form_control_2">Concepto (*)</label> 
                                <span class="help-block"></span>
                                {!!Form::select('concepto',[],null,[
                                    'class'=>'selectpicker form-control',
                                    'id'=>'concepto',
                                    'data-live-search'=>'true',
                                    'title'=>'Seleccione concepto',                               
                                    'required'=>'true',
                                ])!!}
                            </div>                        
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="col-md-4"></div>
                        <div class="col-md-4">
                            <div class="form-group form-md-line-input has-info"> 
                                <label for="fecha_ini">Fecha Inicio (*)</label> 
                                <span class="help-block"></span>
                                {!!Form::date('fecha_ini', null,[
                                    'class'=>'form-control',
                                    'id'=>'fecha_ini', 
                                    'required'=>'true', 
                                    'placeholder'=>'Seleccione la fecha de inicio'
                                ])!!}
                            </div>                        
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="col-md-4"></div>
                        <div class="col-md-4">
                            <div class="form-group form-md-line-input has-info"> 
                                <label for="fecha_fin">Fecha Fin (*)</label> 
                                <span class="help-block"></span>
                                {!!Form::date('fecha_fin', null,[
                                    'class'=>'form-control',
                                    'id'=>'fecha_fin', 
                                    'required'=>'true', 
                                    'placeholder'=>'Seleccione la fecha de fin'
                                ])!!}
                            </div>                        
                        </div>
                    </div>
                    
                    <div class="col-md-12">
                        <div class="col-md-5"></div>
                        <div class="col-md-4">
                            {{ Form::button('<i class="fa fa-cloud-download"></i>Generar Reporte', ['type' => 'submit', 'class' => 'btn blue-madison'] )  }}
                        </div>
                        <br>
                    </div>
                    
                </div>
            @endcomponent
            
        {!! Form::close() !!} 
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
<!-- Modal Scripts -->
<script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modalmanager.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modal.js') }}" type="text/javascript"></script>
<!-- SweetAlert Scripts -->
<script src="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.min.js') }}" type="text/javascript"></script>
<!-- Validation Scripts -->
<script src="{{ asset('assets/global/plugins/jquery-validation/js/jquery.validate.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/global/plugins/jquery-validation/js/additional-methods.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/global/plugins/jquery-validation/js/localization/messages_es.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/global/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/pages/scripts/form-validation-md.js') }}" type="text/javascript"></script>
<!-- Select2 Script -->
<script src="{{ asset('assets/global/plugins/select2/js/select2.full.min.js') }}" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/i18n/es.js"></script>
<!-- Select picker -->
<script src="{{ asset('assets/global/plugins/bootstrap-select/js/bootstrap-select.min.js') }}" type="text/javascript"></script>
<!-- DatePicker --> 
<script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
<!-- Modal Scripts -->
<script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modalmanager.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/global/plugins/bootstrap-modal/js/bootstrap-modal.js') }}" type="text/javascript"></script>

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
    
        $(document).on("change", "#vigencia", function(event) {

            var datos = {
                'vigencia' : $("#vigencia").val(),
            };
            $.post(
                '{{ route('api_conceptos_vigencia') }}',
                datos,
                function(data)
                {
                    $options = '';
                        $options += '<option value="' + 'General' + '">' + 'General' + '</option>';
                    $.each(data, function(index, dato) {
                        $options += '<option value="' + dato.id + '">' + dato.text + '</option>';
                    });

                    $("#concepto").html($options);
                    $(".selectpicker").selectpicker('refresh');
                });        
        });

    });
</script>
@endpush