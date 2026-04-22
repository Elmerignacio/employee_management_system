<div class="modal fade" id="addDepartmentModal" tabindex="-1" aria-labelledby="addDepartmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            {{-- Colored header --}}
            <div class="modal-header border-0 text-white px-4 py-3" style="background: linear-gradient(135deg,#3b82f6,#6366f1);">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-3 bg-white bg-opacity-25 d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                        <i class="bi bi-diagram-3-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold" id="addDepartmentModalLabel">Add Department</h6>
                        <div style="font-size:.72rem;opacity:.85;">Fill in the details below</div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-4 py-4">
                <form id="addDepartmentForm" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold small mb-1">
                            Department Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" name="department"
                               id="deptName" placeholder="e.g. Engineering" required>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small mb-1">Description</label>
                        <textarea class="form-control" name="description" id="deptDesc" rows="3"
                                  placeholder="Brief description of this department..."></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-1">
                        <label class="form-label fw-semibold small mb-1">Status</label>
                        <div class="d-flex gap-3 mt-1">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status"
                                       id="statusActive" value="Active" checked>
                                <label class="form-check-label small" for="statusActive">
                                    <span class="badge bg-success-subtle text-success rounded-pill px-2">Active</span>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status"
                                       id="statusInactive" value="Inactive">
                                <label class="form-check-label small" for="statusInactive">
                                    <span class="badge bg-warning-subtle text-warning rounded-pill px-2">Inactive</span>
                                </label>
                            </div>
                        </div>
                    </div>

                </form>
            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-0 gap-2">
                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">
                    Cancel
                </button>
                <button type="button" class="btn btn-primary rounded-3 px-4" id="saveDepartmentBtn">
                    <i class="bi bi-plus-lg me-1"></i> Save Department
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    // Reset form and radio when modal closes
    document.getElementById('addDepartmentModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('addDepartmentForm');
        form.reset();
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        form.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
        document.getElementById('statusActive').checked = true;
    });
</script>
