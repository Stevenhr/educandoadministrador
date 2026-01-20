<div id="{{ $id }}"
     class="modal fade {{ $class }}"
     tabindex="-1"
     role="dialog"
     data-backdrop="static"
     data-keyboard="false">

    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"></button>
                <h4 class="modal-title">
                    <i class="{{ $icon }}"></i>
                    <span class="caption-subject bold uppercase">{{ $title }}</span>
                </h4>
            </div>

            <div class="modal-body">
                {{ $body }}
            </div>

            <div class="modal-footer">
                {{ $footer }}
            </div>

        </div>
    </div>
</div>
