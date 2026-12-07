<?php
// Start session if not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Rubric requirement: Users must be directed to login page first
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>