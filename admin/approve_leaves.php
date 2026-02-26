<?php 
session_start();
require_once '../config/db.php'; 
include '../includes/header.php'; 

// 1. Security Check: Sirf Admin ya Super Admin hi access kar sakein
if (!isset($_SESSION['user_id']) || ($_SESSION['role_id'] != 2 && $_SESSION['role_id'] != 1)) {
    header("Location: ../index.php");
    exit;
}

// 2. Status Update Logic (Approved/Rejected)
if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];
    $admin_id = $_SESSION['user_id'];

    // Prepared Statement for Security
    $stmt = $pdo->prepare("UPDATE leaves SET status = ?, approved_by = ? WHERE leave_id = ?");
    if($stmt->execute([$status, $admin_id, $id])) {
        // Success message ke saath refresh
        header("Location: approve_leaves.php?msg=" . $status);
        exit;
    }
}

// 3. Sirf 'Pending' requests ko fetch karna
$stmt = $pdo->query("SELECT l.*, u.full_name, u.email 
                     FROM leaves l 
                     JOIN users u ON l.user_id = u.user_id 
                     WHERE l.status = 'Pending' 
                     ORDER BY l.leave_id DESC");
$pending_leaves = $stmt->fetchAll();
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark"><i class="bi bi-calendar-check me-2"></i>Leave Approvals</h3>
        <span class="badge bg-primary rounded-pill px-3"><?= count($pending_leaves) ?> Pending Requests</span>
    </div>

    <!-- Success Message Alert -->
    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show py-2 border-0 shadow-sm" role="alert">
            Request successfully <strong><?= $_GET['msg'] ?></strong>!
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Employee Details</th>
                        <th>Type</th>
                        <th>Duration</th>
                        <th style="width: 30%;">Reason</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($pending_leaves) > 0): ?>
                        <?php foreach($pending_leaves as $leave): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold"><?= $leave['full_name'] ?></div>
                                <small class="text-muted"><?= $leave['email'] ?></small>
                            </td>
                            <td>
                                <span class="badge bg-info-subtle text-info border border-info px-3"><?= $leave['leave_type'] ?></span>
                            </td>
                            <td>
                                <div class="small fw-bold text-dark"><?= date('d M', strtotime($leave['start_date'])) ?> - <?= date('d M, Y', strtotime($leave['end_date'])) ?></div>
                                <small class="text-muted">
                                    <?php 
                                        $d1 = new DateTime($leave['start_date']);
                                        $d2 = new DateTime($leave['end_date']);
                                        echo ($d1->diff($d2)->days + 1) . " Days";
                                    ?>
                                </small>
                            </td>
                            <td><p class="small mb-0 text-secondary"><?= $leave['reason'] ?></p></td>
                            <td class="text-center">
                                <div class="btn-group shadow-sm">
                                    <a href="?id=<?= $leave['leave_id'] ?>&status=Approved" class="btn btn-success btn-sm px-3 fw-bold" onclick="return confirm('Kya aap is leave ko APPROVE karna chahte hain?')">
                                        APPROVE
                                    </a>
                                    <a href="?id=<?= $leave['leave_id'] ?>&status=Rejected" class="btn btn-danger btn-sm px-3 fw-bold" onclick="return confirm('Kya aap is leave ko REJECT karna chahte hain?')">
                                        REJECT
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-mailbox2 d-block mb-2" style="font-size: 2.5rem;"></i>
                                Abhi koi pending leave request nahi hai.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
