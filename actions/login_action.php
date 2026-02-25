<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Sirf 'active' users ko allow karein
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'active' LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Security: Naya session ID banayein
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role_id'] = $user['role_id'];
        $_SESSION['user_name'] = $user['full_name'];

        // Role-wise redirection
        if ($user['role_id'] == 1) {
            header("Location: ../super_admin/dashboard.php");
        } elseif ($user['role_id'] == 2) {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../employee/dashboard.php");
        }
    } else {
        // Galat login par wapas index par error ke saath
        header("Location: ../index.php?error=1");
    }
    exit;
}
