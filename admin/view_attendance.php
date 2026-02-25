<?php 
require_once '../config/db.php'; 
include '../includes/header.php'; 

// Sirf Admin (Role 2) ya Super Admin (Role 1) hi dekh sakte hain
if ($_SESSION['role_id'] == 3) {
    header("Location: ../employee/dashboard.php");
    exit;
}

// Filters ke liye default values
$selected_month = isset($_GET['month']) ? $_GET['month'] : date('m');
$selected_year = isset($_GET['year']) ? $_GET['year'] : date('Y');
$selected_user = isset($_GET['user_id']) ? $_GET['user_id'] : '';

// 1. Employees ki list dropdown ke liye
$users_stmt = $pdo->query("SELECT user_id, full_name FROM users WHERE role_id = 3 ORDER BY full_name ASC");
$employees = $users_stmt->fetchAll();

// 2. Attendance Query with Filters
$query = "SELECT a.*, u.full_name, u.emp_code 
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
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Attendance Reports</h2>
        <!-- Excel Export Button (Future Use) -->
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">Print Report</button>
    </div>

    <!-- Filter Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small">Select Employee</label>
                    <select name="user_id" class="form-select">
                        <option value="">All Employees</option>
                        <?php foreach($employees as $emp): ?>
                            <option value="<?= $emp['user_id'] ?>" <?= ($selected_user == $emp['user_id']) ? 'selected' : '' ?>>
                                <?= $emp['full_name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Month</label>
                    <select name="month" class="form-select">
                        <?php for($m=1; $m<=12; $m++): ?>
                            <option value="<?= sprintf('%02d', $m) ?>" <?= ($selected_month == $m) ? 'selected' : '' ?>>
                                <?= date('F', mktime(0, 0, 0, $m, 1)) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Year</label>
                    <input type="number" name="year" class="form-control" value="<?= $selected_year ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Report Table -->
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Employee Name</th>
                        <th>Clock In</th>
                        <th>Clock Out</th>
                        <th>Status</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($records) > 0): ?>
                        <?php foreach($records as $row): ?>
                        <tr>
                            <td><strong><?= date('d M, Y', strtotime($row['attendance_date'])) ?></strong></td>
                            <td><?= $row['full_name'] ?> <br><small class="text-muted"><?= $row['emp_code'] ?></small></td>
                            <td><span class="text-success"><?= date('H:i A', strtotime($row['clock_in'])) ?></span></td>
                            <td>
                                <span class="text-danger">
                                    <?= ($row['clock_out']) ? date('H:i A', strtotime($row['clock_out'])) : '--:--' ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?= ($row['status'] == 'Late') ? 'bg-warning text-dark' : 'bg-success' ?>">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                            <td><small class="text-muted"><?= $row['ip_address'] ?></small></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Is mahine ka koi record nahi mila.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
