@extends('layouts.app')

@section('title', 'Employees')

@php use Illuminate\Support\Facades\Storage; @endphp

@section('content')

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1">Employees</h4>
        <p class="text-muted mb-0 small">Manage your organization's employees.</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#importEmployeeModal">
            <i class="bi bi-file-earmark-arrow-up-fill me-1"></i> Import
        </button>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
            <i class="bi bi-plus-lg me-1"></i> Add Employee
        </button>
    </div>
</div>

{{-- Table --}}
<div class="card border-0 shadow-sm">
    <div class="card-body pb-0 pt-3 px-3">
        <div class="input-group input-group-sm mb-3" style="max-width:320px;">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" id="empSearch" class="form-control border-start-0 ps-0" placeholder="Search employees...">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive" style="max-height:480px;overflow-y:auto;">
            <table class="table table-hover align-middle mb-0" style="cursor:pointer;">
                <thead class="table-light sticky-top">
                    <tr style="cursor:default;">
                        <th class="ps-4">Code</th>
                        <th>Photo</th>
                        <th>Full Name</th>
                        <th>Department</th>
                        <th>Designation</th>
                        <th>Address</th>
                        <th>Zip Code</th>
                        <th>Contact Number</th>
                        <th>Gender</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="employeeTableBody">
                    @forelse($employees as $i => $emp)
                    <tr
                        data-id="{{ $emp->employee_id }}"
                        data-code="{{ $emp->employee_code }}"
                        data-lastname="{{ $emp->last_name }}"
                        data-firstname="{{ $emp->first_name }}"
                        data-middlename="{{ $emp->middle_name }}"
                        data-nickname="{{ $emp->nick_name }}"
                        data-address="{{ $emp->provincial_address }}"
                        data-zip="{{ $emp->zip_code }}"
                        data-contact="{{ $emp->contact_number }}"
                        data-gender="{{ $emp->gender }}"
                        data-age="{{ $emp->age }}"
                        data-dob="{{ $emp->birth_date?->format('Y-m-d') }}"
                        data-birthplace="{{ $emp->birth_place }}"
                        data-empstatus="{{ $emp->employee_status }}"
                        data-department="{{ $emp->department?->department }}"
                        data-department-id="{{ $emp->department_id }}"
                        data-designation="{{ $emp->designation?->designation }}"
                        data-designation-id="{{ $emp->designation_id }}"
                        data-datejoined="{{ $emp->hired_date?->format('Y-m-d') }}"
                        data-regulationdate="{{ $emp->regulation_date?->format('Y-m-d') }}"
                        data-resigneddate="{{ $emp->resign_date?->format('Y-m-d') }}"
                        data-email="{{ $emp->email_address }}"
                        data-education="{{ $emp->educational_attainment }}"
                        data-course="{{ $emp->course }}"
                        data-salary="{{ $emp->salary_rate_daily }}"
                        data-sss="{{ $emp->government?->sss_number }}"
                        data-philhealth="{{ $emp->government?->philhealth_number }}"
                        data-tin="{{ $emp->government?->tin_number }}"
                        data-pagibig="{{ $emp->government?->pag_ibig_number }}"
                        data-atm="{{ $emp->government?->atm_number }}"
                        data-facebook="{{ $emp->socialMedia?->facebook_url }}"
                        data-twitter="{{ $emp->socialMedia?->twitter_url }}"
                        data-skype="{{ $emp->socialMedia?->skype_url }}"
                        data-gmail="{{ $emp->socialMedia?->gmail_url }}"
                        data-photo="{{ $emp->profile_picture ? Storage::url($emp->profile_picture) : '' }}"
                    >
                        <td class="ps-4 small fw-semibold">{{ $emp->employee_code }}</td>
                        <td>
                            @php
                                $photoUrl = $emp->profile_picture
                                    ? Storage::url($emp->profile_picture)
                                    : 'https://ui-avatars.com/api/?name=' . urlencode($emp->first_name . '+' . $emp->last_name) . '&size=40&background=6366f1&color=fff&rounded=true';
                            @endphp
                            <img src="{{ $photoUrl }}" alt="{{ $emp->first_name }}"
                                 style="width:38px;height:38px;border-radius:50%;object-fit:cover;border:2px solid #e2e8f0;">
                        </td>
                        <td>{{ $emp->last_name }}, {{ $emp->first_name }} {{ $emp->middle_name }}</td>
                        <td>{{ $emp->department?->department ?? '—' }}</td>
                        <td>{{ $emp->designation?->designation ?? '—' }}</td>
                        <td class="text-muted small">{{ $emp->provincial_address }}</td>
                        <td>{{ $emp->zip_code }}</td>
                        <td>{{ $emp->contact_number ?? '—' }}</td>
                        <td>
                            @if($emp->gender === 'Female')
                                <span class="badge bg-info-subtle text-info rounded-pill">Female</span>
                            @else
                                <span class="badge bg-primary-subtle text-primary rounded-pill">Male</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary me-1 btn-edit" title="Edit"><i class="bi bi-pencil-fill"></i></button>
                            <button class="btn btn-sm btn-outline-danger btn-delete" title="Delete"><i class="bi bi-trash-fill"></i></button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">No employees found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Components --}}
