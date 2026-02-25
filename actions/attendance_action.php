<?php
session_start();
require_once '../config/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$date = date('Y-m-d');
$time = date('Y-m-d H:i:s');
$current_time_only = date('H:i:s');
$ip = $_SERVER['REMOTE_ADDR'];

if (isset($_POST['type'])) {
    
    // --- CLOCK IN LOGIC ---
    if ($_POST['type'] == 'in') {
        // Check karein ki kya aaj pehle se clock-in ho chuka hai?
        $check = $pdo->prepare("SELECT * FROM attendance WHERE user_id = ? AND attendance_date = ?");
        $check->execute([$user_id, $date]);
        
        if ($check->rowCount() == 0) {
            // Setting Office Time (Jaise 09:15 AM)
            $office_start_time = "09:15:00";
            
            // Agar current time office time se zyada hai toh 'Late', warna 'Present'
            $status = ($current_time_only > $office_start_time) ? 'Late' : 'Present';
            
            $stmt = $pdo->prepare("INSERT INTO attendance (user_id, attendance_date, clock_in, ip_address, status) VALUES (?,?,?,?,?)");
            $stmt->execute([$user_id, $date, $time, $ip, $status]);
            
            $_SESSION['msg'] = "Clocked-In Successfully!";
        } else {
            $_SESSION['error'] = "Aap aaj pehle hi login kar chuke hain.";
        }
    } 

    // --- CLOCK OUT LOGIC ---
    elseif ($_POST['type'] == 'out') {
        // Check karein ki kya aaj ka Clock-In exist karta hai aur Clock-Out abhi khali hai?
        $check_in = $pdo->prepare("SELECT * FROM attendance WHERE user_id = ? AND attendance_date = ? AND clock_out IS NULL");
        $check_in->execute([$user_id, $date]);

        if ($check_in->rowCount() > 0) {
            $stmt = $pdo->prepare("UPDATE attendance SET clock_out = ? WHERE user_id = ? AND attendance_date = ? AND clock_out IS NULL");
            $stmt->execute([$time, $user_id, $date]);
            $_SESSION['msg'] = "Clocked-Out Successfully!";
        } else {
            $_SESSION['error'] = "Pehle Clock-In karein ya aap pehle hi logout kar chuke hain.";
        }
    }
    
    // Wapas Employee Dashboard par bhej dein
    header("Location: ../employee/dashboard.php");
    exit;
}
