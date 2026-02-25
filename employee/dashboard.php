<?php 
// Dashboard Protection: Sirf logged-in employees (Role 3) ke liye
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../index.php");
    exit;
}

require_once '../config/db.php'; 
include '../includes/header.php'; 

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// Aaj ki attendance status check karein
$stmt = $pdo->prepare("SELECT * FROM attendance WHERE user_id = ? AND attendance_date = ?");
$stmt->execute([$user_id, $today]);
$att = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <!-- Clock Card -->
            <div class="card shadow-sm border-0 mb-4 text-center p-3 bg-light">
                <h2 id="liveClock" class="fw-bold text-primary mb-0">00:00:00</h2>
                <p class="text-muted small mb-0"><?= date('l, d F Y') ?></p>
            </div>

            <!-- Attendance Action Card -->
            <div class="card shadow border-0 overflow-hidden">
                <div class="card-header bg-white border-0 pt-4 text-center">
                    <h5 class="fw-bold">Daily Attendance</h5>
                </div>
                <div class="card-body px-4 pb-5 text-center">
                    
                    <?php if (!$att): ?>
                        <!-- Case 1: Naya Clock-In -->
                        <div class="mb-4">
                            <i class="bi bi-clock-history text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">Aapne abhi tak login nahi kiya hai.</p>
                        </div>
                        <form action="../actions/attendance_action.php" method="POST">
                            <input type="hidden" name="type" value="in">
                            <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm rounded-pill fw-bold">
                                CLOCK IN <i class="bi bi-box-arrow-in-right ms-2"></i>
                            </button>
                        </form>

                    <?php elseif ($att['clock_out'] == NULL): ?>
                        <!-- Case 2: Clock-Out pending -->
                        <div class="mb-4">
                            <div class="badge bg-success-subtle text-success p-2 mb-2 rounded-pill px-3">Status: Working</div>
                            <h6 class="text-muted">In Time: <span class="text-dark fw-bold"><?= date('H:i A', strtotime($att['clock_in'])) ?></span></h6>
                        </div>
                        <form action="../actions/attendance_action.php" method="POST">
                            <input type="hidden" name="type" value="out">
                            <button type="submit" class="btn btn-danger btn-lg w-100 shadow-sm rounded-pill fw-bold">
                                CLOCK OUT <i class="bi bi-box-arrow-right ms-2"></i>
                            </button>
                        </form>

                    <?php else: ?>
                        <!-- Case 3: Dono ho chuke hain -->
                        <div class="alert alert-info border-0 rounded-4 py-4">
                            <i class="bi bi-check-circle-fill text-info mb-2" style="font-size: 2rem;"></i>
                            <h5 class="fw-bold">Shift Completed!</h5>
                            <hr>
                            <div class="row">
                                <div class="col-6 border-end">
                                    <small class="text-muted d-block">IN</small>
                                    <strong><?= date('H:i A', strtotime($att['clock_in'])) ?></strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">OUT</small>
                                    <strong><?= date('H:i A', strtotime($att['clock_out'])) ?></strong>
                                </div>
                            </div>
                        </div>
                        <p class="text-muted small">Kal milte hain! Have a great evening.</p>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Simple JS for Live Clock -->
<script>
    function updateClock() {
        const now = new Date();
        document.getElementById('liveClock').innerText = now.toLocaleTimeString('en-GB');
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

<!-- Bootstrap Icons Link (Agar header mein nahi hai toh) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net">

<?php include '../includes/footer.php'; ?>
