<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="A collection of graphic design coursework and creative projects by Trudy Gill.">
    <title>Graphic Design Portfolio | Trudy Gill</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

   <header class="site-header">
    <div class="nav-container">
        <a href="index.php" class="brand-logo">TRUDY GILL</a>

        <nav class="main-nav">
        <a href="index.php" class="nav-link">Home</a>
        <a href="photoshop.php" class="nav-link">Photoshop</a>
        <a href="illustrator.php" class="nav-link">Illustrator</a>
        <a href="commissions.php" class="nav-link">Commissions</a>
        <a href="contact.php" class="nav-link">Contact</a>

        <a href="logout.php" class="logout-pill" title="Signed in as <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?>">
            <svg class="user-icon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
            <circle cx="12" cy="7" r="4"></circle>
            </svg>
            <span>Logout</span>
        </a>
        </nav>
    </div>
    </header>
</body>