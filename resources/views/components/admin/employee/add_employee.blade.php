<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-hidden="true">
@props(['departments' => collect(), 'designations' => collect()])
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <div class="modal-header border-0 text-white px-4 py-3" style="background:linear-gradient(135deg,#0ea5e9,#6366f1);">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-3 bg-white bg-opacity-25 d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                        <i class="bi bi-person-plus-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Add Employee</h6>
                        <div style="font-size:.72rem;opacity:.85;">Fill in the employee information</div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-0">
                <div class="row g-0">

                    {{-- LEFT: Profile Panel --}}
                    <div class="col-md-3 d-flex flex-column align-items-center py-5 px-3 text-center emp-profile-panel">
                        <div class="mb-3 position-relative" style="width:120px;height:120px;">
                            <div style="width:120px;height:120px;border-radius:50%;overflow:hidden;border:4px solid var(--bs-body-bg);box-shadow:0 4px 16px rgba(0,0,0,.12);">
                                <img id="addEmpPhotoPreview"
                                     src="https://ui-avatars.com/api/?name=New+Employee&size=120&background=6366f1&color=fff&rounded=true"
                                     alt="Photo" style="width:100%;height:100%;object-fit:cover;">
                            </div>
                            <label for="addEmpPhotoInput"
                                   class="position-absolute bottom-0 end-0 rounded-circle d-flex align-items-center justify-content-center"
                                   style="width:30px;height:30px;background:linear-gradient(135deg,#0ea5e9,#6366f1);cursor:pointer;border:2px solid var(--bs-body-bg);">
                                <i class="bi bi-camera-fill text-white" style="font-size:.7rem;"></i>
                            </label>
                            <input type="file" id="addEmpPhotoInput" accept="image/*" class="d-none">
                        </div>
                        <div class="fw-bold fs-6 mb-1" id="addEmpNameDisplay"></div>
                        <div class="text-muted small mb-4" id="addEmpDesignationDisplay"></div>
                        <div class="w-100 text-start px-2">
                            <div class="text-muted mb-2" style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;">Social Profile</div>
                            <div class="mb-2">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text emp-social-prefix px-2" style="width:34px;">
                                        <a id="addLinkFacebook" href="#" target="_blank" onclick="return false;" style="color:#1877f2;"><i class="bi bi-facebook"></i></a>
                                    </span>
                                    <input type="url" class="form-control form-control-sm" name="facebook_url" id="addEmpFacebook" placeholder="Facebook URL" form="addEmployeeForm"
                                           oninput="updateSocialLink('addLinkFacebook', this.value)">
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text emp-social-prefix px-2" style="width:34px;">
                                        <a id="addLinkTwitter" href="#" target="_blank" onclick="return false;" style="color:#1da1f2;"><i class="bi bi-twitter"></i></a>
                                    </span>
                                    <input type="url" class="form-control form-control-sm" name="twitter_url" id="addEmpTwitter" placeholder="Twitter URL" form="addEmployeeForm"
                                           oninput="updateSocialLink('addLinkTwitter', this.value)">
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text emp-social-prefix px-2" style="width:34px;">
                                        <a id="addLinkSkype" href="#" target="_blank" onclick="return false;" style="color:#00aff0;"><i class="bi bi-skype"></i></a>
                                    </span>
                                    <input type="url" class="form-control form-control-sm" name="skype_url" id="addEmpSkype" placeholder="Skype URL" form="addEmployeeForm"
                                           oninput="updateSocialLink('addLinkSkype', this.value)">
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text emp-social-prefix px-2" style="width:34px;">
                                        <a id="addLinkGoogle" href="#" target="_blank" onclick="return false;" style="color:#ea4335;"><i class="bi bi-google"></i></a>
                                    </span>
                                    <input type="url" class="form-control form-control-sm" name="gmail_url" id="addEmpGoogle" placeholder="Google URL" form="addEmployeeForm"
                                           oninput="updateSocialLink('addLinkGoogle', this.value)">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- RIGHT: Editable Fields --}}
                    <div class="col-md-9 p-4" style="max-height:75vh;overflow-y:auto;">
                        <form id="addEmployeeForm" novalidate enctype="multipart/form-data">
                            @csrf
                            <input type="file" name="profile_picture" id="addEmpPhotoFile" accept="image/*" class="d-none">
                            <div class="row g-3">

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Employee Code</label>
                                    <input type="text" class="form-control fw-semibold text-primary emp-code-field" name="employee_code" id="addEmpCode" readonly placeholder="Auto-generated">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="last_name" placeholder="Last name" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">First Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="first_name" id="addEmpFirstname" placeholder="First name" required
                                           oninput="updateNameDisplay()">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Middle Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="middle_name" placeholder="Middle name" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Nickname</label>
                                    <input type="text" class="form-control" name="nick_name" placeholder="Nickname">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Gender <span class="text-danger">*</span></label>
                                    <select class="form-select" name="gender" required>
                                        <option value="">Select</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Age <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="age" placeholder="Age" min="0" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Birth Date</label>
                                    <input type="date" class="form-control" name="birth_date">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Birth Place</label>
                                    <input type="text" class="form-control" name="birth_place" placeholder="Birth place">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Contact Number</label>
                                    <input type="text" class="form-control" name="contact_number" placeholder="09XXXXXXXXX">
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label fw-semibold small mb-1">Provincial Address <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="provincial_address" placeholder="Full address" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Zip Code <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="zip_code" placeholder="0000" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Email</label>
                                    <input type="email" class="form-control" name="email_address" placeholder="email@example.com">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Educational Attainment <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="educational_attainment" placeholder="e.g. College Graduate" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Course <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="course" placeholder="e.g. BSIT" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Department <span class="text-danger">*</span></label>
                                    <select class="form-select" name="department_id" required>
                                        <option value="">Select</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept->department_id }}">{{ $dept->department }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Designation <span class="text-danger">*</span></label>
                                    <select class="form-select" name="designation_id" id="addEmpDesignationSelect" required
                                            onchange="document.getElementById('addEmpDesignationDisplay').textContent = this.options[this.selectedIndex].text">
                                        <option value="">Select</option>
                                        @foreach($designations as $desig)
                                            <option value="{{ $desig->designation_id }}">{{ $desig->designation }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Employee Status <span class="text-danger">*</span></label>
                                    <select class="form-select" name="employee_status" required>
                                        <option value="Regular">Regular</option>
                                        <option value="Contractual">Contractual</option>
                                        <option value="Probationary">Probationary</option>
                                        <option value="Part-time">Part-time</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Hired Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="hired_date" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Regularization Date</label>
                                    <input type="date" class="form-control" name="regulation_date">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Resigned Date</label>
                                    <input type="date" class="form-control" name="resign_date">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Salary Rate (Daily) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="salary_rate_daily" placeholder="0.00" min="0" step="0.01" required>
                                </div>

                                <div class="col-12"><hr class="my-1"></div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">SSS Number</label>
                                    <input type="text" class="form-control" name="sss_number" placeholder="XX-XXXXXXX-X">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">PhilHealth Number</label>
                                    <input type="text" class="form-control" name="philhealth_number" placeholder="XX-XXXXXXXXX-X">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">TIN Number</label>
                                    <input type="text" class="form-control" name="tin_number" placeholder="XXX-XXX-XXX-XXX">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Pag-ibig Number</label>
                                    <input type="text" class="form-control" name="pag_ibig_number" placeholder="XXXX-XXXX-XXXX">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">ATM Number</label>
                                    <input type="text" class="form-control" name="atm_number" placeholder="XXXXXXXXXXXXXXXX">
                                </div>

                            </div>
                        </form>
                    </div>

                </div>
            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-2 gap-2">
                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn rounded-3 px-4 text-white fw-semibold" id="saveEmployeeBtn"
                        style="background:linear-gradient(135deg,#0ea5e9,#6366f1);">
                    <i class="bi bi-check-lg me-1"></i> Save
                </button>
            </div>

        </div>
    </div>
</div>

<script>
document.getElementById('addEmployeeModal').addEventListener('show.bs.modal', function () {
    fetch('{{ route("admin.employees.nextCode") }}')
        .then(r => r.json())
        .then(data => { document.getElementById('addEmpCode').value = data.code; });
});

function updateNameDisplay() {
    const first = document.querySelector('#addEmployeeForm [name="first_name"]').value;
    const last  = document.querySelector('#addEmployeeForm [name="last_name"]').value;
    document.getElementById('addEmpNameDisplay').textContent = (first + ' ' + last).trim();
}

document.querySelector('#addEmployeeForm [name="last_name"]').addEventListener('input', updateNameDisplay);

document.getElementById('addEmpPhotoInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => document.getElementById('addEmpPhotoPreview').src = e.target.result;
    reader.readAsDataURL(file);
    const dt = new DataTransfer();
    dt.items.add(file);
    document.getElementById('addEmpPhotoFile').files = dt.files;
});

