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

<!-- Select picker -->
    <link href="{{ asset('assets/global/plugins/bootstrap-select/css/bootstrap-select.min.css') }}" rel="stylesheet" type="text/css" />

    <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">

    <style>
 
        .DTTT_button_copy div{
            z-index: 5000 !important;
        }

        .DTTT_button_csv div{
            z-index: 5001 !important;
        }

        .DTTT_button_xls div{
            z-index: 5002 !important;
        }

        .DTTT_button_pdf div{
            z-index: 5003 !important;
        }

        .DTTT_button_print div{
            z-index: 5004 !important;
        }
        .portlet.light .dataTables_wrapper .dt-buttons {
            margin-top: 0px !important;
            position: relative !important;
            float: left !important;
        }
        .w-320{
            min-width: 320px;
        }

    </style>

@endpush

@section('page-title', 'Gestión de Conceptos o costos educativos')

@section('content')

<div class="portlet light " id="main" data-url="{{URL::to('/')}}">
     <div class="portlet-title">
        <div class="caption font-red-sunglo">
            <span class="caption-subject bold uppercase"> Gestión de Conceptos</span>
        </div>
    </div>
     <div class="portlet-body form"> 

        @if(isset($concepto))
        {!!Form::model($concepto,['route'=>['save_concepto_gasto',$concepto->i_pk_id],'method'=>'PUT','role'=>'form','id'=>'form-editar-concepto-gasto'])!!} 

        @else 
        {{ Form::open(['role' => 'form','id' => 'form-crear-concepto-gasto', 'class'=> 'm-portlet', 'method' => 'POST' , 'url' => route('create_concepto_gasto')]) }}
        @endif              
           @include('material.sections.financiero.form.formulario')
        {{ Form::close() }}

             
        
        <div class="tab-pane" id="portlet_tab2">
            <div class="portlet light">
                <div class="portlet-title">
                    <div class="caption font-green">
                        <i class="icon-settings font-green"></i>
                        <span class="caption-subject bold uppercase"> Consulta de conceptos</span>
                    </div>
                </div>
                <div class="portlet-body form">  
                    <table id="tbl_actividades" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>id</th>
                                <th>Concepto</th>
                                <th>Tipo</th>
                                <th>Valor Total</th>
                                <th>Porcentaje descuento</th>
                                <th>Valor con descuento</th>
                                <th>Dias aplicacion descuento</th>
                                <th>Vigencia</th>                                
                                <th>Estado</th>
                                <th>Editar</th>
                                <th>Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                               // echo '<pre>'.print_r($actividades,true).'</pre>';
                            @endphp
                            @if($conceptos->count())
                            @foreach($conceptos as $concepto)


                            <tr>
                                <td>{{$concepto->i_pk_id}}</td>
                                <td>{{$concepto->vc_concepto}}</td>
                                <td>{{isset($concepto->tipo) ? $concepto->tipo->vc_parametro_detalle : ''}}</td>
                                <td>{{$concepto->i_valor}}</td>
                                <td>{{$concepto->i_descuento.'%'}}</td>
                                <td>{{$concepto->i_valor_descuento}}</td>
                                <td>{{$concepto->i_dias_descuento}}</td>
                                <td>{{isset($concepto->vigencia) ? $concepto->vigencia->vc_parametro_detalle : ''}}</td>
                                @if($concepto->i_estado==1)
                                <td><button class="btn green fa fa-thumbs-up"></button></td>
                                @else
                                <td><button class="btn green fa fa-thumbs-down"></button></td>
                                @endif
                                <td>
                                    <a class="edit-modal btn btn-info fa fa-pencil" href="{{ url('/financiero/obtenerGestionConceptos/'.$concepto->i_pk_id) }}"></a>
                                </td>
                                <td>
                                    <a class="delete btn btn-danger fa fa-trash" href="{{ url('/financiero/eliminarGestionConceptos/'.$concepto->i_pk_id) }}"></a>
                                </td>

                                {{--<td>
                                    @include('material.sections.perfiles.form.borrar')
                                 </td>--}}
                        
                            </tr>

                            @endforeach
                            @else
                            <tr>
                                <td colspan="8">No existen registros.</td>
                            </tr>
                            @endif

                        </tbody>
                        <tfoot>
                            <tr>
                              <th>id</th>
                                <th>Concepto</th>
                                <th>Tipo</th>
                                <th>Valor Total</th>
                                <th>Porcentaje descuento</th>
                                <th>Valor con descuento</th>
                                <th>Dias aplicacion descuento</th>
                                <th>Vigencia</th>                                
                                <th>Estado</th>
                                <th>Editar</th>
                                <th>Eliminar</th>
                            </tr>
                        </tfoot>
                    </table>  
                </div>
                
            </div>
        </div>
     </div>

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
var vURL = null;
$(document).ready(function() {
    vURL = $('#main').data('url');

     @if (session('message')) 
        swal({
            title: "{{ session('title') }}",
            text: "{{ session('message') }}",
            buttonsStyling: false,
            confirmButtonClass: "btn btn-success",
            type: "{{ session('type') }}",
        });
    @endif  
    $('#tbl_actividades').DataTable();
   
    
    //Create a record
    $('#btn_create').unbind('click').click(function (e) {

        e.preventDefault();


        var validateForm = $('#form-create-modulo');
        FormValidationMd.init(validateForm, validateRules, false, false);

        if(validateForm.valid()) {
            $('.progress').show();
            $('#btn_cancel_create').attr('disabled', 'disabled');
            $('#btn_create').attr('disabled', 'disabled');
            var route, type;
            route = '{{ route('create_modulo') }}';
            type = 'POST';
            var data = new FormData();
            data.append("vc_nombre", $('#create_nombre').val());
            data.append("vc_redireccion", $('#create_direccion').val());
            data.append("vc_estado", $('#create_estado_select').val());

            var form = $('#form-create-modulo');
            var table = $('#modulo-table');
            var tableRoute = "{{ route('table_school') }}";
            ajaxRequest.init(route, type, data, modal, form, table, tableRoute, true);
        }
    });
     $("#i_descuento").change(function () {
            var value = $(this).val();
            
            var suma= Number(value)+ 1;
            var value2 =$("#i_valor").val();
            var porcentaje=suma/100; 
            var valor_parcial=value2*porcentaje;
            var valor_descuento=value2-valor_parcial;
            var label = 'El valor con '+suma+'%'+' de descuento es: $ '+valor_descuento;
            $( "#label" ).text(label); 
            
            
        });
});

</script>

@endpush

