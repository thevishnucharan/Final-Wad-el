<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$tomorrow_date = date('Y-m-d', strtotime('+1 day'));
$tomorrow_day = date('l', strtotime('+1 day'));
$today_day = date('l');

// Cutoff Time (10 PM)
$current_hour = date('H');
$cutoff_hour = 22;
$can_edit = ($current_hour < $cutoff_hour);

// Handle Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['attendance'])) {
    if ($can_edit) {
        $updated_meals = [];
        foreach ($_POST['attendance'] as $meal_type => $status) {
            // Check existing record
            $check = $pdo->prepare("SELECT id FROM mess_attendance WHERE user_id=? AND date=? AND meal_type=?");
            $check->execute([$user_id, $tomorrow_date, $meal_type]);

            if ($check->rowCount() > 0) {
                // Update
                $update = $pdo->prepare("UPDATE mess_attendance SET status=? WHERE user_id=? AND date=? AND meal_type=?");
                $update->execute([$status, $user_id, $tomorrow_date, $meal_type]);
            } else {
                // Insert
                $insert = $pdo->prepare("INSERT INTO mess_attendance (user_id, date, meal_type, status) VALUES (?, ?, ?, ?)");
                $insert->execute([$user_id, $tomorrow_date, $meal_type, $status]);
            }
            $updated_meals[$meal_type] = $status;
        }

        // Build detailed success message
        $meal_icons = ['breakfast' => '🍳', 'lunch' => '🍛', 'dinner' => '🍽️'];
        $success_details = "<strong>✓ Preferences Updated Successfully!</strong><br><small class='d-block mt-2'>";
        foreach ($updated_meals as $meal => $status) {
            $icon = $meal_icons[$meal] ?? '🍴';
            $choice = $status == 'taken' ? '<span class="text-success">Will Eat</span>' : '<span class="text-warning">Skip</span>';
            $success_details .= "$icon <strong>" . ucfirst($meal) . ":</strong> $choice<br>";
        }
        $success_details .= "</small>";
        $success = $success_details;
    } else {
        $error = "Time limit exceeded. You can only update preferences before 10 PM.";
    }
}

// Fetch Menu
$menu = [];
$stmt = $pdo->prepare("SELECT * FROM mess_menu WHERE day_of_week IN (?, ?)");
$stmt->execute([$today_day, $tomorrow_day]);
while ($row = $stmt->fetch()) {
    $menu[$row['day_of_week']] = $row;
}

// Fetch Existing Attendance for Tomorrow
$attendance = [];
$att_stmt = $pdo->prepare("SELECT * FROM mess_attendance WHERE user_id=? AND date=?");
$att_stmt->execute([$user_id, $tomorrow_date]);
while ($row = $att_stmt->fetch()) {
    $attendance[$row['meal_type']] = $row['status'];
}

include '../includes/header.php';
?>

