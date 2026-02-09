<?php
require_once '../config.php';

try {
    $sql = "ALTER TABLE users ADD COLUMN parent_name VARCHAR(100) DEFAULT NULL, ADD COLUMN parent_phone VARCHAR(20) DEFAULT NULL";
    $pdo->exec($sql);
    echo "Columns added successfully.";
} catch (PDOException $e) {
    echo "Error updating table: " . $e->getMessage();
}
?>