<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin')
        header("Location: admin/dashboard.php");
    elseif ($_SESSION['role'] === 'warden')
        header("Location: warden/dashboard.php");
    elseif ($_SESSION['role'] === 'student')
        header("Location: student/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Hostel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <div class="auth-container">
        <div class="glass-card text-center animate-fade-in" style="max-width: 450px; width: 100%;">
            <div class="mb-4">
                <div class="user-type-icon">
                    <i class="fas fa-hotel text-gold"></i>
                </div>
                <h3 class="fw-bold text-uppercase letter-spacing-1 mb-1">Smart Hostel</h3>
                <p class="text-white-50 small mb-0">Management System</p>
            </div>
            <?php
            if (isset($_GET['error'])) {
                echo '<div class="alert alert-danger p-2 mb-3">' . htmlspecialchars($_GET['error']) . '</div>';
            }
            ?>
            <form action="auth_process.php" method="POST">
                <div class="mb-3 text-start">
                    <label for="userType" class="form-label text-white-50 small text-uppercase fw-bold">
                        <span class="form-label-icon">
                            <i class="fas fa-user-tag"></i>
                            Login As
                        </span>
                    </label>
                    <select class="form-control user-type-selector" id="userType" name="user_type" required>
                        <option value="" disabled selected>Select User Type</option>
                        <option value="admin">🔐 Admin</option>
                        <option value="warden">👨‍💼 Warden</option>
                        <option value="student">🎓 Student</option>
                    </select>
                </div>
                <div class="mb-3 text-start">
                    <label for="username" class="form-label text-white-50 small text-uppercase fw-bold">
                        <span class="form-label-icon">
                            <i class="fas fa-user"></i>
                            Username
                        </span>
                    </label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Enter username"
                        required>
                </div>
                <div class="mb-4 text-start">
                    <label for="password" class="form-label text-white-50 small text-uppercase fw-bold">
                        <span class="form-label-icon">
                            <i class="fas fa-lock"></i>
                            Password
                        </span>
                    </label>
                    <input type="password" class="form-control" id="password" name="password"
                        placeholder="Enter password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-3 mt-2 shadow-sm">
                    <i class="fas fa-sign-in-alt me-2"></i>Login to Dashboard
                </button>
            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>