<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-tasks me-2"></i>Assignments & Homework</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary" id="filterBtn">
                <i class="fas fa-filter me-1"></i>Filter
            </button>
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#submitAssignmentModal">
                <i class="fas fa-upload me-1"></i>Submit Assignment
            </button>
        </div>
    </div>
</div>

<!-- Filter Dropdown (Initially Hidden) -->
<div class="card mb-4" id="filterCard" style="display: none;">
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <label class="form-label">Filter by Subject</label>
                <select class="form-select" id="subjectFilter">
                    <option value="">All Subjects</option>
                    <option value="Distributed System">Distributed System</option>
                    <option value="Server Side Programming">Server Side Programming</option>
                    <option value="OJT">OJT</option>
                    <option value="Major Practical">Major Practical</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Filter by Status</label>
                <select class="form-select" id="statusFilter">
                    <option value="">All Status</option>
                    <option value="Submitted">Submitted</option>
                    <option value="Pending">Pending</option>
                    <option value="Overdue">Overdue</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Filter by Grade</label>
                <select class="form-select" id="gradeFilter">
                    <option value="">All Grades</option>
                    <option value="8+">8.0 and above</option>
                    <option value="7-8">7.0 - 7.9</option>
                    <option value="below7">Below 7.0</option>
                    <option value="ungraded">Not Graded</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary" id="applyFilter">
                        <i class="fas fa-search me-1"></i>Apply
                    </button>
                    <button class="btn btn-outline-secondary" id="clearFilter">
                        <i class="fas fa-times me-1"></i>Clear
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Assignment Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-warning" id="pending-counter">1</h3>
                <p class="mb-0">Pending</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-success" id="submitted-counter">4</h3>
                <p class="mb-0">Submitted</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-danger" id="overdue-counter">1</h3>
                <p class="mb-0">Overdue</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-info" id="avg-grade-counter">7.8</h3>
                <p class="mb-0">Avg Grade</p>
            </div>
        </div>
    </div>
</div>

<!-- Filter Tabs -->
<ul class="nav nav-tabs mb-4" id="assignmentTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button">
            All Assignments
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button">
            Pending <span class="badge bg-warning ms-1">1</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="submitted-tab" data-bs-toggle="tab" data-bs-target="#submitted" type="button">
            Submitted <span class="badge bg-success ms-1">4</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="overdue-tab" data-bs-toggle="tab" data-bs-target="#overdue" type="button">
            Overdue <span class="badge bg-danger ms-1">1</span>
        </button>
    </li>
</ul>

