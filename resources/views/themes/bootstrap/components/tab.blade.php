<div class="tabbable-custom nav-justified">
    <ul class="nav nav-tabs nav-justified">
        <li class="active">
            <a href="#tab_0" data-toggle="tab"> Mis asignaturas </a>
        </li>
        @foreach($grupo->asignaturas as $key => $asignatura)
        <li>
            <a href="#tab_{{$asignatura->i_pk_id}}" data-toggle="tab"> {{$asignatura->vc_nombre}} </a>
        </li>
        @endforeach
    </ul>
    <div class="tab-content">
            <div class="tab-pane active" id="tab_0">
                <p> LISTADO DE NOTAS </p>
                <p> El docente podrá ver en este espacio el listado de notas ingresadas durante el actual periodo. </p>
            </div>
        @foreach($grupo->asignaturas as $asignatura)
            <div class="tab-pane" id="tab_{{$asignatura->i_pk_id}}">
                <p>  {{$asignatura->vc_nombre}} </p>
                <p> Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut aliquip ex ea commodo consequat. Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie
                    consequat. Ut wisi enim ad minim veniam, quis nostrud exerci tation. </p>
                <p>
                    <a class="btn green" href="ui_tabs_accordions_navs.html#tab_1_1_2" target="_blank"> Activate this tab via URL </a>
                </p>
            </div>
        @endforeach
    </div>
</div>