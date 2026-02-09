<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'warden') {
    header("Location: ../index.php");
    exit;
}

// Default to tomorrow
$selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d', strtotime('+1 day'));

// Fetch Counts
// Using SUM(CASE...) to count status='taken'
$sql = "SELECT 
            SUM(CASE WHEN meal_type = 'breakfast' AND status = 'taken' THEN 1 ELSE 0 END) as breakfast_count,
            SUM(CASE WHEN meal_type = 'lunch' AND status = 'taken' THEN 1 ELSE 0 END) as lunch_count,
            SUM(CASE WHEN meal_type = 'dinner' AND status = 'taken' THEN 1 ELSE 0 END) as dinner_count
        FROM mess_attendance 
        WHERE date = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$selected_date]);
$counts = $stmt->fetch();

include '../includes/header.php';
?>

<div class="container mt-5 pt-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <div class="d-flex align-items-center">
                <a href="dashboard.php" class="btn btn-outline-light btn-sm rounded-circle me-3"
                    title="Back to Dashboard"><i class="fas fa-arrow-left"></i></a>
                <div>
                    <h2 class="fw-bold mb-0">Meal Attendance <i class="fas fa-chart-pie text-gold ms-2"></i></h2>
                    <p class="text-white-50 mb-0">Projected meal requirements for
                        <?php echo date('d M, Y', strtotime($selected_date)); ?>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6 text-md-end">
            <form action="" method="GET" class="d-inline-flex gap-2">
                <input type="date" name="date" class="form-control w-auto" value="<?php echo $selected_date; ?>">
                <button type="submit" class="btn btn-primary">Go</button>
            </form>
        </div>
    </div>

    <div class="row g-4 animate-fade-in">
        <div class="col-md-4">
            <div class="glass-card text-center h-100">
                <i class="fas fa-coffee fa-3x mb-3 text-warning"></i>
                <h4 class="mb-3">Breakfast</h4>
                <div class="display-3 fw-bold text-white">
                    <?php echo (int) $counts['breakfast_count']; ?>
                </div>
                <p class="text-white-50">Students Opted In</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card text-center h-100">
                <i class="fas fa-hamburger fa-3x mb-3 text-danger"></i>
                <h4 class="mb-3">Lunch</h4>
                <div class="display-3 fw-bold text-white">
                    <?php echo (int) $counts['lunch_count']; ?>
                </div>
                <p class="text-white-50">Students Opted In</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card text-center h-100">
                <i class="fas fa-utensils fa-3x mb-3 text-info"></i>
                <h4 class="mb-3">Dinner</h4>
                <div class="display-3 fw-bold text-white">
                    <?php echo (int) $counts['dinner_count']; ?>
                </div>
                <p class="text-white-50">Students Opted In</p>
            </div>
        </div>
    </div>

    <!-- List of Students (Optional, for detail) -->
    <div class="glass-card mt-5 p-4 animate-fade-in">
        <h4 class="mb-4">Detailed List (Tomorrow)</h4>
        <div class="alert alert-info border-0 bg-opacity-10 text-white">
            <i class="fas fa-info-circle me-2"></i> Only showing students who have submitted choices.
            <strong>Note:</strong> Currently displaying exact record matches.
        </div>
        <!-- Simple count is sufficient for "knowing how much to prepare" as requested -->
        <p class="text-white-50">Total active students in system:
            <?php echo $pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn(); ?>
        </p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>