<div class="tab-content" id="assignmentTabContent">
    <!-- All Assignments Tab -->
    <div class="tab-pane fade show active" id="all" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Assignment Title</th>
                                <th>Assigned Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Grade</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <span class="badge bg-primary">Distributed System</span>
                                </td>
                                <td>
                                    <strong>RMI Client and Server Communication</strong>
                                    <br><small class="text-muted">Create RMI client and RMI server and try to create a communication using Java</small>
                                </td>
                                <td>July 23, 2024</td>
                                <td>July 30, 2024</td>
                                <td><span class="badge bg-success">Submitted</span></td>
                                <td>
                                    <span class="text-success fw-bold">8.0</span>
                                    <br><small class="text-muted">Very Good</small>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-success me-1">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="badge bg-success">Server Side Programming</span>
                                </td>
                                <td>
                                    <strong>Calculator with Read-only Result</strong>
                                    <br><small class="text-muted">Create a calculator to display the result on same page in read only text box</small>
                                </td>
                                <td>July 19, 2024</td>
                                <td>July 26, 2024</td>
                                <td><span class="badge bg-success">Submitted</span></td>
                                <td>
                                    <span class="text-success fw-bold">8.5</span>
                                    <br><small class="text-muted">Very Good</small>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-success me-1">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="badge bg-danger">OJT</span>
                                </td>
                                <td>
                                    <strong>Organisation Project with Certificate</strong>
                                    <br><small class="text-muted">Create a project for an organisation and submit it with certificate</small>
                                </td>
                                <td>July 20, 2024</td>
                                <td>
                                    <span class="text-warning">August 5, 2024</span>
                                    <br><small class="text-muted">Pending</small>
                                </td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td>-</td>
                                <td>
                                    <button class="btn btn-sm btn-primary me-1" data-bs-toggle="modal" data-bs-target="#submitAssignmentModal">
                                        <i class="fas fa-upload"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="badge bg-warning">Major Practical</span>
                                </td>
                                <td>
                                    <strong>Practical 1 with Output</strong>
                                    <br><small class="text-muted">Write practical 1 in assignment sheet with output</small>
                                </td>
                                <td>July 17, 2024</td>
                                <td>
                                    <span class="text-danger">July 24, 2024</span>
                                    <br><small class="text-muted">Overdue</small>
                                </td>
                                <td><span class="badge bg-danger">Overdue</span></td>
                                <td>-</td>
                                <td>
                                    <button class="btn btn-sm btn-danger me-1" data-bs-toggle="modal" data-bs-target="#submitAssignmentModal">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="badge bg-secondary">Server Side Programming</span>
                                </td>
                                <td>
                                    <strong>Dynamic College Website</strong>
                                    <br><small class="text-muted">Create a dynamic college website using PHP</small>
                                </td>
                                <td>July 4, 2024</td>
                                <td>July 11, 2024</td>
                                <td><span class="badge bg-success">Submitted</span></td>
                                <td>
                                    <span class="text-success fw-bold">8.2</span>
                                    <br><small class="text-muted">Very Good</small>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-success me-1">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="badge bg-info">Server Side Programming</span>
                                </td>
                                <td>
                                    <strong>Database Integration Project</strong>
                                    <br><small class="text-muted">Create PHP application with MySQL database</small>
                                </td>
                                <td>June 28, 2024</td>
                                <td>July 5, 2024</td>
                                <td><span class="badge bg-success">Submitted</span></td>
                                <td>
                                    <span class="text-success fw-bold">7.0</span>
                                    <br><small class="text-muted">Good</small>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-success me-1">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Assignments Tab -->
    <div class="tab-pane fade" id="pending" role="tabpanel">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card border-warning">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">Organisation Project with Certificate</h5>
                        <small>OJT (On Job Training)</small>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Create a project for an organisation and submit it with certificate.</p>
                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted">Assigned</small>
                                <p class="mb-0">July 20, 2024</p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Due Date</small>
                                <p class="mb-0 text-warning">August 5, 2024</p>
                            </div>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Status</small>
                            <div class="progress">
                                <div class="progress-bar bg-warning" style="width: 60%">Pending</div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#submitAssignmentModal">
                                <i class="fas fa-upload me-1"></i>Submit
                            </button>
                            <button class="btn btn-outline-secondary">
                                <i class="fas fa-download me-1"></i>Download
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <!-- Submitted Assignments Tab -->
    <div class="tab-pane fade" id="submitted" role="tabpanel">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card border-success">
                    <div class="card-header bg-success text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">RMI Client and Server Communication</h5>
                                <small>Distributed System</small>
                            </div>
                            <span class="badge bg-light text-success fs-6">8.0</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Create RMI client and RMI server and try to create a communication using Java.</p>
                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted">Submitted</small>
                                <p class="mb-0">July 29, 2024</p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Graded</small>
                                <p class="mb-0">August 2, 2024</p>
                            </div>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Faculty Feedback</small>
                            <p class="mb-0 small">"Good implementation of RMI communication. Well structured code."</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-success">
                                <i class="fas fa-check me-1"></i>Graded
                            </button>
                            <button class="btn btn-outline-secondary">
                                <i class="fas fa-eye me-1"></i>View
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card border-success">
                    <div class="card-header bg-success text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">Calculator with Read-only Result</h5>
                                <small>Server Side Programming</small>
                            </div>
                            <span class="badge bg-light text-success fs-6">8.5</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Create a calculator to display the result on same page in read only text box.</p>
                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted">Submitted</small>
                                <p class="mb-0">July 25, 2024</p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Graded</small>
                                <p class="mb-0">July 28, 2024</p>
                            </div>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Faculty Feedback</small>
                            <p class="mb-0 small">"Very good implementation. Clean code and proper functionality."</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-success">
                                <i class="fas fa-check me-1"></i>Graded
                            </button>
                            <button class="btn btn-outline-secondary">
                                <i class="fas fa-eye me-1"></i>View
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card border-success">
                    <div class="card-header bg-success text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">Dynamic College Website</h5>
                                <small>Server Side Programming</small>
                            </div>
                            <span class="badge bg-light text-success fs-6">8.2</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Create a dynamic college website using PHP with database integration.</p>
                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted">Submitted</small>
                                <p class="mb-0">July 10, 2024</p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Graded</small>
                                <p class="mb-0">July 15, 2024</p>
                            </div>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Faculty Feedback</small>
                            <p class="mb-0 small">"Good work on PHP implementation. Nice design and functionality."</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-success">
                                <i class="fas fa-check me-1"></i>Graded
                            </button>
                            <button class="btn btn-outline-secondary">
                                <i class="fas fa-eye me-1"></i>View
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="card border-success">
                    <div class="card-header bg-success text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">Database Integration Project</h5>
                                <small>Server Side Programming</small>
                            </div>
                            <span class="badge bg-light text-success fs-6">7.0</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Create PHP application with MySQL database integration and CRUD operations.</p>
                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted">Submitted</small>
                                <p class="mb-0">July 3, 2024</p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Graded</small>
                                <p class="mb-0">July 8, 2024</p>
                            </div>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Faculty Feedback</small>
                            <p class="mb-0 small">"Good database integration. Could improve error handling."</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-success">
                                <i class="fas fa-check me-1"></i>Graded
                            </button>
                            <button class="btn btn-outline-secondary">
                                <i class="fas fa-eye me-1"></i>View
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Overdue Assignments Tab -->
    <div class="tab-pane fade" id="overdue" role="tabpanel">
        <div class="alert alert-danger" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Attention!</strong> You have overdue assignments. Please submit them as soon as possible to avoid penalties.
        </div>
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card border-danger">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Practical 1 with Output</h5>
                        <small>Major Practical</small>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Write practical 1 in assignment sheet with output and proper documentation.</p>
                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted">Due Date</small>
                                <p class="mb-0 text-danger">July 24, 2024</p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Days Overdue</small>
                                <p class="mb-0 text-danger">5 days</p>
                            </div>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Penalty</small>
                            <p class="mb-0 text-danger">-5% per day</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#submitAssignmentModal">
                                <i class="fas fa-exclamation-triangle me-1"></i>Submit Now
                            </button>
                            <button class="btn btn-outline-secondary">
                                <i class="fas fa-download me-1"></i>Download
                            </button>
                        </div>
                    </div>
                </div>
            </div>
          
        </div>
    </div>
