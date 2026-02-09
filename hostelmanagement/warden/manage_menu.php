<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'warden') {
    header("Location: ../index.php");
    exit;
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST['menu'] as $day => $meals) {
        $stmt = $pdo->prepare("SELECT id FROM mess_menu WHERE day_of_week = ?");
        $stmt->execute([$day]);

        if ($stmt->rowCount() > 0) {
            $update = $pdo->prepare("UPDATE mess_menu SET breakfast=?, lunch=?, dinner=? WHERE day_of_week=?");
            $update->execute([$meals['breakfast'], $meals['lunch'], $meals['dinner'], $day]);
        } else {
            $insert = $pdo->prepare("INSERT INTO mess_menu (day_of_week, breakfast, lunch, dinner) VALUES (?, ?, ?, ?)");
            $insert->execute([$day, $meals['breakfast'], $meals['lunch'], $meals['dinner']]);
        }
    }
    $success = "Menu updated successfully!";
}

// Fetch Current Menu
$menu_items = [];
$stmt = $pdo->query("SELECT * FROM mess_menu");
while ($row = $stmt->fetch()) {
    $menu_items[$row['day_of_week']] = $row;
}

// Logic for "Next 3 Days" vs "All Days"
$all_days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
$show_all = isset($_GET['show_all']);

if ($show_all) {
    $display_days = $all_days;
} else {
    // Get today and next 2 days
    $display_days = [];
    $timestamp = time();
    for ($i = 0; $i < 3; $i++) {
        $display_days[] = date('l', strtotime("+$i days", $timestamp));
    }
}

include '../includes/header.php';
?>
<style>
    .table,
    .table th,
    .table td {
        background-color: transparent !important;
        color: white !important;
    }

    .form-control {
        background: rgba(0, 0, 0, 0.4) !important;
        color: white !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
    }
</style>

<div class="container mt-5 pt-5">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold">Manage Mess Menu <i class="fas fa-utensils text-gold ms-2"></i></h2>
                <p class="text-white-50">Update the weekly food schedule</p>
            </div>
            <div>
                <a href="dashboard.php" class="btn btn-outline-light rounded-pill px-4 me-2">
                    <i class="fas fa-arrow-left me-2"></i> Back
                </a>
                <?php if ($show_all): ?>
                    <a href="manage_menu.php" class="btn btn-info rounded-pill px-4 fw-bold">
                        <i class="fas fa-calendar-day me-2"></i> Show Next 3 Days
                    </a>
                <?php else: ?>
                    <a href="manage_menu.php?show_all=1" class="btn btn-secondary rounded-pill px-4 fw-bold">
                        <i class="fas fa-calendar-week me-2"></i> Show Full Week
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success animate-fade-in">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="animate-fade-in">
        <div class="glass-card p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table mb-0 text-white" style="--bs-table-bg: transparent; --bs-table-color: white;">
                    <thead class="bg-white bg-opacity-10">
                        <tr>
                            <th class="p-4 border-bottom border-secondary">Day</th>
                            <th class="p-4 border-bottom border-secondary">Breakfast</th>
                            <th class="p-4 border-bottom border-secondary">Lunch</th>
                            <th class="p-4 border-bottom border-secondary">Dinner</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($display_days as $day):
                            $b = $menu_items[$day]['breakfast'] ?? '';
                            $l = $menu_items[$day]['lunch'] ?? '';
                            $d = $menu_items[$day]['dinner'] ?? '';
                            ?>
                            <tr>
                                <td
                                    class="p-3 fw-bold text-gold align-middle border-bottom border-secondary bg-dark bg-opacity-25">
                                    <?php echo $day; ?>
                                </td>
                                <td class="p-3 border-bottom border-secondary">
                                    <input type="text" class="form-control" name="menu[<?php echo $day; ?>][breakfast]"
                                        value="<?php echo htmlspecialchars($b); ?>" placeholder="Breakfast Item" required
                                        style="background: rgba(0,0,0,0.4); color: white; border: 1px solid rgba(255,255,255,0.2);">
                                </td>
                                <td class="p-3 border-bottom border-secondary">
                                    <input type="text" class="form-control" name="menu[<?php echo $day; ?>][lunch]"
                                        value="<?php echo htmlspecialchars($l); ?>" placeholder="Lunch Item" required
                                        style="background: rgba(0,0,0,0.4); color: white; border: 1px solid rgba(255,255,255,0.2);">
                                </td>
                                <td class="p-3 border-bottom border-secondary">
                                    <input type="text" class="form-control" name="menu[<?php echo $day; ?>][dinner]"
                                        value="<?php echo htmlspecialchars($d); ?>" placeholder="Dinner Item" required
                                        style="background: rgba(0,0,0,0.4); color: white; border: 1px solid rgba(255,255,255,0.2);">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="text-end mt-4">
            <button type="submit" class="btn btn-primary px-5 py-3 fw-bold shadow-lg rounded-pill">
                <i class="fas fa-save me-2"></i> Save Changes
            </button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>