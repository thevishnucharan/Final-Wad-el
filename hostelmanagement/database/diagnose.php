<?php
try {
    // Test MySQL connection
    $pdo = new PDO('mysql:host=localhost', 'root', '');
    echo "MySQL connection: OK\n";

    // Check if database exists
    $stmt = $pdo->query("SHOW DATABASES LIKE 'hostel_system'");
    if ($stmt->rowCount() > 0) {
        echo "Database 'hostel_system' exists: YES\n";

        // Connect to the database
        $pdo = new PDO('mysql:host=localhost;dbname=hostel_system', 'root', '');
        echo "Connected to hostel_system database\n";

        // Check if users table exists
        $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
        if ($stmt->rowCount() > 0) {
            echo "Users table exists: YES\n";

            // Count users
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
            $result = $stmt->fetch();
            echo "Number of users: " . $result['count'] . "\n";

            if ($result['count'] > 0) {
                // Show users
                $stmt = $pdo->query("SELECT username, role FROM users");
                echo "\nExisting users:\n";
                while ($user = $stmt->fetch()) {
                    echo "  - " . $user['username'] . " (" . $user['role'] . ")\n";
                }
            } else {
                echo "\nNo users found. Need to seed database.\n";
            }
        } else {
            echo "Users table exists: NO\n";
            echo "Need to run database setup script.\n";
        }
    } else {
        echo "Database 'hostel_system' exists: NO\n";
        echo "Need to create database first.\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>