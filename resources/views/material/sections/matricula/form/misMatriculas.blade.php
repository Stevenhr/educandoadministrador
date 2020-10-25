<div class="col-xs-12">

            <ul class="feeds">
                @foreach($matriculas as $matricula)
                <li>
                    <a href="{{route('index_matricula', ['id' => $matricula['vc_grado'] ])}}">
                        <div class="col1">
                            <div class="cont">
                                <div class="cont-col1">
                                    <div class="label label-sm label-success">
                                        <i class="fa fa-user"></i>
                                    </div>
                                </div>
                                <div class="cont-col2">
                                    <div class="desc"> Registro Estudiante Matricula Grado {{$matricula['i_pk_id']}}  &nbsp;&nbsp;&nbsp;&nbsp; Pasos: &nbsp;&nbsp;&nbsp;&nbsp;
                                    <span class="label label-sm label-success "> <i class="fa fa-check"></i> Datos personales </span>&nbsp;&nbsp;&nbsp;&nbsp;
                                    <span class="label label-sm label-default "> <i class="fa fa-minus"></i> Educativo </span>&nbsp;&nbsp;&nbsp;&nbsp;
                                    <span class="label label-sm label-default "> <i class="fa fa-minus"></i> Datos familiares </span>&nbsp;&nbsp;&nbsp;&nbsp;
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col2">
                            <div class="date"> Vig 2021  </div>
                        </div>
                    </a>
                </li>
                
                @endforeach
               
            </ul>
    
</div>