<?php 
require_once '../config/db.php'; 
include '../includes/header.php'; 

// Check if user is Super Admin (Role 1)
if ($_SESSION['role_id'] != 1) {
    header("Location: ../index.php");
    exit;
}

// 1. Total Employees Count
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role_id = 3");
$total_employees = $stmt->fetchColumn();

// 2. Today's Present Count
$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE attendance_date = ? AND clock_in IS NOT NULL");
$stmt->execute([$today]);
$present_today = $stmt->fetchColumn();

// 3. Pending Leaves Count
$stmt = $pdo->query("SELECT COUNT(*) FROM leaves WHERE status = 'Pending'");
$pending_leaves = $stmt->fetchColumn();

// 4. Recent Attendance List (Latest 5)
$stmt = $pdo->query("SELECT a.*, u.full_name FROM attendance a JOIN users u ON a.user_id = u.user_id ORDER BY a.attendance_id DESC LIMIT 5");
$recent_attendance = $stmt->fetchAll();
?>

<div class="container mt-4">
    <h2 class="mb-4">Super Admin Dashboard</h2>

    <!-- Quick Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body">
                    <h5>Total Employees</h5>
                    <h2><?php echo $total_employees; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body">
                    <h5>Present Today</h5>
                    <h2><?php echo $present_today; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark shadow-sm">
                <div class="card-body">
                    <h5>Pending Leaves</h5>
                    <h2><?php echo $pending_leaves; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Activity Table -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white"><strong>Recent Attendance Activity</strong></div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Employee</th>
                                <th>Status</th>
                                <th>In Time</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_attendance as $row): ?>
                            <tr>
                                <td><?php echo $row['full_name']; ?></td>
                                <td><span class="badge <?php echo ($row['status'] == 'Late') ? 'bg-danger' : 'bg-success'; ?>"><?php echo $row['status']; ?></span></td>
                                <td><?php echo date('H:i', strtotime($row['clock_in'])); ?></td>
                                <td><small class="text-muted"><?php echo $row['ip_address']; ?></small></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Actions Sidebar -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white"><strong>Quick Actions</strong></div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="manage_users.php" class="btn btn-outline-primary text-start">Add New Employee</a>
                        <a href="../admin/view_attendance.php" class="btn btn-outline-secondary text-start">View Detailed Reports</a>
                        <a href="settings.php" class="btn btn-outline-dark text-start">System Configuration</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
