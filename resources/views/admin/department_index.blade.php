@extends('layouts.app')

@section('title', 'Departments')

@section('content')

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1">Departments</h4>
        <p class="text-muted mb-0 small">Manage your organization's departments.</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#importDepartmentModal">
            <i class="bi bi-file-earmark-arrow-up-fill me-1"></i> Import
        </button>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addDepartmentModal">
            <i class="bi bi-plus-lg me-1"></i> Add Department
        </button>
    </div>
</div>

{{-- Table --}}
<div class="card border-0 shadow-sm">
    <div class="card-body pb-0 pt-3 px-3">
        <div class="input-group input-group-sm mb-3" style="max-width:320px;">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" id="deptSearch" class="form-control border-start-0 ps-0" placeholder="Search departments...">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive" style="max-height:420px;overflow-y:auto;">
            <table class="table table-hover align-middle mb-0" style="cursor:pointer;">
                <thead class="table-light sticky-top">
                    <tr style="cursor:default;">
                        <th class="ps-4">#</th>
                        <th>Department</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="departmentTableBody">
                    @forelse($departments as $index => $department)
                        <tr data-id="{{ $department->department_id }}" data-name="{{ $department->department }}" data-desc="{{ $department->description }}" data-status="{{ $department->status }}">
                            <td class="ps-4">{{ $index + 1 }}</td>
                            <td class="fw-medium">{{ $department->department }}</td>
                            <td class="text-muted small">{{ $department->description ?: '—' }}</td>
                            <td>
                                <span class="badge {{ $department->status === 'Active' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }} rounded-pill">
                                    {{ $department->status }}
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
                                No departments found. <a href="#" data-bs-toggle="modal" data-bs-target="#addDepartmentModal">Add one now</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Components --}}
