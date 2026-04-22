<div class="modal fade" id="deleteDepartmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content border-0 shadow">

            <div class="modal-header border-0 text-white bg-danger rounded-top-3">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:36px;height:36px;" class="d-flex align-items-center justify-content-center bg-white bg-opacity-25 rounded-circle">
                        <i class="bi bi-trash-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Delete Department</h6>
                        <div style="font-size:.72rem;opacity:.85;">This action cannot be undone.</div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body text-center px-4 pt-4 pb-2">
                <div class="mb-3 d-flex align-items-center justify-content-center">
                    <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size:2.5rem;"></i>
                </div>
                <h6 class="fw-bold mb-2">Are you sure?</h6>
                <p class="text-muted small mb-3">
                    You are about to delete <span class="fw-semibold" id="deleteDeptName"></span>.
                    All data related to this department will be <span class="text-danger fw-semibold">permanently removed</span>.
                </p>
                <p class="rounded-3 small mb-0 text-muted p-2" style="background:rgba(var(--bs-secondary-rgb),.08);border:1px solid rgba(var(--bs-secondary-rgb),.15);">This action cannot be reversed.</p>

                <input type="hidden" id="deleteDeptRow">
            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-0 gap-2 justify-content-center">
                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-danger rounded-3 px-4" id="confirmDeleteBtn">
                    <i class="bi bi-trash-fill me-1"></i> Yes, Delete
                </button>
            </div>

        </div>
    </div>
</div>


