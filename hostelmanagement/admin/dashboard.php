<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Fetch stats
$total_students = $pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$total_rooms = $pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn();
$pending_complaints = $pdo->query("SELECT COUNT(*) FROM complaints WHERE status='pending'")->fetchColumn();

include '../includes/header.php';
?>

<div class="container mt-5 pt-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Admin Dashboard</h2>
            <p class="text-white-50">Welcome back, Administrator</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="glass-card stat-card text-center h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 end-0 p-3 opacity-25">
                    <i class="fas fa-user-graduate fa-5x"></i>
                </div>
                <div class="position-relative z-1">
                    <i class="fas fa-user-graduate fa-3x mb-3 text-gold"></i>
                    <h3 class="display-5 fw-bold mb-0">
                        <?php echo $total_students; ?>
                    </h3>
                    <p class="text-white-50 text-uppercase letter-spacing-1 small fw-bold">Total Students</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card stat-card text-center h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 end-0 p-3 opacity-25">
                    <i class="fas fa-bed fa-5x"></i>
                </div>
                <div class="position-relative z-1">
                    <i class="fas fa-bed fa-3x mb-3 text-info"></i>
                    <h3 class="display-5 fw-bold mb-0">
                        <?php echo $total_rooms; ?>
                    </h3>
                    <p class="text-white-50 text-uppercase letter-spacing-1 small fw-bold">Total Rooms</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card stat-card text-center h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 end-0 p-3 opacity-25">
                    <i class="fas fa-user-clock fa-5x"></i>
                </div>
                <div class="position-relative z-1">
                    <i class="fas fa-user-clock fa-3x mb-3 text-gold"></i>
                    <h3 class="display-5 fw-bold mb-0">
                        <?php echo $pdo->query("SELECT COUNT(*) FROM guests WHERE status='active'")->fetchColumn(); ?>
                    </h3>
                    <p class="text-white-50 text-uppercase letter-spacing-1 small fw-bold">Active Guests</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-6 mb-3">
            <a href="manage_users.php" class="btn btn-light w-100 py-3 fw-bold">
                <i class="fas fa-users me-2"></i> Manage Users
            </a>
        </div>
        <div class="col-md-6 mb-3">
            <a href="manage_rooms.php" class="btn btn-light w-100 py-3 fw-bold">
                <i class="fas fa-door-open me-2"></i> Manage Rooms
            </a>
        </div>
        <div class="col-md-6 mb-3">
            <a href="manage_budget.php" class="btn btn-light w-100 py-3 fw-bold">
                <i class="fas fa-wallet me-2"></i> Manage Budget
            </a>
        </div>
        <div class="col-md-6 mb-3">
            <a href="manage_guests.php" class="btn btn-light w-100 py-3 fw-bold">
                <i class="fas fa-user-clock me-2"></i> Manage Guests
            </a>
        </div>
        <div class="col-md-12">
            <a href="../logout.php" class="btn btn-danger w-100 py-3 fw-bold">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>