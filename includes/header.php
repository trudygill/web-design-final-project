<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
$is_logged_in = isset($_SESSION['user_id']) || isset($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="A collection of graphic design coursework and creative projects by Trudy Gill.">
    <title>Graphic Design Portfolio | Trudy Gill</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
    <div class="nav-container">
        <div class="brand-group">
            <a href="index.php" class="brand-logo">Trudy Gill</a>
            <span class="brand-role">Graphic Designer</span>
        </div>

        <nav class="main-nav">
            <a href="index.php" class="nav-link <?= $current_page === 'index.php' ? 'active' : '' ?>">Home</a>
            <a href="photoshop.php" class="nav-link <?= $current_page === 'photoshop.php' ? 'active' : '' ?>">Photoshop</a>
            <a href="illustrator.php" class="nav-link <?= $current_page === 'illustrator.php' ? 'active' : '' ?>">Illustrator</a>
            <a href="commissions.php" class="nav-link <?= $current_page === 'commissions.php' ? 'active' : '' ?>">Commissions</a>
            <a href="contact.php" class="nav-link <?= $current_page === 'contact.php' ? 'active' : '' ?>">Contact</a>

            <?php if ($is_logged_in): ?>
                <a href="logout.php" class="nav-link logout-link" title="Signed in as <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?>">Logout</a>
            <?php else: ?>
                <a href="login.php" class="nav-link logout-link <?= $current_page === 'login.php' ? 'active' : '' ?>">Login</a>
            <?php endif; ?>
        </nav>
    </div>
</header>