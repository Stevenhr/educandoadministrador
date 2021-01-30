<!-- full width -->
<div id="{{ $id }}" class="modal fade bs-modal-lg" tabindex="-1" aria-labelledby="exampleModalCenterTitle" data-backdrop="static" data-keyboard="false" data-width="60%">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
            <h4 class="modal-title">
                    <i class="{{ $icon }} font-green-haze"></i>
                    <span class="caption-subject bold uppercase">{{ $title }}</span>
            </h4>
        </div>
        <div class="modal-body">
                {{ $body }}
        </div>
        <div class="modal-footer">
            <button type="button" data-dismiss="modal" class="btn btn-outline dark">Cerrar</button>            
        </div>
    </div>

    