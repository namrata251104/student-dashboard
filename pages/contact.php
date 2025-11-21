<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-phone me-2"></i>Contact & Helpdesk</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#submitComplaintModal" id="headerComplaintBtn">
                <i class="fas fa-exclamation-circle me-1"></i>Submit Complaint
            </button>
            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#feedbackModal" id="headerFeedbackBtn">
                <i class="fas fa-comment me-1"></i>Feedback
            </button>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">

        <!-- Faculty Contacts -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chalkboard-teacher me-2"></i>Faculty Contacts
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <img src="https://via.placeholder.com/60" alt="Faculty" class="rounded-circle me-3">
                                    <div>
                                        <h6 class="mb-1">Gayatri V</h6>
                                        <p class="mb-0 text-muted">Class Teacher</p>
                                    </div>
                                </div>
                                <p class="small mb-2"><i class="fas fa-envelope me-2"></i>gayatri.v@siwscollege.edu.in</p>
                                <p class="small mb-2"><i class="fas fa-phone me-2"></i>7021020544</p>
                                <p class="small mb-3"><i class="fas fa-clock me-2"></i>Mon-Wed 2-4 PM</p>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-primary faculty-email-btn" data-email="gayatri.v@siwscollege.edu.in" data-name="Gayatri V">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary faculty-calendar-btn" data-name="Gayatri V" data-hours="Mon-Wed 2-4 PM">
                                        <i class="fas fa-calendar"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <img src="https://via.placeholder.com/60" alt="Faculty" class="rounded-circle me-3">
                                    <div>
                                        <h6 class="mb-1">Rani Santa</h6>
                                        <p class="mb-0 text-muted">HOD - Information Technology</p>
                                    </div>
                                </div>
                                <p class="small mb-2"><i class="fas fa-envelope me-2"></i>rani.santa@siwscollege.edu.in</p>
                                <p class="small mb-2"><i class="fas fa-phone me-2"></i>8080897599</p>
                                <p class="small mb-3"><i class="fas fa-clock me-2"></i>Tue-Thu 10-12 PM</p>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-primary faculty-email-btn" data-email="rani.santa@siwscollege.edu.in" data-name="Rani Santa">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary faculty-calendar-btn" data-name="Rani Santa" data-hours="Tue-Thu 10-12 PM">
                                        <i class="fas fa-calendar"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Complaints -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-ticket-alt me-2"></i>My Complaints & Feedback
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Ticket ID</th>
                                <th>Subject</th>
                                <th>Category</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#TKT001</td>
                                <td>WiFi connectivity issue in lab 201</td>
                                <td><span class="badge bg-info">Technical</span></td>
                                <td>July 25, 2025</td>
                                <td><span class="badge bg-warning">In Progress</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary complaint-view-btn" data-ticket="TKT001" data-subject="WiFi connectivity issue in lab 201">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>#TKT002</td>
                                <td>Library book not available</td>
                                <td><span class="badge bg-primary">Academic</span></td>
                                <td>July 20, 2025</td>
                                <td><span class="badge bg-success">Resolved</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-success complaint-check-btn" data-ticket="TKT002" data-subject="Library book not available">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Quick Contact -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-phone-alt me-2"></i>Quick Contact
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-primary call-office-btn">
                        <i class="fas fa-phone me-2"></i>Call Main Office
                    </button>
                    <button class="btn btn-success whatsapp-support-btn">
                        <i class="fab fa-whatsapp me-2"></i>WhatsApp Support
                    </button>
                    <button class="btn btn-info email-support-btn">
                        <i class="fas fa-envelope me-2"></i>Email Support
                    </button>
                    <button class="btn btn-warning live-chat-btn">
                        <i class="fas fa-comments me-2"></i>Live Chat
                    </button>
                </div>
            </div>
        </div>

        <!-- Office Hours -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-clock me-2"></i>Office Hours
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between px-0">
                        <span>Monday - Friday</span>
                        <span class="fw-bold">9:00 AM - 5:00 PM</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0">
                        <span>Saturday</span>
                        <span class="fw-bold">9:00 AM - 1:00 PM</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0">
                        <span>Sunday</span>
                        <span class="text-muted">Closed</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between px-0">
                        <span>Emergency</span>
                        <span class="text-success fw-bold">24/7</span>
                    </div>
                </div>
            </div>
        </div>



        <!-- Location -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-map-marker-alt me-2"></i>Location
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>College Address:</strong>
                    <p class="mb-2">S.I.W.S. College, Plot No. 337, Sewree Wadala Estate, Major R. Parameshwaran Marg, Mumbai – 400 031</p>
                    <p class="mb-2"><strong>Contact:</strong> 022 2418 0390</p>
                    <p class="mb-2"><strong>Email:</strong> siws@siwscollege.edu.in</p>
                </div>
                <div class="mb-3">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3024.123456789!2d-74.0059413!3d40.7127837!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDDCsDQyJzQ2LjAiTiA3NMKwMDAnMjEuNCJX!5e0!3m2!1sen!2sus!4v1234567890" width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
                <button class="btn btn-outline-primary btn-sm get-directions-btn">
                    <i class="fas fa-directions me-1"></i>Get Directions
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Submit Complaint Modal -->
<div class="modal fade" id="submitComplaintModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Submit Complaint</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="complaintForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" required>
                                <option value="">Select Category</option>
                                <option value="academic">Academic</option>
                                <option value="technical">Technical</option>
                                <option value="hostel">Hostel</option>
                                <option value="library">Library</option>
                                <option value="transport">Transport</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Priority</label>
                            <select class="form-select" required>
                                <option value="">Select Priority</option>
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" class="form-control" placeholder="Brief description of the issue" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" rows="4" placeholder="Detailed description of your complaint..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Attachment (Optional)</label>
                        <input type="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Preference</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="contactPreference" id="emailContact" value="email" checked>
                            <label class="form-check-label" for="emailContact">Email</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="contactPreference" id="phoneContact" value="phone">
                            <label class="form-check-label" for="phoneContact">Phone</label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="submitComplaintBtn">Submit Complaint</button>
            </div>
        </div>
    </div>
