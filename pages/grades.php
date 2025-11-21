<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-chart-bar me-2"></i>Grades & Marks</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary" id="downloadReportBtn">
                <i class="fas fa-download me-1"></i>Download Report
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="printReportBtn">
                <i class="fas fa-print me-1"></i>Print
            </button>
        </div>
    </div>
</div>

<!-- Grade Overview -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-primary">8.2</h3>
                <p class="mb-0">Current CGPA</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-success">8.9</h3>
                <p class="mb-0">Semester GPA</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-info">88</h3>
                <p class="mb-0">Credits Earned</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-warning">-</h3>
                <p class="mb-0">Class Rank</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">


        <!-- Semester-wise Performance -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-line me-2"></i>Semester-wise Performance
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Semester</th>
                                <th>Credits</th>
                                <th>CGPA</th>
                                <th>Percentage</th>
                                <th>Result</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1st Semester</td>
                                <td>22</td>
                                <td>6.4</td>
                                <td>64.0%</td>
                                <td><span class="badge bg-success">Pass</span></td>
                            </tr>
                            <tr>
                                <td>2nd Semester</td>
                                <td>22</td>
                                <td>7.1</td>
                                <td>71.0%</td>
                                <td><span class="badge bg-success">Pass</span></td>
                            </tr>
                            <tr>
                                <td>3rd Semester</td>
                                <td>22</td>
                                <td>7.4</td>
                                <td>74.0%</td>
                                <td><span class="badge bg-success">Pass</span></td>
                            </tr>
                            <tr>
                                <td>4th Semester</td>
                                <td>22</td>
                                <td>8.2</td>
                                <td>82.0%</td>
                                <td><span class="badge bg-success">Pass</span></td>
                            </tr>
                            <tr class="table-warning">
                                <td><strong>5th Semester</strong></td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td><span class="badge bg-warning">In Progress</span></td>
                            </tr>
                            <tr class="table-secondary">
                                <td><strong>6th Semester</strong></td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td><span class="badge bg-secondary">Yet to Begin</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Grade Distribution Chart -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-pie me-2"></i>Grade Distribution
            </div>
            <div class="card-body">
                <canvas id="gradeDistributionChart" height="200"></canvas>
                <div class="mt-3">
                    <div class="row text-center">
                        <div class="col-6 mb-2">
                            <div class="d-flex align-items-center justify-content-center">
                                <div class="bg-success rounded me-2" style="width: 15px; height: 15px;"></div>
                                <small>A+ (65%)</small>
                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="d-flex align-items-center justify-content-center">
                                <div class="bg-primary rounded me-2" style="width: 15px; height: 15px;"></div>
                                <small>A (25%)</small>
                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="d-flex align-items-center justify-content-center">
                                <div class="bg-warning rounded me-2" style="width: 15px; height: 15px;"></div>
                                <small>B+ (10%)</small>
                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="d-flex align-items-center justify-content-center">
                                <div class="bg-info rounded me-2" style="width: 15px; height: 15px;"></div>
                                <small>B (0%)</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>






    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Print functionality
    const printBtn = document.getElementById('printReportBtn');
    if (printBtn) {
        printBtn.addEventListener('click', function() {
            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Preparing...';
            this.disabled = true;
            
            // Simulate preparation time
            setTimeout(() => {
                // Reset button
                this.innerHTML = originalText;
                this.disabled = false;
                
                // Trigger print
                window.print();
            }, 800);
        });
    }
    
    // Download Report functionality
    const downloadBtn = document.getElementById('downloadReportBtn');
    if (downloadBtn) {
        downloadBtn.addEventListener('click', function() {
            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Generating Report...';
            this.disabled = true;
            
            // Simulate report generation and download process
            setTimeout(() => {
                // Reset button
                this.innerHTML = originalText;
                this.disabled = false;
                
                // Show success message with better styling
                showSuccessMessage('Your Report.pdf is downloaded successfully');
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
});

// Grade Distribution Chart
const gradeCtx = document.getElementById('gradeDistributionChart').getContext('2d');
const gradeDistributionChart = new Chart(gradeCtx, {
    type: 'doughnut',
    data: {
        labels: ['A+', 'A', 'B+', 'B'],
        datasets: [{
            data: [65, 25, 10, 0],
            backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#06b6d4'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
</script>