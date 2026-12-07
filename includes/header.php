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
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <nav>
            <a href="index.php" class="logo">TRUDY GILL</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <ul>
                    <li><a href="index.php" class="<?= $current_page === 'index.php' ? 'active-link' : '' ?>">Home</a></li>
                    <li><a href="photoshop.php" class="<?= $current_page === 'photoshop.php' ? 'active-link' : '' ?>">Photoshop</a></li>
                    <li><a href="illustrator.php" class="<?= $current_page === 'illustrator.php' ? 'active-link' : '' ?>">Illustrator</a></li>
                    <li><a href="commissions.php" class="<?= $current_page === 'commissions.php' ? 'active-link' : '' ?>">Commissions</a></li>
                    <li><a href="contact.php" class="<?= $current_page === 'contact.php' ? 'active-link' : '' ?>">Contact</a></li>
                    <li><a href="logout.php" title="Signed in as <?= htmlspecialchars($_SESSION['username']) ?>">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
                </ul>
            <?php else: ?>
                <ul>
                    <li><a href="login.php" class="<?= $current_page === 'login.php' ? 'active-link' : '' ?>">Login</a></li>
                    <li><a href="register.php" class="<?= $current_page === 'register.php' ? 'active-link' : '' ?>">Register</a></li>
                </ul>
            <?php endif; ?>
        </nav>
    </header>