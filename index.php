<?php
session_start();


$student = [
    'name' => 'Namrata Chaurasiya',
    'id' => '20232417010',
    'department' => 'Information Technology',
    'semester' => '5th Semester',
    'year' => '2025-26',
    'email' => '20232417010@siwscollege.edu.in',
    'phone' => '9321748474',
    'photo' => 'assets/images/my%20pic.jpg',
    'dob' => 'November 25, 2004',
    'personal_email' => 'namratachaurasiya@444gmail.com',
    'emergency_contact' => '7718946654',
    'address' => '102/3, sarvodaya garden, near shree devi hospital, kalyan (west)-421301',
    'credits_earned' => 22,
    'admission_date' => 'July 16, 2023',
    'expected_graduation' => 'March 2026',
    'class_teacher' => 'Gayatri',
    'academic_advisor' => 'Rani Santa'
];

$current_page = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - College Portal</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/enhanced-style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap me-2"></i>
                Student Portal
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <img src="<?php echo $student['photo']; ?>" alt="Profile" class="rounded-circle me-2" width="30" height="30">
                            <?php echo $student['name']; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=profile"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="?page=settings"><i class="fas fa-cog me-2"></i>Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'dashboard' ? 'active' : ''; ?>" href="?page=dashboard">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'profile' ? 'active' : ''; ?>" href="?page=profile">
                                <i class="fas fa-user me-2"></i>Profile
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'courses' ? 'active' : ''; ?>" href="?page=courses">
                                <i class="fas fa-book me-2"></i>Courses
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'timetable' ? 'active' : ''; ?>" href="?page=timetable">
                                <i class="fas fa-calendar-alt me-2"></i>Timetable
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'assignments' ? 'active' : ''; ?>" href="?page=assignments">
                                <i class="fas fa-tasks me-2"></i>Assignments
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'attendance' ? 'active' : ''; ?>" href="?page=attendance">
                                <i class="fas fa-calendar-check me-2"></i>Attendance
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'grades' ? 'active' : ''; ?>" href="?page=grades">
                                <i class="fas fa-chart-bar me-2"></i>Grades
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'exams' ? 'active' : ''; ?>" href="?page=exams">
                                <i class="fas fa-clipboard-list me-2"></i>Exams
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'notices' ? 'active' : ''; ?>" href="?page=notices">
                                <i class="fas fa-bullhorn me-2"></i>Notices
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'fees' ? 'active' : ''; ?>" href="?page=fees">
                                <i class="fas fa-credit-card me-2"></i>Fee Payment
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'library' ? 'active' : ''; ?>" href="?page=library">
                                <i class="fas fa-book-open me-2"></i>Library
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'contact' ? 'active' : ''; ?>" href="?page=contact">
                                <i class="fas fa-phone me-2"></i>Contact
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <?php
                switch($current_page) {
                    case 'profile':
                        include 'pages/profile.php';
                        break;
                    case 'courses':
                        include 'pages/courses.php';
                        break;
                    case 'assignments':
                        include 'pages/assignments.php';
                        break;
                    case 'attendance':
                        include 'pages/attendance.php';
                        break;
                    case 'grades':
                        include 'pages/grades.php';
                        break;
                    case 'exams':
                        include 'pages/exams.php';
                        break;
                    case 'notices':
                        include 'pages/notices.php';
                        break;
                    case 'timetable':
                        include 'pages/timetable.php';
                        break;
                    case 'fees':
                        include 'pages/fees.php';
                        break;
                    case 'library':
                        include 'pages/library.php';
                        break;
                    case 'contact':
                        include 'pages/contact.php';
                        break;
                    default:
                        include 'pages/dashboard.php';
                        break;
                }
                ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="assets/js/script.js"></script>
    <script src="assets/js/enhanced-script.js"></script>
    <script>
        
        AOS.init({
            duration: 1000,
            easing: 'ease-in-out-cubic',
            once: true
        });
    </script>
</body>
</html>