<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-book me-2"></i>Digital Library</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary" id="myBookmarksBtn">
                <i class="fas fa-bookmark me-1"></i>My Bookmarks
            </button>
        </div>
    </div>
</div>

<!-- Library Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-primary">15,420</h3>
                <p class="mb-0">Total Books</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-success">3,250</h3>
                <p class="mb-0">E-Books</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-info">5</h3>
                <p class="mb-0">Books Issued</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-warning">2</h3>
                <p class="mb-0">Due Soon</p>
            </div>
        </div>
    </div>
</div>

<!-- Search Section -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-search me-2"></i>Search Library Catalog
    </div>
    <div class="card-body">
        <form>
            <div class="row">
                <div class="col-md-8">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search by title, author, ISBN, or keyword...">
                        <button class="btn btn-primary" type="submit" id="searchBtn">
                            <i class="fas fa-search me-1"></i>Search
                        </button>
                    </div>
                </div>
                <div class="col-md-4">
                    <select class="form-select">
                        <option>All Categories</option>
                        <option>Computer Science</option>
                        <option>Information Technology</option>
                        <option>Mathematics</option>
                        <option>Physics</option>
                        <option>Electronics</option>
                        <option>General</option>
                    </select>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Currently Issued Books -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-book-open me-2"></i>Currently Issued Books
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th>Author</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <strong>Data Structures and Algorithms</strong>
                                    <br><small class="text-muted">ISBN: 978-0-13-283796-2</small>
                                </td>
                                <td>Thomas H. Cormen</td>
                                <td>July 15, 2025</td>
                                <td>August 15, 2025</td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary renew-btn">
                                        <i class="fas fa-redo"></i> Renew
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <strong>Database System Concepts</strong>
                                    <br><small class="text-muted">ISBN: 978-0-07-352332-3</small>
                                </td>
                                <td>Abraham Silberschatz</td>
                                <td>July 20, 2025</td>
                                <td>August 20, 2025</td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary renew-btn">
                                        <i class="fas fa-redo"></i> Renew
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <strong>Computer Networks</strong>
                                    <br><small class="text-muted">ISBN: 978-0-13-212695-3</small>
                                </td>
                                <td>Andrew S. Tanenbaum</td>
                                <td>July 10, 2025</td>
                                <td>August 5, 2025</td>
                                <td><span class="badge bg-warning">Due Soon</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-warning renew-btn">
                                        <i class="fas fa-exclamation-triangle"></i> Renew
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <strong>Software Engineering</strong>
                                    <br><small class="text-muted">ISBN: 978-0-13-394303-0</small>
                                </td>
                                <td>Ian Sommerville</td>
                                <td>July 8, 2025</td>
                                <td>August 3, 2025</td>
                                <td><span class="badge bg-danger">Overdue</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger return-btn">
                                        <i class="fas fa-exclamation-circle"></i> Return
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <strong>Operating System Concepts</strong>
                                    <br><small class="text-muted">ISBN: 978-1-11-82729-0</small>
                                </td>
                                <td>Abraham Silberschatz</td>
                                <td>July 25, 2025</td>
                                <td>August 25, 2025</td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary renew-btn">
                                        <i class="fas fa-redo"></i> Renew
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Popular Books -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-fire me-2"></i>Popular Books This Month
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h6 class="card-title">Introduction to Algorithms</h6>
                                <p class="card-text text-muted">Thomas H. Cormen, Charles E. Leiserson</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-success">Available</small>
                                    <button class="btn btn-sm btn-primary reserve-btn">Reserve</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h6 class="card-title">Clean Code</h6>
                                <p class="card-text text-muted">Robert C. Martin</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-warning">2 copies left</small>
                                    <button class="btn btn-sm btn-primary reserve-btn">Reserve</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h6 class="card-title">Design Patterns</h6>
                                <p class="card-text text-muted">Erich Gamma, Richard Helm</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-success">Available</small>
                                    <button class="btn btn-sm btn-primary reserve-btn">Reserve</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h6 class="card-title">The Pragmatic Programmer</h6>
                                <p class="card-text text-muted">David Thomas, Andrew Hunt</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-danger">Not Available</small>
                                    <button class="btn btn-sm btn-secondary waitlist-btn" disabled>Waitlist</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Library Hours -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-clock me-2"></i>Library Hours
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Special Hours:</strong> During examination period, library remains open from 8:00 AM to 5:00 PM on all working days including Saturdays.
                </div>
                <table class="table table-sm">
                    <tbody>
                        <tr>
                            <td><strong>Monday - Friday</strong></td>
                            <td>8:00 AM - 5:00 PM</td>
                        </tr>
                        <tr>
                            <td><strong>Saturday</strong></td>
                            <td>8:00 AM - 5:00 PM</td>
                        </tr>
                        <tr>
                            <td><strong>Sunday</strong></td>
                            <td>Closed</td>
                        </tr>
                        <tr>
                            <td><strong>Holidays</strong></td>
                            <td>Closed</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-bolt me-2"></i>Quick Actions
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-primary search-catalog-btn">
                        <i class="fas fa-search me-2"></i>Search Catalog
                    </button>
                    <button class="btn btn-success view-reservations-btn">
                        <i class="fas fa-bookmark me-2"></i>View Reservations
                    </button>
                    <button class="btn btn-info borrowing-history-btn">
                        <i class="fas fa-history me-2"></i>Borrowing History
                    </button>
                    <button class="btn btn-warning pay-fines-btn">
                        <i class="fas fa-credit-card me-2"></i>Pay Fines
                    </button>
                </div>
            </div>
        </div>

        <!-- Account Summary -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-user me-2"></i>Account Summary
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-2">
                        <h4 class="text-primary">5</h4>
                        <small>Books Issued</small>
                    </div>
                    <div class="col-6 mb-2">
                        <h4 class="text-success">3</h4>
                        <small>Reservations</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-warning">₹50</h4>
                        <small>Pending Fines</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-info">15</h4>
                        <small>Days Left</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Digital Resources -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-laptop me-2"></i>Digital Resources
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <a href="#" class="list-group-item list-group-item-action px-0 digital-resource-btn" data-resource="E-Books Collection">
                        <i class="fas fa-file-pdf text-danger me-2"></i>E-Books Collection
                    </a>
                    <a href="#" class="list-group-item list-group-item-action px-0 digital-resource-btn" data-resource="Online Journals">
                        <i class="fas fa-newspaper text-primary me-2"></i>Online Journals
                    </a>
                    <a href="#" class="list-group-item list-group-item-action px-0 digital-resource-btn" data-resource="Research Databases">
                        <i class="fas fa-database text-success me-2"></i>Research Databases
                    </a>
                    <a href="#" class="list-group-item list-group-item-action px-0 digital-resource-btn" data-resource="Video Lectures">
                        <i class="fas fa-video text-warning me-2"></i>Video Lectures
                    </a>
                    <a href="#" class="list-group-item list-group-item-action px-0 digital-resource-btn" data-resource="Thesis Repository">
                        <i class="fas fa-graduation-cap text-info me-2"></i>Thesis Repository
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // My Bookmarks button
    const myBookmarksBtn = document.getElementById('myBookmarksBtn');
    if (myBookmarksBtn) {
        myBookmarksBtn.addEventListener('click', function() {
            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Loading...';
            this.disabled = true;
            
            // Simulate loading process
            setTimeout(() => {
                // Reset button
                this.innerHTML = originalText;
                this.disabled = false;
                
                // Show empty message
                showInfoMessage('It is currently empty');
            }, 1200);
        });
    }
    
    // Search functionality
    const searchBtn = document.getElementById('searchBtn');
    const searchForm = document.querySelector('form');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const searchTerm = this.querySelector('input[type="text"]').value;
            const category = this.querySelector('select').value;
            
            if (searchTerm.trim()) {
                // Show loading state
                searchBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Searching...';
                searchBtn.disabled = true;
                
                setTimeout(() => {
                    // Reset button
                    searchBtn.innerHTML = '<i class="fas fa-search me-1"></i>Search';
                    searchBtn.disabled = false;
                    
                    // Show search results message
                    showSuccessMessage(`Found 15 results for "${searchTerm}" in ${category || 'All Categories'}`);
                }, 2000);
            } else {
                showInfoMessage('Please enter a search term');
            }
        });
    }
    
    // Renew book functionality
    const renewButtons = document.querySelectorAll('.renew-btn');
    renewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const bookTitle = this.closest('tr').querySelector('strong').textContent;
            
            // Show confirmation dialog
            if (confirm(`Do you want to renew "${bookTitle}"?`)) {
                // Show loading state
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Renewing...';
                this.disabled = true;
                
                // Simulate renewal process
                setTimeout(() => {
                    // Change button to renewed state
                    this.innerHTML = '<i class="fas fa-check"></i> Renewed';
                    this.classList.remove('btn-outline-primary', 'btn-outline-warning');
                    this.classList.add('btn-success');
                    
                    // Show success message
                    showSuccessMessage(`"${bookTitle}" has been renewed successfully`);
                }, 2000);
            }
        });
    });
    
    // Return book functionality
    const returnButtons = document.querySelectorAll('.return-btn');
    returnButtons.forEach(button => {
        button.addEventListener('click', function() {
            const bookTitle = this.closest('tr').querySelector('strong').textContent;
            
            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            this.disabled = true;
            
            // Simulate return process
            setTimeout(() => {
                // Reset button
                this.innerHTML = originalText;
                this.disabled = false;
                
                // Show return message
                showInfoMessage(`Please return "${bookTitle}" to the library desk`);
            }, 1500);
        });
    });
    
    // Reserve book functionality
    const reserveButtons = document.querySelectorAll('.reserve-btn');
    reserveButtons.forEach(button => {
        button.addEventListener('click', function() {
            const bookTitle = this.closest('.card-body').querySelector('.card-title').textContent;
            
            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            this.disabled = true;
            
            // Simulate reservation process
            setTimeout(() => {
                // Change button to reserved state
                this.innerHTML = '<i class="fas fa-check"></i> Reserved';
                this.classList.remove('btn-primary');
                this.classList.add('btn-success');
                
                // Show success message
                showSuccessMessage(`"${bookTitle}" has been reserved successfully`);
            }, 1800);
        });
    });
    
    // Quick Actions buttons
    const searchCatalogBtn = document.querySelector('.search-catalog-btn');
    if (searchCatalogBtn) {
        searchCatalogBtn.addEventListener('click', function() {
            // Scroll to search section
            document.querySelector('.card-header').scrollIntoView({ behavior: 'smooth' });
            showInfoMessage('Search catalog section highlighted');
        });
    }
    
    const viewReservationsBtn = document.querySelector('.view-reservations-btn');
    if (viewReservationsBtn) {
        viewReservationsBtn.addEventListener('click', function() {
            showLoadingAndMessage(this, 'You have 3 active reservations');
        });
    }
    
    const borrowingHistoryBtn = document.querySelector('.borrowing-history-btn');
    if (borrowingHistoryBtn) {
        borrowingHistoryBtn.addEventListener('click', function() {
            showLoadingAndMessage(this, 'You have borrowed 45 books in total this year');
        });
    }
    
    const payFinesBtn = document.querySelector('.pay-fines-btn');
    if (payFinesBtn) {
        payFinesBtn.addEventListener('click', function() {
            showLoadingAndMessage(this, 'Your current fine is ₹50. Redirecting to payment...');
        });
    }
    
    // Digital Resources functionality
    const digitalResourceButtons = document.querySelectorAll('.digital-resource-btn');
    digitalResourceButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const resourceName = this.getAttribute('data-resource');
            
            // Add loading effect
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
            
            setTimeout(() => {
                // Reset text
                this.innerHTML = originalText;
                
                // Show access message
                showSuccessMessage(`Accessing ${resourceName}... Opening in new window`);
            }, 1500);
        });
    });
    
    // Helper function for loading and message
    function showLoadingAndMessage(button, message) {
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
        button.disabled = true;
        
        setTimeout(() => {
            // Reset button
            button.innerHTML = originalText;
            button.disabled = false;
            
            // Show message
            showInfoMessage(message);
        }, 1500);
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
        
        document.body.appendChild(alertDiv);
        
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 4000);
    }
    
    // Function to show styled info message
    function showInfoMessage(message) {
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
        
        document.body.appendChild(alertDiv);
        
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 4000);
    }
    
    // Add hover effects to book cards
    const bookCards = document.querySelectorAll('.card');
    bookCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 4px 8px rgba(0,0,0,0.1)';
            this.style.transition = 'all 0.3s ease';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '';
        });
    });
});
</script>

<style>
.card:hover {
    transition: all 0.3s ease;
}

.table-hover tbody tr:hover {
    background-color: rgba(0,123,255,0.1);
}

.badge {
    font-size: 0.75em;
}

.alert {
    border-radius: 8px;
}

.btn {
    border-radius: 6px;
}

.card {
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    font-weight: 600;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .card-body {
        padding: 1rem;
    }
}
</style>