<div class="modal fade" id="editDesignationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <div class="modal-header border-0 text-white px-4 py-3" style="background: linear-gradient(135deg,#f59e0b,#ef4444);">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-3 bg-white bg-opacity-25 d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                        <i class="bi bi-pencil-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Edit Designation</h6>
                        <div style="font-size:.72rem;opacity:.85;">Update the designation details</div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-4 py-4">
                <form id="editDesignationForm" novalidate>
                    <input type="hidden" id="editDesigRow">

                    <div class="mb-3">
                        <label class="form-label fw-semibold small mb-1">
                            Designation Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="editDesigName" placeholder="e.g. Senior Developer" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small mb-1">Description</label>
                        <textarea class="form-control" id="editDesigDesc" rows="3"
                                  placeholder="Brief description..."></textarea>
                    </div>

                    <div class="mb-1">
                        <label class="form-label fw-semibold small mb-1">Status</label>
                        <div class="d-flex gap-3 mt-1">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="editDesigStatusRadio"
                                       id="editDesigStatusActive" value="Active">
                                <label class="form-check-label small" for="editDesigStatusActive">
                                    <span class="badge bg-success-subtle text-success rounded-pill px-2">Active</span>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="editDesigStatusRadio"
                                       id="editDesigStatusInactive" value="Inactive">
                                <label class="form-check-label small" for="editDesigStatusInactive">
                                    <span class="badge bg-warning-subtle text-warning rounded-pill px-2">Inactive</span>
                                </label>
                            </div>
                        </div>
                        <select class="d-none" id="editDesigStatus">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                </form>
            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-0 gap-2">
                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn rounded-3 px-4 text-white fw-semibold" id="updateDesignationBtn"
                        style="background:linear-gradient(135deg,#f59e0b,#ef4444);">
                    <i class="bi bi-check-lg me-1"></i> Update
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    // Sync radio buttons → hidden select
    document.querySelectorAll('[name="editDesigStatusRadio"]').forEach(r => {
        r.addEventListener('change', () => {
            document.getElementById('editDesigStatus').value = r.value;
        });
    });

    // Sync hidden select → radio buttons when modal opens
    document.getElementById('editDesignationModal').addEventListener('show.bs.modal', function () {
        const val = document.getElementById('editDesigStatus').value;
        document.querySelectorAll('[name="editDesigStatusRadio"]').forEach(r => {
            r.checked = r.value === val;
        });
    });
</script>
