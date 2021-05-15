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

    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">

        <link href="http://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/global/plugins/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/global/plugins/simple-line-icons/simple-line-icons.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/global/plugins/bootstrap/css/bootstrap-rtl.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/global/plugins/bootstrap-switch/css/bootstrap-switch-rtl.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- BEGIN THEME GLOBAL STYLES -->
        <link href="{{ asset('assets/global/css/components-rtl.min.css') }}" rel="stylesheet" id="style_components" type="text/css" />
        <link href="{{ asset('assets/global/css/plugins-rtl.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- END THEME GLOBAL STYLES -->
        <!-- BEGIN THEME LAYOUT STYLES -->
        <link href="{{ asset('assets/layouts/layout/css/layout-rtl.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/layouts/layout/css/themes/darkblue-rtl.min.css') }}" rel="stylesheet" type="text/css" id="style_color" />
        <link href="{{ asset('assets/layouts/layout/css/custom-rtl.min.css') }}" rel="stylesheet" type="text/css" />

@endpush

@section('page-title', 'Mis asignaturas')
@section('page-description', 'Visualizacion asignaturas del estudiante y el numero de trabajos pendientes de cada asignatura')



@section('content')
    <div class="col-md-12">
        
                @if($asignaturas != null)
                    @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' =>"GESTOR DE MIS TRABAJOS" , 'color' => 'green']) 
                    <div class="row">
                        <div class="col-md-12 text-center ">
                            <h2><b>{{$estudiante->full_name}}</b></h2>
                            <h4 class="font-grey-gallery"><b>GRUPO {{$grupo}}</b></h4><br><br>
                        </div>
                      
                        <div class="mt-element-card  mt-element-overlay">
                            @foreach($asignaturas as $asignatura)
                                
                                    <div class="col-lg-3 col-md-3 col-sm-4 col-xs-6">
                                        <div class="mt-card-item">
                                            <div class="mt-card-avatar mt-overlay-1" >
                                                <img class="card-img-top img-fluid" width="100px"  height="100px" src="{{isset($asignatura->docente->vc_perfil_pic ) ? $asignatura->docente->vc_perfil_pic : 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAgAAAAH6CAIAAAD++2NPAAAAA3NCSVQICAjb4U/gAAAAX3pUWHRSYXcgcHJvZmlsZSB0eXBlIEFQUDEAAAiZ40pPzUstykxWKCjKT8vMSeVSAANjEy4TSxNLo0QDAwMLAwgwNDAwNgSSRkC2OVQo0QAFmBqYWZoZmxmaAzGIzwUASLYUyTrUQzIAAB87SURBVHic7d1pbxvX3bBxnpnhKlEUKYraLMuKnNhZ6sYpEqNtihRFX/Xr9Yv0RYGiKLqgLZI0FZzAkRfJsrUvlGxZC0lxmZnzvDhPdLtZHMn2bPxfvxc30ruBcayKc/GcOXNGzc/PpwAA8lhRDwAAEA0CAABCEQAAEIoAAIBQBAAAhCIAACAUAQAAoQgAAAhFAABAKAIAAEIRAAAQigAAgFAEAACEIgAAIBQBAAChCAAACEUAAEAoAgAAQhEAABCKAACAUAQAAIQiAAAgFAEAAKEIAAAIRQAAQCgCAABCEQAAEIoAAIBQBAAAhCIAACAUAQAAoQgAAAhFAABAKAIAAEIRAAAQigAAgFAEAACEIgAAIBQBAAChCAAACEUAAEAoAgAAQhEAABCKAACAUAQAAIQiAAAgFAEAAKEIAAAIRQAAQCgCAABCEQAAEIoAAIBQBAAAhCIAACAUAQAAoQgAAAhFAABAKAIAAEIRAAAQigAAgFAEAACEIgAAIBQBAAChCAAACEUAAEAoAgAAQhEAABCKAACAUAQAAIQiAAAgFAEAAKEIAAAIRQAAQCgCAABCEQAAEIoAAIBQBAAAhCIAACAUAQAAoQgAAAhFAABAKAIAAEIRAAAQigAAgFAEAACEIgAAIBQBAAChCAAACEUAAEAoAgAAQhEAABCKAACAUAQAAIQiAAAgFAEAAKEIAAAIRQAAQCgCAABCEQAAEIoAAIBQBAAAhCIAACAUAQAAoQgAAAhFAABAKAIAAEIRAAAQigAAgFAEAACEIgAAIBQBAAChCAAACEUAAEAoAgAAQhEAABCKAACAUAQAAIQiAAAgFAEAAKEIAAAIRQAAQCgCAABCEQAAEIoAAIBQBAAAhCIAACAUAQAAoQgAAAjlRD0AIChKqbP/+/w/vIDW+vl/fv4/Av2HAKB/qOe4rttqtU5PTzudTrvd7vV6rut633j+ym5ZllLKtm3bttPpdDqdzmQymUymUCgMDAw4jqOfE+HfDnjtCACSzVzuLcvSWh8fH+/v7x8eHjYajVar1el0zHW/1+t5nud/41uX8rM/4SwDjuM4jpPJZLLZbC6XKxaLw8PDlUqlXC5blvXdPwFIKAKA5Dlb21FKtVqtzc3Nra2tvb29drt9dqHXWn93Cchc4l/wJ7uu67pup9Mx13fzhzwfhrGxscuXL09OTg4ODp5lgBggodT8/HzUYwDOSymltXZdt91ur6ysPHjwoF6vO45j27b5Cp8631r/RZ1d4n3fd13X9/1yuXz16tU333zTLBNZlpWiBEgaAoBkUEr5vt9oNA4ODpaWllZWVrTWZ1fe8JkOua47MzMzNzc3Pj5eKBSy2WyKDCA5CADizizQHxwc7OzsLC4u1ut1y7JevJITJnNXuVgszs3NTU1NjY6O5vN5bhIgEQgAYs2yrG63u7Gxcf/+/c3NTbPUE/WgvoeZEBQKhenp6ZmZmenp6XQ67ft+1OMCXoQAIL4syzo5Ofn6668fPnzY6XTi863/h2itPc8zGbh27drExARTAcQZAUBMmav/Z599tra2ZrbiRD2i8zIX/Xw+f+3atRs3bmSzWaYCiCcCgDhSSrXb7U8//XRpaSmTyUQ9nJdhFoVKpdKvf/3rsbExs38p6kEB/yOOy6mA1npvb+/BgwcJvfqnUimlVDqdbjQaf/jDH+7evdvr9eJ59wKS8RuJOPJ9/9GjR46T+AcVLctKp9P/+te/5ufnG40GDUCs8OuImGq1Wgla938BpVQ2m7179+7nn3/+7NkzGoD44HcR0TM7/Y2z09xKpVI/LZorpVZWVr744ovDw0MagJhI/BQbyWWu+KlU6ujoqNVqdbtdy7JyuVyhUCgWi9evX3/w4EHUY3xtTNXW19e11r/61a8KhUI/5Q0JRQAQAXOug3myd21trdfrfetfyOfz1Wq1Uqk8e/asPxaCDMuy1tbWUqnUb37zm3Q6TQMQLQKAUCmlPM/b39+fn59fX18357ilnjvBzVwTT09P19bWzs536yeO4zx+/LhYLP7iF7+IeiyQjgAgPEqpXq+3uLj4n//8x/f9XC73vf+O+Yf4P/f70rLZ7O3btycnJ2dnZ3lGDBHiZhRCYt7SdefOnX//+9+pvr6+n0cul2NTECLHLx/Cc//+/du3b6fT6f5b2Lkoy7IajcbCwoLrulGPBXIRAITBtu2NjY07d+705bL+y1FKra6umiNOox4LhCIACJxS6ujo6O7du33zbNdroZQ6PT19/Phxs9nkx4JIEAAETmu9vr6+sbHBV91vsSxrdXV1d3c36oFAKAKAYJmv/8vLy3zJ/S6zLWp9ff309JSfD8JHABAsrfWTJ0/29vbY7vK9bNteW1s7OTmJeiCQiM8kAqSU6nQ6q6urUQ8kvpRSrVZrd3fX87yoxwJxCACC1el01tfX+fr/AubZ4F6vxyoQQsbHEgHSWu/s7HS7XS5tL2BZ1s7OTrvdjnogEIcAIEC+7z9+/JjNPz/KHBQa9SggDgFAUMyRn9vb26z//Cjbtjc3N6MeBcThk4mgmA2gnU6H9Z8fZVlWvV7ndGiEjAAgKEqper3O+s95KKWazSZPSiNkBABBUUrt7++z/nNOlmUdHh4SAISJDycCdHBwQADOiQAgfHw4ERSl1MHBAVe0czIBiHoUkIUAIBDmAVfP8wjAOZl75vy4ECYCgKBwyvGFKKU4EQghIwAIhDnsPupRJIlSqt1u84IwhIkAICicbXBRvu8zbUKYCAACYc4B5Vp2UTwKgDARAASF1YwLUUpprVk3Q5gIAILS6/WiHkLCaK2ZASBMBABB4WSbl8AMAGEiAEBcaK25c44wEQAgRnh5DsJEAIAY6Xa7UQ8BghAAIC601r1ez/f9qAcCKQgAgsJSxkUppTzPYxKA0BAABIVXwbwEz/N6vR7tRDgIAILiOE7UQ0ge3/d5fgKhIQAIhNY6nU5HPYrk8X3f87yoRwEpCACC4jgOz4JdiDkNgpcoIDQEAEHJZDJRDyF5TACiHgWkIAAIhNY6l8tFPYrk0VqzDRShIQAISqFQYAnoorgHgDARAARCa53NZqMeRfIwA0CYCACCkslkbNtmEnAh3ANAmAgAgqKUKhQKUY8iedgChNAQAARFaz00NMQMAIgtAoAAFYtFVrSB2CIACIrWulQqMQMAYosAICgmAMwALopkIjQEAEHRWg8PD7On5UKUUpbFpxIh4VcNARoYGOBM0AshAAgTv2oIitbatm02Al0IAUCY+FVDsCqVCrcBzs+yLOZMCA0BQIAsy7p+/brrulEPJDFMAJgzIRwEAAFSSo2OjpbLZa5o56G1ZgaAMBEABEhrnclk5ubmmASck2VZvEcBoSEACFY6nZ6YmEin00wCzsNxnGw2y88K4SAACNzQ0NDExAS3gn+U1tpxHN6ljNAQAARLa10sFqempgjAj1JKZbNZTgNFaAgAAmdZVrVaHR4eZmXjRw0MDPBTQmgIAAKntR4ZGanVakwCXkwpNTg4GPUoIAgBQOC01vl8vlarcSv4xUwA+BEhNAQAYfB9f3JykvWNF9BaK6U4OQNhIgAIg9a6XC6Pjo5GPZBYs22bOyUIEwFASJRSly9fZovLDzGNZA8owkQAEBLf969cuZLJZPiG+7201oODg0dHR+ZACEqJEHDqCMKTTqfn5uYWFhY47ua7bNteXl6+e/duJpN5++2333vvveHh4agHhT7HDABhUEpprff39w8PDznv/ofYtl0oFGzbvnfv3p/+9KetrS3mAQgUH0UETinled76+vpf/vKXra0tAvBiSql0Ot1sNv/+978fHh7SAASHjyIC53ne2traZ599dnJyYtt21MNJBtu2W63WnTt3+IkhOAQAwVJKPXny5Isvvmg2m3z3vxDHcR4+fHh6esokAAHhA4kAKaXa7fbXX399fHzM1f+izNLZ3t4eAUBA+EwiWE+fPl1cXGTbz8tRStXrdQKAgBAABMj3/UePHvFw06vodDpRDwF9iwAgQFrr3d1dFn9eRbfbZQaAgPDJRLAajQbXr1fBTw/BIQAIkNbadV0uYa+CwzMQHAKAACmluH69okwmE/UQ0LcIAIJVLBYJwKsolUr8ABEQAoAAKaVGRka4fr00rTVvCEBwCAACpJSq1Wqe50U9kEQy133OBEVwCAACpJTiLWAvzXz9z2azzAAQEAKAYOXz+XK5zCXsJfi+PzU1xY8OwSEACJbjOOPj46wCvQTXdaenpwkAgkMAECCtdSaTmZiYIAAvQSk1Pj5OABAcAoBg2bZdKpXy+TwXsgvxPG92dtZxHH5uCA4BQLDMJIC9jBfluu7c3BwPUSNQBACBy+VylUrF9/2oB5IYWut8Pl+r1QgAAkUAECytdS6X43HWC/F9f3JykkMgEDQCgMBZlpXP53m37fl5nnf58mWeAEDQCADC4DhOOp3mcnYeWutCoVAul0kmgkYAEIZ0Os17wc7JPP81MDBALxE0AoAw2LbNa4HPSSk1OTk5ODhIABA0AoAwOI7Dlvbz8H2/XC5XKhX2/yAEBACB01pns9lsNhv1QJJhbGxsZGSEXbMIAQFAGPL5fKFQ4KL2YmbL7KVLl7hfgnAQAATOzAAGBwcti9+3F9FaV6vVy5cvU0qEgw8kQlKtVnO5HLcBfojW2rKsGzdusPsToSEACIPWenJykueBX8B13atXr05PT/P1H6EhAAiDOdzmrbfeIgDfy/O8crn84Ycfcm42wkQAEBLP865evXr16tVOpxP1WOLF87zBwcGPP/6YQ7MRMp7NQXhs2/7oo49SqdSDBw8cxzH3hM3ad9RDC5XW2vd9y7K01q7rVqvVjz76aGJigqs/Qqbm5+ejHgMEUUq12+3d3d3FxcX9/f1er1cul588eSKnAVrrYrFYrVZ3dnYcx5mdnX3zzTeHh4ejHhckYgaAUJmt7jMzM5cvXzZfeB3H+f3vf18oFKIeWki01ul0+pe//KU5HU8pZaYCUY8LEhEAhM1c7JRS5rQDy7LMuceiDj94/rrP1R9RkTLvRpxJOyVCVOoQZwQA0RP15hPzkmQagDggAIiY1lra0cfmXY+i/sqIJwKA6BWLRTlXQ3MyEjMAxAEBQMS01kNDQ3ICkEqlOOwTMUEAEL1KpSLnCATf94vFopznHhBn/BYiYlrrkZEROUsi5kEwOX9fxBkBQPTS6fTw8LCQVSDLsgqFAgFAHBAARMw8AjY6OirhGGSz5clxeAATsUAAED3bticnJyXcBtBal8tlAoCYIACInmVZtVpNwpuwfN8vl8vsAkJMEADEQjabHRsb6/tVIK11rVYT9eQz4owAIHpa60KhcOXKlf5eBdJal0qlgYEB7gAjJggAYsFxnFqt1t9nQvi+X61WRT32jJgjAIgFrfXw8HB/vxLdsqyxsbGBgQECgJggAIgF89b4S5cu5XK5vrw++r4/NDRUq9VY/0F8EADEhdZ6enp6YmKiXycBExMTtVqtX/92SCICgLgwB+W/++67+Xy+zyYBZn7z1ltvcQQQYoVfR8SI7/vT09Pvvfden20Hcl332rVrk5OTfP1HrBAAxEuv13v//fffeOONXq8X9Vhej16vNzU1dfPmTdd1ox4L8D8IAOLo5z//+ezsbB80oNfrTUxMfPzxx47j9Nm6FvoAZ5IgdrTWAwMDt27dymQyS0tLtm0nceeM7/ue583Nzd28eXN4eJjFH8QQAUAcmYdmb926NTw8fPv2bdd1k3WAmud5+Xz+5s2bs7Oz/XdPG31Dzc/PRz0G4PsppXzfPzw8/PLLL1dWVpKyhcb3/ampqd/+9re2bVuWxdUfsZWMTxRkMq8KqFQqv/vd7xL3PTqfzyulkjVmSEMAEHdaa9d1k/XieM/z+mwnK/oSAUAyDA0NJeg+qu/73W43ifeuIQoBQAJorRM3A+iDPazoewQACaC1LhaLyZoB8NgX4o8AIBkSdIqy2bzEDADxRwCQAOaVYUkJQCqV8jyPewCIPwKAZMjlciwBAa8XAUACaK2T9SJ1AoBEIABIBq11Up4ETqVS3ANAIiTmEwUkbgbAPQDEXJIO2IJYSqlOpxP1KM7LnADR6XS01ul0Wv+vqEcH/B8CgBj5oa/MlmVtb28n6EBQrfVXX321sLAwMDBQKpXK3ygWi7Ztn/070Q4SSMwnCv3NsqyVlZU///nPmUzme/8F13Wz2WzIo3oVWutut9vpdJ4+fer7vnk9gGVZxWKxXC4PDQ397Gc/S9DDDehLBABxYVmWeYTqe//bsy/OCaKUMnOa5wff7XZ3d3cfPnx48+bN6IYGpFIEALFydsXsY+bv6DhOso63Q19iFxDiwiySRD2KMGit8/l8gna1ol/xK4hYMOcnRz2K8AwODkY9BIAAIB48z2u3232//mOYw025/YvIEQBETynleV6z2ZQTgHQ6HfUoAAKAePA8r9FoCAlAKpVK0DMN6GMEALHged7JyYmcAHBSEOKAACBiSinLsk5OTo6Pj4UEQCklarqD2GIeisgopWzbfvbs2dLS0tbWlud5Qq6JlmXt7++fnp5ms1keBUCECAAiYC79BwcH9+7d29jYODk5SdZpz6/Otu2//vWvt27dGh0d9TyPHUGIBAFAqMxhD8fHx1999dXy8rLv++YECCHf/c/Ytr25ubm7u/v++++/88475pgjMoCQqfn5+ajHABEsy3Jdt9lsLiwsLCwspFIp27alXfe/RWvd6/VGR0c//PDDsbGxXC7HkdEIEwFA4My3/pOTk42NjS+//LLVajmOI/zS/zxzVui1a9fefvvtcrmcyWS4MYBwEAAEy7KsRqOxsbGxtLS0u7vLt/4f0uv1CoXCO++8Mz09Xa1WbdsmAwgaAUBQLMvSWi8vLz9+/Hh7e7vX6yXxSOcwaa19369UKtPT02+88Ua1Wk1xYwBBIgB4/cxxx/V6/fbt27u7u+1229zpjXpcyeD7vlJqcHBwamrqxo0blUrFdV0ygCAQALxOZj9Po9G4c+fO0tJSt9vl0v9yzPqPZVlXr179yU9+UqlUTAMoAV4jAoDXw9zpbbVajx49un37drfb5U7vq9Nae57n+/7MzMyNGzdGRkYymYxt22wWwmtBAPCqLMsym3y2t7fv3LlzcHCQTqe59L9enud5njcxMXH9+vVarTYwMJDNZskAXhEBwMuzLMvzvMPDw3q9/vDhw83NzUwmI+qB3pCZ1+aMjIxcuXJlbGysVCqVSiUmBHhpBAAvw+zwqdfrW1tbm5ube3t75v8Z9bhEMOtC6XR6dHR0dHS0UqmMjo6Wy2WllNlHFPUAkRgEABdjrvKbm5vLy8t7e3vHx8fSjvGJCfOt3/f9XC43NDRUKpWq1erY2Fi1Wk2n077vMy3AjyIAOBdzaLPruqurq3fv3j04ODAn2nPpj5z+hm3b6XQ6m83WarXp6elLly4VCgX9nKhHitghAHgRcy/Xdd3T09PFxcWFhYVWq5XJZAQe35YIZ9MCs3eoUqnMzs7Ozs6aWwVn+7KIAQwCgO9n9vacnp42Go0HDx4sLi76vs/OzmQxdwt6vV6xWJyamrpy5UqlUslkMrlcznEcpgUgAPgf5qu967pHR0dPnz5dW1tbWVkxywtc+pPLTAtc183lcpOTkxMTE+VyeXBwsFgsmrPnKIFMBAD/n1nl73a7W1tbe3t7W1tbT548MZf+qIeG18aUwPf9bDY7MjJSq9UqlUq5XC6Xy2e3jqMeI8JDAPB/b+VdX1/f3t6u1+uNRsOyLG7w9rGzuwWZTKZUKpXL5Wq1Oj4+XqvVUqkUJRCCAMilvvH06dMHDx5sbW01Go1er8fpPaKc7RFyHCeXyxWLxStXrpj7xmauQAn6GAEQx1zczQd7dXX1q6++2t/fN0v87O0R7mxakEqlarXa9evXZ2Zmstms+cWgBP2HAAhiPsOdTqfZbK6urt67d6/RaKTTaZZ68F2+75vp4MzMzDvvvGPOoUun0yl2kfYRAtD/zjb2HB8fP3v2bGVlZW1trdvtcmQbzsPzPNd1K5XK3Nzc+Pj40NBQsVg0u4SjHhpeFQHoZ+bS32q1nj59ur+/v7a2Vq/Xzd1dLv24EK2167qZTGZ8fHxqaqpWq1WrVbaQJh0B6E/mEv/kyZOtra16vb6/v39ycsLGHrwic4dAa10ul8fGxkwMisUiGUgoAtBXzIZO3/fNS9gPDg4ajYbrunzlx+tlrvjZbNY8Y3zt2rVKpWJ2DUU9NFwAAegHZxf3RqOxtLT08OHDZrN59k7BSIeGfnZ2mIRS6tKlSzdv3hwbG+PVlQlCABLs7KS2Xq+3u7t779699fV1y7Js2+a6jzCdHTUxPj5+8+bN8fFx82ogMhBzBCB5zK1d3/ebzWaz2dzc3DSrPeZtsVGPDqKZg0jHx8fffffd0dHRUqmUYjYQYwQgScwSf6fTefr06cHBwebm5tbWFq9fR9ycZeDtt98eHx8vlUqcPBpPTtQDwLmYJZ2jo6N6vb67u7uzs3N4eGh6YJ7NAeLD7Dfb39/f39+/dOnSlStXZmZmCoUCt4jjhhlArJ29h2t7e3t9fX1/f//o6KjdbnM4M5LC87xMJjM6OvrWW29dvXo1xYpQnBCA2DFXdnPpbzQa9+7dW1lZaTabrutqrTmuB4lz9sbKsbGxTz75hOcG4oMAxIi5tet5XqvV2tjYWF5e3trachzn7KS2qAcIvLyznUK3bt169913M5lM1CMCAYgH8yaWVqu1s7OztLS0s7NjjudlNyf6jDlS4tKlSx988EGtVrNtm6lAhLgJHDHLsnq93v7+/ubm5uLi4uHhYTqd5r4u+pVSKp1Ob21tHR0d/fSnP33zzTczmQwNiAoBiJJS6tmzZ48ePXr06NHh4aFt29lsNupBAYFzHKfVan3++eeHh4cffPABG4SiQgCiYdb0FxcX79+/b1696zj8bwFBzHPCd+/ebTabH3/88cDAAA0IHxedCJjbuf/85z+Xl5dd12VPJ2RSSjmOs7q6qrX+5JNP8vk8DQgZ9xjDZg7o/+Mf/3j//n3f9zm8AcI5jrO2tvbpp5+2222+CYWMAIRKKXV0dPSPf/xje3ub8xsAw7btx48fLy4uMgMIGQEIj1Lq5ORkfn7e7O6PejhAXJhvQuZMQ74VhYkAhEQp1el07ty58/jxY5Z9gG+xLMu8uJRJQJgIQEi01ktLS/fv3+fZLuB7KaXq9Xq322USEBouRmGwLOvZs2f//e9/OdEB+CHm8CvP86IeiCAEIAyWZf3tb3/zPI+rP/BDzBYJAhAmAhA427aXlpb29vZY+gdeQCl1fHzc6/WiHoggBCBYSqlut7uwsMDZh8B5HB0dcTRQaAhAsJRSm5ubR0dHLP4AP8qyrMPDQwIQGgIQLK315uYmGxuA8yAAISMAATI3tQ4ODqIeCJAMSikCECYCECBz2nOj0eDrP3Ae5j6wefVp1GMRgQAEyJz90Gw2+W0GzkMp1Wg0XNeNeiBSEIBgua7Lo+3A+VmWxaaJ0BCAYPF7DFyIZVnHx8dRj0IKAgAgRszCKd+cwkEAAMSIZVkEIDQEAECMmBlA1KOQggAAiBHz9AwzgHAQAAAxYnaC8ixYOAgAgHjxPI9HAcJBAADEi1Kq1WqxChQCAgAgXpRS7XY76lGIQAAAxIsJADOAEBAAAPFiloCiHoUIBABA7HQ6HWYAISAAAOLFvEg16lGIQAAAxA6vhg8HAQAQL8wAQkMAAMROr9fjHkAICACA2GEJKBwEAEC8KKU8z4t6FCIQAACxw1lA4SAAAGKH00DDQQAAxA4BCAcBABA73AMIhxP1APqc1tr3fb7OAOdnPjVRj0IEAhAsx3EGBgYch58zcF5a61wuF/UoRFDz8/NRj6Gf2bZtWayzARejtWYjUAj4Zhosz/NYzQQQT3w5BQChCAAACEUAAEAoAgAAQhEAABCKAACAUAQAAIQiAAAgFAEAAKEIAAAIRQAAQCgCAABCEQAAEIoAAIBQBAAAhCIAACAUAQAAoQgAAAhFAABAKAIAAEIRAAAQigAAgFAEAACEIgAAIBQBAAChCAAACEUAAEAoAgAAQhEAABCKAACAUAQAAIQiAAAgFAEAAKEIAAAIRQAAQCgCAABCEQAAEIoAAIBQBAAAhCIAACAUAQAAoQgAAAhFAABAKAIAAEIRAAAQigAAgFAEAACEIgAAIBQBAAChCAAACEUAAEAoAgAAQhEAABCKAACAUAQAAIQiAAAgFAEAAKEIAAAIRQAAQCgCAABCEQAAEIoAAIBQBAAAhCIAACAUAQAAoQgAAAhFAABAKAIAAEIRAAAQigAAgFAEAACEIgAAIBQBAAChCAAACEUAAEAoAgAAQhEAABCKAACAUAQAAIQiAAAgFAEAAKEIAAAIRQAAQCgCAABCEQAAEIoAAIBQBAAAhCIAACAUAQAAoQgAAAhFAABAKAIAAEIRAAAQigAAgFAEAACEIgAAIBQBAAChCAAACEUAAEAoAgAAQhEAABCKAACAUAQAAIQiAAAgFAEAAKEIAAAIRQAAQCgCAABCEQAAEIoAAIBQBAAAhCIAACAUAQAAoQgAAAhFAABAKAIAAEIRAAAQigAAgFAEAACEIgAAIBQBAAChCAAACEUAAEAoAgAAQhEAABCKAACAUAQAAIQiAAAgFAEAAKEIAAAI9f8ABaLyrcbYpOUAAAAASUVORK5CYII='}}" alt="Card image cap" />  
                                                <div class="mt-overlay">
                                                
                                                </div>
                                            </div>
                                            <div class="mt-card-content">
                                                <h3 class="mt-card-name" style="color:{{$asignatura->asignatura->vc_color}}">{{$asignatura->asignatura->vc_nombre}}</h3>
                                                <p class="mt-card-desc font-grey-mint">Docente : {{isset($asignatura->docente) ? $asignatura->docente->name . ' '.$asignatura->docente->vc_primer_apellido : 'Sin docente'}}</p>
                                                <div class="mt-card-social">
                                                    <ul>
                                                        <div>
                                                        @foreach($periodos->sortBy('vc_codigo_interno', SORT_NATURAL); as $periodo)
                                                            @php
                                                                $numTrabajoPeriodo=0;
                                                                
                                                            @endphp
                                                                
                                                                @if(isset($asignatura->trabajos_pendientes))
                                                                    @foreach($asignatura->trabajos_pendientes as $key => $modulo)
                                                                        @if(in_array($key,$periodo->modulos->pluck('i_pk_id')->toArray()))
                                                                            @php
                                                                                $numTrabajoPeriodo+=$modulo;
                                                                            @endphp
                                                                        @endif
                                                                    @endforeach
                                                                @endif
                                                                
                                                                @if($numTrabajoPeriodo>0)
                                                                    <h3 class="rounded-circle bg-red bg-font-red col-lg-3 col-md-3" style="background: #26c2811f;">P{{$periodo->vc_codigo_interno}} <b>{{$numTrabajoPeriodo}}</b></h3>
                                                                @else
                                                                    <h3 class="rounded-circle col-lg-3 col-md-3" style="background: #26c2811f;">P{{$periodo->vc_codigo_interno}} <b>0</b></h3>
                                                                @endif

                                                        @endforeach
                                                             
                                                        </div>


                                                        {!! Form::open([ 'method' => 'POST', 'url' => route('mis_trabajos_estudiante')]) !!}
                                                            <input type="hidden" name="asignatura" value="{{ $asignatura->i_fk_id_asignatura }}">
                                                            <input type="hidden" name="grupo" value="{{ $asignatura->i_fk_id_grupo }}">
                                                            <input type="hidden" name="idPendientes" value="{{$asignatura->trabajos_pendientes_id }}">
                                                          
                                                            {{ Form::submit('Trabajos Pendientes', ['class' => 'btn btn-xs green', 'style' => 'background-color: #1eb1a6;']) }}

                                                        {!! Form::close() !!}
                                                        
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            @endforeach 
                        </div>
                      
                    </div> 
                    @endcomponent 
                @else
                 @component('themes.bootstrap.components.portlet', ['icon' => 'fa fa-building-o', 'title' =>"$estudiante->name  $estudiante->vc_primer_apellido " , 'color' => 'green']) 
                 <div class="row">
                  <h6><strong>Lo sentimos el estudiante no cuenta con asignaturas para visualizar</strong></h6>
                </div> 
                     @endcomponent 
                @endif
    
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
    jQuery(document).ready(function () {

    });
</script>
@endpush