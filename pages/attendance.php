<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-calendar-check me-2"></i>Attendance Tracker</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#leaveRequestModal">
                <i class="fas fa-paper-plane me-1"></i>Request Leave
            </button>
        </div>
    </div>
</div>

<!-- Attendance Overview -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-success" id="overall-attendance">83%</h3>
                <p class="mb-0">Overall Attendance</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-primary" id="classes-attended">275</h3>
                <p class="mb-0">Classes Attended</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-warning" id="classes-missed">55</h3>
                <p class="mb-0">Classes Missed</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-info" id="total-classes">330</h3>
                <p class="mb-0">Total Classes</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Subject-wise Attendance -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-bar me-2"></i>Subject-wise Attendance
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Total Classes</th>
                                <th>Attended</th>
                                <th>Missed</th>
                                <th>Percentage</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <span class="badge bg-primary">Software Project Management</span>
                                </td>
                                <td>30</td>
                                <td>28</td>
                                <td>2</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                            <div class="progress-bar bg-success" style="width: 93%"></div>
                                        </div>
                                        <span class="text-success fw-bold">93%</span>
                                    </div>
                                </td>
                                <td><span class="badge bg-success">Good</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="badge bg-success">Distributed System</span>
                                </td>
                                <td>30</td>
                                <td>25</td>
                                <td>5</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                            <div class="progress-bar bg-warning" style="width: 83%"></div>
                                        </div>
                                        <span class="text-warning fw-bold">83%</span>
                                    </div>
                                </td>
                                <td><span class="badge bg-warning">Average</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="badge bg-info">Information System Security</span>
                                </td>
                                <td>30</td>
                                <td>27</td>
                                <td>3</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                            <div class="progress-bar bg-success" style="width: 90%"></div>
                                        </div>
                                        <span class="text-success fw-bold">90%</span>
                                    </div>
                                </td>
                                <td><span class="badge bg-success">Good</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="badge bg-warning">Digital Image Processing</span>
                                </td>
                                <td>30</td>
                                <td>24</td>
                                <td>6</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                            <div class="progress-bar bg-warning" style="width: 80%"></div>
                                        </div>
                                        <span class="text-warning fw-bold">80%</span>
                                    </div>
                                </td>
                                <td><span class="badge bg-warning">Average</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="badge bg-secondary">Indian Nyaya on Western Dialect</span>
                                </td>
                                <td>30</td>
                                <td>26</td>
                                <td>4</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                            <div class="progress-bar bg-warning" style="width: 87%"></div>
                                        </div>
                                        <span class="text-warning fw-bold">87%</span>
                                    </div>
                                </td>
                                <td><span class="badge bg-warning">Average</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="badge bg-dark">Major Practical</span>
                                </td>
                                <td>30</td>
                                <td>22</td>
                                <td>8</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                            <div class="progress-bar bg-danger" style="width: 73%"></div>
                                        </div>
                                        <span class="text-danger fw-bold">73%</span>
                                    </div>
                                </td>
                                <td><span class="badge bg-danger">Low</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="badge bg-purple" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed) !important;">Minor Practical - Ubuntu</span>
                                </td>
                                <td>30</td>
                                <td>25</td>
                                <td>5</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                            <div class="progress-bar bg-warning" style="width: 83%"></div>
                                        </div>
                                        <span class="text-warning fw-bold">83%</span>
                                    </div>
                                </td>
                                <td><span class="badge bg-warning">Average</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="badge bg-teal" style="background: linear-gradient(135deg, #14b8a6, #0d9488) !important;">Big Data Framework</span>
                                </td>
                                <td>30</td>
                                <td>26</td>
                                <td>4</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                            <div class="progress-bar bg-warning" style="width: 87%"></div>
                                        </div>
                                        <span class="text-warning fw-bold">87%</span>
                                    </div>
                                </td>
                                <td><span class="badge bg-warning">Average</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="badge bg-indigo" style="background: linear-gradient(135deg, #6366f1, #4f46e5) !important;">Elective Practical</span>
                                </td>
                                <td>30</td>
                                <td>24</td>
                                <td>6</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                            <div class="progress-bar bg-warning" style="width: 80%"></div>
                                        </div>
                                        <span class="text-warning fw-bold">80%</span>
                                    </div>
                                </td>
                                <td><span class="badge bg-warning">Average</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="badge bg-orange" style="background: linear-gradient(135deg, #f97316, #ea580c) !important;">Server Side Programming</span>
                                </td>
                                <td>30</td>
                                <td>23</td>
                                <td>7</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                            <div class="progress-bar bg-danger" style="width: 77%"></div>
                                        </div>
                                        <span class="text-danger fw-bold">77%</span>
                                    </div>
                                </td>
                                <td><span class="badge bg-danger">Low</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="badge bg-success">Field Project</span>
                                </td>
                                <td>30</td>
                                <td>28</td>
                                <td>2</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                            <div class="progress-bar bg-success" style="width: 93%"></div>
                                        </div>
                                        <span class="text-success fw-bold">93%</span>
                                    </div>
                                </td>
                                <td><span class="badge bg-success">Good</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Monthly Calendar View -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-calendar me-2"></i>July 2025 - Attendance Calendar</h5>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-secondary">&lt;</button>
                        <button class="btn btn-outline-secondary">&gt;</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="calendar">
                    <div class="calendar-grid">
                        <div class="calendar-day header">Sun</div>
                        <div class="calendar-day header">Mon</div>
                        <div class="calendar-day header">Tue</div>
                        <div class="calendar-day header">Wed</div>
                        <div class="calendar-day header">Thu</div>
                        <div class="calendar-day header">Fri</div>
                        <div class="calendar-day header">Sat</div>
                        
                        <div class="calendar-day"></div>
                        <div class="calendar-day"></div>
                        <div class="calendar-day present">1</div>
                        <div class="calendar-day present">2</div>
                        <div class="calendar-day present">3</div>
                        <div class="calendar-day present">4</div>
                        <div class="calendar-day">5</div>
                        
                        <div class="calendar-day">6</div>
                        <div class="calendar-day present">7</div>
                        <div class="calendar-day present">8</div>
                        <div class="calendar-day absent">9</div>
                        <div class="calendar-day present">10</div>
                        <div class="calendar-day present">11</div>
                        <div class="calendar-day">12</div>
                        
                        <div class="calendar-day">13</div>
                        <div class="calendar-day present">14</div>
                        <div class="calendar-day present">15</div>
                        <div class="calendar-day present">16</div>
                        <div class="calendar-day absent">17</div>
                        <div class="calendar-day present">18</div>
                        <div class="calendar-day">19</div>
                        
                        <div class="calendar-day">20</div>
                        <div class="calendar-day present">21</div>
                        <div class="calendar-day present">22</div>
                        <div class="calendar-day present">23</div>
                        <div class="calendar-day present">24</div>
                        <div class="calendar-day today">25</div>
                        <div class="calendar-day">26</div>
                        
                        <div class="calendar-day">27</div>
                        <div class="calendar-day present">28</div>
                        <div class="calendar-day present">29</div>
                        <div class="calendar-day present">30</div>
                        <div class="calendar-day present">31</div>
                        <div class="calendar-day"></div>
                        <div class="calendar-day"></div>
                    </div>
                    <div class="mt-3">
                        <div class="row text-center">
                            <div class="col-3">
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="bg-success rounded me-2" style="width: 15px; height: 15px;"></div>
                                    <small>Present</small>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="bg-danger rounded me-2" style="width: 15px; height: 15px;"></div>
                                    <small>Absent</small>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="bg-primary rounded me-2" style="width: 15px; height: 15px;"></div>
                                    <small>Today</small>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="bg-light border rounded me-2" style="width: 15px; height: 15px;"></div>
                                    <small>Holiday</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Attendance Alerts -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-exclamation-triangle me-2"></i>Attendance Alerts
            </div>
            <div class="card-body">
                <div class="alert alert-warning" role="alert">
                    <strong>Server Side Programming:</strong> Attendance is below 80%. Current: 77%
                </div>
                <div class="alert alert-danger" role="alert">
                    <strong>Major Practical:</strong> Attendance is critically low. Current: 73%
                </div>
                <div class="alert alert-info" role="alert">
                    <strong>Reminder:</strong> Minimum 75% attendance required for exam eligibility
                </div>
            </div>
        </div>

        <!-- Recent Absences -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-history me-2"></i>Recent Absences
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <strong>Server Side Programming</strong>
                            <br><small class="text-muted">July 23, 2025 - 2:00 PM</small>
                        </div>
                        <span class="badge bg-danger">Absent</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <strong>Major Practical</strong>
                            <br><small class="text-muted">July 20, 2025 - 11:00 AM</small>
                        </div>
                        <span class="badge bg-warning">Medical Leave</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <strong>Digital Image Processing</strong>
                            <br><small class="text-muted">July 17, 2025 - 10:00 AM</small>
                        </div>
                        <span class="badge bg-danger">Absent</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leave Requests -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-paper-plane me-2"></i>Leave Requests
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <strong>Medical Leave</strong>
                            <br><small class="text-muted">Aug 15-16, 2025</small>
                        </div>
                        <span class="badge bg-warning">Pending</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <strong>Personal Leave</strong>
                            <br><small class="text-muted">Sept 8, 2025</small>
                        </div>
                        <span class="badge bg-success">Approved</span>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#leaveRequestModal">
                        <i class="fas fa-plus me-1"></i>New Request
                    </button>
                </div>
            </div>
        </div>


    </div>
