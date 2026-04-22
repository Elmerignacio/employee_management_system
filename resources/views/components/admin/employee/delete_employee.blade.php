<div class="modal fade" id="deleteEmployeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <div class="modal-header border-0 text-white px-4 py-3" style="background:linear-gradient(135deg,#ef4444,#b91c1c);">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-3 bg-white bg-opacity-25 d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                        <i class="bi bi-trash-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Delete Employee</h6>
                        <div style="font-size:.72rem;opacity:.85;">This action cannot be undone</div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-4 py-4 text-center">
                <div class="mb-3">
                    <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex align-items-center justify-content-center mb-3"
                         style="width:56px;height:56px;font-size:1.5rem;">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <p class="mb-1">Are you sure you want to delete</p>
                    <p class="fw-bold mb-0" id="deleteEmpName">—</p>
                </div>
                <input type="hidden" id="deleteEmpRow">
            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-0 gap-2 justify-content-center">
                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger rounded-3 px-4 fw-semibold" id="confirmDeleteEmpBtn">
                    <i class="bi bi-trash-fill me-1"></i> Delete
                </button>
            </div>

        </div>
    </div>
</div>