</div>

<!-- Submit Assignment Modal -->
<div class="modal fade" id="submitAssignmentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Submit Assignment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="submitAssignmentForm">
                    <div class="mb-3">
                        <label class="form-label">Select Assignment</label>
                        <select class="form-select" id="assignmentSelect">
                            <option value="">Choose a subject...</option>
                            <option value="software-project-management">Software Project Management</option>
                            <option value="distributed-system">Distributed System</option>
                            <option value="information-system-security">Information System Security</option>
                            <option value="digital-image-processing">Introduction to Digital Image Processing</option>
                            <option value="indian-nyaya">Indian Nyaya on Western Dialect</option>
                            <option value="major-practical">Major Practical</option>
                            <option value="minor-practical">Minor Practical - Ubuntu</option>
                            <option value="elective-big-data">Elective - Big Data Framework</option>
                            <option value="elective-practical">Elective Practical</option>
                            <option value="server-side-programming">VSC - Server Side Programming</option>
                            <option value="field-project">Field Project - For Organisation</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Assignment Files</label>
                        <div class="upload-area" id="uploadArea">
                            <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                            <p class="mb-2">Drag and drop files here or click to browse</p>
                            <p class="small text-muted">Supported formats: PDF, DOC, DOCX, ZIP, RAR (Max: 50MB)</p>
                            <input type="file" class="form-control" id="assignmentFiles" multiple accept=".pdf,.doc,.docx,.zip,.rar" style="display: none;">
                        </div>
                        <div id="fileList" class="mt-3"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Comments (Optional)</label>
                        <textarea class="form-control" rows="3" placeholder="Add any comments about your submission..."></textarea>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="plagiarismCheck">
                        <label class="form-check-label" for="plagiarismCheck">
                            I declare that this work is original and has not been plagiarized
                        </label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-upload me-1"></i>Submit Assignment
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// File upload functionality
document.getElementById('uploadArea').addEventListener('click', function() {
    document.getElementById('assignmentFiles').click();
});

