<?php
session_start();
// Agar pehle se login hai toh sahi dashboard par bhej do
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role_id'] == 1) header("Location: super_admin/dashboard.php");
    elseif ($_SESSION['role_id'] == 2) header("Location: admin/dashboard.php");
    else header("Location: employee/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hii Attendance | Login</title>
    <!-- Fixed Bootstrap Link -->
    <link href="https://cdn.jsdelivr.net" rel="stylesheet">
    <style>
        body { background: #f0f2f5; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .login-card { width: 100%; max-width: 400px; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); background: #fff; }
        .btn-primary { background: #4e73df; border: none; }
        .btn-primary:hover { background: #2e59d9; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-primary">Hii Attendance</h3>
        <p class="text-muted small">Apne account se login karein</p>
    </div>
    
    <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-danger py-2 small text-center" role="alert">
            Galat Email ya Password!
        </div>
    <?php endif; ?>

    <form action="actions/login_action.php" method="POST">
        <div class="mb-3">
            <label class="form-label small fw-semibold">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="name@company.com" required>
        </div>
        <div class="mb-4">
            <label class="form-label small fw-semibold">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">LOGIN</button>
    </form>
    
    <div class="text-center mt-4">
        <p class="text-muted" style="font-size: 12px;">&copy; 2024 Hii Attendance System</p>
    </div>
</div>

</body>
</html>
