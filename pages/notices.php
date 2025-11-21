<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-bullhorn me-2"></i>Notices & Announcements</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-filter me-1"></i>Filter
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-bell me-1"></i>Subscribe
            </button>
        </div>
    </div>
</div>

<!-- Notice Categories -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-danger">5</h3>
                <p class="mb-0">Urgent</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-primary">12</h3>
                <p class="mb-0">Academic</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-success">8</h3>
                <p class="mb-0">Events</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-info">15</h3>
                <p class="mb-0">General</p>
            </div>
        </div>
    </div>
</div>

<!-- Filter Tabs -->
<ul class="nav nav-tabs mb-4" id="noticeTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="all-notices-tab" data-bs-toggle="tab" data-bs-target="#all-notices" type="button">
            All Notices
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="urgent-tab" data-bs-toggle="tab" data-bs-target="#urgent" type="button">
            Urgent <span class="badge bg-danger ms-1">5</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="academic-tab" data-bs-toggle="tab" data-bs-target="#academic" type="button">
            Academic <span class="badge bg-primary ms-1">12</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="events-tab" data-bs-toggle="tab" data-bs-target="#events" type="button">
            Events <span class="badge bg-success ms-1">8</span>
        </button>
    </li>
</ul>

<div class="tab-content" id="noticeTabContent">
    <!-- All Notices Tab -->
    <div class="tab-pane fade show active" id="all-notices" role="tabpanel">
        <div class="row">
            <div class="col-lg-8">
                <!-- Urgent Notice -->
                <div class="card border-danger mb-4">
                    <div class="card-header bg-danger text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>URGENT: Exam Schedule Released</h5>
                            <span class="badge bg-light text-danger">New</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Class test for semester 5 will commence from August 11th, 2025. All students are required to download their hall tickets from the student portal by August 8th.</p>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <small class="text-muted">Published by:</small>
                                <p class="mb-0">Examination Department</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Date:</small>
                                <p class="mb-0">July 20, 2025</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-danger btn-sm hall-ticket-btn">
                                <i class="fas fa-download me-1"></i>Download Hall Ticket
                            </button>
                            <button class="btn btn-outline-secondary btn-sm share-btn">
                                <i class="fas fa-share me-1"></i>Share
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Academic Notice -->
                <div class="card border-primary mb-4">
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>Library Timing Update</h5>
                            <span class="badge bg-light text-primary">Academic</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="card-text">During the examination period, the library will remain open from 8:00 AM to 5:00 PM on all working days including Saturdays.</p>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <small class="text-muted">Published by:</small>
                                <p class="mb-0">Library Department</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Date:</small>
                                <p class="mb-0">July 29, 2025</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary btn-sm view-details-btn">
                                <i class="fas fa-eye me-1"></i>View Details
                            </button>
                            <button class="btn btn-outline-secondary btn-sm save-btn">
                                <i class="fas fa-bookmark me-1"></i>Save
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Event Notice -->
                <div class="card border-success mb-4">
                    <div class="card-header bg-success text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Annual Tech Fest 2026</h5>
                            <span class="badge bg-light text-success">Event</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Registration is now open for the Annual Tech Fest 2026. Students can participate in various competitions including coding, robotics, and project exhibitions.</p>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <small class="text-muted">Event Date:</small>
                                <p class="mb-0">February 15-17, 2026</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Registration Deadline:</small>
                                <p class="mb-0">February 28, 2026</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-success btn-sm register-btn" data-bs-toggle="modal" data-bs-target="#registrationModal">
                                <i class="fas fa-user-plus me-1"></i>Register Now
                            </button>
                            <button class="btn btn-outline-secondary btn-sm share-btn">
                                <i class="fas fa-share me-1"></i>Share
                            </button>
                        </div>
                    </div>
                </div>




            </div>

            <div class="col-lg-4">


                <!-- Notice Categories -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-tags me-2"></i>Notice Categories
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0">
                                <span><i class="fas fa-exclamation-triangle text-danger me-2"></i>Urgent</span>
                                <span class="badge bg-danger">5</span>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0">
                                <span><i class="fas fa-graduation-cap text-primary me-2"></i>Academic</span>
                                <span class="badge bg-primary">12</span>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0">
                                <span><i class="fas fa-calendar-alt text-success me-2"></i>Events</span>
                                <span class="badge bg-success">8</span>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0">
                                <span><i class="fas fa-briefcase text-warning me-2"></i>Placement</span>
                                <span class="badge bg-warning">3</span>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0">
                                <span><i class="fas fa-info-circle text-secondary me-2"></i>General</span>
                                <span class="badge bg-secondary">15</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Notification Settings -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-cog me-2"></i>Notification Settings
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                            <label class="form-check-label" for="emailNotifications">
                                Email Notifications
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="smsNotifications">
                            <label class="form-check-label" for="smsNotifications">
                                SMS Notifications
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="urgentOnly">
                            <label class="form-check-label" for="urgentOnly">
                                Urgent Notices Only
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="placementNotifications" checked>
                            <label class="form-check-label" for="placementNotifications">
                                Placement Notifications
                            </label>
                        </div>
                        <button class="btn btn-primary btn-sm save-settings-btn">Save Settings</button>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-clock me-2"></i>Recent Activity
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-eye text-primary me-2"></i>
                                    <div class="flex-grow-1">
                                        <small>Viewed "Exam Schedule"</small>
                                        <br><small class="text-muted">2 hours ago</small>
                                    </div>
                                </div>
                            </div>
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-download text-success me-2"></i>
                                    <div class="flex-grow-1">
                                        <small>Downloaded hall ticket</small>
                                        <br><small class="text-muted">1 day ago</small>
                                    </div>
                                </div>
                            </div>
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-bookmark text-warning me-2"></i>
                                    <div class="flex-grow-1">
                                        <small>Saved "Tech Fest 2025"</small>
                                        <br><small class="text-muted">2 days ago</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Other tabs content would be similar with filtered notices -->
    <div class="tab-pane fade" id="urgent" role="tabpanel">
        <div class="alert alert-danger" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Urgent notices require immediate attention!</strong>
        </div>
        <!-- Urgent notices only -->
    </div>

    <div class="tab-pane fade" id="academic" role="tabpanel">
        <!-- Academic notices only -->
    </div>

    <div class="tab-pane fade" id="events" role="tabpanel">
        <!-- Event notices only -->
    </div>
