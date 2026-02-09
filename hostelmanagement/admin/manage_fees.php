<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Add Fee Record
if (isset($_POST['add_fee'])) {
    $user_id = $_POST['user_id'];
    $amount = $_POST['amount'];
    $due_date = $_POST['due_date'];

    $pdo->prepare("INSERT INTO fees (user_id, amount, due_date) VALUES (?, ?, ?)")
        ->execute([$user_id, $amount, $due_date]);
    $msg = "Fee record added!";
}

// Update Status
if (isset($_GET['mark_paid'])) {
    $id = $_GET['mark_paid'];
    $pdo->prepare("UPDATE fees SET status='paid', paid_date=NOW() WHERE id=?")->execute([$id]);
    header("Location: manage_fees.php");
    exit;
}

$students = $pdo->query("SELECT * FROM users WHERE role='student'")->fetchAll();
$fees = $pdo->query("SELECT f.*, u.full_name, u.room_sharing_pref, u.student_year, u.preferred_floor, u.id as student_id FROM fees f JOIN users u ON f.user_id = u.id ORDER BY f.due_date DESC")->fetchAll();

include '../includes/header.php';
?>

<div class="container mt-5 pt-5">
    <div class="row">
        <div class="col-md-4">
            <div class="glass-card">
                <h4>Assign Fee</h4>
                <?php if (isset($msg))
                    echo "<div class='alert alert-success'>$msg</div>"; ?>
                <?php if (isset($_GET['allocation_success'])): ?>
                    <div class="alert alert-success">Allocation Successful! Fee Updated.</div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label>Student</label>
                        <select name="user_id" class="form-control" required>
                            <?php foreach ($students as $s): ?>
                                <option value="<?php echo $s['id']; ?>">
                                    <?php echo $s['full_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Amount</label>
                        <input type="number" step="0.01" name="amount" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Due Date</label>
                        <input type="date" name="due_date" class="form-control" required>
                    </div>
                    <button type="submit" name="add_fee" class="btn btn-primary w-100">Assign Fee</button>
                    <a href="dashboard.php" class="btn btn-secondary w-100 mt-2">Back</a>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="glass-card">
                <h4>Fee Records</h4>
                <div class="table-responsive">
                    <table class="table table-dark">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Amount</th>
                                <th>Due Date</th>
                                <th>Preferences</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($fees as $f): ?>
                                <tr>
                                    <td>
                                        <?php echo htmlspecialchars($f['full_name']); ?>
                                    </td>
                                    <td>₹
                                        <?php echo number_format($f['amount'], 2); ?>
                                    </td>
                                    <td>
                                        <?php echo $f['due_date']; ?>
                                    </td>
                                    <td>
                                        <?php if ($f['room_sharing_pref']): ?>
                                            <small class="text-white-50">
                                                <i
                                                    class="fas fa-bed me-1"></i><?php echo ucfirst($f['room_sharing_pref']); ?><br>
                                                <i class="fas fa-graduation-cap me-1"></i>Year
                                                <?php echo $f['student_year']; ?><br>
                                                <i class="fas fa-building me-1"></i>Floor <?php echo $f['preferred_floor']; ?>
                                            </small>
                                        <?php else: ?>
                                            <small class="text-warning">Not Set</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span
                                            class="badge bg-<?php echo $f['status'] == 'paid' ? 'success' : ($f['status'] == 'overdue' ? 'danger' : 'warning'); ?>">
                                            <?php echo ucfirst($f['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($f['status'] == 'paid'): ?>
                                            <?php
                                            // Check if already allocated
                                            $check_alloc = $pdo->prepare("SELECT * FROM allocations WHERE user_id = ?");
                                            $check_alloc->execute([$f['student_id']]);
                                            if ($check_alloc->rowCount() > 0):
                                                ?>
                                                <span class="text-success"><i class="fas fa-check-circle"></i> Allocated</span>
                                            <?php else: ?>
                                                <a href="allocate_room.php?student_id=<?php echo $f['student_id']; ?>"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="fas fa-door-open me-1"></i>Allocate Room
                                                </a>
                                            <?php endif; ?>
                                        <?php elseif ($f['status'] != 'paid'): ?>
                                            <a href="manage_fees.php?mark_paid=<?php echo $f['id']; ?>"
                                                class="btn btn-sm btn-success">Mark Paid</a>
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