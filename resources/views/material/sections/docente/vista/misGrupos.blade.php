
                         
@php
$var =  1;
@endphp 
@foreach($grados as $key => $grado)
<div class="col-lg-6">

@if(count($grado->grupo)>0)

    @component('themes.bootstrap.components.element-list', ['icon' => 'fa fa-user','grado' => $grado, 'title' => $var.' GRADO: '.$grado->vc_parametro_detalle])
    @endcomponent
@endif
</div>


@if($var % 2 == 0)
<div class="col-lg-12"><br><br><hr><br></div>
@endif 

@php
$var++;
@endphp 
@endforeach



               
                        