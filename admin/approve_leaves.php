<?php 
require_once '../config/db.php'; 
include '../includes/header.php'; 

// Status Update Logic
if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];
    $admin_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("UPDATE leaves SET status = ?, approved_by = ? WHERE leave_id = ?");
    $stmt->execute([$status, $admin_id, $id]);
    echo "<script>window.location='approve_leaves.php';</script>";
}

$stmt = $pdo->query("SELECT l.*, u.full_name FROM leaves l JOIN users u ON l.user_id = u.user_id WHERE l.status = 'Pending'");
$pending_leaves = $stmt->fetchAll();
?>

<div class="container mt-4">
    <h3>Pending Leave Requests</h3>
    <div class="card shadow-sm mt-3">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Employee</th>
                    <th>Type</th>
                    <th>Duration</th>
                    <th>Reason</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($pending_leaves as $leave): ?>
                <tr>
                    <td><strong><?= $leave['full_name'] ?></strong></td>
                    <td><span class="badge bg-info text-dark"><?= $leave['leave_type'] ?></span></td>
                    <td><?= $leave['start_date'] ?> to <?= $leave['end_date'] ?></td>
                    <td><small><?= $leave['reason'] ?></small></td>
                    <td>
                        <a href="?id=<?= $leave['leave_id'] ?>&status=Approved" class="btn btn-success btn-sm">Approve</a>
                        <a href="?id=<?= $leave['leave_id'] ?>&status=Rejected" class="btn btn-danger btn-sm">Reject</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(count($pending_leaves) == 0) echo "<tr><td colspan='5' class='text-center'>No pending requests!</td></tr>"; ?>
            </tbody>
        </table>
    </div>
</div>
