<?php
session_start();
require_once '../config/db.php';
include '../includes/header.php';

// 1. Security Check: Only Super Admin (Role 1)
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../index.php");
    exit;
}

$msg = "";

// --- 2. UPDATE SETTINGS LOGIC ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_settings'])) {
    $new_time = $_POST['office_start_time'];
    $new_ip = trim($_POST['office_ip_address']);

    try {
        // Update Office Start Time
        $stmt1 = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'office_start_time'");
        $stmt1->execute([$new_time]);

        // Update Office IP Address
        $stmt2 = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'office_ip_address'");
        $stmt2->execute([$new_ip]);

        $msg = "<div class='alert alert-success border-0 shadow-sm'><i class='bi bi-check-circle-fill me-2'></i>System configuration updated successfully!</div>";
    } catch (PDOException $e) {
        $msg = "<div class='alert alert-danger border-0 shadow-sm'>Error updating settings: " . $e->getMessage() . "</div>";
    }
}

// ... inside your POST update logic ...
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_settings'])) {
    $new_time = $_POST['office_start_time'];
    $new_ip = trim($_POST['office_ip_address']);
    $new_grace = $_POST['grace_period'];

    $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'office_start_time'")->execute([$new_time]);
    $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'office_ip_address'")->execute([$new_ip]);
    $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'grace_period'")->execute([$new_grace]);

    $msg = "<div class='alert alert-success'>Settings Updated Successfully!</div>";
}

// ... inside your FETCH logic ...
$stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
$settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
$grace_period = $settings['grace_period'] ?? "5";

// --- 3. FETCH CURRENT SETTINGS ---
// Fetching all settings in one go for efficiency
$stmt = $pdo->query("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('office_start_time', 'office_ip_address')");
$settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$office_time = $settings['office_start_time'] ?? "09:15";
$office_ip = $settings['office_ip_address'] ?? "";
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <h3 class="fw-bold mb-4 text-dark"><i class="bi bi-gear-wide-connected me-2 text-primary"></i>System
                Settings</h3>

            <?= $msg ?>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-shield-lock me-2 text-primary"></i>Security & Attendance
                        Rules</h6>
                </div>
                <div class="card-body p-4">
                    <form method="POST">

                        <!-- Office Start Time Setting -->
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase">Late Cut-off Time</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-clock"></i></span>
                                <input type="time" name="office_start_time" class="form-control border-0 bg-light py-2"
                                    value="<?= htmlspecialchars($office_time) ?>" required>
                            </div>
                            <div class="form-text mt-2 small text-muted">
                                Employees clocking in after this time will be marked as <strong>"Late"</strong>.
                            </div>
                        </div>

                        <!-- IP Restriction Setting -->
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase">Office Wi-Fi IP
                                Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-broadcast"></i></span>
                                <input type="text" name="office_ip_address" class="form-control border-0 bg-light py-2"
                                    value="<?= htmlspecialchars($office_ip) ?>" placeholder="e.g. 122.161.x.x" required>
                            </div>
                            <div class="form-text mt-2 small">
                                <span class="text-danger fw-bold">Note:</span> Your current network IP is:
                                <strong><?= $_SERVER['REMOTE_ADDR'] ?></strong>. Attendance will be blocked outside this
                                IP.
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted">Grace Period (Minutes)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-hourglass-split"></i></span>
                                <input type="number" name="grace_period" class="form-control"
                                    value="<?= $grace_period ?>" min="0" max="60">
                            </div>
                            <div class="form-text small">Buffer time allowed before marking "Late".</div>
                        </div>

                        <hr class="my-4 opacity-50">

                        <div class="d-grid">
                            <button type="submit" name="save_settings"
                                class="btn btn-primary fw-bold py-2 shadow-sm rounded-pill text-uppercase">
                                <i class="bi bi-save-fill me-2"></i>Apply Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Future Feature Info -->
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body p-3 text-center">
                    <small class="text-muted"><i class="bi bi-info-circle me-1"></i> Changes take effect immediately for
                        all upcoming clock-ins.</small>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>