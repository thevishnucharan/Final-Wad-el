<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../index.php");
    exit;
}

// 1. Handle Payment Processing (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['fee_id'])) {
    $fee_id = $_POST['fee_id'];
    $user_id = $_SESSION['user_id'];

    // Process Payment (Update Status)
    $stmt = $pdo->prepare("UPDATE fees SET status = 'paid', paid_date = NOW() WHERE id = ? AND user_id = ?");
    $stmt->execute([$fee_id, $user_id]);

    // Always redirect to dashboard with success indicator
    header("Location: dashboard.php?payment_success=1");
    exit;
}

// 2. Handle Payment Confirmation Page (GET)
if (isset($_GET['fee_id'])) {
    $fee_id = $_GET['fee_id'];
    $user_id = $_SESSION['user_id'];

    // Fetch Fee Details
    $stmt = $pdo->prepare("SELECT * FROM fees WHERE id = ? AND user_id = ?");
    $stmt->execute([$fee_id, $user_id]);
    $fee = $stmt->fetch();

    if (!$fee) {
        echo "Invalid Fee Record.";
        exit;
    }

    include '../includes/header.php';
    ?>

    <div class="container mt-5 pt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="glass-card text-center p-4 shadow-lg border-0">
                    <div class="mb-4">
                        <div class="bg-white bg-opacity-10 rounded-circle d-inline-flex p-3">
                            <i class="fas fa-coins fa-3x text-gold"></i>
                        </div>
                    </div>

                    <h3 class="fw-bold mb-1">Confirm Payment</h3>
                    <p class="text-white-50 mb-4">Please review the details below</p>

                    <div class="bg-white bg-opacity-10 rounded p-3 mb-4 text-start">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-white-50">Transaction Type</span>
                            <span class="fw-bold">Hostel Fee</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-white-50">Student Name</span>
                            <span class="fw-bold"><?php echo $_SESSION['full_name']; ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-white-50">Due Date</span>
                            <span><?php echo date('d M, Y', strtotime($fee['due_date'])); ?></span>
                        </div>
                        <div class="border-top border-white border-opacity-25 my-2"></div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-white-50 fw-bold">Total Amount</span>
                            <span
                                class="display-6 fw-bold text-success">₹<?php echo number_format($fee['amount'], 2); ?></span>
                        </div>
                    </div>

                    <form method="POST">
                        <input type="hidden" name="fee_id" value="<?php echo $fee['id']; ?>">
                        <button type="submit" class="btn btn-success w-100 py-3 fw-bold fs-5 animate-pulse">
                            <i class="fas fa-lock me-2"></i> Pay Securely
                        </button>
                        <a href="dashboard.php" class="btn btn-link text-white-50 mt-3 text-decoration-none">
                            Cancel & Return
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php
    include '../includes/footer.php';
    exit;
}

// Fallback logic
header("Location: dashboard.php");
exit;
?>