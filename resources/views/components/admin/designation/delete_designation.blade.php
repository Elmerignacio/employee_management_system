<div class="modal fade" id="deleteDesignationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 text-white px-4 py-3" style="background:linear-gradient(135deg,#ef4444,#b91c1c);">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-3 bg-white bg-opacity-25 d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                        <i class="bi bi-trash-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Delete Designation</h6>
                        <div style="font-size:.72rem;opacity:.85;">This action is irreversible</div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 py-4 text-center">
                <div class="mb-3 d-flex align-items-center justify-content-center mx-auto rounded-circle bg-danger bg-opacity-10" style="width:64px;height:64px;">
                    <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size:1.8rem;"></i>
                </div>
                <h6 class="fw-bold mb-2">Are you sure?</h6>
                <p class="text-muted small mb-3">
                    You are about to delete <span class="fw-semibold" id="deleteDesigName"></span>.<br>This cannot be undone.
                </p>
                <div class="alert alert-danger py-2 px-3 rounded-3 small mb-0">
                    <i class="bi bi-shield-exclamation me-1"></i>
                    All data related to this designation will be permanently removed.
                </div>
                <input type="hidden" id="deleteDesigRow">
            </div>
            <div class="modal-footer border-0 px-4 pb-4 pt-0 gap-2 justify-content-center">
                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-danger rounded-3 px-4" id="confirmDeleteDesigBtn">
                    <i class="bi bi-trash-fill me-1"></i> Yes, Delete
                </button>
            </div>
        </div>
    </div>
</div>


