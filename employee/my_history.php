<?php 
session_start();
require_once '../config/db.php'; 
include '../includes/header.php'; 

// Security: Sirf Employee (Role 3) access kar sake
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Filters: Default current month
$selected_month = isset($_GET['month']) ? $_GET['month'] : date('m');
$selected_year = isset($_GET['year']) ? $_GET['year'] : date('Y');

// Query: Employee ka personal attendance record fetch karna
$stmt = $pdo->prepare("SELECT * FROM attendance 
                       WHERE user_id = ? 
                       AND MONTH(attendance_date) = ? 
                       AND YEAR(attendance_date) = ? 
                       ORDER BY attendance_date DESC");
$stmt->execute([$user_id, $selected_month, $selected_year]);
$history = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h3 class="fw-bold"><i class="bi bi-calendar-check me-2 text-primary"></i>My Attendance History</h3>
        </div>
        
        <!-- Month/Year Filter Form -->
        <div class="col-md-6 text-end">
            <form method="GET" class="row g-2 justify-content-end">
                <div class="col-auto">
                    <select name="month" class="form-select form-select-sm">
                        <?php for($m=1; $m<=12; $m++): ?>
                            <option value="<?= sprintf('%02d', $m) ?>" <?= ($selected_month == $m) ? 'selected' : '' ?>>
                                <?= date('F', mktime(0, 0, 0, $m, 1)) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <input type="number" name="year" class="form-control form-control-sm" value="<?= $selected_year ?>" style="width: 80px;">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary btn-sm px-3">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Clock In</th>
                        <th>Clock Out</th>
                        <th>Status</th>
                        <th class="text-center">Working Hrs</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($history) > 0): ?>
                        <?php foreach($history as $row): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark"><?= date('d M, Y', strtotime($row['attendance_date'])) ?></div>
                                <small class="text-muted"><?= date('l', strtotime($row['attendance_date'])) ?></small>
                            </td>
                            <td class="text-success fw-semibold">
                                <?= date('H:i A', strtotime($row['clock_in'])) ?>
                            </td>
                            <td class="text-danger fw-semibold">
                                <?= ($row['clock_out']) ? date('H:i A', strtotime($row['clock_out'])) : '<span class="badge bg-secondary">Not Out</span>' ?>
                            </td>
                            <td>
                                <?php if($row['status'] == 'Present'): ?>
                                    <span class="badge bg-success-subtle text-success border border-success rounded-pill px-3">Present</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger rounded-pill px-3">Late</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php 
                                    if($row['clock_out']){
                                        $in = new DateTime($row['clock_in']);
                                        $out = new DateTime($row['clock_out']);
                                        $diff = $in->diff($out);
                                        echo $diff->format('%h hrs %i min');
                                    } else {
                                        echo "--";
                                    }
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-info-circle d-block mb-2" style="font-size: 2rem;"></i>
                                Is mahine ka koi record nahi mila.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