</div>

<!-- Leave Request Modal -->
<div class="modal fade" id="leaveRequestModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Request Leave</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="leaveRequestForm">
                    <div class="mb-3">
                        <label class="form-label">Leave Type</label>
                        <select class="form-select" id="leaveType" required>
                            <option value="">Select leave type...</option>
                            <option value="medical">Medical Leave</option>
                            <option value="personal">Personal Leave</option>
                            <option value="emergency">Emergency Leave</option>
                            <option value="family">Family Function</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">From Date</label>
                            <input type="date" class="form-control" id="fromDate" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">To Date</label>
                            <input type="date" class="form-control" id="toDate" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason</label>
                        <textarea class="form-control" rows="3" id="leaveReason" placeholder="Please provide reason for leave..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Supporting Document (Optional)</label>
                        <input type="file" class="form-control" id="supportingDoc" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="submitLeaveRequest">Submit Request</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Leave request submission functionality
    const submitLeaveBtn = document.getElementById('submitLeaveRequest');
    const leaveRequestForm = document.getElementById('leaveRequestForm');
    const leaveModal = document.getElementById('leaveRequestModal');
    
    if (submitLeaveBtn) {
        submitLeaveBtn.addEventListener('click', function() {
            // Get form values
            const leaveType = document.getElementById('leaveType').value;
            const fromDate = document.getElementById('fromDate').value;
            const toDate = document.getElementById('toDate').value;
            const leaveReason = document.getElementById('leaveReason').value;
            
            // Form validation
            if (!leaveType) {
                alert('Please select a leave type.');
                return;
            }
            
            if (!fromDate) {
                alert('Please select a from date.');
                return;
            }
            
            if (!toDate) {
                alert('Please select a to date.');
                return;
            }
            
            if (!leaveReason.trim()) {
                alert('Please provide a reason for leave.');
                return;
            }
            
            // Validate date range
            if (new Date(fromDate) > new Date(toDate)) {
                alert('From date cannot be later than to date.');
                return;
            }
            
            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Submitting...';
            this.disabled = true;
            
            // Simulate submission process
            setTimeout(() => {
                // Reset button
                this.innerHTML = originalText;
                this.disabled = false;
                
                // Close modal
                const modal = bootstrap.Modal.getInstance(leaveModal);
                modal.hide();
                
                // Reset form
                leaveRequestForm.reset();
                
                // Show success message
                showSuccessMessage('Request submitted successfully! Your leave request has been sent for approval.');
            }, 2500);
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
            min-width: 350px;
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
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    }
    
    // Set minimum date to today for date inputs
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('fromDate').setAttribute('min', today);
    document.getElementById('toDate').setAttribute('min', today);
    
    // Update to date minimum when from date changes
    document.getElementById('fromDate').addEventListener('change', function() {
        document.getElementById('toDate').setAttribute('min', this.value);
    });
});

// Attendance Trend Chart (if chart container exists)
if (document.getElementById('attendanceTrendChart')) {
    const trendCtx = document.getElementById('attendanceTrendChart').getContext('2d');
    const attendanceTrendChart = new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: ['Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Attendance %',
                data: [95, 93, 91, 92],
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    min: 80,
                    max: 100
                }
            }
        }
    });
}
</script>