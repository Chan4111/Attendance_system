<?php 
session_start();
require_once '../config/db.php'; 
include '../includes/header.php'; 

// 1. Security Check: Only Super Admin (Role 1)
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../index.php"); exit;
}

// --- DELETE USER LOGIC WITH LOGGING ---
if (isset($_GET['delete_id'])) {
    $del_id = $_GET['delete_id'];
    $admin_id = $_SESSION['user_id'];

    if ($del_id != $admin_id) {
        // 1. Pehle target ka naam nikal lo (Log mein dikhane ke liye)
        $getName = $pdo->prepare("SELECT full_name FROM users WHERE user_id = ?");
        $getName->execute([$del_id]);
        $target_name = $getName->fetchColumn();

        // 2. User ko delete karo
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
        if($stmt->execute([$del_id])) {
            
            // 3. LOG INSERT KARO (Sabse important step)
            $logStmt = $pdo->prepare("INSERT INTO audit_logs (performed_by, action_type, target_name) VALUES (?, 'DELETE_USER', ?)");
            $logStmt->execute([$admin_id, $target_name]);

            header("Location: manage_users.php?deleted=1");
            exit;
        }
    }
}


// 3. ADD USER LOGIC
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    $checkEmail = $pdo->prepare("SELECT email FROM users WHERE email = ?");
    $checkEmail->execute([$email]);

    if ($checkEmail->rowCount() > 0) {
        $error = "This email is already registered!";
    } else {
        $pass = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role_id, status) VALUES (?,?,?,?,'active')");
        if($stmt->execute([$name, $email, $pass, $role])) {
            header("Location: manage_users.php?success=1");
            exit;
        }
    }
}

// 4. FETCH ALL USERS (To display in table)
$users = $pdo->query("SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.role_id ORDER BY u.user_id DESC")->fetchAll();
?>

<div class="container mt-4 mb-5">
    <div class="row">
        <!-- Register Form (Left Side) -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 sticky-top" style="top: 80px;">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="bi bi-person-plus me-2"></i>Register New User</h6>
                </div>
                <div class="card-body p-3">
                    <?php if(isset($error)) echo "<div class='alert alert-danger small'>$error</div>"; ?>
                    <?php if(isset($_GET['success'])) echo "<div class='alert alert-success small'>User Added Successfully!</div>"; ?>
                    <?php if(isset($_GET['deleted'])) echo "<div class='alert alert-warning small'>User Deleted!</div>"; ?>

                    <form method="POST">
                        <div class="mb-2">
                            <label class="small fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold">Email ID</label>
                            <input type="email" name="email" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold">Password</label>
                            <input type="password" name="password" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">Role</label>
                            <select name="role" class="form-select form-select-sm" required>
                                <option value="3">Employee</option>
                                <option value="2">Admin / HR</option>
                                <option value="1">Super Admin</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm w-100 fw-bold">SAVE USER</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Users List Table (Right Side) -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold border-bottom">
                    <i class="bi bi-people me-2"></i>User Directory
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($users as $u): ?>
                            <tr>
                                <td><strong><?= $u['full_name'] ?></strong></td>
                                <td><?= $u['email'] ?></td>
                                <td><span class="badge bg-secondary"><?= $u['role_name'] ?></span></td>
                                <td class="text-center">
                                    <?php if($u['user_id'] != $_SESSION['user_id']): ?>
                                        <a href="?delete_id=<?= $u['user_id'] ?>" 
                                           class="btn btn-outline-danger btn-sm border-0" 
                                           onclick="return confirm('Delete this user?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">Current</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
