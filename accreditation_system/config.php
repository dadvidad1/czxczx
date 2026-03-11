<?php
// accreditation_system/config.php
// PDO connection for phpMyAdmin (MySQL)
$host = 'localhost';
$db   = 'accreditation_db';   // your DB name
$user = 'root';               // phpMyAdmin user
$pass = '';                   // phpMyAdmin password (leave blank if none)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // fetch assoc by default
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Friendly error for local dev; change message for production
    die("Database connection failed: " . $e->getMessage());
}
?>
