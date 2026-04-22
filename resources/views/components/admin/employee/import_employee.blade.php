<div class="modal fade" id="importEmployeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <div class="modal-header border-0 text-white px-4 py-3" style="background:linear-gradient(135deg,#0ea5e9,#6366f1);">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-3 bg-white bg-opacity-25 d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                        <i class="bi bi-file-earmark-arrow-up-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Import Employees</h6>
                        <div style="font-size:.72rem;opacity:.85;">Upload a .csv file</div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-4 py-4">

                {{-- Steps --}}
                <div class="d-flex align-items-center gap-2 mb-4">
                    <div class="d-flex align-items-center gap-1">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold" style="width:24px;height:24px;font-size:.72rem;background:#6366f1;">1</div>
                        <span class="small fw-medium">Download</span>
                    </div>
                    <div class="flex-grow-1 border-top border-2 opacity-25" style="border-color:#6366f1!important;"></div>
                    <div class="d-flex align-items-center gap-1">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold" style="width:24px;height:24px;font-size:.72rem;background:#6366f1;">2</div>
                        <span class="small fw-medium">Fill Data</span>
                    </div>
                    <div class="flex-grow-1 border-top border-2 opacity-25" style="border-color:#6366f1!important;"></div>
                    <div class="d-flex align-items-center gap-1">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold" style="width:24px;height:24px;font-size:.72rem;background:#6366f1;">3</div>
                        <span class="small fw-medium">Upload</span>
                    </div>
                </div>

                {{-- Download template --}}
                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-3"
                     style="background:rgba(99,102,241,.08);border:1px dashed rgba(99,102,241,.4);">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-spreadsheet fs-4" style="color:#6366f1;"></i>
                        <div>
                            <div class="small fw-semibold">Employee Template</div>
                            <div class="text-muted" style="font-size:.72rem;">last_name, first_name, middle_name, gender, age, department, designation, hired_date, salary_rate_daily, employee_status, ...</div>
                        </div>
                    </div>
                    <a href="{{ route('admin.employees.template') }}" class="btn btn-sm btn-outline-primary rounded-3">
                        <i class="bi bi-download me-1"></i> Download
                    </a>
                </div>

                <form id="importEmployeeForm" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small mb-1">Select File <span class="text-danger">*</span></label>
                        <label for="importEmpFile" class="d-block p-3 rounded-3 text-center import-dropzone" id="empDropZone">
                            <i class="bi bi-cloud-upload text-muted" style="font-size:1.8rem;"></i>
                            <div class="small text-muted mt-1">Click to browse or drag & drop</div>
                            <div style="font-size:.72rem;" class="text-muted">.csv — max 2MB</div>
                            <div id="empSelectedFileName" class="small fw-semibold mt-1 d-none" style="color:#6366f1;"></div>
                        </label>
                        <input type="file" class="d-none" id="importEmpFile" name="file" accept=".csv">
                    </div>

                    {{-- Preview --}}
                    <div id="empImportPreview" class="d-none">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="small fw-semibold">Preview</span>
                            <span id="empPreviewCount" class="badge rounded-pill" style="background:#6366f1;"></span>
                        </div>
                        <div class="table-responsive rounded-3 import-preview-table">
                            <table class="table table-sm mb-0" style="font-size:.78rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th>Last Name</th>
                                        <th>First Name</th>
                                        <th>Department</th>
                                        <th>Designation</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="empPreviewBody"></tbody>
                            </table>
                        </div>
                    </div>
                </form>

            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-0 gap-2">
                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn rounded-3 px-4 text-white fw-semibold" id="confirmImportEmpBtn" disabled
                        style="background:linear-gradient(135deg,#0ea5e9,#6366f1);">
                    <i class="bi bi-cloud-upload-fill me-1"></i> Import Now
                </button>
            </div>

        </div>
    </div>
</div>

<script>
(function () {
    const fileInput   = document.getElementById('importEmpFile');
    const dropZone    = document.getElementById('empDropZone');
    const fileLabel   = document.getElementById('empSelectedFileName');
    const preview     = document.getElementById('empImportPreview');
    const previewBody = document.getElementById('empPreviewBody');
    const previewCount= document.getElementById('empPreviewCount');
    const importBtn   = document.getElementById('confirmImportEmpBtn');

    fileInput.addEventListener('change', function () {
        if (!this.files[0]) return;
        fileLabel.textContent = this.files[0].name;
        fileLabel.classList.remove('d-none');
        parseCSVPreview(this.files[0]);
        importBtn.disabled = false;
    });

    dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.style.borderColor = '#6366f1'; });
    dropZone.addEventListener('dragleave', () => { dropZone.style.borderColor = '#dee2e6'; });
    dropZone.addEventListener('drop', e => {
        e.preventDefault();
        dropZone.style.borderColor = '#dee2e6';
        const file = e.dataTransfer.files[0];
        if (!file) return;
        const dt = new DataTransfer();
        dt.items.add(file);
        fileInput.files = dt.files;
        fileInput.dispatchEvent(new Event('change'));
    });

    function parseCSVPreview(file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            const lines = e.target.result.split('\n').filter(l => l.trim());
            if (lines.length < 2) return;
            const rows = lines.slice(1, 6);
            previewBody.innerHTML = rows.map(line => {
                const cols = line.split(',').map(c => c.replace(/^"|"$/g, '').trim());
                return `<tr>
                    <td>${cols[0] || ''}</td>
                    <td>${cols[1] || ''}</td>
                    <td>${cols[9] || ''}</td>
                    <td>${cols[10] || ''}</td>
                    <td>${cols[13] || ''}</td>
                </tr>`;
            }).join('');
            previewCount.textContent = (lines.length - 1) + ' rows';
            preview.classList.remove('d-none');
        };
        reader.readAsText(file);
    }

    importBtn.addEventListener('click', function () {
        const form = document.getElementById('importEmployeeForm');
        const btn  = this;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Importing...';

        const formData = new FormData(form);

        fetch('{{ route("admin.employees.import") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('[name="_token"]').value,
                'Accept': 'application/json',
            },
            body: formData,
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('importEmployeeModal')).hide();
                showAlert('success', data.message || 'Employees imported successfully.');
                setTimeout(() => location.reload(), 1000);
            } else {
                throw new Error(data.message ?? 'Import failed.');
            }
        })
        .catch(error => {
            showAlert('danger', error.message || 'Failed to import employees. Please try again.');
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-cloud-upload-fill me-1"></i> Import Now';
        });
    });

    document.getElementById('importEmployeeModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('importEmployeeForm').reset();
        fileLabel.classList.add('d-none');
        preview.classList.add('d-none');
        previewBody.innerHTML = '';
        importBtn.disabled = true;
    });
})();
</script>