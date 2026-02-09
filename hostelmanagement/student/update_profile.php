<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success_msg = "";
$error_msg = "";

// Fetch Current Data (moved before POST handling to ensure $user is always available)
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Update Profile Logic with Parent Details
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $parent_name = $_POST['parent_name'];
    $parent_phone = $_POST['parent_phone'];

    // Update Query
    $update = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, parent_name = ?, parent_phone = ? WHERE id = ?");
    if ($update->execute([$full_name, $email, $phone, $parent_name, $parent_phone, $user_id])) {
        $_SESSION['full_name'] = $full_name; // Update session name
        $success_msg = "Profile updated successfully!";
        // Refresh user data
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
    } else {
        $error_msg = "Failed to update profile.";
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
                        <i class="fas fa-user-edit fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">Update Profile</h3>
                        <p class="text-white-50 mb-0">Manage your personal information</p>
                    </div>
                </div>

                <?php if ($success_msg): ?>
                    <div class="alert alert-success animate-slide-in"><i
                            class="fas fa-check-circle me-2"></i><?php echo $success_msg; ?></div>
                <?php endif; ?>
                <?php if ($error_msg): ?>
                    <div class="alert alert-danger animate-slide-in"><i
                            class="fas fa-exclamation-circle me-2"></i><?php echo $error_msg; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-white-50 small text-uppercase fw-bold">Full Name</label>
                            <input type="text" name="full_name" class="form-control"
                                value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-white-50 small text-uppercase fw-bold">Username</label>
                            <input type="text" class="form-control"
                                value="<?php echo htmlspecialchars($user['username']); ?>" readonly disabled>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-white-50 small text-uppercase fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control"
                                value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-white-50 small text-uppercase fw-bold">Phone Number</label>
                            <input type="text" name="phone" class="form-control"
                                value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                        </div>
                    </div>



                    <div class="border-top border-white border-opacity-10 my-4"></div>
                    <h5 class="fw-bold mb-3"><i class="fas fa-users me-2"></i>Parent / Guardian Details</h5>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-white-50 small text-uppercase fw-bold">Parent Name</label>
                            <input type="text" name="parent_name" class="form-control"
                                value="<?php echo htmlspecialchars($user['parent_name'] ?? ''); ?>"
                                placeholder="Enter parent's name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-white-50 small text-uppercase fw-bold">Parent Phone</label>
                            <input type="text" name="parent_phone" class="form-control"
                                value="<?php echo htmlspecialchars($user['parent_phone'] ?? ''); ?>"
                                placeholder="Enter parent's phone" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="dashboard.php" class="btn btn-link text-white-50 text-decoration-none">
                            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                        </a>
                        <button type="submit" class="btn btn-primary px-5 py-2 fw-bold rounded-pill animate-pulse">
                            Save Changes <i class="fas fa-save ms-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>

<?php include '../includes/footer.php'; ?>