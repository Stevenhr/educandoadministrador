@php 
use App\Modulos\Configuracion\Configuracion;
@endphp 
                    
                             <div class="mt-element-list">
                                 <div class="mt-list-head list-todo dark">
                                     <div class="list-head-title-container">
                                         <h3 class="list-title"> {{ $title}}</h3>
                                         <div class="list-head-count">
                                             <div class="list-head-count-item">

                                            @php
                                             $filtered_collection =[];
                                             $filtered_collection = $grado->grupo->unique()->filter(function($item)
                                                                    {
                                                                        if(count($item->docentes)>0)
                                                                        {
                                                                            return $item;
                                                                        }
                                                                    });
                                                
                                            @endphp
                                                 <i class="fa fa-check"></i> {{  count($filtered_collection)  }} </div>
                                         </div>
                                     </div>
                                     <a href="javascript:;">
                                         <div class="list-count pull-right red-mint">
                                             <i class="fa fa-plus"></i>
                                         </div>
                                     </a>
                                 </div>
                                 <div class="mt-list-container list-todo">
                                     <div class="list-todo-line red"></div>
                                     <ul> 
                           
                                         @foreach ($filtered_collection as $key => $grupoo)
                                            @php
                                                $id_grupo =$grupoo->i_pk_id;
                                                $filtered_asign = $grupoo->asignaturas->filter(function($item) use ($docente)
                                                                    {
                                                                        if($item->pivot->i_fk_id_docente==$docente)
                                                                        {
                                                                            return $item;
                                                                        }
                                                                    });

                                                $filtered_asign = $filtered_asign->unique('i_pk_id');
                                                
                                            @endphp
                                            <li class="mt-list-item">
                                                <div class="list-todo-icon bg-white font-blue-steel">
                                                    <i class="glyphicon glyphicon-th-large"></i>
                                                </div>
                                                <div class="list-todo-item blue-steel">
                                                    <a class="list-toggle-container font-white" data-toggle="collapse" href="#task-1-{{$grupoo->i_pk_id}}" aria-expanded="false">
                                                        <div class="list-toggle done uppercase">
                                                            <div class="list-toggle-title bold">GRUPO: {{$grupoo->vc_grupo}}</div>
                                                            <div class="badge badge-default pull-right bold">{{  count($filtered_asign)  }}</div>
                                                        </div>
                                                    </a>
                                                    <div class="task-list panel-collapse collapse " id="task-1-{{$grupoo->i_pk_id}}">
                                                        <ul>
                                                            
                                                           

                                                            @foreach ( $filtered_asign->sortBy('vc_nombre'); as $key => $asignatura)
                                                                @if($asignatura->pivot->i_fk_id_docente==$docente)
                                                            
                                                                <li class="task-list-item done">
                                                                    <div class="task-icon">
                                                                        <a href="javascript:;">
                                                                            <i class="glyphicon glyphicon-tags"></i>
                                                                        </a>
                                                                        
                                                                    </div>
                                                                    <div class="task-status">
                                                                        <a class="done" href="javascript:;">
                                                                            <i class="glyphicon glyphicon-list-alt grupo_asignatura" data-grupo="{{ $grupoo->i_pk_id }}"  data-grupoName="GRUPO: {{ $grupoo->vc_grupo }}" data-asignatura="{{ $asignatura->i_pk_id }}"  data-asignaturaName="ASIGNATURA: {{$asignatura->vc_nombre}}" data-periodo="1"  data-periodoName="PERIODO: 1"> P1</i>
                                                                        </a>
                                                                        <a class="done" href="javascript:;">
                                                                            <i class="glyphicon glyphicon-list-alt grupo_asignatura" data-grupo="{{ $grupoo->i_pk_id }}"  data-grupoName="GRUPO: {{ $grupoo->vc_grupo }}" data-asignatura="{{ $asignatura->i_pk_id }}"   data-asignaturaName="ASIGNATURA: {{$asignatura->vc_nombre}}" data-periodo="2"  data-periodoName="PERIODO: 2"> P2</i>
                                                                        </a>
                                                                        <a class="done" href="javascript:;">
                                                                            <i class="glyphicon glyphicon-list-alt grupo_asignatura" data-grupo="{{ $grupoo->i_pk_id }}"  data-grupoName="GRUPO: {{ $grupoo->vc_grupo }}" data-asignatura="{{ $asignatura->i_pk_id }}"  data-asignaturaName="ASIGNATURA: {{$asignatura->vc_nombre}}" data-periodo="3"   data-periodoName="PERIODO: 3"> P3</i>
                                                                        </a>
                                                                        <a class="done" href="javascript:;">
                                                                            <i class="glyphicon glyphicon-list-alt grupo_asignatura" data-grupo="{{ $grupoo->i_pk_id }}"  data-grupoName="GRUPO: {{ $grupoo->vc_grupo }}" data-asignatura="{{ $asignatura->i_pk_id }}"   data-asignaturaName="ASIGNATURA: {{$asignatura->vc_nombre}}" data-periodo="4"  data-periodoName="PERIODO: 4"> P4</i>
                                                                        </a>
                                                                        <a  class="done" href="javascript:;">
                                                                            <i class="glyphicon glyphicon-plus add_grupo_asignatura" data-grupo="{{ $grupoo->i_pk_id }}" data-grupoName="GRUPO: {{ $grupoo->vc_grupo }}" data-asignatura="{{ $asignatura->i_pk_id }}" data-asignaturaName="ASIGNATURA: {{$asignatura->vc_nombre}}"></i>
                                                                        </a>

                                                                        
                                                                    </div>
                                                                    <div class="task-content">
                                                                        <h4 class="uppercase bold">
                                                                            <a href="javascript:;"> ASIGNATURA: {{$asignatura->vc_nombre}}</a>
                                                                        </h4>
                                                                        <p># Trabajos: <b id="contador_{{ $asignatura->i_pk_id }}_{{$grupoo->i_pk_id}}" >{{count($asignatura->trabajos->where('i_fk_id_grupo',$grupoo->i_pk_id))}} </b></p>
                                                                    </div>
                                                                </li>
                                                                @endif
                                                            @endforeach
                                                            
                                                        </ul>
                                                        <div class="task-footer bg-grey">
                                                            <div class="row">
                                                                <div class="col-xs-6">
                                                                <i class="glyphicon glyphicon-list-alt"> </i> <b> Notas: </b>
                                                                    <a class="task-trash" href="{{ route('asignatura_nota',[ 'id_grupo' =>  $id_grupo,  'id_grado' =>  $grado->i_pk_id,  'id_periodo' => Configuracion::PERIODO_1 ]) }}"  target="_blank">
                                                                       P1
                                                                    </a>
                                                                    <a class="task-trash" href="{{ route('asignatura_nota',[ 'id_grupo' =>  $id_grupo,  'id_grado' =>  $grado->i_pk_id,  'id_periodo' => Configuracion::PERIODO_2 ]) }}"  target="_blank">
                                                                       P2
                                                                    </a>
                                                                    <a class="task-trash" href="{{ route('asignatura_nota',[ 'id_grupo' =>  $id_grupo,  'id_grado' =>  $grado->i_pk_id,  'id_periodo' => Configuracion::PERIODO_3 ]) }}"  target="_blank">
                                                                       P3
                                                                    </a>
                                                                    <a class="task-trash" href="{{ route('asignatura_nota',[ 'id_grupo' =>  $id_grupo,  'id_grado' =>  $grado->i_pk_id,  'id_periodo' => Configuracion::PERIODO_4 ]) }}"  target="_blank">
                                                                       P4
                                                                    </a>
                                                                </div>
                                                                <div class="col-xs-6">
                                                                    <a class="task-trash" href="{{ route('miHorarioGrupo',[ 'id' =>  $id_grupo ]) }}"  target="_blank">
                                                                        <i class="glyphicon glyphicon-calendar"> </i> <b>Horario</b>
                                                                    </a>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                          
                                         @endforeach
                                         
                                      

                                     </ul>
                                 </div>
                             </div>
                   
                       
                 
                            

                            