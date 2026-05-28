<div class="modal fade" id="modal-dialog-lg" tabindex="-1" role="dialog" aria-labelledby="modal-title-lg" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modal-title-lg"></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-body-lg"></div>
            <div class="modal-footer"></div>
        </div>
    </div>
</div>
{{-- Hidden trigger button — used by JS to show modal via Tabler's own Bootstrap data-api --}}
<button id="modal-lg-show-trigger" type="button" style="display:none"
    data-bs-toggle="modal" data-bs-target="#modal-dialog-lg"></button>
