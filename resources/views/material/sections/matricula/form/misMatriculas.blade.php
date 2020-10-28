<div class="col-xs-12">

            <ul class="feeds">
                @foreach($matriculas as $matricula)
                <li>
                    <a href="{{route('index_matricula', ['id' => $matricula['i_pk_id'] ])}}">
                        <div class="col1">
                            <div class="cont">
                                <div class="cont-col1">
                                    <div class="label label-sm label-success">
                                        <i class="fa fa-user"></i>
                                    </div>
                                </div>
                                <div class="cont-col2">
                                    <div class="desc"> Registro Estudiante Grado {{$matricula['vc_grado']}} &nbsp;&nbsp;&nbsp;&nbsp;
                                    <span class="label label-sm label-success "> <i class="fa fa-cog"></i> Matricula {{str_pad($matricula['i_pk_id'],3,"0",STR_PAD_LEFT)}} </span>&nbsp;&nbsp;&nbsp;&nbsp;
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