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
            @foreach ($info as $circular)
                @php
                  //dd($circular);   
                @endphp
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                    <div class="mt-card-item">
                        <div class="mt-card-avatar mt-overlay-1">
                            
                            <img class="card-img-top img-fluid imagen" width="100px"  height="100px" src="{{$circular['picture']}}" alt="Card image cap" />  
                            <div class="mt-overlay">
                                <ul class="mt-info">
                                    <li>
                                        <button class="btn default btn-outline zoom_imagen"> 
                                            <i class="icon-magnifier"></i>
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    
                        <div class="mt-card-content">
                            <h3 class="mt-card-name">{{ $circular['titulo'] }}</h3>
                            <p class="mt-card-desc font-grey-mint">{{ str_limit($circular['descripcion'], 50, '...') }}</p>
                            <h6 class="mt-card-name">{{ $circular['date'] }}</h6>
                            <div class="mt-card-social">
                                <ul>
                                    <li>
                                        <a href="javascript:;">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:;">
                                            <i class="fa fa-trash-o"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>       
                    
            @endforeach
            </div>
        </div>    
    </div>
</div>
   

