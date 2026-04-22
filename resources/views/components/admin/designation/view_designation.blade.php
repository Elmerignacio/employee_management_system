<div class="modal fade" id="viewDesignationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <div class="modal-header border-0 text-white px-4 py-3" style="background:linear-gradient(135deg,#0ea5e9,#6366f1);">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-3 bg-white bg-opacity-25 d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                        <i class="bi bi-award-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Designation Details</h6>
                        <div style="font-size:.72rem;opacity:.85;">Read-only information</div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-4 py-4">
                <div class="d-flex flex-column gap-3">

                    <div class="d-flex align-items-start gap-3 p-3 rounded-3"
                         style="background:rgba(var(--bs-primary-rgb),.07);border:1px solid rgba(var(--bs-primary-rgb),.15);">
                        <div class="rounded-2 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:36px;height:36px;">
                            <i class="bi bi-award-fill"></i>
                        </div>
                        <div>
                            <div class="text-muted" style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;">Designation Name</div>
                            <div class="fw-semibold mt-1" id="viewDesigName">—</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 p-3 rounded-3"
                         style="background:rgba(var(--bs-secondary-rgb),.07);border:1px solid rgba(var(--bs-secondary-rgb),.15);">
                        <div class="rounded-2 bg-secondary bg-opacity-10 text-secondary d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:36px;height:36px;">
                            <i class="bi bi-card-text"></i>
                        </div>
                        <div>
                            <div class="text-muted" style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;">Description</div>
                            <div class="mt-1" id="viewDesigDesc">—</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 p-3 rounded-3"
                         style="background:rgba(var(--bs-success-rgb),.07);border:1px solid rgba(var(--bs-success-rgb),.15);">
                        <div class="rounded-2 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:36px;height:36px;">
                            <i class="bi bi-toggle-on"></i>
                        </div>
                        <div>
                            <div class="text-muted" style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;">Status</div>
                            <div class="mt-1" id="viewDesigStatus"></div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-0">
                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>
