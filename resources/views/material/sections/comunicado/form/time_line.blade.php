<div class="row">
    <div class="col-md-12">
        <div class="portlet light portlet-fit bordered">
            <div class="portlet-title">
                <div class="caption">
                    <i class="icon-microphone font-green"></i>
                    <span class="caption-subject bold font-green uppercase"> Historial de Mensajes</span>
                </div>
            </div>
            <div class="portlet-body">
                <div class="timeline">
                    <div class="timeline-item">

                        @foreach ($info as $comunicado)
                        @php
                        //dd($comunicado['comunicado']);    
                        @endphp
                            <div class="timeline-badge">
                                <img class="timeline-badge-userpic" src="{{ isset($comunicado['picture']) ? $comunicado['picture'] : 'data:image/png;base64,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'}}"> </div>
                            <div class="timeline-body">
                                <div class="timeline-body-arrow"> </div>
                                <div class="timeline-body-head">
                                    <div class="timeline-body-head-caption">
                                        <a href="javascript:;" class="timeline-body-title font-blue-madison">{{$comunicado['user_action']}}</a>
                                        <span class="timeline-body-time font-grey-cascade">{{ $comunicado['date'] }}</span>
                                    </div>
                                </div>
                                <div class="timeline-body-content">
                                    <span class="font-grey-cascade"> {!! $comunicado['comunicado'] !!} </span>
                                </div>
                            </div>
                        @endforeach
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>