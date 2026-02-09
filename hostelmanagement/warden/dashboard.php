<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'warden') {
    header("Location: ../index.php");
    exit;
}

$pending_complaints = $pdo->query("SELECT COUNT(*) FROM complaints WHERE status='pending'")->fetchColumn();
$todays_notices = $pdo->query("SELECT COUNT(*) FROM notices WHERE DATE(posted_at) = CURDATE()")->fetchColumn();

include '../includes/header.php';
?>

<div class="container mt-5 pt-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Warden Dashboard</h2>
            <p class="text-white-50">Manage hostel operations efficiently</p>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="glass-card stat-card text-center h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 end-0 p-3 opacity-25">
                    <i class="fas fa-bullhorn fa-5x"></i>
                </div>
                <div class="position-relative z-1">
                    <i class="fas fa-bullhorn fa-3x mb-3 text-info"></i>
                    <h3 class="display-5 fw-bold mb-0">
                        <?php echo $todays_notices; ?>
                    </h3>
                    <p class="text-white-50 small text-uppercase fw-bold">Notices Today</p>
                    <a href="notices.php" class="btn btn-sm btn-light w-100 mt-3 fw-bold rounded-pill">Manage
                        Notices</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card stat-card text-center h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 end-0 p-3 opacity-25">
                    <i class="fas fa-tasks fa-5x"></i>
                </div>
                <div class="position-relative z-1">
                    <i class="fas fa-tasks fa-3x mb-3 text-warning"></i>
                    <h3 class="display-5 fw-bold mb-0">
                        <?php echo $pending_complaints; ?>
                    </h3>
                    <p class="text-white-50 small text-uppercase fw-bold">Pending Complaints</p>
                    <a href="complaints.php" class="btn btn-sm btn-light w-100 mt-3 fw-bold rounded-pill">View
                        Complaints</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card stat-card text-center h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 end-0 p-3 opacity-25">
                    <i class="fas fa-utensils fa-5x"></i>
                </div>
                <div class="position-relative z-1">
                    <i class="fas fa-utensils fa-3x mb-3 text-success"></i>
                    <h3 class="display-5 fw-bold mb-0">Mess</h3>
                    <p class="text-white-50 small text-uppercase fw-bold">Food Management</p>
                    <div class="d-flex gap-2 mt-3">
                        <a href="manage_menu.php" class="btn btn-sm btn-light flex-grow-1 fw-bold rounded-pill">Menu</a>
                        <a href="view_attendance.php"
                            class="btn btn-sm btn-outline-light flex-grow-1 fw-bold rounded-pill">Counts</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- New Section -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="glass-card stat-card text-center h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 end-0 p-3 opacity-25">
                    <i class="fas fa-suitcase fa-5x"></i>
                </div>
                <div class="position-relative z-1">
                    <i class="fas fa-suitcase fa-3x mb-3 text-primary"></i>
                    <h3 class="display-6 fw-bold mb-0">Guest Management</h3>
                    <p class="text-white-50 small text-uppercase fw-bold">Manage stays & visits</p>
                    <a href="guests.php" class="btn btn-sm btn-light w-100 mt-3 fw-bold rounded-pill">Manage Guests</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="glass-card stat-card text-center h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 end-0 p-3 opacity-25">
                    <i class="fas fa-calendar-alt fa-5x"></i>
                </div>
                <div class="position-relative z-1">
                    <i class="fas fa-calendar-alt fa-3x mb-3 text-gold"></i>
                    <h3 class="display-6 fw-bold mb-0">Events</h3>
                    <p class="text-white-50 small text-uppercase fw-bold">Special Occasions & Food</p>
                    <a href="events.php" class="btn btn-sm btn-light w-100 mt-3 fw-bold rounded-pill">Manage Events</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>