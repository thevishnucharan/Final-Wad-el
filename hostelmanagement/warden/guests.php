<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'warden') {
    header("Location: ../index.php");
    exit;
}

// Fetch Active Guests (ReadOnly View)
$guests = $pdo->query("SELECT g.*, r.room_number FROM guests g LEFT JOIN rooms r ON g.room_id = r.id WHERE g.status = 'checked_in' ORDER BY g.arrival_date ASC")->fetchAll();

include '../includes/header.php';
?>
<style>
    .table,
    .table th,
    .table td {
        background-color: transparent !important;
        color: white !important;
    }
</style>

<div class="container mt-5 pt-5">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold">Guest Food Management <i class="fas fa-utensils text-gold ms-2"></i></h2>
                <p class="text-white-50">View guest details for food preparation</p>
            </div>
            <div>
                <a href="dashboard.php" class="btn btn-outline-light rounded-pill px-4 me-2">
                    <i class="fas fa-arrow-left me-2"></i> Back
                </a>
                <!-- Add Guest button removed as per role requirement -->
            </div>
        </div>
    </div>

    <div class="glass-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table mb-0 text-white" style="--bs-table-bg: transparent; --bs-table-color: white;">
                <thead class="bg-white bg-opacity-10">
                    <tr>
                        <th class="p-3">Guest Name</th>
                        <th class="p-3">Room</th>
                        <th class="p-3">Arrival Date</th>
                        <th class="p-3">Departure Date</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Food Requirement</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($guests as $g): ?>
                        <tr>
                            <td class="p-3 fw-bold">
                                <?php echo htmlspecialchars($g['guest_name']); ?>
                                <small
                                    class="d-block text-white-50 fw-normal"><?php echo htmlspecialchars($g['purpose']); ?></small>
                            </td>
                            <td class="p-3">
                                <span class="badge bg-gold text-dark">Room <?php echo $g['room_number'] ?? 'N/A'; ?></span>
                            </td>
                            <td class="p-3">
                                <?php echo date('d M Y, h:i A', strtotime($g['arrival_date'])); ?>
                            </td>
                            <td class="p-3">
                                <?php echo date('d M Y, h:i A', strtotime($g['departure_date'])); ?>
                            </td>
                            <td class="p-3">
                                <span class="badge bg-success">Checked In</span>
                            </td>
                            <td class="p-3">
                                <span class="badge bg-info text-dark">
                                    <i class="fas fa-utensils me-1"></i> Provides Food
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (count($guests) == 0): ?>
                        <tr>
                            <td colspan="6" class="text-center p-4 text-white-50">No guests currently checked in.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 p-3 rounded bg-info bg-opacity-10 border border-info border-opacity-25">
        <small class="text-info d-block">
            <i class="fas fa-info-circle me-2"></i><strong>Note:</strong> Guest addition and room allocation are managed
            by the Administrator. This view is for tracking guest occupancy and food requirements only.
        </small>
    </div>
</div>

<?php include '../includes/footer.php'; ?>