<x-admin.department.add_department />
<x-admin.department.import_department />
<x-admin.department.view_department />
<x-admin.department.edit_department />
<x-admin.department.delete_department />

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
    document.getElementById('saveDepartmentBtn').addEventListener('click', function () {
        const name   = document.getElementById('deptName').value.trim();
        const desc   = document.getElementById('deptDesc').value.trim();
        const status = document.querySelector('[name="status"]:checked')?.value || 'Active';
        if (!name) { showToast('Department Name is required.', 'warning'); return; }

        const btn = this;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';

        fetch('{{ route("admin.departments.store") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ department: name, description: desc, status }),
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) throw new Error(data.message);

            const tbody = document.getElementById('departmentTableBody');
            const emptyRow = tbody.querySelector('tr:not([data-id])');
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

            document.getElementById('addDepartmentForm').reset();
            document.getElementById('statusActive').checked = true;
            bootstrap.Modal.getInstance(document.getElementById('addDepartmentModal')).hide();
            showToast(data.message, 'success');
        })
        .catch(err => { showToast(err.message || 'Failed to save.', 'danger'); })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-plus-lg me-1"></i> Save Department';
        });
    });

    // ── VIEW / EDIT / DELETE — event delegation ──
    document.getElementById('departmentTableBody').addEventListener('click', function (e) {
        const row = e.target.closest('tr');
        if (!row || !row.dataset.id) return;

        if (e.target.closest('.btn-edit') || e.target.closest('.btn-delete')) {

            if (e.target.closest('.btn-edit')) {
                document.getElementById('editDeptRow').value    = row.dataset.id;
                document.getElementById('editDeptName').value   = row.dataset.name;
                document.getElementById('editDeptDesc').value   = row.dataset.desc;
                document.getElementById('editDeptStatus').value = row.dataset.status;
                // sync radio buttons
                document.querySelectorAll('[name="editDeptStatusRadio"]').forEach(r => {
                    r.checked = r.value === row.dataset.status;
                });
                new bootstrap.Modal(document.getElementById('editDepartmentModal')).show();
            }

            if (e.target.closest('.btn-delete')) {
                document.getElementById('deleteDeptName').textContent = row.dataset.name;
                document.getElementById('deleteDeptRow').value        = row.dataset.id;
                new bootstrap.Modal(document.getElementById('deleteDepartmentModal')).show();
            }

            return;
        }

        // VIEW
        document.getElementById('viewDeptName').textContent = row.dataset.name;
        document.getElementById('viewDeptDesc').textContent = row.dataset.desc || '—';
        document.getElementById('viewDeptStatus').innerHTML  = badgeHtml(row.dataset.status);
        new bootstrap.Modal(document.getElementById('viewDepartmentModal')).show();
    });

    // ── UPDATE ──
    document.getElementById('updateDepartmentBtn').addEventListener('click', function () {
        const name   = document.getElementById('editDeptName').value.trim();
        const desc   = document.getElementById('editDeptDesc').value.trim();
        const status = document.getElementById('editDeptStatus').value;
        const id     = document.getElementById('editDeptRow').value;
        if (!name) { showToast('Department Name is required.', 'warning'); return; }

        const btn = this;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Updating...';

        fetch(`/admin/departments/${id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ department: name, description: desc, status }),
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) throw new Error(data.message);

            const row = Array.from(document.getElementById('departmentTableBody').rows)
                             .find(r => r.dataset.id == id);
            if (row) {
                row.dataset.name   = name;
                row.dataset.desc   = desc;
                row.dataset.status = status;
                row.cells[1].innerHTML = `<span class="fw-medium">${name}</span>`;
                row.cells[2].innerHTML = `<span class="text-muted small">${desc || '—'}</span>`;
                row.cells[3].innerHTML = badgeHtml(status);
            }

            bootstrap.Modal.getInstance(document.getElementById('editDepartmentModal')).hide();
            showToast(data.message, 'success');
        })
        .catch(err => { showToast(err.message || 'Update failed.', 'danger'); })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check-lg me-1"></i> Update';
        });
    });

    // ── CONFIRM DELETE ──
    document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
        const id   = document.getElementById('deleteDeptRow').value;
        const name = document.getElementById('deleteDeptName').textContent;
        const btn  = this;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Deleting...';

        fetch(`/admin/departments/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) throw new Error(data.message);

            const row = Array.from(document.getElementById('departmentTableBody').rows)
                             .find(r => r.dataset.id == id);
            if (row) row.remove();

            bootstrap.Modal.getInstance(document.getElementById('deleteDepartmentModal')).hide();
            showToast(data.message || `Department "${name}" deleted successfully.`, 'success');
        })
        .catch(err => { showToast(err.message || 'Delete failed.', 'danger'); })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-trash-fill me-1"></i> Yes, Delete';
        });
    });

    // ── IMPORT preview (CSV client-side) ──
    document.getElementById('importFile').addEventListener('change', function () {
        const btn = document.getElementById('confirmImportBtn');
        if (!this.files[0]) { btn.disabled = true; return; }

        document.getElementById('selectedFileName').textContent = '📎 ' + this.files[0].name;
        document.getElementById('selectedFileName').classList.remove('d-none');
        document.getElementById('dropZone').style.borderColor = '#10b981';

        const reader = new FileReader();
        reader.onload = function (e) {
            const lines = e.target.result.trim().split('\n').slice(1);
            const tbody = document.getElementById('previewBody');
            tbody.innerHTML = '';
            lines.forEach(line => {
                const cols = line.split(',').map(c => c.replace(/^"|"$/g, '').trim());
                const tr = document.createElement('tr');
                tr.innerHTML = `<td>${cols[0]||''}</td><td>${cols[1]||''}</td>`;
                tbody.appendChild(tr);
            });
            document.getElementById('previewCount').textContent = lines.length + ' rows';
            document.getElementById('importPreview').classList.remove('d-none');
            btn.disabled = false;
        };
        reader.readAsText(this.files[0]);
    });

    document.getElementById('confirmImportBtn').addEventListener('click', function () {
        const btn = this;
        const fd  = new FormData(document.getElementById('importDepartmentForm'));
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Importing...';

        fetch('{{ route("admin.departments.import") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: fd,
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) throw new Error(data.message);
            bootstrap.Modal.getInstance(document.getElementById('importDepartmentModal')).hide();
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
    document.getElementById('deptSearch').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#departmentTableBody tr[data-id]').forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(q) ? '' : 'none';
        });
    });

    // Reset import modal on close
    document.getElementById('importDepartmentModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('importFile').value = '';
        document.getElementById('selectedFileName').classList.add('d-none');
        document.getElementById('importPreview').classList.add('d-none');
        document.getElementById('dropZone').style.borderColor = '';
        document.getElementById('confirmImportBtn').disabled = true;
    });
</script>
@endpush

@endsection