function updateSocialLink(anchorId, value) {
    const a = document.getElementById(anchorId);
    if (value && value.trim()) { a.href = value.trim(); a.onclick = null; }
    else { a.href = '#'; a.onclick = () => false; }
}

document.getElementById('saveEmployeeBtn').addEventListener('click', function () {
    const form = document.getElementById('addEmployeeForm');
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return;
    }

    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';

    const formData = new FormData(form);

    fetch('{{ route("admin.employees.store") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('[name="_token"]').value,
            'Accept': 'application/json',
        },
        body: formData,
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('addEmployeeModal')).hide();
            if (window.showAlert) window.showAlert('success', data.message || 'Employee added successfully.');
            form.reset();
            form.classList.remove('was-validated');
            document.getElementById('addEmpNameDisplay').textContent = '';
            document.getElementById('addEmpDesignationDisplay').textContent = '';
            document.getElementById('addEmpPhotoPreview').src =
                'https://ui-avatars.com/api/?name=New+Employee&size=120&background=6366f1&color=fff&rounded=true';
            setTimeout(() => location.reload(), 1000);
        } else {
            throw new Error(data.message ?? 'Something went wrong.');
        }
    })
    .catch(error => {
        if (window.showAlert) window.showAlert('danger', error.message || 'Server error. Please try again.');
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-lg me-1"></i> Save';
    });
});
</script>
