<?php
// Database configuration using PDO (prevents SQL injection)
$host = '127.0.0.1';
$dbname = 'portfolio_db';
$username = 'root';
$password = '12345678'; // <-- PUT YOUR MYSQL PASSWORD INSIDE THESE QUOTES

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>