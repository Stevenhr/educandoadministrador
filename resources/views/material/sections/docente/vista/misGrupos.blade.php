
                         
@php
$var =  1;
@endphp 
@foreach($grados as $key => $grado)

@if(count($grado->grupo)>0)
    <div class="col-lg-6">

        @component('themes.bootstrap.components.element-list', ['icon' => 'fa fa-user','grado' => $grado, 'title' => $var.' GRADO: '.$grado->vc_parametro_detalle, 'docente' => $docente])
        @endcomponent
    </div>


    @if($var % 2 == 0)
    <div class="col-lg-12"><br><br><hr><br></div>
    @endif 

    @php
   // dd(count($grado->grupo));
    $var++;
    @endphp 
@endif
@endforeach



               
                        