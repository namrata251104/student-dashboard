<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-user me-2"></i>Student Profile</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
            <i class="fas fa-edit me-1"></i>Edit Profile
        </button>
    </div>
</div>

<!-- Success Message Alert -->
<div id="successAlert" class="alert alert-success alert-dismissible fade" role="alert" style="display: none;">
    <i class="fas fa-check-circle me-2"></i>
    <strong>Success!</strong> Changes are successfully done.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>

<div class="row">
    <div class="col-lg-4">
        <!-- Profile Card -->
        <div class="card mb-4">
            <div class="card-body text-center">
                <img src="assets/images/my%20pic.jpg" alt="Profile Picture" class="profile-img mb-3">
                <h4 class="mb-1"><?php echo $student['name']; ?></h4>
                <p class="text-muted mb-1"><?php echo $student['id']; ?></p>
                <p class="text-muted mb-3"><?php echo $student['department']; ?></p>
            </div>
        </div>

        <!-- Academic Progress -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-line me-2"></i>Academic Progress
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Overall Progress</span>
                        <span>75%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Current Semester</span>
                        <span>85%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Attendance</span>
                        <span>92%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 92%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Personal Information -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-info-circle me-2"></i>Personal Information
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Full Name</label>
                        <p class="form-control-plaintext"><?php echo $student['name']; ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Student ID</label>
                        <p class="form-control-plaintext"><?php echo $student['id']; ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Department</label>
                        <p class="form-control-plaintext"><?php echo $student['department']; ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Current Semester</label>
                        <p class="form-control-plaintext"><?php echo $student['semester']; ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Academic Year</label>
                        <p class="form-control-plaintext"><?php echo $student['year']; ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Date of Birth</label>
                        <p class="form-control-plaintext"><?php echo $student['dob']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-address-book me-2"></i>Contact Information
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">College Email</label>
                        <p class="form-control-plaintext">
                            <i class="fas fa-envelope me-2 text-primary"></i>
                            <?php echo $student['email']; ?>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Phone Number</label>
                        <p class="form-control-plaintext">
                            <i class="fas fa-phone me-2 text-success"></i>
                            <?php echo $student['phone']; ?>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Personal Email</label>
                        <p class="form-control-plaintext">
                            <i class="fas fa-envelope me-2 text-secondary"></i>
                            <?php echo $student['personal_email']; ?>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Emergency Contact</label>
                        <p class="form-control-plaintext">
                            <i class="fas fa-phone-alt me-2 text-danger"></i>
                            <?php echo $student['emergency_contact']; ?>
                        </p>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Address</label>
                        <p class="form-control-plaintext">
                            <i class="fas fa-map-marker-alt me-2 text-info"></i>
                            <?php echo $student['address']; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Academic Details -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-graduation-cap me-2"></i>Academic Details
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="text-center p-3 border rounded">
                            <h4 class="text-primary mb-1">8.7</h4>
                            <p class="mb-0 small">Current CGPA</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-center p-3 border rounded">
                            <h4 class="text-success mb-1"><?php echo $student['credits_earned']; ?></h4>
                            <p class="mb-0 small">Credits Earned</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-center p-3 border rounded">
                            <h4 class="text-info mb-1">92%</h4>
                            <p class="mb-0 small">Attendance</p>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Admission Date</label>
                        <p class="form-control-plaintext"><?php echo $student['admission_date']; ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Expected Graduation</label>
                        <p class="form-control-plaintext"><?php echo $student['expected_graduation']; ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Class Teacher</label>
                        <p class="form-control-plaintext"><?php echo $student['class_teacher']; ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Academic Advisor</label>
                        <p class="form-control-plaintext"><?php echo $student['academic_advisor']; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editProfileForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" value="<?php echo $student['name']; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Personal Email</label>
                            <input type="email" class="form-control" value="<?php echo $student['personal_email']; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" value="<?php echo $student['phone']; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Emergency Contact</label>
                            <input type="tel" class="form-control" value="<?php echo $student['emergency_contact']; ?>">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" rows="3"><?php echo $student['address']; ?></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Profile Picture</label>
                            <input type="file" class="form-control" accept="image/*">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveChangesBtn">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const saveChangesBtn = document.getElementById('saveChangesBtn');
    const successAlert = document.getElementById('successAlert');
    const editProfileModal = document.getElementById('editProfileModal');
    
    saveChangesBtn.addEventListener('click', function() {
        // Close the modal
        const modal = bootstrap.Modal.getInstance(editProfileModal);
        modal.hide();
        
        // Show success message
        successAlert.style.display = 'block';
        successAlert.classList.add('show');
        
        // Auto-hide the alert after 5 seconds
        setTimeout(function() {
            successAlert.classList.remove('show');
            setTimeout(function() {
                successAlert.style.display = 'none';
            }, 150);
        }, 5000);
        
        // Scroll to top to ensure user sees the message
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});
</script>