<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../index.php");
    exit;
}

$notices = $pdo->query("SELECT * FROM notices ORDER BY posted_at DESC")->fetchAll();

include '../includes/header.php';
?>

<div class="container mt-5 pt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="glass-card mb-4">
                <div class="d-flex justify-content-between">
                    <h4>Notice Board</h4>
                    <a href="dashboard.php" class="btn btn-secondary btn-sm">Back</a>
                </div>
            </div>

            <?php foreach ($notices as $n): ?>
                <div class="glass-card mb-3">
                    <h5>
                        <?php echo htmlspecialchars($n['title']); ?>
                    </h5>
                    <p>
                        <?php echo nl2br(htmlspecialchars($n['message'])); ?>
                    </p>
                    <small class="text-white-50">Posted on
                        <?php echo date('M d, Y h:i A', strtotime($n['posted_at'])); ?>
                    </small>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>