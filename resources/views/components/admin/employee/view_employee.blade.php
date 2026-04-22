<div class="modal fade" id="viewEmployeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <div class="modal-header border-0 text-white px-4 py-3" style="background:linear-gradient(135deg,#0ea5e9,#6366f1);">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-3 bg-white bg-opacity-25 d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                        <i class="bi bi-person-lines-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Employee Details</h6>
                        <div style="font-size:.72rem;opacity:.85;">Read-only information</div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-0">
                <div class="row g-0">

                    {{-- LEFT: Profile Panel --}}
                    <div class="col-md-3 d-flex flex-column align-items-center py-5 px-3 text-center emp-profile-panel">
                        <div class="mb-3" style="width:120px;height:120px;border-radius:50%;overflow:hidden;border:4px solid var(--bs-body-bg);box-shadow:0 4px 16px rgba(0,0,0,.12);cursor:zoom-in;" onclick="openPhotoLightbox()" title="Click to enlarge">
                            <img id="viewEmpPhoto" src="" alt="Photo" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div class="fw-bold fs-6 mb-1" id="viewEmpFullname">—</div>
                        <div class="text-muted small mb-4" id="viewEmpDesignation">—</div>
                        <div class="w-100 text-start px-2">
                            <div class="mb-3">
                                <div class="text-muted" style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;">Email address</div>
                                <div class="small mt-1" id="viewEmpEmail">—</div>
                            </div>
                            <div class="mb-3">
                                <div class="text-muted" style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;">Phone</div>
                                <div class="small mt-1" id="viewEmpPhone">—</div>
                            </div>
                            <div>
                                <div class="text-muted mb-2" style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;">Social Profile</div>
                                <div class="d-flex gap-2">
                                    <a id="viewSocialFacebook" href="#" onclick="return false;" class="btn btn-sm btn-outline-secondary rounded-circle p-1 disabled" style="width:30px;height:30px;display:flex;align-items:center;justify-content:center;" title="Facebook">
                                        <i class="bi bi-facebook" style="font-size:.75rem;color:#1877f2;"></i>
                                    </a>
                                    <a id="viewSocialTwitter" href="#" onclick="return false;" class="btn btn-sm btn-outline-secondary rounded-circle p-1 disabled" style="width:30px;height:30px;display:flex;align-items:center;justify-content:center;" title="Twitter">
                                        <i class="bi bi-twitter" style="font-size:.75rem;color:#1da1f2;"></i>
                                    </a>
                                    <a id="viewSocialSkype" href="#" onclick="return false;" class="btn btn-sm btn-outline-secondary rounded-circle p-1 disabled" style="width:30px;height:30px;display:flex;align-items:center;justify-content:center;" title="Skype">
                                        <i class="bi bi-skype" style="font-size:.75rem;color:#00aff0;"></i>
                                    </a>
                                    <a id="viewSocialGoogle" href="#" onclick="return false;" class="btn btn-sm btn-outline-secondary rounded-circle p-1 disabled" style="width:30px;height:30px;display:flex;align-items:center;justify-content:center;" title="Google">
                                        <i class="bi bi-google" style="font-size:.75rem;color:#ea4335;"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- RIGHT: Read-only Fields --}}
                    <div class="col-md-9 p-4" style="max-height:75vh;overflow-y:auto;">
                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Employee Code</label>
                                <input type="text" class="form-control" id="viewEmpCode" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Last Name</label>
                                <input type="text" class="form-control" id="viewEmpLastname" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">First Name</label>
                                <input type="text" class="form-control" id="viewEmpFirstname" readonly>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Middle Name</label>
                                <input type="text" class="form-control" id="viewEmpMiddlename" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Nickname</label>
                                <input type="text" class="form-control" id="viewEmpNickname" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Gender</label>
                                <input type="text" class="form-control" id="viewEmpGender" readonly>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Birth Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="viewEmpDob" readonly>
                                    <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Birth Place</label>
                                <input type="text" class="form-control" id="viewEmpBirthplace" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Age</label>
                                <input type="text" class="form-control" id="viewEmpAge" readonly>
                            </div>

                            <div class="col-md-8">
                                <label class="form-label fw-semibold small mb-1">Provincial Address</label>
                                <input type="text" class="form-control" id="viewEmpAddress" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Zip Code</label>
                                <input type="text" class="form-control" id="viewEmpZip" readonly>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Education Attainment</label>
                                <input type="text" class="form-control" id="viewEmpEducation" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Course</label>
                                <input type="text" class="form-control" id="viewEmpCourse" readonly>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Department</label>
                                <input type="text" class="form-control" id="viewEmpDepartment" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Designation</label>
                                <input type="text" class="form-control" id="viewEmpDesignationField" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Employee Status</label>
                                <input type="text" class="form-control" id="viewEmpEmpStatus" readonly>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Hired Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="viewEmpDateJoined" readonly>
                                    <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Regularization Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="viewEmpRegulationDate" readonly>
                                    <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Resigned Date</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="viewEmpResignedDate" readonly>
                                    <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Salary Rate (Daily)</label>
                                <input type="text" class="form-control" id="viewEmpSalary" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Monthly Salary (30 days)</label>
                                <input type="text" class="form-control fw-semibold text-success" id="viewEmpMonthlySalary" readonly>
                            </div>

                            <div class="col-12"><hr class="my-1"></div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">SSS Number</label>
                                <input type="text" class="form-control" id="viewEmpSss" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">PhilHealth Number</label>
                                <input type="text" class="form-control" id="viewEmpPhilhealth" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">TIN Number</label>
                                <input type="text" class="form-control" id="viewEmpTin" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">Pag-ibig Number</label>
                                <input type="text" class="form-control" id="viewEmpPagibig" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small mb-1">ATM Number</label>
                                <input type="text" class="form-control" id="viewEmpAtm" readonly>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-2">
                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>