<x-admin.employee.add_employee :departments="$departments" :designations="$designations" />
<x-admin.employee.import_employee />
<x-admin.employee.view_employee />
<x-admin.employee.edit_employee />
<x-admin.employee.delete_employee />

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function genderBadge(gender) {
        return gender === 'Female'
            ? '<span class="badge bg-info-subtle text-info rounded-pill">Female</span>'
            : '<span class="badge bg-primary-subtle text-primary rounded-pill">Male</span>';
    }

    function updateSocialLink(anchorId, value) {
        const a = document.getElementById(anchorId);
        if (value && value.trim()) {
            a.href = value.trim();
            a.onclick = null;
        } else {
            a.href = '#';
            a.onclick = () => false;
        }
    }

    // ── ROW CLICK: VIEW / EDIT / DELETE ──
    document.getElementById('employeeTableBody').addEventListener('click', function (e) {
        const btn = e.target.closest('button');
        const row = e.target.closest('tr');
        if (!row) return;

        if (btn && btn.classList.contains('btn-edit')) {
            e.stopPropagation();
            fillEditModal(row);
            bootstrap.Modal.getOrCreateInstance(document.getElementById('editEmployeeModal')).show();
            return;
        }

        if (btn && btn.classList.contains('btn-delete')) {
            e.stopPropagation();
            document.getElementById('deleteEmpName').textContent =
                `${row.dataset.firstname} ${row.dataset.lastname}`;
            document.getElementById('deleteEmpRow').value = row.dataset.id;
            bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteEmployeeModal')).show();
            return;
        }

        if (btn) return;

        fillViewModal(row);
        bootstrap.Modal.getOrCreateInstance(document.getElementById('viewEmployeeModal')).show();
    });

    function fillViewModal(row) {
        const d = row.dataset;
        const defaultPhoto = 'https://ui-avatars.com/api/?name=' + encodeURIComponent((d.firstname||'') + '+' + (d.lastname||'')) + '&size=120&background=6366f1&color=fff&rounded=true';
        document.getElementById('viewEmpPhoto').src               = d.photo || defaultPhoto;
        document.getElementById('viewEmpFullname').textContent    = `${d.firstname} ${d.lastname}`;
        document.getElementById('viewEmpDesignation').textContent = d.designation || '—';
        document.getElementById('viewEmpEmail').textContent       = d.email || '—';
        document.getElementById('viewEmpPhone').textContent       = d.contact || '—';
        document.getElementById('viewEmpCode').value              = d.code || '';
        document.getElementById('viewEmpLastname').value          = d.lastname;
        document.getElementById('viewEmpFirstname').value         = d.firstname;
        document.getElementById('viewEmpMiddlename').value        = d.middlename || '';
        document.getElementById('viewEmpNickname').value          = d.nickname || '';
        document.getElementById('viewEmpGender').value            = d.gender;
        document.getElementById('viewEmpDob').value               = d.dob;
        document.getElementById('viewEmpBirthplace').value        = d.birthplace || '';
        document.getElementById('viewEmpAge').value               = d.age || '';
        document.getElementById('viewEmpAddress').value           = d.address;
        document.getElementById('viewEmpZip').value               = d.zip;
        document.getElementById('viewEmpEducation').value         = d.education || '';
        document.getElementById('viewEmpCourse').value            = d.course || '';
        document.getElementById('viewEmpDepartment').value        = d.department;
        document.getElementById('viewEmpDesignationField').value  = d.designation;
        document.getElementById('viewEmpEmpStatus').value         = d.empstatus;
        document.getElementById('viewEmpDateJoined').value        = d.datejoined;
        document.getElementById('viewEmpRegulationDate').value    = d.regulationdate || '';
        document.getElementById('viewEmpResignedDate').value      = d.resigneddate || '';
        document.getElementById('viewEmpSalary').value            = d.salary || '';
        document.getElementById('viewEmpSss').value               = d.sss || '';
        document.getElementById('viewEmpPhilhealth').value        = d.philhealth || '';
        document.getElementById('viewEmpTin').value               = d.tin || '';
        document.getElementById('viewEmpPagibig').value           = d.pagibig || '';
        document.getElementById('viewEmpAtm').value               = d.atm || '';
        // Social links
        const setLink = (id, url) => {
            const a = document.getElementById(id);
            if (url) { a.href = url; a.style.opacity = '1'; }
            else { a.href = '#'; a.style.opacity = '.35'; }
        };
        setLink('viewSocialFacebook', d.facebook);
        setLink('viewSocialTwitter',  d.twitter);
        setLink('viewSocialSkype',    d.skype);
        setLink('viewSocialGoogle',   d.gmail);
    }

    function fillEditModal(row) {
        const d = row.dataset;
        const defaultPhoto = 'https://ui-avatars.com/api/?name=' + encodeURIComponent((d.firstname||'') + '+' + (d.lastname||'')) + '&size=120&background=f59e0b&color=fff&rounded=true';
        document.getElementById('editEmpRow').value                      = d.id;
        document.getElementById('editEmpCode').value                     = d.code || '';
        document.getElementById('editEmpPhotoPreview').src               = d.photo || defaultPhoto;
        document.getElementById('editEmpNameDisplay').textContent        = (d.firstname + ' ' + d.lastname).trim() || '—';
        document.getElementById('editEmpDesignationDisplay').textContent = d.designation || '—';
        document.getElementById('editEmpLastname').value         = d.lastname;
        document.getElementById('editEmpFirstname').value        = d.firstname;
        document.getElementById('editEmpMiddlename').value       = d.middlename || '';
        document.getElementById('editEmpNickname').value         = d.nickname || '';
        document.getElementById('editEmpGender').value           = d.gender;
        document.getElementById('editEmpDob').value              = d.dob;
        document.getElementById('editEmpBirthplace').value       = d.birthplace || '';
        document.getElementById('editEmpAge').value              = d.age || '';
        document.getElementById('editEmpAddress').value          = d.address;
        document.getElementById('editEmpZip').value              = d.zip;
        document.getElementById('editEmpContact').value          = d.contact;
        document.getElementById('editEmpEmail').value            = d.email || '';
        document.getElementById('editEmpEducation').value        = d.education || '';
        document.getElementById('editEmpCourse').value           = d.course || '';
        document.getElementById('editEmpDepartment').value       = d.departmentId;
        document.getElementById('editEmpDesignation').value      = d.designationId;
        document.getElementById('editEmpEmpStatus').value        = d.empstatus;
        document.getElementById('editEmpDateJoined').value       = d.datejoined;
        document.getElementById('editEmpRegulationDate').value   = d.regulationdate || '';
        document.getElementById('editEmpResignedDate').value     = d.resigneddate || '';
        document.getElementById('editEmpSalary').value           = d.salary || '';
        document.getElementById('editEmpSss').value              = d.sss || '';
        document.getElementById('editEmpPhilhealth').value       = d.philhealth || '';
        document.getElementById('editEmpTin').value              = d.tin || '';
        document.getElementById('editEmpPagibig').value          = d.pagibig || '';
        document.getElementById('editEmpAtm').value              = d.atm || '';
        // Social media
        document.getElementById('editEmpFacebook').value = d.facebook || '';
        document.getElementById('editEmpTwitter').value  = d.twitter  || '';
        document.getElementById('editEmpSkype').value    = d.skype    || '';
        document.getElementById('editEmpGoogle').value   = d.gmail    || '';
        updateSocialLink('editLinkFacebook', d.facebook || '');
        updateSocialLink('editLinkTwitter',  d.twitter  || '');
        updateSocialLink('editLinkSkype',    d.skype    || '');
        updateSocialLink('editLinkGoogle',   d.gmail    || '');
    }

    // ── CONFIRM DELETE ──
    document.getElementById('confirmDeleteEmpBtn').addEventListener('click', function () {
        const id   = document.getElementById('deleteEmpRow').value;
        const name = document.getElementById('deleteEmpName').textContent;
        const btn  = this;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Deleting...';

        fetch(`/admin/employees/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) throw new Error(data.message);
            const row = Array.from(document.getElementById('employeeTableBody').rows)
                             .find(r => r.dataset.id == id);
            if (row) row.remove();
            bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteEmployeeModal')).hide();
            showAlert('success', data.message || `Employee "${name}" deleted successfully.`);
        })
        .catch(err => showAlert('danger', err.message || 'Delete failed.'))
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-trash-fill me-1"></i> Delete';
        });
    });

    // ── EDIT MODAL: live left-panel sync ──
    function syncEditPanel() {
        const fn = document.getElementById('editEmpFirstname').value.trim();
        const ln = document.getElementById('editEmpLastname').value.trim();
        document.getElementById('editEmpNameDisplay').textContent        = [fn, ln].filter(Boolean).join(' ') || '—';
        document.getElementById('editEmpDesignationDisplay').textContent = document.getElementById('editEmpDesignation').options[document.getElementById('editEmpDesignation').selectedIndex]?.text || '—';
    }

    ['editEmpFirstname', 'editEmpLastname'].forEach(id => {
        document.getElementById(id).addEventListener('input', syncEditPanel);
    });
    document.getElementById('editEmpDesignation').addEventListener('change', syncEditPanel);
    document.getElementById('editEmployeeModal').addEventListener('shown.bs.modal', syncEditPanel);

    document.getElementById('editEmpPhotoInput').addEventListener('change', function () {
        if (!this.files[0]) return;
        const reader = new FileReader();
        reader.onload = e => document.getElementById('editEmpPhotoPreview').src = e.target.result;
        reader.readAsDataURL(this.files[0]);
    });

    // ── LIVE SEARCH ──
    document.getElementById('empSearch').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#employeeTableBody tr[data-id]').forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(q) ? '' : 'none';
        });
    });

    // ── ADD MODAL: live left-panel sync ──
    function syncAddPanel() {
        const fn = document.querySelector('#addEmployeeForm [name="first_name"]').value.trim();
        const ln = document.querySelector('#addEmployeeForm [name="last_name"]').value.trim();
        document.getElementById('addEmpNameDisplay').textContent = [fn, ln].filter(Boolean).join(' ') || '—';
        const sel = document.querySelector('#addEmployeeForm [name="designation_id"]');
        document.getElementById('addEmpDesignationDisplay').textContent = sel.options[sel.selectedIndex]?.text || '—';
    }

    document.querySelector('#addEmployeeForm [name="first_name"]').addEventListener('input', syncAddPanel);
    document.querySelector('#addEmployeeForm [name="last_name"]').addEventListener('input', syncAddPanel);
    document.querySelector('#addEmployeeForm [name="designation_id"]').addEventListener('change', syncAddPanel);
</script>
@endpush

@endsection
