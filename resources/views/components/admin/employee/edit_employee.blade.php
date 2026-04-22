<div class="modal fade" id="editEmployeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <div class="modal-header border-0 text-white px-4 py-3" style="background:linear-gradient(135deg,#f59e0b,#ef4444);">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-3 bg-white bg-opacity-25 d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                        <i class="bi bi-pencil-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Edit Employee</h6>
                        <div style="font-size:.72rem;opacity:.85;">Update employee information</div>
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
                                <img id="editEmpPhotoPreview" src="" alt="Photo" style="width:100%;height:100%;object-fit:cover;">
                            </div>
                            <label for="editEmpPhotoInput"
                                   class="position-absolute bottom-0 end-0 rounded-circle d-flex align-items-center justify-content-center"
                                   style="width:30px;height:30px;background:linear-gradient(135deg,#f59e0b,#ef4444);cursor:pointer;border:2px solid var(--bs-body-bg);">
                                <i class="bi bi-camera-fill text-white" style="font-size:.7rem;"></i>
                            </label>
                            <input type="file" id="editEmpPhotoInput" accept="image/*" class="d-none">
                        </div>
                        <div class="fw-bold fs-6 mb-1" id="editEmpNameDisplay">—</div>
                        <div class="text-muted small mb-4" id="editEmpDesignationDisplay">—</div>
                        <div class="w-100 text-start px-2">
                            <div class="text-muted mb-2" style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;">Social Profile</div>
                            <div class="mb-2">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text emp-social-prefix px-2" style="width:34px;">
                                        <a id="editLinkFacebook" href="#" target="_blank" onclick="return false;" style="color:#1877f2;"><i class="bi bi-facebook"></i></a>
                                    </span>
                                    <input type="url" class="form-control form-control-sm" name="facebook_url" id="editEmpFacebook" placeholder="Facebook URL" form="editEmployeeForm"
                                           oninput="updateSocialLink('editLinkFacebook', this.value)">
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text emp-social-prefix px-2" style="width:34px;">
                                        <a id="editLinkTwitter" href="#" target="_blank" onclick="return false;" style="color:#1da1f2;"><i class="bi bi-twitter"></i></a>
                                    </span>
                                    <input type="url" class="form-control form-control-sm" name="twitter_url" id="editEmpTwitter" placeholder="Twitter URL" form="editEmployeeForm"
                                           oninput="updateSocialLink('editLinkTwitter', this.value)">
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text emp-social-prefix px-2" style="width:34px;">
                                        <a id="editLinkSkype" href="#" target="_blank" onclick="return false;" style="color:#00aff0;"><i class="bi bi-skype"></i></a>
                                    </span>
                                    <input type="url" class="form-control form-control-sm" name="skype_url" id="editEmpSkype" placeholder="Skype URL" form="editEmployeeForm"
                                           oninput="updateSocialLink('editLinkSkype', this.value)">
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text emp-social-prefix px-2" style="width:34px;">
                                        <a id="editLinkGoogle" href="#" target="_blank" onclick="return false;" style="color:#ea4335;"><i class="bi bi-google"></i></a>
                                    </span>
                                    <input type="url" class="form-control form-control-sm" name="gmail_url" id="editEmpGoogle" placeholder="Google URL" form="editEmployeeForm"
                                           oninput="updateSocialLink('editLinkGoogle', this.value)">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- RIGHT: Editable Fields --}}
                    <div class="col-md-9 p-4" style="max-height:75vh;overflow-y:auto;">
                        <form id="editEmployeeForm" novalidate enctype="multipart/form-data">
                            <input type="hidden" id="editEmpRow">
                            <input type="file" name="profile_picture" id="editEmpPhotoFile" accept="image/*" class="d-none">
                            <div class="row g-3">

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Employee Code</label>
                                    <input type="text" class="form-control fw-semibold text-primary emp-code-field" id="editEmpCode" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="editEmpLastname" placeholder="Last name" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">First Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="editEmpFirstname" placeholder="First name" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Middle Name</label>
                                    <input type="text" class="form-control" id="editEmpMiddlename" placeholder="Middle name">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Nickname</label>
                                    <input type="text" class="form-control" id="editEmpNickname" placeholder="Nickname">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Gender</label>
                                    <select class="form-select" id="editEmpGender">
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Birth Date</label>
                                    <input type="date" class="form-control" id="editEmpDob" placeholder="yyyy-mm-dd">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Birth Place</label>
                                    <input type="text" class="form-control" id="editEmpBirthplace" placeholder="Birth place">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Age</label>
                                    <input type="number" class="form-control" id="editEmpAge" placeholder="Age" min="0">
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label fw-semibold small mb-1">Provincial Address</label>
                                    <input type="text" class="form-control" id="editEmpAddress" placeholder="Full address">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Zip Code</label>
                                    <input type="text" class="form-control" id="editEmpZip" placeholder="0000">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Contact Number</label>
                                    <input type="text" class="form-control" id="editEmpContact" placeholder="09XXXXXXXXX">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Email</label>
                                    <input type="email" class="form-control" id="editEmpEmail" placeholder="email@example.com">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Education Attainment</label>
                                    <input type="text" class="form-control" id="editEmpEducation" placeholder="e.g. College Graduate">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Course</label>
                                    <input type="text" class="form-control" id="editEmpCourse" placeholder="e.g. BSIT">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Department</label>
                                    <select class="form-select" id="editEmpDepartment">
                                        <option value="">Select</option>
                                        @foreach(\App\Models\Department::all() as $dept)
                                            <option value="{{ $dept->department_id }}">{{ $dept->department }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Designation</label>
                                    <select class="form-select" id="editEmpDesignation">
                                        <option value="">Select</option>
                                        @foreach(\App\Models\Designation::all() as $desig)
                                            <option value="{{ $desig->designation_id }}">{{ $desig->designation }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Employee Status</label>
                                    <select class="form-select" id="editEmpEmpStatus">
                                        <option value="Regular">Regular</option>
                                        <option value="Contractual">Contractual</option>
                                        <option value="Probationary">Probationary</option>
                                        <option value="Part-time">Part-time</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Hired Date</label>
                                    <input type="date" class="form-control" id="editEmpDateJoined">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Regularization Date</label>
                                    <input type="date" class="form-control" id="editEmpRegulationDate">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Resigned Date</label>
                                    <input type="date" class="form-control" id="editEmpResignedDate">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Salary Rate (Daily)</label>
                                    <input type="number" class="form-control" id="editEmpSalary" placeholder="0.00" min="0" step="0.01">
                                </div>

                                <div class="col-12"><hr class="my-1"></div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">SSS Number</label>
                                    <input type="text" class="form-control" id="editEmpSss" placeholder="XX-XXXXXXX-X">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">PhilHealth Number</label>
                                    <input type="text" class="form-control" id="editEmpPhilhealth" placeholder="XX-XXXXXXXXX-X">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">TIN Number</label>
                                    <input type="text" class="form-control" id="editEmpTin" placeholder="XXX-XXX-XXX-XXX">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">Pag-ibig Number</label>
                                    <input type="text" class="form-control" id="editEmpPagibig" placeholder="XXXX-XXXX-XXXX">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small mb-1">ATM Number</label>
                                    <input type="text" class="form-control" id="editEmpAtm" placeholder="XXXXXXXXXXXXXXXX">
                                </div>

                            </div>
                        </form>
                    </div>

                </div>
            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-2 gap-2">
                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn rounded-3 px-4 text-white fw-semibold" id="updateEmployeeBtn"
                        style="background:linear-gradient(135deg,#f59e0b,#ef4444);">
                    <i class="bi bi-check-lg me-1"></i> Update
                </button>
            </div>

        </div>
    </div>
</div>

<script>
document.getElementById('editEmpPhotoInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => document.getElementById('editEmpPhotoPreview').src = e.target.result;
    reader.readAsDataURL(file);
    const dt = new DataTransfer();
    dt.items.add(file);
    document.getElementById('editEmpPhotoFile').files = dt.files;
});

function updateSocialLink(anchorId, value) {
    const a = document.getElementById(anchorId);
    if (value && value.trim()) { a.href = value.trim(); a.onclick = null; }
    else { a.href = '#'; a.onclick = () => false; }
}

document.getElementById('updateEmployeeBtn').addEventListener('click', function () {
    const id  = document.getElementById('editEmpRow').value;
    const btn = this;

    const form = document.getElementById('editEmployeeForm');
    const fd   = new FormData();

    const fields = {
        first_name:             document.getElementById('editEmpFirstname').value.trim(),
        last_name:              document.getElementById('editEmpLastname').value.trim(),
        middle_name:            document.getElementById('editEmpMiddlename').value.trim(),
        nick_name:              document.getElementById('editEmpNickname').value.trim(),
        gender:                 document.getElementById('editEmpGender').value,
        age:                    document.getElementById('editEmpAge').value,
        birth_date:             document.getElementById('editEmpDob').value,
        birth_place:            document.getElementById('editEmpBirthplace').value.trim(),
        provincial_address:     document.getElementById('editEmpAddress').value.trim(),
        zip_code:               document.getElementById('editEmpZip').value.trim(),
        contact_number:         document.getElementById('editEmpContact').value.trim(),
        email_address:          document.getElementById('editEmpEmail').value.trim(),
        educational_attainment: document.getElementById('editEmpEducation').value.trim(),
        course:                 document.getElementById('editEmpCourse').value.trim(),
        department_id:          document.getElementById('editEmpDepartment').value,
        designation_id:         document.getElementById('editEmpDesignation').value,
        employee_status:        document.getElementById('editEmpEmpStatus').value,
        hired_date:             document.getElementById('editEmpDateJoined').value,
        regulation_date:        document.getElementById('editEmpRegulationDate').value,
        resign_date:            document.getElementById('editEmpResignedDate').value,
        salary_rate_daily:      document.getElementById('editEmpSalary').value,
        sss_number:             document.getElementById('editEmpSss').value.trim(),
        philhealth_number:      document.getElementById('editEmpPhilhealth').value.trim(),
        tin_number:             document.getElementById('editEmpTin').value.trim(),
        pag_ibig_number:        document.getElementById('editEmpPagibig').value.trim(),
        atm_number:             document.getElementById('editEmpAtm').value.trim(),
        facebook_url:           document.getElementById('editEmpFacebook').value.trim(),
        twitter_url:            document.getElementById('editEmpTwitter').value.trim(),
        skype_url:              document.getElementById('editEmpSkype').value.trim(),
        gmail_url:              document.getElementById('editEmpGoogle').value.trim(),
    };

    for (const [k, v] of Object.entries(fields)) fd.append(k, v);

    const photoFile = document.getElementById('editEmpPhotoFile').files[0];
    if (photoFile) fd.append('profile_picture', photoFile);

    if (!fields.first_name || !fields.last_name) {
        if (window.showAlert) {
            window.showAlert('warning', 'Please fill in all required fields.');
        }
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Updating...';

    fetch(`/admin/employees/${id}/update`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: fd,
    })
    .then(r => {
        return r.text().then(text => {
            try {
                return JSON.parse(text);
            } catch (e) {
                throw new Error('Server returned invalid JSON: ' + text.substring(0, 200));
            }
        });
    })
    .then(data => {
        if (!data.success) throw new Error(data.message);
        bootstrap.Modal.getInstance(document.getElementById('editEmployeeModal')).hide();
        showAlert('success', data.message || 'Employee updated successfully.');
        setTimeout(() => location.reload(), 1000);
    })
    .catch(err => {
        showAlert('danger', err.message || 'Failed to update employee. Please try again.');
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-lg me-1"></i> Update';
    });
});
</script>