<div class="modal fade" id="importDesignationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <div class="modal-header border-0 text-white px-4 py-3" style="background:linear-gradient(135deg,#10b981,#059669);">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-3 bg-white bg-opacity-25 d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                        <i class="bi bi-file-earmark-arrow-up-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Import Designations</h6>
                        <div style="font-size:.72rem;opacity:.85;">Upload .csv file</div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-4 py-4">

                {{-- Steps indicator --}}
                <div class="d-flex align-items-center gap-2 mb-4">
                    <div class="d-flex align-items-center gap-1">
                        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold" style="width:24px;height:24px;font-size:.72rem;">1</div>
                        <span class="small fw-medium">Download</span>
                    </div>
                    <div class="flex-grow-1 border-top border-2 border-success opacity-25"></div>
                    <div class="d-flex align-items-center gap-1">
                        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold" style="width:24px;height:24px;font-size:.72rem;">2</div>
                        <span class="small fw-medium">Fill Data</span>
                    </div>
                    <div class="flex-grow-1 border-top border-2 border-success opacity-25"></div>
                    <div class="d-flex align-items-center gap-1">
                        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold" style="width:24px;height:24px;font-size:.72rem;">3</div>
                        <span class="small fw-medium">Upload</span>
                    </div>
                </div>

                {{-- Download template --}}
                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-3"
                     style="background:rgba(16,185,129,.08);border:1px dashed rgba(16,185,129,.4);">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-spreadsheet text-success fs-4"></i>
                        <div>
                            <div class="small fw-semibold">Designation Template</div>
                            <div class="text-muted" style="font-size:.72rem;">columns: name, description</div>
                        </div>
                    </div>
                    <a href="{{ route('admin.designations.template') }}" class="btn btn-sm btn-outline-success rounded-3">
                        <i class="bi bi-download me-1"></i> Download
                    </a>
                </div>

                <form id="importDesignationForm" enctype="multipart/form-data">
                    @csrf
                    {{-- File upload drop zone --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold small mb-1">Select File <span class="text-danger">*</span></label>
                        <label for="importDesigFile" class="d-block p-3 rounded-3 text-center import-dropzone"
                               id="desigDropZone">
                            <i class="bi bi-cloud-upload text-muted" style="font-size:1.8rem;"></i>
                            <div class="small text-muted mt-1">Click to browse or drag & drop</div>
                            <div style="font-size:.72rem;" class="text-muted">.csv — max 2MB</div>
                            <div id="selectedDesigFileName" class="small fw-semibold text-success mt-1 d-none"></div>
                        </label>
                        <input type="file" class="d-none" id="importDesigFile" name="file" accept=".csv">
                    </div>

                    {{-- Preview --}}
                    <div id="importDesigPreview" class="d-none">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="small fw-semibold">Preview</span>
                            <span id="desigPreviewCount" class="badge bg-success-subtle text-success rounded-pill"></span>
                        </div>
                        <div class="table-responsive rounded-3 import-preview-table">
                            <table class="table table-sm mb-0" style="font-size:.78rem;">
                                <thead class="table-light">
                                    <tr><th>Name</th><th>Description</th></tr>
                                </thead>
                                <tbody id="desigPreviewBody"></tbody>
                            </table>
                        </div>
                    </div>
                </form>

            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-0 gap-2">
                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success rounded-3 px-4" id="confirmImportDesigBtn" disabled>
                    <i class="bi bi-cloud-upload-fill me-1"></i> Import Now
                </button>
            </div>

        </div>
    </div>
</div>

<script>
document.getElementById('confirmImportDesigBtn').addEventListener('click', function() {
    const btn = this;
    const form = document.getElementById('importDesignationForm');
    const fileInput = document.getElementById('importDesigFile');
    
    if (!fileInput.files[0]) {
        if (window.showAlert) window.showAlert('warning', 'Please select a file to import.');
        return;
    }
    
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Importing...';
    
    const formData = new FormData(form);
    
    fetch('/admin/designations/import', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('importDesignationModal')).hide();
            if (window.showAlert) window.showAlert('success', data.message || 'Designations imported successfully.');
            setTimeout(() => location.reload(), 1000);
        } else {
            throw new Error(data.message || 'Import failed');
        }
    })
    .catch(error => {
        if (window.showAlert) window.showAlert('danger', error.message || 'Failed to import designations. Please try again.');
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-cloud-upload-fill me-1"></i> Import Now';
    });
});
</script>