</div>
<
!-- Registration Modal -->
<div class="modal fade" id="registrationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Event Registration - Annual Tech Fest 2026</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="registrationForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="fullName" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student ID</label>
                            <input type="text" class="form-control" id="studentId" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Department</label>
                            <select class="form-select" id="department" required>
                                <option value="">Select Department</option>
                                <option value="it">Information Technology</option>
                                <option value="cs">Computer Science</option>
                                <option value="ece">Electronics & Communication</option>
                                <option value="me">Mechanical Engineering</option>
                                <option value="ce">Civil Engineering</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Year/Semester</label>
                            <select class="form-select" id="semester" required>
                                <option value="">Select Semester</option>
                                <option value="1">1st Semester</option>
                                <option value="2">2nd Semester</option>
                                <option value="3">3rd Semester</option>
                                <option value="4">4th Semester</option>
                                <option value="5">5th Semester</option>
                                <option value="6">6th Semester</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Event Category</label>
                        <select class="form-select" id="eventCategory" required>
                            <option value="">Select Category</option>
                            <option value="coding">Coding Competition</option>
                            <option value="robotics">Robotics</option>
                            <option value="project">Project Exhibition</option>
                            <option value="quiz">Technical Quiz</option>
                            <option value="presentation">Paper Presentation</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Team Members (if applicable)</label>
                        <textarea class="form-control" rows="3" id="teamMembers" placeholder="Enter team member names and IDs (one per line)"></textarea>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="termsCheck" required>
                        <label class="form-check-label" for="termsCheck">
                            I agree to the terms and conditions of the event
                        </label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="registerSubmitBtn">
                    <i class="fas fa-user-plus me-1"></i>Register
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Hall Ticket Download - Redirect to exams page
    const hallTicketButtons = document.querySelectorAll('.hall-ticket-btn');
    hallTicketButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Redirecting...';
            this.disabled = true;
            
            // Redirect to exams page after short delay
            setTimeout(() => {
                window.location.href = '?page=exams#hall-ticket-section';
            }, 1000);
        });
    });
    
    // Share buttons
    const shareButtons = document.querySelectorAll('.share-btn');
    shareButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Sharing...';
            this.disabled = true;
            
            // Simulate sharing process
            setTimeout(() => {
                // Reset button
                this.innerHTML = originalText;
                this.disabled = false;
                
                // Show success message
                showSuccessMessage('Send successfully');
            }, 1500);
        });
    });
    
    // View Details buttons
    const viewDetailsButtons = document.querySelectorAll('.view-details-btn');
    viewDetailsButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Loading...';
            this.disabled = true;
            
            // Simulate loading process
            setTimeout(() => {
                // Reset button
                this.innerHTML = originalText;
                this.disabled = false;
                
                // Show message
                showInfoMessage('Thats all from our side');
            }, 1200);
        });
    });
    
    // Save buttons
    const saveButtons = document.querySelectorAll('.save-btn');
    saveButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving...';
            this.disabled = true;
            
            // Simulate saving process
            setTimeout(() => {
                // Reset button
                this.innerHTML = originalText;
                this.disabled = false;
                
                // Show success message
                showSuccessMessage('Saved successfully');
            }, 1500);
        });
    });
    
    // Save Settings button
    const saveSettingsBtn = document.querySelector('.save-settings-btn');
    if (saveSettingsBtn) {
        saveSettingsBtn.addEventListener('click', function() {
            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving...';
            this.disabled = true;
            
            // Simulate saving process
            setTimeout(() => {
                // Reset button
                this.innerHTML = originalText;
                this.disabled = false;
                
                // Show success message
                showSuccessMessage('Saved successfully');
            }, 1800);
        });
    }
    
    // Registration form submission
    const registerSubmitBtn = document.getElementById('registerSubmitBtn');
    const registrationForm = document.getElementById('registrationForm');
    const registrationModal = document.getElementById('registrationModal');
    
    if (registerSubmitBtn) {
        registerSubmitBtn.addEventListener('click', function() {
            // Get form values for validation
            const fullName = document.getElementById('fullName').value;
            const studentId = document.getElementById('studentId').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const department = document.getElementById('department').value;
            const semester = document.getElementById('semester').value;
            const eventCategory = document.getElementById('eventCategory').value;
            const termsCheck = document.getElementById('termsCheck').checked;
            
            // Form validation
            if (!fullName.trim()) {
                alert('Please enter your full name.');
                return;
            }
            
            if (!studentId.trim()) {
                alert('Please enter your student ID.');
                return;
            }
            
            if (!email.trim()) {
                alert('Please enter your email address.');
                return;
            }
            
            if (!phone.trim()) {
                alert('Please enter your phone number.');
                return;
            }
            
            if (!department) {
                alert('Please select your department.');
                return;
            }
            
            if (!semester) {
                alert('Please select your semester.');
                return;
            }
            
            if (!eventCategory) {
                alert('Please select an event category.');
                return;
            }
            
            if (!termsCheck) {
                alert('Please agree to the terms and conditions.');
                return;
            }
            
            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Registering...';
            this.disabled = true;
            
            // Simulate registration process
            setTimeout(() => {
                // Reset button
                this.innerHTML = originalText;
                this.disabled = false;
                
                // Close modal
                const modal = bootstrap.Modal.getInstance(registrationModal);
                modal.hide();
                
                // Reset form
                registrationForm.reset();
                
                // Show success message
                showSuccessMessage('Registered successfully');
            }, 3000);
        });
    }
    
    // Function to show styled success message
    function showSuccessMessage(message) {
        // Create a styled alert div
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed';
        alertDiv.style.cssText = `
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border: none;
            border-radius: 8px;
        `;
        alertDiv.innerHTML = `
            <i class="fas fa-check-circle me-2"></i>
            <strong>Success!</strong> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        // Add to page
        document.body.appendChild(alertDiv);
        
        // Auto remove after 4 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 4000);
    }
    
    // Function to show styled info message
    function showInfoMessage(message) {
        // Create a styled alert div
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-info alert-dismissible fade show position-fixed';
        alertDiv.style.cssText = `
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border: none;
            border-radius: 8px;
        `;
        alertDiv.innerHTML = `
            <i class="fas fa-info-circle me-2"></i>
            <strong>Info:</strong> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        // Add to page
        document.body.appendChild(alertDiv);
        
        // Auto remove after 4 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 4000);
    }
});
</script>

<style>
.modal-content {
    border-radius: 12px;
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px 12px 0 0;
}

.form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.btn {
    transition: all 0.2s ease;
}

.btn:hover {
    transform: translateY(-1px);
}

.card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}
</style>