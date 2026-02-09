<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$message = '';

// Handle Add User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $full_name = $_POST['full_name'];
    $role = $_POST['role'];
    $email = $_POST['email'];

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, role, email) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$username, $password, $full_name, $role, $email]);
        $message = "User added successfully!";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// Handle Delete User
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    try {
        $pdo->beginTransaction();

        // 1. Check for Allocation and Update Room
        $alloc_stmt = $pdo->prepare("SELECT room_id FROM allocations WHERE user_id = ?");
        $alloc_stmt->execute([$id]);
        $alloc = $alloc_stmt->fetch();

        if ($alloc) {
            $room_id = $alloc['room_id'];

            // Get current room details
            $room_stmt = $pdo->prepare("SELECT current_occupancy, capacity FROM rooms WHERE id = ?");
            $room_stmt->execute([$room_id]);
            $room = $room_stmt->fetch();

            if ($room) {
                $new_occ = max(0, $room['current_occupancy'] - 1); // Ensure non-negative
                $status = ($new_occ < $room['capacity']) ? 'available' : 'full';

                // Update Room
                $pdo->prepare("UPDATE rooms SET current_occupancy = ?, status = ? WHERE id = ?")
                    ->execute([$new_occ, $status, $room_id]);
            }

            // Delete Allocation
            $pdo->prepare("DELETE FROM allocations WHERE user_id = ?")->execute([$id]);
        }

        // 2. Delete Fees (Cleanup)
        $pdo->prepare("DELETE FROM fees WHERE user_id = ?")->execute([$id]);

        // 3. Delete User
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);

        $pdo->commit();
        header("Location: manage_users.php?msg=User deleted and resources freed");
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Error deleting user: " . $e->getMessage();
        exit;
    }
    header("Location: manage_users.php");
    exit;
}

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();

include '../includes/header.php';
?>

<div class="container mt-5 pt-5">
    <div class="row">
        <div class="col-md-4">
            <div class="glass-card">
                <h4>Add New User</h4>
                <?php if ($message)
                    echo "<div class='alert alert-info'>$message</div>"; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Full Name</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" class="form-control">
                            <option value="student">Student</option>
                            <option value="warden">Warden</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" name="add_user" class="btn btn-primary w-100">Add User</button>
                    <a href="dashboard.php" class="btn btn-secondary w-100 mt-2">Back</a>
                </form>
            </div>
        </div>
        <div class="col-md-8">
            <div class="glass-card">
                <h4>All Users</h4>
                <div class="table-responsive">
                    <table class="table table-dark">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Email</th>
                                <th>Preference</th>
                                <th>Allocated</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td>
                                        <?php echo htmlspecialchars($user['full_name']); ?>
                                    </td>
                                    <td><span
                                            class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : ($user['role'] == 'warden' ? 'warning' : 'info'); ?>">
                                            <?php echo ucfirst($user['role']); ?>
                                        </span></td>
                                    <td>
                                        <?php echo htmlspecialchars($user['email']); ?>
                                    </td>
                                    <td>
                                        <?php if ($user['role'] == 'student'): ?>
                                            <?php if (!empty($user['room_sharing_pref'])): ?>
                                                <span class="badge bg-success"><i class="fas fa-check me-1"></i>Updated</span>
                                                <small
                                                    class="text-white-50 d-block"><?php echo ucfirst($user['room_sharing_pref']); ?></small>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark"><i
                                                        class="fas fa-clock me-1"></i>Pending</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-white-50">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($user['role'] == 'student'): ?>
                                            <?php
                                            $check_alloc = $pdo->prepare("SELECT * FROM allocations WHERE user_id = ?");
                                            $check_alloc->execute([$user['id']]);
                                            if ($check_alloc->rowCount() > 0):
                                                ?>
                                                <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Yes</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary"><i class="fas fa-times-circle me-1"></i>No</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-white-50">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($user['username'] !== 'admin'): ?>
                                            <a href="manage_users.php?delete=<?php echo $user['id']; ?>"
                                                class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i
                                                    class="fas fa-trash"></i></a>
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