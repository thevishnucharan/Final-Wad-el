<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Handle Add Expense
if (isset($_POST['add_expense'])) {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    $date = $_POST['expense_date'];
    $desc = $_POST['description'];

    $stmt = $pdo->prepare("INSERT INTO expenses (title, category, amount, expense_date, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $category, $amount, $date, $desc]);
    $msg = "Expense added successfully!";
}

// Handle Mark Paid (if needed here, though typically handle via Pay Now on student side, admin can override)
if (isset($_GET['mark_paid'])) {
    $id = $_GET['mark_paid'];
    $pdo->prepare("UPDATE fees SET status='paid', paid_date=NOW() WHERE id=?")->execute([$id]);
    header("Location: manage_budget.php");
    exit;
}

// Fetch Data
$fees = $pdo->query("SELECT f.*, u.full_name, u.room_sharing_pref FROM fees f JOIN users u ON f.user_id = u.id ORDER BY f.due_date DESC")->fetchAll();
$expenses = $pdo->query("SELECT * FROM expenses ORDER BY expense_date DESC")->fetchAll();

// Calculations
$total_fees = $pdo->query("SELECT SUM(amount) FROM fees WHERE status='paid'")->fetchColumn() ?: 0;
$total_pending = $pdo->query("SELECT SUM(amount) FROM fees WHERE status='pending'")->fetchColumn() ?: 0;
$total_expenses = $pdo->query("SELECT SUM(amount) FROM expenses")->fetchColumn() ?: 0;
$balance = $total_fees - $total_expenses;

include '../includes/header.php';
?>

<div class="container mt-5 pt-5">
    <!-- Budget Overview Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="glass-card text-center p-3">
                <i class="fas fa-wallet fa-2x text-success mb-2"></i>
                <h5>Total Income</h5>
                <h3 class="text-success">₹
                    <?php echo number_format($total_fees, 2); ?>
                </h3>
                <small class="text-white-50">Pending: ₹
                    <?php echo number_format($total_pending, 2); ?>
                </small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card text-center p-3">
                <i class="fas fa-receipt fa-2x text-danger mb-2"></i>
                <h5>Total Expenses</h5>
                <h3 class="text-danger">₹
                    <?php echo number_format($total_expenses, 2); ?>
                </h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card text-center p-3">
                <i class="fas fa-coins fa-2x text-warning mb-2"></i>
                <h5>Current Balance</h5>
                <h3 class="text-<?php echo $balance >= 0 ? 'success' : 'danger'; ?>">₹
                    <?php echo number_format($balance, 2); ?>
                </h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card text-center p-3">
                <i class="fas fa-chart-pie fa-2x text-info mb-2"></i>
                <h5>Profit Margin</h5>
                <h3 class="text-info">
                    <?php echo $total_fees > 0 ? round(($balance / $total_fees) * 100, 1) : 0; ?>%
                </h3>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Panel: Student Fees Status -->
        <div class="col-md-6 mb-4">
            <div class="glass-card h-100">
                <h4 class="d-flex justify-content-between align-items-center mb-4">
                    <span><i class="fas fa-user-graduate me-2"></i>Student Fees</span>
                </h4>
                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                    <table class="table table-dark table-hover mb-0">
                        <thead class="sticky-top bg-dark">
                            <tr>
                                <th>Student</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($fees as $f): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold">
                                            <?php echo htmlspecialchars($f['full_name']); ?>
                                        </div>
                                        <small class="text-white-50">
                                            <?php echo ucfirst($f['room_sharing_pref'] ?? 'N/A'); ?>
                                        </small>
                                    </td>
                                    <td>₹
                                        <?php echo number_format($f['amount'], 2); ?>
                                    </td>
                                    <td>
                                        <span
                                            class="badge bg-<?php echo $f['status'] == 'paid' ? 'success' : 'warning'; ?>">
                                            <?php echo ucfirst($f['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($f['status'] != 'paid'): ?>
                                            <a href="manage_budget.php?mark_paid=<?php echo $f['id']; ?>"
                                                class="btn btn-sm btn-outline-success"
                                                onclick="return confirm('Mark as Paid?')">
                                                <i class="fas fa-check"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-white-50"><i class="fas fa-check-double"></i></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Panel: Hostel Costs -->
        <div class="col-md-6 mb-4">
            <div class="glass-card h-100">
                <h4 class="mb-4"><i class="fas fa-file-invoice-dollar me-2"></i>Hostel Costs</h4>

                <!-- Add Expense Form -->
                <div class="bg-white bg-opacity-10 p-3 rounded mb-4">
                    <h6 class="mb-3">Add New Expense</h6>
                    <form method="POST">
                        <div class="row g-2">
                            <div class="col-md-6">
                                <input type="text" name="title" class="form-control form-control-sm"
                                    placeholder="Title (e.g. Jan Electricity)" required>
                            </div>
                            <div class="col-md-6">
                                <select name="category" class="form-select form-select-sm" required>
                                    <option value="electricity">Electricity</option>
                                    <option value="food">Food & Provisions</option>
                                    <option value="maintenance">Maintenance</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="number" step="0.01" name="amount" class="form-control form-control-sm"
                                    placeholder="Amount" required>
                            </div>
                            <div class="col-md-4">
                                <input type="date" name="expense_date" class="form-control form-control-sm"
                                    value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" name="add_expense" class="btn btn-sm btn-danger w-100">Add
                                    Cost</button>
                            </div>
                            <div class="col-12 mt-2">
                                <textarea name="description" class="form-control form-control-sm"
                                    placeholder="Description (Optional)" rows="1"></textarea>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Expenses List -->
                <h6 class="mb-2">Recent Expenses</h6>
                <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                    <table class="table table-dark table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Category</th>
                                <th>Title</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($expenses as $e): ?>
                                <tr>
                                    <td>
                                        <?php echo date('M d, Y', strtotime($e['expense_date'])); ?>
                                    </td>
                                    <td>
                                        <?php
                                        $badges = [
                                            'electricity' => 'warning text-dark',
                                            'food' => 'success',
                                            'maintenance' => 'info text-dark',
                                            'other' => 'secondary'
                                        ];
                                        $bg = $badges[$e['category']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?php echo $bg; ?>">
                                            <?php echo ucfirst($e['category']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($e['title']); ?>
                                    </td>
                                    <td><span class="text-danger">-₹
                                            <?php echo number_format($e['amount'], 2); ?>
                                        </span></td>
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