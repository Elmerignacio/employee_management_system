@extends('layouts.app')

@section('title', 'Designations')

@section('content')

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1">Designations</h4>
        <p class="text-muted mb-0 small">Manage your organization's designations.</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#importDesignationModal">
            <i class="bi bi-file-earmark-arrow-up-fill me-1"></i> Import
        </button>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addDesignationModal">
            <i class="bi bi-plus-lg me-1"></i> Add Designation
        </button>
    </div>
</div>

{{-- Table --}}
<div class="card border-0 shadow-sm">
    <div class="card-body pb-0 pt-3 px-3">
        <div class="input-group input-group-sm mb-3" style="max-width:320px;">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" id="desigSearch" class="form-control border-start-0 ps-0" placeholder="Search designations...">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive" style="max-height:420px;overflow-y:auto;">
            <table class="table table-hover align-middle mb-0" style="cursor:pointer;">
                <thead class="table-light sticky-top">
                    <tr style="cursor:default;">
                        <th class="ps-4">#</th>
                        <th>Designation</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="designationTableBody">
                    @forelse($designations as $index => $designation)
                        <tr data-id="{{ $designation->designation_id }}"
                            data-name="{{ $designation->designation }}"
                            data-desc="{{ $designation->description }}"
                            data-status="{{ $designation->status }}">
                            <td class="ps-4">{{ $index + 1 }}</td>
                            <td class="fw-medium">{{ $designation->designation }}</td>
                            <td class="text-muted small">{{ $designation->description ?: '—' }}</td>
                            <td>
                                <span class="badge {{ $designation->status === 'Active' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }} rounded-pill">
                                    {{ $designation->status }}
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary me-1 btn-edit" title="Edit"><i class="bi bi-pencil-fill"></i></button>
                                <button class="btn btn-sm btn-outline-danger btn-delete" title="Delete"><i class="bi bi-trash-fill"></i></button>
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyRow">
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                                No designations found. <a href="#" data-bs-toggle="modal" data-bs-target="#addDesignationModal">Add one now</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Components --}}
<x-admin.designation.add_designation />
<x-admin.designation.import_designation />
<x-admin.designation.view_designation />
<x-admin.designation.edit_designation />
<x-admin.designation.delete_designation />

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function badgeHtml(status) {
        return status === 'Active'
            ? '<span class="badge bg-success-subtle text-success rounded-pill">Active</span>'
            : '<span class="badge bg-warning-subtle text-warning rounded-pill">Inactive</span>';
    }

    function actionBtns() {
        return `<button class="btn btn-sm btn-outline-primary me-1 btn-edit" title="Edit"><i class="bi bi-pencil-fill"></i></button>
                <button class="btn btn-sm btn-outline-danger btn-delete" title="Delete"><i class="bi bi-trash-fill"></i></button>`;
    }

    function showToast(message, type = 'success') {
        const icons = { success: 'bi-check-circle-fill', danger: 'bi-trash-fill', warning: 'bi-exclamation-triangle-fill' };
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} alert-dismissible fade show position-fixed bottom-0 end-0 m-3 shadow`;
        toast.style.zIndex = 9999;
        toast.innerHTML = `<i class="bi ${icons[type]||'bi-info-circle-fill'} me-2"></i>${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 4000);
    }

    // ── ADD ──
    document.getElementById('saveDesignationBtn').addEventListener('click', function () {
        const name   = document.getElementById('desigName').value.trim();
        const desc   = document.getElementById('desigDesc').value.trim();
        const status = document.getElementById('desigStatus').value;
        if (!name) { showToast('Designation Name is required.', 'warning'); return; }

        const btn = this;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';

        fetch('{{ route("admin.designations.store") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ designation: name, description: desc, status }),
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) throw new Error(data.message);

            const tbody = document.getElementById('designationTableBody');
            const emptyRow = document.getElementById('emptyRow');
            if (emptyRow) emptyRow.remove();

            const rowNum = tbody.rows.length + 1;
            const tr = document.createElement('tr');
            tr.dataset.id     = data.id;
            tr.dataset.name   = name;
            tr.dataset.desc   = desc;
            tr.dataset.status = status;
            tr.innerHTML = `
                <td class="ps-4">${rowNum}</td>
                <td class="fw-medium">${name}</td>
                <td class="text-muted small">${desc || '—'}</td>
                <td>${badgeHtml(status)}</td>
                <td class="text-center">${actionBtns()}</td>`;
            tbody.appendChild(tr);

            document.getElementById('addDesignationForm').reset();
            document.getElementById('desigStatus').value = 'Active';
            bootstrap.Modal.getInstance(document.getElementById('addDesignationModal')).hide();
            showToast(data.message, 'success');
        })
        .catch(err => { showToast(err.message || 'Failed to save.', 'danger'); })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-plus-lg me-1"></i> Save Designation';
        });
    });

    // ── VIEW / EDIT / DELETE — event delegation ──
    document.getElementById('designationTableBody').addEventListener('click', function (e) {
        const row = e.target.closest('tr');
        if (!row || !row.dataset.id) return;

        if (e.target.closest('.btn-edit') || e.target.closest('.btn-delete')) {

            if (e.target.closest('.btn-edit')) {
                document.getElementById('editDesigRow').value    = row.dataset.id;
                document.getElementById('editDesigName').value   = row.dataset.name;
                document.getElementById('editDesigDesc').value   = row.dataset.desc;
                document.getElementById('editDesigStatus').value = row.dataset.status;
                // sync radio buttons
                document.querySelectorAll('[name="editDesigStatusRadio"]').forEach(r => {
                    r.checked = r.value === row.dataset.status;
                });
                new bootstrap.Modal(document.getElementById('editDesignationModal')).show();
            }

            if (e.target.closest('.btn-delete')) {
                document.getElementById('deleteDesigName').textContent = row.dataset.name;
                document.getElementById('deleteDesigRow').value        = row.dataset.id;
                new bootstrap.Modal(document.getElementById('deleteDesignationModal')).show();
            }

            return;
        }

        // VIEW
        document.getElementById('viewDesigName').textContent = row.dataset.name;
        document.getElementById('viewDesigDesc').textContent = row.dataset.desc || '—';
        document.getElementById('viewDesigStatus').innerHTML  = badgeHtml(row.dataset.status);
        new bootstrap.Modal(document.getElementById('viewDesignationModal')).show();
    });

    // ── UPDATE ──
    document.getElementById('updateDesignationBtn').addEventListener('click', function () {
        const name   = document.getElementById('editDesigName').value.trim();
        const desc   = document.getElementById('editDesigDesc').value.trim();
        const status = document.getElementById('editDesigStatus').value;
        const id     = document.getElementById('editDesigRow').value;
        if (!name) { showToast('Designation Name is required.', 'warning'); return; }

        const btn = this;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Updating...';

        fetch(`/admin/designations/${id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ designation: name, description: desc, status }),
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) throw new Error(data.message);

            const row = Array.from(document.getElementById('designationTableBody').rows)
                             .find(r => r.dataset.id == id);
            if (row) {
                row.dataset.name   = name;
                row.dataset.desc   = desc;
                row.dataset.status = status;
                row.cells[1].innerHTML = `<span class="fw-medium">${name}</span>`;
                row.cells[2].innerHTML = `<span class="text-muted small">${desc || '—'}</span>`;
                row.cells[3].innerHTML = badgeHtml(status);
            }

            bootstrap.Modal.getInstance(document.getElementById('editDesignationModal')).hide();
            showToast(data.message, 'success');
        })
        .catch(err => { showToast(err.message || 'Update failed.', 'danger'); })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check-lg me-1"></i> Update';
        });
    });

    // ── CONFIRM DELETE ──
    document.getElementById('confirmDeleteDesigBtn').addEventListener('click', function () {
        const id   = document.getElementById('deleteDesigRow').value;
        const name = document.getElementById('deleteDesigName').textContent;
        const btn  = this;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Deleting...';

        fetch(`/admin/designations/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) throw new Error(data.message);

            const row = Array.from(document.getElementById('designationTableBody').rows)
                             .find(r => r.dataset.id == id);
            if (row) row.remove();

            bootstrap.Modal.getInstance(document.getElementById('deleteDesignationModal')).hide();
            showToast(data.message || `Designation "${name}" deleted successfully.`, 'success');
        })
        .catch(err => { showToast(err.message || 'Delete failed.', 'danger'); })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-trash-fill me-1"></i> Yes, Delete';
        });
    });

    // ── IMPORT preview (CSV client-side) ──
    document.getElementById('importDesigFile').addEventListener('change', function () {
        const btn = document.getElementById('confirmImportDesigBtn');
        if (!this.files[0]) { btn.disabled = true; return; }

        document.getElementById('selectedDesigFileName').textContent = '📎 ' + this.files[0].name;
        document.getElementById('selectedDesigFileName').classList.remove('d-none');
        document.getElementById('desigDropZone').style.borderColor = '#10b981';

        const reader = new FileReader();
        reader.onload = function (e) {
            const lines = e.target.result.trim().split('\n').slice(1);
            const tbody = document.getElementById('desigPreviewBody');
            tbody.innerHTML = '';
            lines.forEach(line => {
                const cols = line.split(',').map(c => c.replace(/^"|"$/g, '').trim());
                const tr = document.createElement('tr');
                tr.innerHTML = `<td>${cols[0]||''}</td><td>${cols[1]||''}</td>`;
                tbody.appendChild(tr);
            });
            document.getElementById('desigPreviewCount').textContent = lines.length + ' rows';
            document.getElementById('importDesigPreview').classList.remove('d-none');
            btn.disabled = false;
        };
        reader.readAsText(this.files[0]);
    });

    document.getElementById('confirmImportDesigBtn').addEventListener('click', function () {
        const btn  = this;
        const fd   = new FormData(document.getElementById('importDesignationForm'));
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Importing...';

        fetch('{{ route("admin.designations.import") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: fd,
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) throw new Error(data.message);
            bootstrap.Modal.getInstance(document.getElementById('importDesignationModal')).hide();
            showToast(data.message, 'success');
            setTimeout(() => location.reload(), 1200);
        })
        .catch(err => { showToast(err.message || 'Import failed.', 'danger'); })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-cloud-upload-fill me-1"></i> Import Now';
        });
    });

    // ── LIVE SEARCH ──
    document.getElementById('desigSearch').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#designationTableBody tr[data-id]').forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(q) ? '' : 'none';
        });
    });

    // Reset import modal on close
    document.getElementById('importDesignationModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('importDesigFile').value = '';
        document.getElementById('selectedDesigFileName').classList.add('d-none');
        document.getElementById('importDesigPreview').classList.add('d-none');
        document.getElementById('desigDropZone').style.borderColor = '';
        document.getElementById('confirmImportDesigBtn').disabled = true;
    });
</script>
@endpush

@endsection
