<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Agar user login nahi hai toh login page par bhejein
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance System | Dashboard</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Hii Attendance</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <!-- Sabke liye common link -->
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">Home</a>
                </li>

                <!-- Role ke hisab se Links dikhana -->
                <?php if ($_SESSION['role_id'] == 1): // Super Admin ?>
                    <li class="nav-item"><a class="nav-link" href="manage_users.php">Manage Employees</a></li>
                    <li class="nav-item"><a class="nav-link" href="settings.php">System Settings</a></li>
                <?php endif; ?>

                <?php if ($_SESSION['role_id'] == 2): // Admin/HR ?>
                    <li class="nav-item"><a class="nav-link" href="view_attendance.php">Attendance Report</a></li>
                    <li class="nav-item"><a class="nav-link" href="approve_leaves.php">Leave Requests</a></li>
                <?php endif; ?>

                <?php if ($_SESSION['role_id'] == 3): // Employee ?>
                    <li class="nav-item"><a class="nav-link" href="my_history.php">My Attendance</a></li>
                    <li class="nav-item"><a class="nav-link" href="apply_leave.php">Apply Leave</a></li>
                <?php endif; ?>
            </ul>
            
            <div class="d-flex align-items-center text-white">
                <span class="me-3">Hi, <?php echo $_SESSION['user_name']; ?></span>
                <a href="../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>
        </div>
    </div>
</nav>
<div class="container">
