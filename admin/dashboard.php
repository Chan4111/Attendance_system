<?php 
session_start();
require_once '../config/db.php'; 
include '../includes/header.php'; 

// Security Check: Only Admin (Role 2) or Super Admin (Role 1)
if (!isset($_SESSION['user_id']) || ($_SESSION['role_id'] != 2 && $_SESSION['role_id'] != 1)) {
    header("Location: ../index.php");
    exit;
}

$today = date('Y-m-d');

// 1. Count Present Today
$stmt = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE attendance_date = ?");
$stmt->execute([$today]);
$present_count = $stmt->fetchColumn();

// 2. Count Late Arrivals Today
$stmt = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE attendance_date = ? AND status = 'Late'");
$stmt->execute([$today]);
$late_count = $stmt->fetchColumn();

// 3. Count Pending Leaves
$stmt = $pdo->query("SELECT COUNT(*) FROM leaves WHERE status = 'Pending'");
$pending_leaves = $stmt->fetchColumn();

// 4. Fetch Recent Attendance (Top 5)
$stmt = $pdo->prepare("SELECT a.*, u.full_name FROM attendance a 
                       JOIN users u ON a.user_id = u.user_id 
                       WHERE a.attendance_date = ? 
                       ORDER BY a.clock_in DESC LIMIT 5");
$stmt->execute([$today]);
$recent_list = $stmt->fetchAll();
?>

<div class="container mt-4">
    <div class="row align-items-center mb-4">
        <div class="col-md-8">
            <h3 class="fw-bold text-dark mb-0">Admin / HR Operations</h3>
            <p class="text-muted small">Live monitoring and workforce management dashboard.</p>
        </div>
        <!-- Real-time Clock for Admin -->
        <div class="col-md-4 text-md-end text-center p-3 bg-white shadow-sm rounded-4 border-0">
            <h4 id="liveClock" class="fw-bold text-primary mb-0">00:00:00</h4>
            <small class="text-muted"><?= date('l, d F Y') ?></small>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if(isset($_SESSION['msg'])): ?>
        <div class="alert alert-success py-2 border-0 shadow-sm small text-center">
            <?= $_SESSION['msg']; unset($_SESSION['msg']); ?>
        </div>
    <?php endif; ?>

    <!-- Quick Stats Cards -->
    <div class="row g-3 mb-4 text-center">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success text-white py-2">
                <div class="card-body">
                    <h6 class="text-uppercase small fw-bold opacity-75">Present Today</h6>
                    <h2 class="mb-0 fw-bold"><?= $present_count ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-warning text-dark py-2">
                <div class="card-body">
                    <h6 class="text-uppercase small fw-bold opacity-75">Late Arrivals</h6>
                    <h2 class="mb-0 fw-bold"><?= $late_count ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-danger text-white py-2">
                <div class="card-body">
                    <h6 class="text-uppercase small fw-bold opacity-75">Pending Leaves</h6>
                    <h2 class="mb-0 fw-bold"><?= $pending_leaves ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Today's Recent Activity -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 fw-bold border-bottom d-flex justify-content-between">
                    <span><i class="bi bi-activity me-2 text-primary"></i>Recent Punch-Ins</span>
                    <span class="badge bg-light text-dark small fw-normal"><?= date('M d') ?></span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr class="small text-muted text-uppercase">
                                    <th class="ps-4">Employee</th>
                                    <th>In Time</th>
                                    <th class="pe-4">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_list as $row): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold"><?= $row['full_name'] ?></div>
                                    </td>
                                    <td><?= date('H:i A', strtotime($row['clock_in'])) ?></td>
                                    <td class="pe-4">
                                        <span class="badge rounded-pill px-3 <?= ($row['status'] == 'Late') ? 'bg-danger-subtle text-danger border border-danger' : 'bg-success-subtle text-success border border-success' ?>">
                                            <?= $row['status'] ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(count($recent_list) == 0): ?>
                                    <tr><td colspan="3" class="text-center py-5 text-muted small">No activity recorded today yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-center border-0 py-3">
                    <a href="view_attendance.php" class="small text-decoration-none fw-bold">Full Activity Log →</a>
                </div>
            </div>
        </div>

        <!-- HR Actions & Quick Links -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 fw-bold border-bottom">Management Tools</div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="approve_leaves.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 py-3">
                            <span><i class="bi bi-calendar2-check-fill me-2 text-danger"></i>Approve Leaves</span>
                            <span class="badge bg-danger rounded-pill"><?= $pending_leaves ?></span>
                        </a>
                        <a href="view_attendance.php" class="list-group-item list-group-item-action px-0 py-3">
                            <i class="bi bi-clipboard-data-fill me-2 text-primary"></i>Daily Reports
                        </a>
                        <a href="../employee/dashboard.php" class="list-group-item list-group-item-action px-0 py-3 text-dark fw-bold">
                            <i class="bi bi-person-badge-fill me-2"></i>My Self Attendance
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Quick System Check -->
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body py-3">
                    <small class="text-muted"><i class="bi bi-info-circle me-1"></i> Late marking is based on current [Settings] configuration.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Clock Script -->
<script>
    function updateClock() {
        const now = new Date();
        document.getElementById('liveClock').innerText = now.toLocaleTimeString('en-GB');
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

<?php include '../includes/footer.php'; ?>
