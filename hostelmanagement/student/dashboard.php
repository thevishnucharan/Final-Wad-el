<?php
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get Room Details
$room = $pdo->prepare("SELECT r.room_number, a.allocation_date FROM allocations a JOIN rooms r ON a.room_id = r.id WHERE a.user_id = ?");
$room->execute([$user_id]);
$room_details = $room->fetch();

// Get Fee Status
$fee = $pdo->prepare("SELECT * FROM fees WHERE user_id = ? ORDER BY due_date DESC LIMIT 1");
$fee->execute([$user_id]);
$fee_details = $fee->fetch();

include '../includes/header.php';
?>

<div class="container mt-5 pt-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Welcome,
                <?php echo htmlspecialchars($_SESSION['full_name']); ?>
            </h2>

            <?php if (isset($_GET['payment_success'])): ?>
                <div class="alert alert-success d-flex align-items-center mt-3 animate-slide-in" role="alert">
                    <i class="fas fa-check-circle fa-2x me-3"></i>
                    <div>
                        <h5 class="alert-heading fw-bold mb-1">Fees Paid Successfully!</h5>
                        <p class="mb-0">Thank you for your payment. Your transaction has been recorded.</p>
                    </div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-4">
        <!-- Room Details -->
        <div class="col-md-6">
            <div class="glass-card h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 end-0 p-3 opacity-25">
                    <i class="fas fa-bed fa-6x"></i>
                </div>
                <div class="position-relative z-1">
                    <div class="d-flex align-items-center mb-4">
                        <div class="rounded-circle bg-white bg-opacity-10 p-3 me-3">
                            <i class="fas fa-bed fa-2x text-gold"></i>
                        </div>
                        <h4 class="m-0 fw-bold">My Room</h4>
                    </div>
                    <?php if ($room_details): ?>
                        <h2 class="display-3 fw-bold mb-2">
                            <?php echo $room_details['room_number']; ?>
                        </h2>
                        <div class="d-inline-block bg-white bg-opacity-10 px-3 py-1 rounded-pill">
                            <small class="text-white-50">Allocated:
                                <?php echo date('d M, Y', strtotime($room_details['allocation_date'])); ?></small>
                        </div>
                    <?php else: ?>
                        <p class="text-white-50 fs-5">No room allocated yet.</p>
                        <a href="room_preference.php" class="btn btn-primary mt-2 fw-bold animate-pulse">
                            <i class="fas fa-edit me-2"></i> Update Room Preferences
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Fee Status -->
        <div class="col-md-6">
            <div class="glass-card h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 end-0 p-3 opacity-25">
                    <i class="fas fa-file-invoice-dollar fa-6x"></i>
                </div>
                <div class="position-relative z-1">
                    <div class="d-flex align-items-center mb-4">
                        <div class="rounded-circle bg-white bg-opacity-10 p-3 me-3">
                            <i class="fas fa-file-invoice-dollar fa-2x text-success"></i>
                        </div>
                        <h4 class="m-0 fw-bold">Fee Status</h4>
                    </div>
                    <?php if ($fee_details): ?>
                        <h3 class="display-4 fw-bold mb-0">₹
                            <?php echo number_format($fee_details['amount'], 2); ?>
                        </h3>
                        <div class="mt-3 d-flex align-items-center justify-content-between">
                            <span
                                class="badge bg-<?php echo $fee_details['status'] == 'paid' ? 'success' : 'danger'; ?> fs-6 px-3 py-2 rounded-pill">
                                <?php echo ucfirst($fee_details['status']); ?>
                            </span>

                            <?php if ($fee_details['status'] != 'paid'): ?>
                                <a href="pay_fees.php?fee_id=<?php echo $fee_details['id']; ?>"
                                    class="btn btn-light btn-sm fw-bold text-success rounded-pill px-3">
                                    Proceed to Payment <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                        <p class="text-white-50 mt-3 mb-0 small">Due Date:
                            <?php echo date('d M, Y', strtotime($fee_details['due_date'])); ?>
                        </p>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <h4 class="text-success fw-bold"><i class="fas fa-check-circle me-2"></i>All Clear</h4>
                            <p class="text-white-50">No pending dues at this moment.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="row mt-4">
        <div class="col-md-4">
            <a href="update_profile.php" class="btn btn-light w-100 py-3 mb-3 fw-bold">
                <i class="fas fa-user-edit me-2"></i> Update Profile
            </a>
        </div>
        <div class="col-md-4">
            <a href="food.php" class="btn btn-light w-100 py-3 mb-3 fw-bold">
                <i class="fas fa-utensils me-2"></i> Food Portal
            </a>
        </div>
        <div class="col-md-4">
            <a href="complaints.php" class="btn btn-light w-100 py-3 mb-3 fw-bold">
                <i class="fas fa-exclamation-triangle me-2"></i> Raise Complaint
            </a>
        </div>
        <div class="col-md-4">
            <a href="notices.php" class="btn btn-light w-100 py-3 mb-3 fw-bold">
                <i class="fas fa-bell me-2"></i> View Notices
            </a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>