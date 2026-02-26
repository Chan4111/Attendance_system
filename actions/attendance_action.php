<?php
session_start();
require_once '../config/db.php';

// 1. Security Check: Redirect to login if session is missing
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role_id = $_SESSION['role_id'];
$date = date('Y-m-d');
$time = date('Y-m-d H:i:s');
$current_time_only = date('H:i:s');

// Reliable IP Detection
$user_ip = !empty($_SERVER['HTTP_CLIENT_IP']) ? $_SERVER['HTTP_CLIENT_IP'] :
    (!empty($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR']);

if (isset($_POST['type'])) {

    // 2. Role Check: Block Super Admin from marking attendance
    if ($role_id == 1) {
        $_SESSION['error'] = "Super Admin cannot mark attendance.";
        header("Location: ../super_admin/dashboard.php");
        exit;
    }

    // 3. Dynamic Settings Fetch (Time, IP, and Grace Period)
    $settingsStmt = $pdo->query("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('office_start_time', 'office_ip_address', 'grace_period')");
    $settings = $settingsStmt->fetchAll(PDO::FETCH_KEY_PAIR);

    $allowed_office_ip = $settings['office_ip_address'] ?? '';
    $office_start = $settings['office_start_time'] ?? '09:15';
    $grace = (int) ($settings['grace_period'] ?? 0);

    // Calculate Final Cut-off including Grace Period
    $late_cutoff = date('H:i:s', strtotime("+$grace minutes", strtotime($office_start)));

    // 4. Office Wi-Fi (IP) Restriction Check
    if ($user_ip !== $allowed_office_ip) {
        $_SESSION['error'] = "Access Denied: You must be connected to Office Wi-Fi! (Your IP: $user_ip)";
        $redirect = ($role_id == 2) ? "../admin/dashboard.php" : "../employee/dashboard.php";
        header("Location: " . $redirect);
        exit;
    }

    // --- CLOCK IN LOGIC (Allowed once per day) ---
    if ($_POST['type'] == 'in') {
        $check = $pdo->prepare("SELECT * FROM attendance WHERE user_id = ? AND attendance_date = ?");
        $check->execute([$user_id, $date]);

        if ($check->rowCount() == 0) {
            // Determine Status based on Cut-off
            $status = ($current_time_only > $late_cutoff) ? 'Late' : 'Present';
            $reason = isset($_POST['late_reason']) ? trim($_POST['late_reason']) : null;

            $stmt = $pdo->prepare("INSERT INTO attendance (user_id, attendance_date, clock_in, ip_address, status, late_reason) VALUES (?,?,?,?,?,?)");
            if ($stmt->execute([$user_id, $date, $time, $user_ip, $status, $reason])) {
                $_SESSION['msg'] = "Clocked-In Successfully! Status: $status";
            } else {
                $_SESSION['error'] = "Database error. Please try again.";
            }
        } else {
            $_SESSION['error'] = "You have already clocked in for today.";
        }
    }

    // --- CLOCK OUT LOGIC (Supports multiple updates for overtime) ---
    elseif ($_POST['type'] == 'out') {
        // Check if an entry exists for today (even if clock_out is already filled)
        $check_in = $pdo->prepare("SELECT * FROM attendance WHERE user_id = ? AND attendance_date = ?");
        $check_in->execute([$user_id, $date]);

        if ($check_in->rowCount() > 0) {
            // Update the clock_out column with the current time
            $stmt = $pdo->prepare("UPDATE attendance SET clock_out = ? WHERE user_id = ? AND attendance_date = ?");
            if ($stmt->execute([$time, $user_id, $date])) {
                $_SESSION['msg'] = "Clock-Out updated successfully at " . date('H:i A');
            }
        } else {
            $_SESSION['error'] = "Error: You must Clock-In first.";
        }
    }

    // Final Redirection
    $redirect = ($role_id == 2) ? "../admin/dashboard.php" : "../employee/dashboard.php";
    header("Location: " . $redirect);
    exit;
}
