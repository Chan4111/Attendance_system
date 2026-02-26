<?php 
session_start();
require_once '../config/db.php'; 
include '../includes/header.php'; 

// Security: Only Super Admin
if ($_SESSION['role_id'] != 1) { header("Location: ../index.php"); exit; }

$logs = $pdo->query("SELECT l.*, u.full_name as admin_name 
                     FROM audit_logs l 
                     JOIN users u ON l.performed_by = u.user_id 
                     ORDER BY l.timestamp DESC")->fetchAll();
?>

<div class="container mt-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-shield-lock me-2 text-danger"></i>Security Audit Logs</h3>
    
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4">Timestamp</th>
                        <th>Performed By</th>
                        <th>Action</th>
                        <th>Target Employee</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($logs as $log): ?>
                    <tr>
                        <td class="ps-4 small text-muted"><?= date('d M, Y H:i A', strtotime($log['timestamp'])) ?></td>
                        <td><span class="badge bg-light text-dark border"><?= $log['admin_name'] ?></span></td>
                        <td><span class="text-danger fw-bold small"><?= $log['action_type'] ?></span></td>
                        <td><strong><?= $log['target_name'] ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
