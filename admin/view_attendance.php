<?php 
session_start();
require_once '../config/db.php'; 
include '../includes/header.php'; 

// Security: Only Admin (2) or Super Admin (1)
if (!isset($_SESSION['role_id']) || ($_SESSION['role_id'] != 2 && $_SESSION['role_id'] != 1)) {
    header("Location: ../index.php");
    exit;
}

// Default filter values
$selected_month = $_GET['month'] ?? date('m');
$selected_year = $_GET['year'] ?? date('Y');
$selected_user = $_GET['user_id'] ?? '';

// 1. Fetch Employees for dropdown
$employees = $pdo->query("SELECT user_id, full_name FROM users WHERE role_id = 3 ORDER BY full_name ASC")->fetchAll();

// 2. Attendance Query with Late Reason
$query = "SELECT a.*, u.full_name, u.email 
          FROM attendance a 
          JOIN users u ON a.user_id = u.user_id 
          WHERE MONTH(a.attendance_date) = ? AND YEAR(a.attendance_date) = ?";

$params = [$selected_month, $selected_year];
if ($selected_user != '') {
    $query .= " AND a.user_id = ?";
    $params[] = $selected_user;
}

$query .= " ORDER BY a.attendance_date DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$records = $stmt->fetchAll();

// CSV Export Logic
if (isset($_GET['export'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="Attendance_Report_'.$selected_month.'_'.$selected_year.'.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Date', 'Employee', 'Clock In', 'Clock Out', 'Status', 'Work Hours', 'Late Reason']);
    foreach ($records as $r) {
        $work_hrs = '--';
        if($r['clock_out']) {
            $diff = (new DateTime($r['clock_in']))->diff(new DateTime($r['clock_out']));
            $work_hrs = $diff->format('%h:%I');
        }
        fputcsv($output, [$r['attendance_date'], $r['full_name'], $r['clock_in'], $r['clock_out'], $r['status'], $work_hrs, $r['late_reason']]);
    }
    fclose($output);
    exit;
}
?>

<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="bi bi-file-earmark-spreadsheet me-2 text-primary"></i>Operational Reports</h3>
        <div class="btn-group shadow-sm">
            <button onclick="window.print()" class="btn btn-outline-dark btn-sm"><i class="bi bi-printer me-1"></i> Print</button>
            <a href="?<?= $_SERVER['QUERY_STRING'] ?>&export=1" class="btn btn-success btn-sm"><i class="bi bi-file-excel me-1"></i> Export Excel</a>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card shadow-sm border-0 mb-4 bg-light p-3">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-bold">Employee</label>
                <select name="user_id" class="form-select border-0 shadow-sm">
                    <option value="">All Staff</option>
                    <?php foreach($employees as $emp): ?>
                        <option value="<?= $emp['user_id'] ?>" <?= ($selected_user == $emp['user_id']) ? 'selected' : '' ?>><?= $emp['full_name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Month</label>
                <select name="month" class="form-select border-0 shadow-sm">
                    <?php for($m=1; $m<=12; $m++): ?>
                        <option value="<?= sprintf('%02d', $m) ?>" <?= ($selected_month == $m) ? 'selected' : '' ?>><?= date('F', mktime(0, 0, 0, $m, 1)) ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Year</label>
                <input type="number" name="year" class="form-control border-0 shadow-sm" value="<?= $selected_year ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100 shadow-sm fw-bold">REFRESH REPORT</button>
            </div>
        </form>
    </div>

    <!-- Report Table -->
    <div class="card shadow border-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary text-uppercase small fw-bold">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Employee</th>
                        <th>In / Out</th>
                        <th>Status</th>
                        <th>Work Hrs</th>
                        <th class="pe-4">Late Reason</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($records) > 0): ?>
                        <?php foreach($records as $row): ?>
                        <tr>
                            <td class="ps-4"><strong><?= date('d M, Y', strtotime($row['attendance_date'])) ?></strong></td>
                            <td>
                                <div class="fw-bold"><?= $row['full_name'] ?></div>
                                <small class="text-muted small"><?= $row['email'] ?></small>
                            </td>
                            <td>
                                <span class="text-success small fw-bold"><?= date('H:i', strtotime($row['clock_in'])) ?></span> - 
                                <span class="text-danger small fw-bold"><?= ($row['clock_out']) ? date('H:i', strtotime($row['clock_out'])) : '--:--' ?></span>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 <?= ($row['status'] == 'Late') ? 'bg-danger text-white' : 'bg-success text-white' ?>">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                            <td class="fw-bold">
                                <?php 
                                    if($row['clock_out']){
                                        $diff = (new DateTime($row['clock_in']))->diff(new DateTime($row['clock_out']));
                                        echo $diff->format('%h:%I');
                                    } else { echo "--"; }
                                ?>
                            </td>
                            <td class="pe-4">
                                <small class="text-muted" title="<?= $row['late_reason'] ?>">
                                    <?= !empty($row['late_reason']) ? (strlen($row['late_reason']) > 20 ? substr($row['late_reason'], 0, 20) . '...' : $row['late_reason']) : '--' ?>
                                </small>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No attendance data found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
