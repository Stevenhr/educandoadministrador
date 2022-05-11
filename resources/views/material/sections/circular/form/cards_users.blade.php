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
<!-- BEGIN PAGE LEVEL PLUGINS -->
<link href="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css') }}" rel="stylesheet" type="text/css" />
<!-- END PAGE LEVEL PLUGINS -->
<link href="{{ asset('assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet" type="text/css" />

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css">

@endpush

@section('page-title', 'Circulares')

@section('content')
    <div class="col-md-12">
        @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' => 'Mis Circulares', 'color' => 'purple'])
            <div class="row">
                <div class="col-md-12">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class=" icon-layers font-green"></i>
                            <span class="caption-subject font-green bold uppercase">Circulares</span>
                        </div>
                    </div>
                    <br>
                    <div class="portlet-body">
                        <div class="mt-element-card mt-element-overlay">
                            @php
                              $contador = 0;
                            @endphp
                        @foreach ($circulares as $circular)
                            @if ($contador === 4)
                                <div class="col-md-12"></div>
                                @php
                                 $contador = 0;
                                @endphp
                            @endif
                            <div class="card-deck">
                                <div class="col-lg-3 col-md-3 col-sm-4 col-xs-6">
                                    <div class="mt-card-item">
                                        
                                            <a role="button" id="div_formulario_vacunas" href="{{ route('ver_archivo', [ 'archivo' => (isset($circular['vc_form_circular']) )? $circular['vc_form_circular']:'', 'disk' => 'circularesEvidencias' ]) }}" class="btn green btn-xs" target="_blank">
                                                <i class="glyphicon glyphicon-circle-arrow-down"></i> 
                                            </a>
                                    <div class="mt-card-avatar mt-overlay-1">
                                            
                                            <div class="mt-overlay">
                                                <ul class="mt-info">
                                                    <li>
                                                        <button class="btn default btn-outline zoom_imagen" data-img="{{$circular['vc_form_circular']}}"> 
                                                            <i class="icon-magnifier"></i>
                                                        </button>
                                                    </li>                                               
                                                </ul>
                                            </div>
                                        </div>
                                    
                                        <div class="mt-card-content">
                                            <h3 class="mt-card-name">{{ $circular['titulo'] }}</h3>
                                            <p class="mt-card-desc font-grey-mint">{{ str_limit($circular['vc_descripcion'], 50, '...') }}</p>
                                            <h6 class="mt-card-name">Fecha: {{ $circular['created_at'] }}</h6>
                                        </div>
                                    </div>
                                </div>  
                            </div>     
                            @php
                                $contador=$contador+1;   
                            @endphp    
                        @endforeach
                        </div>
                    </div>    
                </div>            
            </div>
        @endcomponent

        {{-- Modal Mostrar Circular --}}
        @component('themes.bootstrap.components.modal-large', 
            [
                'id' => 'modal-visualizador-circular',
                'title' => 'Visualización de circular',
                'class'=>'modalParametro',
                'icon'=>'icon-settings font-green-haze'
            ])
            @slot('body') 

                <div align ="center">
                    <img width="50%" height="100%" src="" id="myImage"/>
                </div>
                        
            @endslot 
            @slot('footer')

            @endslot 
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
<script src="{{ asset('assets/global/plugins/bootstrap-sweetalert/sweetalert.min.js') }}" type="text/javascript"></script>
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
<!-- BEGIN PAGE LEVEL PLUGINS -->
<script src="{{ asset('assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js') }}" type="text/javascript"></script>
<!-- END PAGE LEVEL PLUGINS -->
<script src="{{ asset('assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/global/plugins/bootstrap-datepicker/locales/bootstrap-datepicker.es.min.js') }}" type="text/javascript"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
    
@endpush


@push('functions')

@push('functions')
<script>
    $(document).ready(function() {
    
    cargarCards();
    
    $('#clickmewow').click(function()
    {
        $('#radio1003').attr('checked', 'checked');
    });

    $('#buscar').on('submit', function (e) {
        e.preventDefault();

        var formData = new FormData(this);

        $.ajax({
            url: '{{ route('crear_circular') }}',
            method: 'post',
            data: formData,
            processData: false,
            contentType: false
        }).done(function (data) {
            if (data.success)
            swal("Buen trabajo!", "Circular creada con éxito!", "success")
            else
            swal("Error!", "La circular no se creo correctamente!", "error")
        }).fail(function () {
            swal("Error!", "Error en la carga, intente con otra imagen", "error")
        });
                     
    });

    $('.datepicker').datepicker();

    function cargarCards() {

        var user = $("#user").val();

        $.ajax({

            url: '{{ route('mostrar_circular') }}',
            type: 'POST',
            data: {
                'user':user, 
            },
            dataType: "json",
            success: function (data) {
                $('#cards').html(data.html);
            }
                        
        });
    }

        
    $(document).on('click','.zoom_imagen',function(e){ 
        e.preventDefault();
                var img = $(this).data('img');
                var myImage = document.getElementById('myImage');
                console.log(myImage);
                myImage.src = img;
        $('#modal-visualizador-circular').modal('show');

    });

});
</script>
@endpush