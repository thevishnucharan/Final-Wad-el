<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$student_id = $_GET['student_id'] ?? null;
if (!$student_id) {
    header("Location: manage_fees.php");
    exit;
}

// Fetch student details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'student'");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

if (!$student) {
    header("Location: manage_fees.php");
    exit;
}

// Handle Room Allocation & Fee Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['room_id'])) {
    $room_id = $_POST['room_id'];

    // Fee Structure
    $fee_structure = [
        'single' => 160000.00,
        'double' => 130000.00,
        'triple' => 100000.00,
        'quad' => 85000.00
    ];

    try {
        $pdo->beginTransaction();

        // 1. Get Room Details
        $r_stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
        $r_stmt->execute([$room_id]);
        $room = $r_stmt->fetch();

        if ($room && $room['current_occupancy'] < $room['capacity']) {
            // 2. Allocate Room
            $alloc = $pdo->prepare("INSERT INTO allocations (user_id, room_id, allocation_date) VALUES (?, ?, NOW())");
            $alloc->execute([$student_id, $room_id]);

            // 3. Update Room
            $new_occ = $room['current_occupancy'] + 1;
            $status = ($new_occ >= $room['capacity']) ? 'full' : 'available';
            $pdo->prepare("UPDATE rooms SET current_occupancy = ?, status = ? WHERE id = ?")
                ->execute([$new_occ, $status, $room_id]);

            // 4. Update Fee Amount
            // Fee is manually assigned by admin in manage_fees.php

            $new_fee = 0;


            $pdo->commit();
            header("Location: manage_fees.php?allocation_success=1");
            exit;
        } else {
            $pdo->rollBack();
            $error = "Room is no longer available.";
        }

    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Allocation failed: " . $e->getMessage();
    }
}

// Filters
$block = $_GET['block'] ?? '';
$floor = $_GET['floor'] ?? '';
$type = $_GET['type'] ?? '';

// Build Query
$query = "SELECT * FROM rooms WHERE status != 'maintenance' AND category = 'student'";
$params = [];

if ($block) {
    $query .= " AND block = ?";
    $params[] = $block;
}
if ($floor) {
    $query .= " AND floor = ?";
    $params[] = $floor;
}
if ($type) {
    $query .= " AND `room_type` = ?";
    $params[] = $type;
}

$query .= " ORDER BY block, floor, room_number";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$rooms = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="container mt-5 pt-5">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold">Allocate Room</h2>
                <p class="text-white-50">Allocating for: <strong
                        class="text-gold"><?php echo htmlspecialchars($student['full_name']); ?></strong></p>
                <div class="d-flex gap-3 text-white-50 small">
                    <span><i class="fas fa-bed me-1"></i>Pref:
                        <?php echo ucfirst($student['room_sharing_pref'] ?? 'None'); ?></span>
                    <span><i class="fas fa-graduation-cap me-1"></i>Year:
                        <?php echo $student['student_year'] ?? 'N/A'; ?></span>
                    <span><i class="fas fa-layer-group me-1"></i>Floor:
                        <?php echo $student['preferred_floor'] ?? 'Any'; ?></span>
                </div>
            </div>
            <a href="manage_fees.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Back</a>
        </div>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Search Filters -->
    <div class="glass-card p-4 mb-4">
        <form method="GET" class="row g-3">
            <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
            <div class="col-md-3">
                <label class="text-white-50 small mb-1">Block</label>
                <select name="block" class="form-select">
                    <option value="">All Blocks</option>
                    <?php foreach (['A', 'B', 'C', 'D'] as $b): ?>
                        <option value="<?php echo $b; ?>" <?php echo $block == $b ? 'selected' : ''; ?>>Block
                            <?php echo $b; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="text-white-50 small mb-1">Floor</label>
                <select name="floor" class="form-select">
                    <option value="">All Floors</option>
                    <?php for ($f = 1; $f <= 10; $f++): ?>
                        <option value="<?php echo $f; ?>" <?php echo $floor == $f ? 'selected' : ''; ?>>Floor
                            <?php echo $f; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="text-white-50 small mb-1">Sharing Type</label>
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="single" <?php echo $type == 'single' ? 'selected' : ''; ?>>Single</option>
                    <option value="double" <?php echo $type == 'double' ? 'selected' : ''; ?>>Double</option>
                    <option value="triple" <?php echo $type == 'triple' ? 'selected' : ''; ?>>Triple</option>
                    <option value="quad" <?php echo $type == 'quad' ? 'selected' : ''; ?>>Quad</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100 fw-bold">Filter Rooms</button>
            </div>
        </form>
    </div>

    <!-- Room List Grid -->
    <div class="row g-4">
        <?php if (count($rooms) > 0): ?>
            <?php foreach ($rooms as $r): ?>
                <?php
                // Highlight matching preference
                $is_pref_match = ($student['room_sharing_pref'] == $r['room_type']);
                $border_class = $is_pref_match ? 'border-success border-2' : '';
                ?>
                <div class="col-md-4 col-lg-3">
                    <div class="glass-card h-100 p-3 position-relative group-hover-lift <?php echo $border_class; ?>">
                        <?php if ($is_pref_match): ?>
                            <div class="position-absolute top-0 end-0 p-2">
                                <i class="fas fa-star text-gold" title="Matches Preference"></i>
                            </div>
                        <?php endif; ?>

                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h4 class="fw-bold mb-0"><?php echo $r['room_number']; ?></h4>
                            <span class="badge bg-success bg-opacity-75 rounded-pill">
                                <?php echo ucfirst($r['room_type']); ?>
                            </span>
                        </div>

                        <div class="mb-3 text-white-50 small">
                            <div><i class="fas fa-building me-2"></i> Block <?php echo $r['block']; ?>, Floor
                                <?php echo $r['floor']; ?>
                            </div>
                            <div><i class="fas fa-users me-2"></i>
                                <?php echo $r['current_occupancy']; ?>/<?php echo $r['capacity']; ?> Occupied</div>

                            <!-- Fee Display -->
                            <?php
                            $price = 0;
                            switch ($r['room_type']) {
                                case 'single':
                                    $price = 160000;
                                    break;
                                case 'double':
                                    $price = 130000;
                                    break;
                                case 'triple':
                                    $price = 100000;
                                    break;
                                case 'quad':
                                    $price = 85000;
                                    break;
                            }
                            ?>
                            <div class="text-gold mt-1 fw-bold"><i class="fas fa-tag me-2"></i> ₹
                                <?php echo number_format($price); ?>
                            </div>
                        </div>

                        <?php if ($r['current_occupancy'] < $r['capacity']): ?>
                            <form method="POST">
                                <input type="hidden" name="room_id" value="<?php echo $r['id']; ?>">
                                <button type="submit" class="btn btn-outline-light w-100 btn-sm rounded-pill"
                                    onclick="return confirm('Allocate Room <?php echo $r['room_number']; ?> to <?php echo $student['full_name']; ?>? Fee will be updated to ₹<?php echo number_format($price); ?>')">
                                    Allocate Now
                                </button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100 btn-sm rounded-pill disabled">Full</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <h4 class="text-white-50">No rooms found matching criteria.</h4>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>