document.getElementById('assignmentFiles').addEventListener('change', function(e) {
    const fileList = document.getElementById('fileList');
    fileList.innerHTML = '';
    
    for (let file of e.target.files) {
        const fileItem = document.createElement('div');
        fileItem.className = 'alert alert-info d-flex justify-content-between align-items-center';
        fileItem.innerHTML = `
            <div>
                <i class="fas fa-file me-2"></i>
                <strong>${file.name}</strong>
                <small class="text-muted ms-2">(${(file.size / 1024 / 1024).toFixed(2)} MB)</small>
            </div>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;
        fileList.appendChild(fileItem);
    }
});

// Drag and drop functionality
const uploadArea = document.getElementById('uploadArea');

uploadArea.addEventListener('dragover', function(e) {
    e.preventDefault();
    uploadArea.classList.add('dragover');
});

uploadArea.addEventListener('dragleave', function(e) {
    e.preventDefault();
    uploadArea.classList.remove('dragover');
});

uploadArea.addEventListener('drop', function(e) {
    e.preventDefault();
    uploadArea.classList.remove('dragover');
    
    const files = e.dataTransfer.files;
    document.getElementById('assignmentFiles').files = files;
    
    // Trigger change event
    const event = new Event('change');
    document.getElementById('assignmentFiles').dispatchEvent(event);
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const filterBtn = document.getElementById('filterBtn');
    const filterCard = document.getElementById('filterCard');
    const applyFilterBtn = document.getElementById('applyFilter');
    const clearFilterBtn = document.getElementById('clearFilter');
    const submitBtn = document.getElementById('submitBtn');
    

    
    // Toggle filter dropdown
    filterBtn.addEventListener('click', function() {
        if (filterCard.style.display === 'none') {
            filterCard.style.display = 'block';
            filterCard.classList.add('fade-in');
            this.innerHTML = '<i class="fas fa-filter me-1"></i>Hide Filter';
            this.classList.add('active');
        } else {
            filterCard.style.display = 'none';
            this.innerHTML = '<i class="fas fa-filter me-1"></i>Filter';
            this.classList.remove('active');
        }
    });
    
    // Apply filter functionality
    applyFilterBtn.addEventListener('click', function() {
        const subjectFilter = document.getElementById('subjectFilter').value;
        const statusFilter = document.getElementById('statusFilter').value;
        const gradeFilter = document.getElementById('gradeFilter').value;
        
        // Show loading state
        const originalText = this.innerHTML;
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Filtering...';
        this.disabled = true;
        
        setTimeout(() => {
            // Reset button
            this.innerHTML = originalText;
            this.disabled = false;
            
            
            showSuccessMessage('Filter applied successfully! Showing filtered assignments.');
            
           
            filterAssignments(subjectFilter, statusFilter, gradeFilter);
        }, 1500);
    });
    
    // Clear filter functionality
    clearFilterBtn.addEventListener('click', function() {
        document.getElementById('subjectFilter').value = '';
        document.getElementById('statusFilter').value = '';
        document.getElementById('gradeFilter').value = '';
        
        // Show all assignments
        const rows = document.querySelectorAll('#all tbody tr');
        rows.forEach(row => {
            row.style.display = '';
        });
        
        showSuccessMessage('Filters cleared! Showing all assignments.');
    });
    
    // Submit assignment functionality
    if (submitBtn) {
        submitBtn.addEventListener('click', function() {
        const assignmentSelect = document.getElementById('assignmentSelect');
        const plagiarismCheck = document.getElementById('plagiarismCheck');
        const fileInput = document.getElementById('assignmentFiles');
        
        // Validation
        if (!assignmentSelect.value) {
            alert('Please select a subject for your assignment.');
            return;
        }
        
        if (!plagiarismCheck.checked) {
            alert('Please confirm that your work is original by checking the plagiarism declaration.');
            return;
        }
        
        if (!fileInput.files.length) {
            alert('Please upload at least one file for your assignment.');
            return;
        }
        
        // Show loading state
        const originalText = this.innerHTML;
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Submitting...';
        this.disabled = true;
        
        
        const selectedAssignment = assignmentSelect.options[assignmentSelect.selectedIndex].text;
        
        // Simulate submission process
        setTimeout(() => {
            // Reset button
            this.innerHTML = originalText;
            this.disabled = false;
            
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('submitAssignmentModal'));
            modal.hide();
            
            // Reset form
            document.getElementById('submitAssignmentForm').reset();
            document.getElementById('fileList').innerHTML = '';
            
            
            updateAssignmentStatus(selectedAssignment);
            
            // Show success message
            showSuccessMessage('Assignment submitted');
        }, 3000);
        });
    }
    
    // Function to update assignment status from pending to submitted
    function updateAssignmentStatus(assignmentName) {
        const tableRows = document.querySelectorAll('#all tbody tr');
        
        tableRows.forEach(row => {
            const assignmentTitle = row.querySelector('strong');
            if (assignmentTitle) {
                const title = assignmentTitle.textContent.trim();
                
                // Check if this row matches the submitted assignment
                if (assignmentName.includes('Organisation Project') && title.includes('Organisation Project')) {
                    updateRowToSubmitted(row);
                } else if (assignmentName.includes('Major Practical') && title.includes('Practical 1')) {
                    updateRowToSubmitted(row);
                } else if (assignmentName.includes(title) || title.includes(assignmentName.split(' - ')[0])) {
                    updateRowToSubmitted(row);
                }
            }
        });
        
        // Also update the pending tab
        updatePendingTab();
    }
    
    // Function to update a specific row to submitted status
    function updateRowToSubmitted(row) {
        // Update status badge
        const statusBadge = row.querySelector('.badge.bg-warning');
        if (statusBadge && statusBadge.textContent === 'Pending') {
            statusBadge.textContent = 'Submitted';
            statusBadge.classList.remove('bg-warning');
            statusBadge.classList.add('bg-success');
        }
        
        // Update overdue badge if present
        const overdueBadge = row.querySelector('.badge.bg-danger');
        if (overdueBadge && overdueBadge.textContent === 'Overdue') {
            overdueBadge.textContent = 'Submitted';
            overdueBadge.classList.remove('bg-danger');
            overdueBadge.classList.add('bg-success');
        }
        
        // Update due date text
        const dueDateCell = row.cells[3];
        if (dueDateCell) {
            const today = new Date().toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            dueDateCell.innerHTML = `<span class="text-success">${today}</span><br><small class="text-muted">Submitted</small>`;
        }
        
        // Update grade cell
        const gradeCell = row.cells[5];
        if (gradeCell && gradeCell.textContent === '-') {
            gradeCell.innerHTML = '<span class="text-info fw-bold">Pending Review</span><br><small class="text-muted">Under Evaluation</small>';
        }
        
        // Update action buttons
        const actionCell = row.cells[6];
        const submitButton = actionCell.querySelector('.btn-primary, .btn-danger');
        if (submitButton) {
            submitButton.innerHTML = '<i class="fas fa-check"></i>';
            submitButton.classList.remove('btn-primary', 'btn-danger');
            submitButton.classList.add('btn-success');
            submitButton.disabled = true;
            submitButton.removeAttribute('data-bs-toggle');
            submitButton.removeAttribute('data-bs-target');
        }
    }
    
    // Function to update pending tab counts
    function updatePendingTab() {
        // Update pending count in tab
        const pendingTab = document.querySelector('#pending-tab .badge');
        if (pendingTab) {
            let currentCount = parseInt(pendingTab.textContent);
            if (currentCount > 0) {
                pendingTab.textContent = currentCount - 1;
            }
        }
        
        // Update submitted count in tab
        const submittedTab = document.querySelector('#submitted-tab .badge');
        if (submittedTab) {
            let currentCount = parseInt(submittedTab.textContent);
            submittedTab.textContent = currentCount + 1;
        }
        
        // Update statistics cards
        const pendingCounter = document.getElementById('pending-counter');
        if (pendingCounter) {
            let currentCount = parseInt(pendingCounter.textContent);
            if (currentCount > 0) {
                pendingCounter.textContent = currentCount - 1;
            }
        }
        
        const submittedCounter = document.getElementById('submitted-counter');
        if (submittedCounter) {
            let currentCount = parseInt(submittedCounter.textContent);
            submittedCounter.textContent = currentCount + 1;
        }
    }
    
    // Filter assignments function
    function filterAssignments(subject, status, grade) {
        const rows = document.querySelectorAll('#all tbody tr');
        let visibleCount = 0;
        
        rows.forEach(row => {
            let showRow = true;
            
            // Filter by subject
            if (subject) {
                const subjectBadge = row.querySelector('.badge');
                if (!subjectBadge || !subjectBadge.textContent.includes(subject)) {
                    showRow = false;
                }
            }
            
            // Filter by status
            if (status) {
                const statusBadge = row.querySelectorAll('.badge')[1];
                if (!statusBadge || !statusBadge.textContent.includes(status)) {
                    showRow = false;
                }
            }
            
            // Filter by grade
            if (grade) {
                const gradeCell = row.cells[5];
                const gradeText = gradeCell.textContent;
                
                if (grade === '8+' && !gradeText.includes('8.')) {
                    showRow = false;
                } else if (grade === '7-8' && !gradeText.includes('7.')) {
                    showRow = false;
                } else if (grade === 'below7' && (gradeText.includes('8.') || gradeText.includes('7.') || gradeText === '-')) {
                    showRow = false;
                } else if (grade === 'ungraded' && gradeText !== '-') {
                    showRow = false;
                }
            }
            
            if (showRow) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        // Update filter info
        console.log(`Showing ${visibleCount} assignments after filtering`);
    }
    
    // Function to show styled success message
    function showSuccessMessage(message) {
    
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
});
</script>

<style>
.fade-in {
    animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.btn.active {
    background-color: #0d6efd;
    color: white;
    border-color: #0d6efd;
}

#filterCard {
    border: 1px solid #dee2e6;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.upload-area {
    border: 2px dashed #dee2e6;
    border-radius: 8px;
    padding: 2rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.upload-area:hover {
    border-color: #0d6efd;
    background-color: #f8f9ff;
}

.upload-area.dragover {
    border-color: #0d6efd;
    background-color: #e7f3ff;
}
</style>