<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'warden') {
    header("Location: ../index.php");
    exit;
}

// Update Complaint Status
if (isset($_GET['resolve'])) {
    $id = $_GET['resolve'];
    $pdo->prepare("UPDATE complaints SET status='resolved', resolved_at=NOW() WHERE id=?")->execute([$id]);
    header("Location: complaints.php");
    exit;
}

$complaints = $pdo->query("SELECT c.*, u.full_name, u.phone FROM complaints c JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC")->fetchAll();

include '../includes/header.php';
?>

<div class="container mt-5 pt-5">
    <div class="glass-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Student Complaints</h4>
            <a href="dashboard.php" class="btn btn-secondary btn-sm">Back</a>
        </div>

        <div class="table-responsive">
            <table class="table text-white">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Student</th>
                        <th>Contact</th>
                        <th>Subject</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($complaints as $c): ?>
                        <tr>
                            <td>
                                <?php echo date('M d, Y', strtotime($c['created_at'])); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($c['full_name']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($c['phone']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($c['subject']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($c['description']); ?>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $c['status'] == 'resolved' ? 'success' : 'warning'; ?>">
                                    <?php echo ucfirst($c['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($c['status'] != 'resolved'): ?>
                                    <a href="complaints.php?resolve=<?php echo $c['id']; ?>"
                                        class="btn btn-sm btn-success">Resolve</a>
                                <?php else: ?>
                                    <small class="text-white-50">Resolved on
                                        <?php echo date('M d', strtotime($c['resolved_at'])); ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>