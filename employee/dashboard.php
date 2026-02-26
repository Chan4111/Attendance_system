<?php 
// Dashboard Protection: Only Role 3
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../index.php");
    exit;
}

require_once '../config/db.php'; 
include '../includes/header.php'; 

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// Fetch Settings for Late Logic & Grace Period
$setStmt = $pdo->query("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('office_start_time', 'grace_period')");
$settings = $setStmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Attendance status check for today
$stmt = $pdo->prepare("SELECT * FROM attendance WHERE user_id = ? AND attendance_date = ?");
$stmt->execute([$user_id, $today]);
$att = $stmt->fetch(PDO::FETCH_ASSOC);

// Late Calculation Logic
$office_start = $settings['office_start_time'] ?? '09:15';
$grace = (int)($settings['grace_period'] ?? 0);
$cutoff = date('H:i:s', strtotime("+$grace minutes", strtotime($office_start)));
$is_late_now = (date('H:i:s') > $cutoff);
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <!-- Flash Messages -->
            <?php if(isset($_SESSION['msg'])): ?>
                <div class="alert alert-success py-2 text-center small border-0 shadow-sm mb-3">
                    <?= $_SESSION['msg']; unset($_SESSION['msg']); ?>
                </div>
            <?php endif; ?>
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger py-2 text-center small border-0 shadow-sm mb-3">
                    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <!-- Real-time Clock Card -->
            <div class="card shadow-sm border-0 mb-4 text-center p-3 bg-light">
                <h2 id="liveClock" class="fw-bold text-primary mb-0">00:00:00</h2>
                <p class="text-muted small mb-0"><?= date('l, d F Y') ?></p>
            </div>

            <!-- Attendance Action Card -->
            <div class="card shadow border-0 overflow-hidden">
                <div class="card-header bg-white border-0 pt-4 text-center">
                    <h5 class="fw-bold">Shift Management</h5>
                </div>
                <div class="card-body px-4 pb-5 text-center">
                    
                    <?php if (!$att): ?>
                        <!-- CASE 1: INITIAL CLOCK-IN -->
                        <div class="mb-4">
                            <i class="bi bi-clock-history text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">Ready to start your day?</p>
                        </div>
                        
                        <form action="../actions/attendance_action.php" method="POST">
                            <input type="hidden" name="type" value="in">
                            
                            <?php if($is_late_now): ?>
                                <div class="mb-3 text-start">
                                    <label class="small fw-bold text-danger">
                                        <i class="bi bi-exclamation-triangle-fill"></i> Late Arrival Reason:
                                    </label>
                                    <textarea name="late_reason" class="form-control form-control-sm" placeholder="Why are you late?" required></textarea>
                                </div>
                            <?php endif; ?>

                            <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm rounded-pill fw-bold">
                                CLOCK IN <i class="bi bi-box-arrow-in-right ms-2"></i>
                            </button>
                        </form>

                    <?php else: ?>
                        <!-- CASE 2: ACTIVE SHIFT / UPDATE CLOCK-OUT -->
                        <div class="mb-4">
                            <div class="badge bg-success-subtle text-success p-2 mb-3 rounded-pill px-3">
                                Status: <?= ($att['clock_out']) ? 'Work Extended' : 'Active Shift' ?>
                            </div>
                            
                            <div class="row bg-light rounded p-3 mb-3 mx-0">
                                <div class="col-6 border-end">
                                    <small class="text-muted d-block">START TIME</small>
                                    <strong class="text-dark"><?= date('H:i A', strtotime($att['clock_in'])) ?></strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">LATEST EXIT</small>
                                    <strong class="text-primary"><?= ($att['clock_out']) ? date('H:i A', strtotime($att['clock_out'])) : '--:--' ?></strong>
                                </div>
                            </div>

                            <?php if($att['clock_out']): ?>
                                <p class="small text-muted mb-0">Working extra? You can update your exit time below.</p>
                            <?php endif; ?>
                        </div>

                        <form action="../actions/attendance_action.php" method="POST">
                            <input type="hidden" name="type" value="out">
                            <button type="submit" class="btn btn-danger btn-lg w-100 shadow-sm rounded-pill fw-bold">
                                <?= ($att['clock_out']) ? 'UPDATE EXIT TIME' : 'CLOCK OUT' ?>
                                <i class="bi bi-arrow-repeat ms-2"></i>
                            </button>
                        </form>
                    <?php endif; ?>

                </div>
            </div>

            <!-- Dashboard Footer Links -->
            <div class="text-center mt-4 mb-5">
                <a href="my_history.php" class="text-decoration-none small fw-bold text-muted me-3">
                    <i class="bi bi-clock-history me-1"></i> My History
                </a>
                <span class="text-muted">|</span>
                <a href="apply_leave.php" class="text-decoration-none small fw-bold text-muted ms-3">
                    <i class="bi bi-calendar-plus me-1"></i> Apply Leave
                </a>
            </div>

        </div>
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        document.getElementById('liveClock').innerText = now.toLocaleTimeString('en-GB');
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

<!-- FIXED Bootstrap Icons Link -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net">

<?php include '../includes/footer.php'; ?>
