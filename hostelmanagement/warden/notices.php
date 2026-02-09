<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'warden') {
    header("Location: ../index.php");
    exit;
}

// Post Notice
if (isset($_POST['post_notice'])) {
    $title = $_POST['title'];
    $message = $_POST['message'];

    $pdo->prepare("INSERT INTO notices (posted_by, title, message) VALUES (?, ?, ?)")
        ->execute([$_SESSION['user_id'], $title, $message]);
    $msg = "Notice posted successfully!";
}

// Delete Notice
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM notices WHERE id=?")->execute([$id]);
    header("Location: notices.php");
    exit;
}

$notices = $pdo->query("SELECT * FROM notices ORDER BY posted_at DESC")->fetchAll();

include '../includes/header.php';
?>

<div class="container mt-5 pt-5">
    <div class="row">
        <div class="col-md-4">
            <div class="glass-card">
                <h4>Post New Notice</h4>
                <?php if (isset($msg))
                    echo "<div class='alert alert-success'>$msg</div>"; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Message</label>
                        <textarea name="message" class="form-control" rows="5" required></textarea>
                    </div>
                    <button type="submit" name="post_notice" class="btn btn-primary w-100">Post Notice</button>
                    <a href="dashboard.php" class="btn btn-secondary w-100 mt-2">Back</a>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <h4 class="mb-3">Recent Notices</h4>
            <?php foreach ($notices as $n): ?>
                <div class="glass-card mb-3">
                    <div class="d-flex justify-content-between">
                        <h5>
                            <?php echo htmlspecialchars($n['title']); ?>
                        </h5>
                        <a href="notices.php?delete=<?php echo $n['id']; ?>" class="text-danger"
                            onclick="return confirm('Delete this notice?')"><i class="fas fa-trash"></i></a>
                    </div>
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