                    
                             <div class="mt-element-list">
                                 <div class="mt-list-head list-todo dark">
                                     <div class="list-head-title-container">
                                         <h3 class="list-title"> {{ $title}}</h3>
                                         <div class="list-head-count">
                                             <div class="list-head-count-item">
                                                 <i class="fa fa-check"></i> {{  count($grado->grupo->unique())  }} </div>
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
                                         @foreach ($grado->grupo->unique() as $key => $grupoo)

                                         <li class="mt-list-item">
                                             <div class="list-todo-icon bg-white font-blue-steel">
                                                 <i class="glyphicon glyphicon-th-large"></i>
                                             </div>
                                             <div class="list-todo-item blue-steel">
                                                 <a class="list-toggle-container font-white" data-toggle="collapse" href="#task-1-{{$grupoo->i_pk_id}}" aria-expanded="false">
                                                     <div class="list-toggle done uppercase">
                                                         <div class="list-toggle-title bold">GRUPO: {{$grupoo->vc_grupo}}</div>
                                                         <div class="badge badge-default pull-right bold">{{  count($grupoo->asignaturas->unique())  }}</div>
                                                     </div>
                                                 </a>
                                                 <div class="task-list panel-collapse collapse " id="task-1-{{$grupoo->i_pk_id}}">
                                                     <ul>
                                                        @foreach ($grupoo->asignaturas->unique() as $key => $asignatura)

                                                       
                                                         <li class="task-list-item done">
                                                             <div class="task-icon">
                                                                 <a href="javascript:;">
                                                                     <i class="glyphicon glyphicon-tags"></i>
                                                                 </a>
                                                                 
                                                             </div>
                                                             <div class="task-status">
                                                                 <a class="done" href="javascript:;">
                                                                     <i class="glyphicon glyphicon-list-alt grupo_asignatura" data-grupo="{{ $grupoo->i_pk_id }}"  data-grupoName="GRUPO: {{ $grupoo->vc_grupo }}" data-asignatura="{{ $asignatura->i_pk_id }}"  data-asignaturaName="ASIGNATURA: {{$asignatura->vc_nombre}}"></i>
                                                                 </a>
                                                                 <a  class="done" href="javascript:;">
                                                                     <i class="glyphicon glyphicon-plus add_grupo_asignatura" data-grupo="{{ $grupoo->i_pk_id }}" data-grupoName="GRUPO: {{ $grupoo->vc_grupo }}" data-asignatura="{{ $asignatura->i_pk_id }}" data-asignaturaName="ASIGNATURA: {{$asignatura->vc_nombre}}"></i>
                                                                 </a>

                                                                 
                                                             </div>
                                                             <div class="task-content">
                                                                 <h4 class="uppercase bold">
                                                                     <a href="javascript:;">ASIGNATURA: {{$asignatura->vc_nombre}}</a>
                                                                 </h4>
                                                                 <p># Trabajos: <b>{{count($asignatura->trabajos->where('i_fk_id_grupo',$grupoo->i_pk_id))}} </b></p>
                                                             </div>
                                                         </li>
                                                         @endforeach
                                                        
                                                     </ul>
                                                     <div class="task-footer bg-grey">
                                                         <div class="row">
                                                             <div class="col-xs-12">
                                                                 <a class="task-trash" href="javascript:;">
                                                                     <i class="glyphicon glyphicon-list-alt"></i>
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
                   
                       
                 
                            

                            