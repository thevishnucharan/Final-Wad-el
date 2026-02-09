<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$success = '';
$error = '';

// Handle Guest Registration (Check-in)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['check_in'])) {
    $guest_name = $_POST['guest_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $arrival_date = $_POST['arrival_date'];
    $departure_date = $_POST['departure_date'];
    $purpose = $_POST['purpose'];
    $room_id = $_POST['room_id'];

    try {
        $pdo->beginTransaction();

        // 1. Check room availability
        $stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ? AND status != 'maintenance' AND category = 'guest'");
        $stmt->execute([$room_id]);
        $room = $stmt->fetch();

        if ($room && $room['current_occupancy'] < $room['capacity']) {
            // 2. Insert Guest
            // Note: warden_id is NULL for admin actions
            $stmt = $pdo->prepare("INSERT INTO guests (guest_name, phone, email, arrival_date, departure_date, purpose, room_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'checked_in')");
            $stmt->execute([$guest_name, $phone, $email, $arrival_date, $departure_date, $purpose, $room_id]);

            // 3. Update Room
            $new_occ = $room['current_occupancy'] + 1;
            $status = ($new_occ >= $room['capacity']) ? 'full' : 'available';
            $pdo->prepare("UPDATE rooms SET current_occupancy = ?, status = ? WHERE id = ?")
                ->execute([$new_occ, $status, $room_id]);

            $pdo->commit();
            $success = "Guest registered and allocated successfully!";
        } else {
            $pdo->rollBack();
            $error = "Selected room is full or not available for guests.";
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Error: " . $e->getMessage();
    }
}

// Handle Guest Check-out
if (isset($_GET['checkout'])) {
    $guest_id = $_GET['checkout'];
    try {
        $pdo->beginTransaction();

        $guest_stmt = $pdo->prepare("SELECT * FROM guests WHERE id = ? AND status = 'checked_in'");
        $guest_stmt->execute([$guest_id]);
        $guest = $guest_stmt->fetch();

        if ($guest) {
            // Update Guest
            $pdo->prepare("UPDATE guests SET status = 'checked_out', departure_date = NOW() WHERE id = ?")->execute([$guest_id]);

            // Update Room
            if ($guest['room_id']) {
                $room_stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
                $room_stmt->execute([$guest['room_id']]);
                $room = $room_stmt->fetch();

                if ($room) {
                    $new_occ = max(0, $room['current_occupancy'] - 1);
                    $status = 'available'; // Freed up a spot
                    $pdo->prepare("UPDATE rooms SET current_occupancy = ?, status = ? WHERE id = ?")
                        ->execute([$new_occ, $status, $room['id']]);
                }
            }

            $pdo->commit();
            $success = "Guest checked out successfully.";
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Check-out failed: " . $e->getMessage();
    }
}

// Fetch Active Guests
$guests = $pdo->query("SELECT g.*, r.room_number, r.block, r.floor FROM guests g LEFT JOIN rooms r ON g.room_id = r.id WHERE g.status = 'checked_in' ORDER BY g.arrival_date DESC")->fetchAll();

// Fetch Available Guest Rooms
$guest_rooms = $pdo->query("SELECT * FROM rooms WHERE category = 'guest' AND status != 'maintenance'")->fetchAll();

include '../includes/header.php';
?>

<div class="container mt-5 pt-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="fw-bold"><i class="fas fa-user-clock text-gold me-2"></i>Guest Management</h2>
            <p class="text-white-50">Register guests and allocate rooms</p>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Back to
                Dashboard</a>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success animate-fade-in"><i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger animate-fade-in"><i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Registration Form -->
        <div class="col-lg-5">
            <div class="glass-card">
                <h4 class="fw-bold mb-3">Register New Guest</h4>
                <form method="POST">
                    <div class="mb-3">
                        <label class="text-white-50 small mb-1">Guest Name</label>
                        <input type="text" name="guest_name" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-white-50 small mb-1">Phone</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-white-50 small mb-1">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-white-50 small mb-1">Arrival</label>
                            <input type="datetime-local" name="arrival_date" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-white-50 small mb-1">Departure</label>
                            <input type="datetime-local" name="departure_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="text-white-50 small mb-1">Purpose</label>
                        <textarea name="purpose" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="text-white-50 small mb-1">Allocate Room</label>
                        <select name="room_id" class="form-control" required>
                            <option value="">Select Guest Room</option>
                            <?php foreach ($guest_rooms as $r):
                                $is_full = $r['current_occupancy'] >= $r['capacity'];
                                $disabled = $is_full ? 'disabled' : '';
                                $full_text = $is_full ? ' (FULL)' : '';
                                ?>
                                <option value="<?php echo $r['id']; ?>" <?php echo $disabled; ?>>
                                    Room <?php echo $r['room_number']; ?> (Block <?php echo $r['block']; ?>) -
                                    <?php echo ucfirst($r['room_type']); ?>    <?php echo $full_text; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-white-50 mt-1 d-block">Only 'Guest' category rooms shown</small>
                    </div>
                    <button type="submit" name="check_in" class="btn btn-primary w-100 py-3 fw-bold">
                        <i class="fas fa-check me-2"></i>Register & Check In
                    </button>
                </form>
            </div>
        </div>

        <!-- Guest List -->
        <div class="col-lg-7">
            <div class="glass-card">
                <h4 class="fw-bold mb-3">Active Guest List</h4>
                <div class="table-responsive">
                    <table class="table text-white">
                        <thead>
                            <tr>
                                <th>Guest Details</th>
                                <th>Room</th>
                                <th>Dates</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($guests as $g): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?php echo htmlspecialchars($g['guest_name']); ?></div>
                                        <small class="text-white-50"><?php echo htmlspecialchars($g['purpose']); ?></small>
                                    </td>
                                    <td>
                                        <?php if ($g['room_id']): ?>
                                            <span class="badge bg-gold text-dark"><?php echo $g['room_number']; ?></span>
                                            <small class="d-block text-white-50">Block <?php echo $g['block']; ?></small>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">No Room</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small class="d-block"><i class="fas fa-sign-in-alt text-success me-1"></i>
                                            <?php echo date('d M, h:i A', strtotime($g['arrival_date'])); ?></small>
                                        <small class="d-block"><i class="fas fa-sign-out-alt text-danger me-1"></i>
                                            <?php echo date('d M, h:i A', strtotime($g['departure_date'])); ?></small>
                                    </td>
                                    <td>
                                        <a href="manage_guests.php?checkout=<?php echo $g['id']; ?>"
                                            class="btn btn-sm btn-outline-danger rounded-pill"
                                            onclick="return confirm('Check out this guest?')">
                                            Check Out
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php if (count($guests) == 0): ?>
                        <p class="text-center text-white-50 py-4">No active guests found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>