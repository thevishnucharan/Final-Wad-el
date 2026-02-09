<?php
require_once '../config.php';

try {
  $sql = "CREATE TABLE IF NOT EXISTS `expenses` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `title` varchar(255) NOT NULL,
      `category` enum('electricity','food','maintenance','other') DEFAULT 'other',
      `amount` decimal(10,2) NOT NULL,
      `expense_date` date NOT NULL,
      `description` text,
      `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    )";

  $pdo->exec($sql);
  echo "Expenses table created successfully.";
} catch (PDOException $e) {
  echo "Error creating table: " . $e->getMessage();
}
?>