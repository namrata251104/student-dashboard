<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
    <h1 class="h2 holographic">🚀 Dashboard</h1>
</div>

<!-- Quick Stats -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card" data-aos="fade-up" data-aos-delay="100">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-uppercase mb-1">Current CGPA</div>
                    <div class="h3 mb-0 font-weight-bold" id="cgpa-counter">8.7</div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-chart-line fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card" style="background: linear-gradient(135deg, rgba(67, 233, 123, 0.3), rgba(56, 249, 215, 0.3));" data-aos="fade-up" data-aos-delay="200">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-uppercase mb-1">Attendance</div>
                    <div class="h3 mb-0 font-weight-bold" id="attendance-counter">92</div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-calendar-check fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-uppercase mb-1">Pending Tasks</div>
                    <div class="h3 mb-0 font-weight-bold">5</div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-tasks fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-uppercase mb-1">Credits</div>
                    <div class="h3 mb-0 font-weight-bold" id="credits-counter">22</div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-graduation-cap fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity & Quick Actions -->
<div class="row">
    <div class="col-lg-8">
        <!-- Recent Assignments -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-tasks me-2"></i>Recent Assignments
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Assignment</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>OJT</td>
                                <td>Organisation Project with Certificate</td>
                                <td>August 5, 2024</td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td><button class="btn btn-sm btn-primary" onclick="location.href='?page=assignments'">Submit</button></td>
                            </tr>
                            <tr>
                                <td>Distributed System</td>
                                <td>RMI Client and Server Communication</td>
                                <td>July 30, 2024</td>
                                <td><span class="badge bg-success">Submitted</span></td>
                                <td><button class="btn btn-sm btn-outline-secondary">View</button></td>
                            </tr>
                            <tr>
                                <td>Major Practical</td>
                                <td>Practical 1 with Output</td>
                                <td>July 24, 2024</td>
                                <td><span class="badge bg-danger">Overdue</span></td>
                                <td><button class="btn btn-sm btn-danger" onclick="location.href='?page=assignments'">Submit</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Upcoming Exams -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-clipboard-list me-2"></i>Upcoming Exams
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3">
                            <h6 class="text-primary">Software Project Management</h6>
                            <p class="mb-1"><i class="fas fa-calendar me-2"></i>11 Aug 2025</p>
                            <p class="mb-1"><i class="fas fa-clock me-2"></i>11:30 AM - 12:00 PM</p>
                            <p class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Room 401</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3">
                            <h6 class="text-primary">Distributed System</h6>
                            <p class="mb-1"><i class="fas fa-calendar me-2"></i>12 Aug 2025</p>
                            <p class="mb-1"><i class="fas fa-clock me-2"></i>11:30 AM - 12:00 PM</p>
                            <p class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Room 401</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3">
                            <h6 class="text-primary">Information System Security</h6>
                            <p class="mb-1"><i class="fas fa-calendar me-2"></i>13 Aug 2025</p>
                            <p class="mb-1"><i class="fas fa-clock me-2"></i>11:30 AM - 12:00 PM</p>
                            <p class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Room 401</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3">
                            <h6 class="text-primary">Digital Image Processing</h6>
                            <p class="mb-1"><i class="fas fa-calendar me-2"></i>14 Aug 2025</p>
                            <p class="mb-1"><i class="fas fa-clock me-2"></i>11:30 AM - 12:00 PM</p>
                            <p class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Room 401</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-bolt me-2"></i>Quick Actions
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-primary" onclick="location.href='?page=assignments'">
                        <i class="fas fa-upload me-2"></i>Submit Assignment
                    </button>
                    <button class="btn btn-success" onclick="location.href='?page=attendance'">
                        <i class="fas fa-calendar-check me-2"></i>Mark Attendance
                    </button>
                    <button class="btn btn-info" onclick="location.href='?page=library'">
                        <i class="fas fa-book me-2"></i>Search Library
                    </button>
                    <button class="btn btn-warning" onclick="location.href='?page=fees'">
                        <i class="fas fa-credit-card me-2"></i>Pay Fees
                    </button>
                </div>
            </div>
        </div>

        <!-- Recent Notices -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-bullhorn me-2"></i>Recent Notices
            </div>
            <div class="card-body">
                <div class="notice-card urgent">
                    <h6 class="mb-1">Exam Schedule Released</h6>
                    <p class="mb-1 small">Final semester exams will begin from December 20th...</p>
                    <small class="text-muted">2 hours ago</small>
                </div>
                <div class="notice-card info">
                    <h6 class="mb-1">Library Timing Update</h6>
                    <p class="mb-1 small">Library will remain open till 10 PM during exam period...</p>
                    <small class="text-muted">1 day ago</small>
                </div>
                <div class="notice-card">
                    <h6 class="mb-1">Placement Drive</h6>
                    <p class="mb-1 small">TCS campus recruitment on January 15th...</p>
                    <small class="text-muted">3 days ago</small>
                </div>
                <div class="text-center mt-3">
                    <a href="?page=notices" class="btn btn-sm btn-outline-primary">View All Notices</a>
                </div>
            </div>
        </div>


    </div>
</div>