</div>

<!-- Feedback Modal -->
<div class="modal fade" id="feedbackModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Submit Feedback</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="feedbackForm">
                    <div class="mb-3">
                        <label class="form-label">Feedback Type</label>
                        <select class="form-select" required>
                            <option value="">Select Type</option>
                            <option value="suggestion">Suggestion</option>
                            <option value="appreciation">Appreciation</option>
                            <option value="improvement">Improvement</option>
                            <option value="general">General</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <div class="rating">
                            <i class="fas fa-star" data-rating="1"></i>
                            <i class="fas fa-star" data-rating="2"></i>
                            <i class="fas fa-star" data-rating="3"></i>
                            <i class="fas fa-star" data-rating="4"></i>
                            <i class="fas fa-star" data-rating="5"></i>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Your Feedback</label>
                        <textarea class="form-control" rows="4" placeholder="Share your thoughts..." required></textarea>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="anonymousFeedback">
                        <label class="form-check-label" for="anonymousFeedback">
                            Submit anonymously
                        </label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="submitFeedbackBtn">Submit Feedback</button>
            </div>
        </div>
    </div>
</div>

<style>
.rating i {
    font-size: 1.5rem;
    color: #ddd;
    cursor: pointer;
    margin-right: 5px;
}

.rating i:hover,
.rating i.active {
    color: #ffc107;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Faculty Email Buttons
    const facultyEmailButtons = document.querySelectorAll('.faculty-email-btn');
    facultyEmailButtons.forEach(button => {
        button.addEventListener('click', function() {
            const email = this.getAttribute('data-email');
            const name = this.getAttribute('data-name');
            
            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            this.disabled = true;
            
            setTimeout(() => {
                // Reset button
                this.innerHTML = originalText;
                this.disabled = false;
                
                // Show email compose message
                showSuccessMessage(`Opening email composer for ${name} (${email})`);
            }, 1500);
        });
    });
    
    // Faculty Calendar Buttons
    const facultyCalendarButtons = document.querySelectorAll('.faculty-calendar-btn');
    facultyCalendarButtons.forEach(button => {
        button.addEventListene