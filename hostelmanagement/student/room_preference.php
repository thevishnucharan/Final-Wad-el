<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success_msg = "";
$error_msg = "";

// Fetch Current Preferences
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sharing = $_POST['sharing'];
    $floor = $_POST['floor'];
    $year = $_POST['year'];

    // Update Preferences
    $update = $pdo->prepare("UPDATE users SET room_sharing_pref = ?, preferred_floor = ?, student_year = ? WHERE id = ?");
    if ($update->execute([$sharing, $floor, $year, $user_id])) {
        $success_msg = "Room preferences updated!";
        // Refresh data
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
    } else {
        $error_msg = "Failed to update preferences.";
    }
}

include '../includes/header.php';
?>

<style>
    .form-control,
    .form-select {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #fff;
    }

    .form-control:focus,
    .form-select:focus {
        background: rgba(255, 255, 255, 0.15);
        border-color: rgba(255, 255, 255, 0.5);
        color: #fff;
        box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.1);
    }

    .form-control:disabled,
    .form-control[readonly] {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.7);
    }

    .form-select option {
        background: #333;
        /* Fallback for options */
        color: #fff;
    }
</style>

<div class="container mt-5 pt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="glass-card shadow-lg border-0">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-white bg-opacity-10 rounded-circle p-3 me-3">
                        <i class="fas fa-bed fa-2x text-info"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">Room Preferences</h3>
                        <p class="text-white-50 mb-0">Customize your accommodation request</p>
                    </div>
                </div>

                <?php if ($success_msg): ?>
                    <div class="alert alert-success animate-slide-in"><i class="fas fa-check-circle me-2"></i>
                        <?php echo $success_msg; ?>
                    </div>
                <?php endif; ?>
                <?php if ($error_msg): ?>
                    <div class="alert alert-danger animate-slide-in"><i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo $error_msg; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label class="form-label text-white-50 small text-uppercase fw-bold">Room Sharing
                                Type</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white bg-opacity-10 text-white border-0"><i
                                        class="fas fa-users"></i></span>
                                <select name="sharing" class="form-select border-0 bg-white bg-opacity-10 text-white"
                                    required>
                                    <option value="single" <?php echo $user['room_sharing_pref'] == 'single' ? 'selected' : ''; ?>>Single Occupancy</option>
                                    <option value="double" <?php echo $user['room_sharing_pref'] == 'double' ? 'selected' : ''; ?>>Double Sharing</option>
                                    <option value="triple" <?php echo $user['room_sharing_pref'] == 'triple' ? 'selected' : ''; ?>>Triple Sharing</option>
                                    <option value="quad" <?php echo $user['room_sharing_pref'] == 'quad' ? 'selected' : ''; ?>>Quad Sharing</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="form-label text-white-50 small text-uppercase fw-bold">Preferred Floor</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white bg-opacity-10 text-white border-0"><i
                                        class="fas fa-layer-group"></i></span>
                                <select name="floor" class="form-select border-0 bg-white bg-opacity-10 text-white"
                                    required>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo $user['preferred_floor'] == $i ? 'selected' : ''; ?>>
                                            Floor <?php echo $i; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="form-label text-white-50 small text-uppercase fw-bold">Year of Study</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white bg-opacity-10 text-white border-0"><i
                                        class="fas fa-graduation-cap"></i></span>
                                <select name="year" class="form-select border-0 bg-white bg-opacity-10 text-white"
                                    required>
                                    <option value="1" <?php echo $user['student_year'] == 1 ? 'selected' : ''; ?>>1st Year
                                    </option>
                                    <option value="2" <?php echo $user['student_year'] == 2 ? 'selected' : ''; ?>>2nd Year
                                    </option>
                                    <option value="3" <?php echo $user['student_year'] == 3 ? 'selected' : ''; ?>>3rd Year
                                    </option>
                                    <option value="4" <?php echo $user['student_year'] == 4 ? 'selected' : ''; ?>>4th Year
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <a href="dashboard.php" class="btn btn-link text-white-50 text-decoration-none">
                            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                        </a>
                        <button type="submit" class="btn btn-primary px-5 py-2 fw-bold rounded-pill">
                            Save Preferences <i class="fas fa-save ms-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>