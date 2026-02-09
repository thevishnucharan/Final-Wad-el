<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'warden') {
    header("Location: ../index.php");
    exit;
}

$warden_id = $_SESSION['user_id'];
$success = "";
$error = "";

// Handle Add Event
if (isset($_POST['add_event'])) {
    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];
    $desc = $_POST['description'];
    $food_req = $_POST['food_requirements'];

    try {
        $stmt = $pdo->prepare("INSERT INTO events (warden_id, event_name, event_date, description, food_requirements, status) VALUES (?, ?, ?, ?, ?, 'upcoming')");
        $stmt->execute([$warden_id, $event_name, $event_date, $desc, $food_req]);
        $success = "Event created successfully!";
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Handle Status Update
if (isset($_GET['complete_event'])) {
    $id = $_GET['complete_event'];
    $stmt = $pdo->prepare("UPDATE events SET status = 'completed' WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: events.php");
    exit;
}

// Fetch Events
$events = $pdo->query("SELECT * FROM events ORDER BY event_date DESC")->fetchAll();

include '../includes/header.php';
?>

<div class="container mt-5 pt-5">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold">Event & Food Management <i class="fas fa-calendar-alt text-gold ms-2"></i></h2>
                <p class="text-white-50">Organize events and special food preparations</p>
            </div>
            <div>
                <a href="dashboard.php" class="btn btn-outline-light rounded-pill px-4 me-2">
                    <i class="fas fa-arrow-left me-2"></i> Back
                </a>
                <button class="btn btn-primary rounded-pill px-4 fw-bold" data-bs-toggle="modal"
                    data-bs-target="#addEventModal">
                    <i class="fas fa-plus me-2"></i> Create Event
                </button>
            </div>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($events as $e): ?>
            <div class="col-md-6 col-lg-4">
                <div
                    class="glass-card h-100 p-4 border-start border-4 border-<?php echo $e['status'] == 'completed' ? 'success' : 'primary'; ?>">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="badge bg-white bg-opacity-10 text-white mb-2">
                                <?php echo date('d M Y', strtotime($e['event_date'])); ?>
                            </span>
                            <h4 class="fw-bold mb-0">
                                <?php echo htmlspecialchars($e['event_name']); ?>
                            </h4>
                        </div>
                        <?php if ($e['status'] == 'upcoming'): ?>
                            <a href="events.php?complete_event=<?php echo $e['id']; ?>"
                                class="btn btn-sm btn-outline-success rounded-circle" title="Mark Completed">
                                <i class="fas fa-check"></i>
                            </a>
                        <?php else: ?>
                            <i class="fas fa-check-circle text-success fa-2x"></i>
                        <?php endif; ?>
                    </div>

                    <p class="text-white-50 mb-3">
                        <?php echo htmlspecialchars($e['description']); ?>
                    </p>

                    <div class="bg-dark bg-opacity-50 p-3 rounded">
                        <h6 class="text-gold fw-bold mb-2"><i class="fas fa-utensils me-2"></i>Food Requirements</h6>
                        <p class="mb-0 small text-white">
                            <?php echo nl2br(htmlspecialchars($e['food_requirements'])); ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Add Event Modal -->
<div class="modal fade" id="addEventModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white glass-card border-0">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title">Create New Event</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Event Name</label>
                        <input type="text" name="event_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Date</label>
                        <input type="date" name="event_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Food Requirements</label>
                        <textarea name="food_requirements" class="form-control" rows="3"
                            placeholder="List items, quantities, special instructions..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="submit" name="add_event" class="btn btn-primary fw-bold w-100">Create Event</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>