<div class="container mt-5 pt-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Food Portal <i class="fas fa-utensils text-gold ms-2"></i></h2>
            <p class="text-white-50">View Menu & Manage Preferences</p>
        </div>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success animate-fade-in"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger animate-fade-in"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Today's Menu -->
        <div class="col-md-6">
            <div class="glass-card h-100 animate-fade-in">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0 fw-bold">Today's Menu</h4>
                    <span class="badge bg-light text-dark"><?php echo $today_day; ?></span>
                </div>
                <?php if (isset($menu[$today_day])): ?>
                    <div class="list-group list-group-flush bg-transparent">
                        <div
                            class="list-group-item bg-transparent text-white border-bottom border-light border-opacity-10 py-3">
                            <small class="text-white-50 text-uppercase fw-bold">Breakfast</small>
                            <div class="fs-5"><?php echo htmlspecialchars($menu[$today_day]['breakfast']); ?></div>
                        </div>
                        <div
                            class="list-group-item bg-transparent text-white border-bottom border-light border-opacity-10 py-3">
                            <small class="text-white-50 text-uppercase fw-bold">Lunch</small>
                            <div class="fs-5"><?php echo htmlspecialchars($menu[$today_day]['lunch']); ?></div>
                        </div>
                        <div class="list-group-item bg-transparent text-white border-0 py-3">
                            <small class="text-white-50 text-uppercase fw-bold">Dinner</small>
                            <div class="fs-5"><?php echo htmlspecialchars($menu[$today_day]['dinner']); ?></div>
                        </div>
                    </div>
                <?php else: ?>
                    <p class="text-white-50">Menu not updated for today.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tomorrow's Plan -->
        <div class="col-md-6">
            <div class="glass-card h-100 animate-fade-in" style="border-top: 4px solid var(--accent-color);">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0 fw-bold text-gold">Tomorrow's Plan</h4>
                    <span class="badge bg-warning text-dark"><?php echo $tomorrow_day; ?></span>
                </div>

                <?php if (!$can_edit): ?>
                    <div class="alert alert-warning border-0 bg-opacity-10 text-warning mb-4">
                        <i class="fas fa-lock me-2"></i> Editing locked (After 10 PM).
                    </div>
                <?php else: ?>
                    <p class="text-white-50 mb-4">Please submit your preference by 10:00 PM tonight.</p>
                <?php endif; ?>

                <form method="POST">
                    <!-- Headings -->
                    <div class="row text-white-50 mb-2 small text-uppercase fw-bold text-center px-3">
                        <div class="col-4 text-start ps-4">Meal</div>
                        <div class="col-4">Menu</div>
                        <div class="col-4">Choice</div>
                    </div>

                    <!-- Breakfast -->
                    <div class="row align-items-center mb-3 bg-white bg-opacity-10 p-3 rounded">
                        <div class="col-4 fw-bold text-white">Breakfast</div>
                        <div class="col-4 small text-light">
                            <?php echo isset($menu[$tomorrow_day]) ? htmlspecialchars($menu[$tomorrow_day]['breakfast']) : '-'; ?>
                        </div>
                        <div class="col-4">
                            <select name="attendance[breakfast]"
                                class="form-select form-select-sm bg-dark text-white border-secondary" <?php echo !$can_edit ? 'disabled' : ''; ?>>
                                <option value="taken" <?php echo ($attendance['breakfast'] ?? 'taken') == 'taken' ? 'selected' : ''; ?>>Will Eat</option>
                                <option value="skipped" <?php echo ($attendance['breakfast'] ?? '') == 'skipped' ? 'selected' : ''; ?>>Skip</option>
                            </select>
                        </div>
                    </div>

                    <!-- Lunch -->
                    <div class="row align-items-center mb-3 bg-white bg-opacity-10 p-3 rounded">
                        <div class="col-4 fw-bold text-white">Lunch</div>
                        <div class="col-4 small text-light">
                            <?php echo isset($menu[$tomorrow_day]) ? htmlspecialchars($menu[$tomorrow_day]['lunch']) : '-'; ?>
                        </div>
                        <div class="col-4">
                            <select name="attendance[lunch]"
                                class="form-select form-select-sm bg-dark text-white border-secondary" <?php echo !$can_edit ? 'disabled' : ''; ?>>
                                <option value="taken" <?php echo ($attendance['lunch'] ?? 'taken') == 'taken' ? 'selected' : ''; ?>>Will Eat</option>
                                <option value="skipped" <?php echo ($attendance['lunch'] ?? '') == 'skipped' ? 'selected' : ''; ?>>Skip</option>
                            </select>
                        </div>
                    </div>

                    <!-- Dinner -->
                    <div class="row align-items-center mb-4 bg-white bg-opacity-10 p-3 rounded">
                        <div class="col-4 fw-bold text-white">Dinner</div>
                        <div class="col-4 small text-light">
                            <?php echo isset($menu[$tomorrow_day]) ? htmlspecialchars($menu[$tomorrow_day]['dinner']) : '-'; ?>
                        </div>
                        <div class="col-4">
                            <select name="attendance[dinner]"
                                class="form-select form-select-sm bg-dark text-white border-secondary" <?php echo !$can_edit ? 'disabled' : ''; ?>>
                                <option value="taken" <?php echo ($attendance['dinner'] ?? 'taken') == 'taken' ? 'selected' : ''; ?>>Will Eat</option>
                                <option value="skipped" <?php echo ($attendance['dinner'] ?? '') == 'skipped' ? 'selected' : ''; ?>>Skip</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2" <?php echo !$can_edit ? 'disabled' : ''; ?>>
                        <i class="fas fa-check-circle me-2"></i> Confirm Choices
                    </button>

                    <div class="mt-3 text-center">
                        <a href="dashboard.php" class="text-white-50 small text-decoration-none"><i
                                class="fas fa-arrow-left me-1"></i> Back to Dashboard</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>