<script>
// Function to calculate and display monthly salary
function calculateMonthlySalary() {
    const dailySalaryInput = document.getElementById('viewEmpSalary');
    const monthlySalaryInput = document.getElementById('viewEmpMonthlySalary');
    
    const dailySalary = parseFloat(dailySalaryInput.value) || 0;
    const daysPerMonth = 30; // Full month calculation
    const monthlySalary = dailySalary * daysPerMonth;
    
    // Format as currency
    const formattedMonthlySalary = new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
        minimumFractionDigits: 2
    }).format(monthlySalary);
    
    monthlySalaryInput.value = formattedMonthlySalary;
}

// Function to update social media links in view modal
function updateViewSocialLinks(employee) {
    const socialLinks = [
        { id: 'viewSocialFacebook', url: employee.facebook_url, color: '#1877f2' },
        { id: 'viewSocialTwitter', url: employee.twitter_url, color: '#1da1f2' },
        { id: 'viewSocialSkype', url: employee.skype_url, color: '#00aff0' },
        { id: 'viewSocialGoogle', url: employee.gmail_url, color: '#ea4335' }
    ];

    socialLinks.forEach(link => {
        const element = document.getElementById(link.id);
        const icon = element.querySelector('i');
        
        if (link.url && link.url.trim()) {
            // Enable link
            element.href = link.url.trim();
            element.target = '_blank';
            element.onclick = null;
            element.classList.remove('disabled');
            element.style.opacity = '1';
            element.style.cursor = 'pointer';
            icon.style.color = link.color;
        } else {
            // Disable link
            element.href = '#';
            element.target = '';
            element.onclick = () => false;
            element.classList.add('disabled');
            element.style.opacity = '0.5';
            element.style.cursor = 'not-allowed';
            icon.style.color = '#6c757d';
        }
    });
}

// Auto-calculate when modal opens or daily salary is set
document.addEventListener('DOMContentLoaded', function() {
    // Calculate monthly salary whenever the view modal is shown
    const viewModal = document.getElementById('viewEmployeeModal');
    if (viewModal) {
        viewModal.addEventListener('shown.bs.modal', function() {
            calculateMonthlySalary();
        });
    }
});

// Also calculate when daily salary input changes (even though it's readonly)
const dailySalaryInput = document.getElementById('viewEmpSalary');
if (dailySalaryInput) {
    // Use MutationObserver to watch for value changes
    const observer = new MutationObserver(function() {
        calculateMonthlySalary();
    });
    observer.observe(dailySalaryInput, { attributes: true, attributeFilter: ['value'] });
    
    // Also listen for input events
    dailySalaryInput.addEventListener('input', calculateMonthlySalary);
}

function openPhotoLightbox() {
    const src = document.getElementById('viewEmpPhoto').src;
    let overlay = document.getElementById('photoLightboxOverlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.id = 'photoLightboxOverlay';
        overlay.style.cssText = 'position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.85);display:flex;align-items:center;justify-content:center;cursor:zoom-out;';
        overlay.innerHTML = '<img id="photoLightboxImg" style="max-width:90vw;max-height:90vh;border-radius:12px;box-shadow:0 8px 40px rgba(0,0,0,.6);object-fit:contain;">';
        overlay.addEventListener('click', () => overlay.remove());
        document.body.appendChild(overlay);
    }
    document.getElementById('photoLightboxImg').src = src;
    overlay.style.display = 'flex';
}
</script>