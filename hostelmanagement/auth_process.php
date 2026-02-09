<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        header("Location: index.php?error=All fields are required");
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT id, password, role, full_name FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];

            if ($user['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } elseif ($user['role'] === 'warden') {
                header("Location: warden/dashboard.php");
            } elseif ($user['role'] === 'student') {
                header("Location: student/dashboard.php");
            }
            exit;
        } else {
            header("Location: index.php?error=Invalid Credentials");
            exit;
        }
    } catch (PDOException $e) {
        header("Location: index.php?error=System Error");
    }
} else {
    header("Location: index.php");
    exit;
}
?>