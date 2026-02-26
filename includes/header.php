<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security: Redirect to login if user is not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

// Extract current page name for active link highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hii Attendance | <?= ucwords(str_replace(['_', '.php'], [' ', ''], $current_page)) ?></title>
    
    <!-- FIXED Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net" rel="stylesheet">
    
    <!-- FIXED Google Fonts (Nunito) -->
    <link href="https://fonts.googleapis.com" rel="stylesheet">
    
    <!-- FIXED Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net">
    
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">

    <style>
        body { font-family: 'Nunito', sans-serif; background-color: #f8f9fc; }
        .navbar { background: linear-gradient(135deg, #4e73df 0%, #224abe 100%) !important; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .nav-link { font-weight: 600; color: rgba(255,255,255,0.8) !important; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { color: #fff !important; transform: translateY(-1px); }
        .navbar-brand { font-weight: 700; letter-spacing: 1px; }
        .sticky-top { z-index: 1020; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            <i class="bi bi-clock-fill me-2 text-warning"></i>Hii Attendance
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>" href="dashboard.php">
                        <i class="bi bi-house-door me-1"></i> Home
                    </a>
                </li>

                <!-- ROLE 1: SUPER ADMIN (System & Audit) -->
                <?php if ($_SESSION['role_id'] == 1): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'manage_users.php') ? 'active' : '' ?>" href="manage_users.php">
                            <i class="bi bi-people me-1"></i> Manage Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'activity_logs.php') ? 'active' : '' ?>" href="activity_logs.php">
                            <i class="bi bi-shield-lock me-1"></i> Activity Logs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'settings.php') ? 'active' : '' ?>" href="settings.php">
                            <i class="bi bi-gear me-1"></i> Settings
                        </a>
                    </li>
                <?php endif; ?>

                <!-- ROLE 2: ADMIN / HR (Operations) -->
                <?php if ($_SESSION['role_id'] == 2): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'view_attendance.php') ? 'active' : '' ?>" href="view_attendance.php">
                            <i class="bi bi-file-earmark-bar-graph me-1"></i> Reports
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'approve_leaves.php') ? 'active' : '' ?>" href="approve_leaves.php">
                            <i class="bi bi-calendar-check me-1"></i> Leaves
                        </a>
                    </li>
                <?php endif; ?>

                <!-- ROLE 3: EMPLOYEE (Attendance & History) -->
                <?php if ($_SESSION['role_id'] == 3): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'my_history.php') ? 'active' : '' ?>" href="my_history.php">
                            <i class="bi bi-clock-history me-1"></i> History
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'apply_leave.php') ? 'active' : '' ?>" href="apply_leave.php">
                            <i class="bi bi-calendar-plus me-1"></i> Apply Leave
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
            
            <div class="d-flex align-items-center">
                <div class="text-white me-3 d-none d-lg-block">
                    <small class="opacity-75">Hi,</small> 
                    <span class="fw-bold"><?php echo explode(' ', $_SESSION['user_name'])[0]; ?></span>
                </div>
                <a href="../logout.php" class="btn btn-light btn-sm fw-bold px-3 rounded-pill text-primary shadow-sm" onclick="return confirm('Do you really want to logout?')">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="container py-4"> <!-- Main Content Injection Point -->
