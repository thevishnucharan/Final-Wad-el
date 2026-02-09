<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../index.php");
    exit;
}

if (isset($_POST['submit_complaint'])) {
    $subject = $_POST['subject'];
    $description = $_POST['description'];

    $pdo->prepare("INSERT INTO complaints (user_id, subject, description) VALUES (?, ?, ?)")
        ->execute([$_SESSION['user_id'], $subject, $description]);
    $msg = "Complaint raised successfully!";
}

$my_complaints = $pdo->prepare("SELECT * FROM complaints WHERE user_id = ? ORDER BY created_at DESC");
$my_complaints->execute([$_SESSION['user_id']]);
$complaints = $my_complaints->fetchAll();

include '../includes/header.php';
?>

<div class="container mt-5 pt-5">
    <div class="row">
        <div class="col-md-4">
            <div class="glass-card">
                <h4>Raise Complaint</h4>
                <?php if (isset($msg))
                    echo "<div class='alert alert-success'>$msg</div>"; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label>Subject</label>
                        <select name="subject" class="form-control" required>
                            <option value="Electricity">Electricity Issue</option>
                            <option value="Plumbing">Plumbing Issue</option>
                            <option value="Furniture">Furniture Damage</option>
                            <option value="Cleanliness">Cleanliness</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="5" required></textarea>
                    </div>
                    <button type="submit" name="submit_complaint" class="btn btn-primary w-100">Submit</button>
                    <a href="dashboard.php" class="btn btn-secondary w-100 mt-2">Back</a>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="glass-card">
                <h4>My Complaints</h4>
                <div class="table-responsive">
                    <table class="table text-white">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($complaints as $c): ?>
                                <tr>
                                    <td>
                                        <?php echo htmlspecialchars($c['subject']); ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo $c['status'] == 'resolved' ? 'success' : 'warning'; ?>">
                                            <?php echo ucfirst($c['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php echo date('M d, Y', strtotime($c['created_at'])); ?>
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