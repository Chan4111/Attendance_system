<?php 
session_start();
require_once '../config/db.php'; 
include '../includes/header.php'; 

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../index.php"); exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // 1. Validation: Check if email already exists
    $checkEmail = $pdo->prepare("SELECT email FROM users WHERE email = ?");
    $checkEmail->execute([$email]);

    if ($checkEmail->rowCount() > 0) {
        $error = "Ye Email pehle se registered hai!";
    } else {
        // 2. Hash Password and Insert
        $pass = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role_id, status) VALUES (?,?,?,?,'active')");
        
        if($stmt->execute([$name, $email, $pass, $role])) {
            // 3. Success Redirect (Page refresh par duplicate entry nahi hogi)
            header("Location: manage_users.php?success=1");
            exit;
        }
    }
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Register New Employee</h5>
                </div>
                <div class="card-body p-4">
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger py-2"><?= $error ?></div>
                    <?php endif; ?>

                    <?php if(isset($_GET['success'])): ?>
                        <div class="alert alert-success py-2">Employee Added Successfully!</div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email ID</label>
                            <input type="email" name="email" class="form-control" placeholder="john@company.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Set Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Assign Role</label>
                            <select name="role" class="form-select" required>
                                <option value="3">Employee</option>
                                <option value="2">Admin / HR Manager</option>
                                <option value="1">Super Admin</option>
                            </select>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success fw-bold py-2">SAVE EMPLOYEE</button>
                            <a href="dashboard.php" class="btn btn-light border py-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
