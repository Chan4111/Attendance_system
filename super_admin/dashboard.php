<?php 
session_start();
require_once '../config/db.php'; 
include '../includes/header.php'; 

// Security Check: Only Super Admin (1)
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../index.php"); exit;
}

// --- 1. DELETE USER LOGIC ---
if (isset($_GET['delete_id'])) {
    $id_to_delete = $_GET['delete_id'];
    
    // Security: Super Admin khud ko delete na kar sake
    if ($id_to_delete != $_SESSION['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
        if($stmt->execute([$id_to_delete])) {
            $_SESSION['msg'] = "User deleted successfully!";
        }
    }
    header("Location: manage_users.php");
    exit;
}

// --- 2. ADD USER LOGIC ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role_id'];

    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role_id, status) VALUES (?,?,?,?,'active')");
    $stmt->execute([$name, $email, $pass, $role]);
    $_SESSION['msg'] = "New User Added!";
    header("Location: manage_users.php"); exit;
}

// --- 3. FETCH ALL USERS (Except Current Super Admin) ---
$users = $pdo->query("SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.role_id WHERE u.user_id != ".$_SESSION['user_id'])->fetchAll();
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">Manage Admins & Employees</h3>
        <!-- Button to open Add User Modal -->
        <button class="btn btn-primary shadow-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="bi bi-person-plus-fill me-2"></i>Add New User
        </button>
    </div>

    <?php if(isset($_SESSION['msg'])): ?>
        <div class="alert alert-success py-2 small"><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small fw-bold">
                    <tr>
                        <th class="ps-4">Full Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $u): ?>
                    <tr>
                        <td class="ps-4"><strong><?= $u['full_name'] ?></strong></td>
                        <td><?= $u['email'] ?></td>
                        <td>
                            <span class="badge <?= ($u['role_id'] == 2) ? 'bg-info text-dark' : 'bg-secondary' ?>">
                                <?= $u['role_name'] ?>
                            </span>
                        </td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td class="text-center">
                            <!-- DELETE BUTTON -->
                            <a href="?delete_id=<?= $u['user_id'] ?>" 
                               class="btn btn-sm btn-outline-danger border-0" 
                               onclick="return confirm('Kya aap sach mein is user ko delete karna chahte hain?')">
                                <i class="bi bi-trash3-fill"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ADD USER MODAL (Bootstrap 5) -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Create New Account</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="small fw-bold">Full Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold">Email ID</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold">Login Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="small fw-bold">Assign Role</label>
                    <select name="role_id" class="form-select">
                        <option value="3">Employee (Staff)</option>
                        <option value="2">Admin (HR Manager)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="add_user" class="btn btn-primary">Create User</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
