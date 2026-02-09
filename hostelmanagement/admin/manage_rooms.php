<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Add Room
if (isset($_POST['add_room'])) {
    $room_no = $_POST['room_no'];
    $capacity = $_POST['capacity'];
    $floor = $_POST['floor'] ?? 1;
    $room_type = $_POST['room_type'] ?? 'double';
    $block = $_POST['block'] ?? 'A';
    $category = $_POST['category'] ?? 'student';

    try {
        $stmt = $pdo->prepare("INSERT INTO rooms (room_number, capacity, floor, room_type, block, category) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$room_no, $capacity, $floor, $room_type, $block, $category]);
        $msg = "Room added successfully!";
    } catch (PDOException $e) {
        $error = "Error adding room: " . $e->getMessage();
    }
}



$rooms = $pdo->query("SELECT * FROM rooms")->fetchAll();
$students = $pdo->query("SELECT * FROM users WHERE role='student'")->fetchAll();
$allocations = $pdo->query("SELECT a.*, u.full_name, r.room_number FROM allocations a JOIN users u ON a.user_id = u.id JOIN rooms r ON a.room_id = r.id")->fetchAll();

include '../includes/header.php';
?>

<div class="container mt-5 pt-5">
    <?php if (isset($msg))
        echo "<div class='alert alert-success'>$msg</div>"; ?>
    <?php if (isset($error))
        echo "<div class='alert alert-danger'>$error</div>"; ?>

    <div class="row">
        <!-- Add Room -->
        <div class="col-md-6 mb-4">
            <div class="glass-card h-100">
                <h4>Add Room</h4>
                <form method="POST">
                    <div class="mb-3">
                        <label>Room Number</label>
                        <input type="text" name="room_no" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Capacity</label>
                            <input type="number" name="capacity" class="form-control" value="2" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Floor</label>
                            <select name="floor" class="form-control" required>
                                <?php for ($i = 1; $i <= 10; $i++): ?>
                                    <option value="<?php echo $i; ?>">Floor <?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Block</label>
                            <select name="block" class="form-control" required>
                                <option value="A">Block A</option>
                                <option value="B">Block B</option>
                                <option value="C">Block C</option>
                                <option value="D">Block D</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Category</label>
                            <select name="category" class="form-control" required>
                                <option value="student">Student</option>
                                <option value="guest">Guest</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Room Type</label>
                        <select name="room_type" class="form-control" required>
                            <option value="single">Single (1 Person)</option>
                            <option value="double" selected>Double (2 Persons)</option>
                            <option value="triple">Triple (3 Persons)</option>
                            <option value="quad">Quad (4 Persons)</option>
                        </select>
                    </div>
                    <button type="submit" name="add_room" class="btn btn-primary w-100">Add Room</button>
                    <a href="dashboard.php" class="btn btn-secondary w-100 mt-2">Back</a>
                </form>
            </div>
        </div>

        <!-- Start Allocation -->
        <div class="col-md-6 mb-4">
            <div class="glass-card h-100 d-flex flex-column justify-content-center">
                <div class="text-center mb-4">
                    <i class="fas fa-arrow-right-to-bracket fa-3x text-success mb-3"></i>
                    <h4>Start Room Allocation</h4>
                    <p class="text-white-50">Select a student below to proceed to the allocation page.</p>
                </div>

                <form action="allocate_room.php" method="GET" class="d-flex flex-column gap-3">
                    <select name="student_id" class="form-control form-control-lg" required>
                        <option value="">Select Student to Allocate</option>
                        <?php foreach ($students as $s): ?>
                            <?php
                            // Check if already allocated
                            $is_alloc = false;
                            foreach ($allocations as $a) {
                                if ($a['user_id'] == $s['id'])
                                    $is_alloc = true;
                            }

                            if (!$is_alloc):
                                ?>
                                <option value="<?php echo $s['id']; ?>">
                                    <?php echo $s['full_name']; ?> (<?php echo $s['username']; ?>)
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-success btn-lg fw-bold w-100">
                        Proceed to Allocation <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Room Status -->
    <div class="glass-card mt-4">
        <h4>Room Status & Allocations</h4>
        <div class="table-responsive">
            <table class="table text-white">
                <thead>
                    <tr>
                        <th>Room No</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Block</th>
                        <th>Floor</th>
                        <th>Capacity</th>
                        <th>Occupancy</th>
                        <th>Status</th>
                        <th>Occupants</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rooms as $r): ?>
                        <tr>
                            <td>
                                <?php echo $r['room_number']; ?>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    <?php echo ucfirst($r['room_type'] ?? 'N/A'); ?>
                                </span>
                            </td>
                            <td>
                                <span
                                    class="badge bg-<?php echo ($r['category'] ?? 'student') == 'guest' ? 'warning text-dark' : 'primary'; ?>">
                                    <?php echo ucfirst($r['category'] ?? 'student'); ?>
                                </span>
                            </td>
                            <td>
                                Block <?php echo $r['block'] ?? 'A'; ?>
                            </td>
                            <td>
                                Floor <?php echo $r['floor'] ?? 'N/A'; ?>
                            </td>
                            <td>
                                <?php echo $r['capacity']; ?>
                            </td>
                            <td>
                                <?php echo $r['current_occupancy']; ?>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $r['status'] == 'available' ? 'success' : 'danger'; ?>">
                                    <?php echo ucfirst($r['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                $occupants = $pdo->prepare("SELECT u.full_name FROM allocations a JOIN users u ON a.user_id = u.id WHERE a.room_id = ?");
                                $occupants->execute([$r['id']]);
                                $names = $occupants->fetchAll(PDO::FETCH_COLUMN);
                                echo implode(", ", $names);
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>