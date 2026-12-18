<?php
ob_start();
session_start();
require 'includes/db.php';

function redirectTo($url) {
    if (!headers_sent()) {
        header("Location: " . $url);
    }
    echo "<script>window.location.href = '" . htmlspecialchars($url, ENT_QUOTES) . "';</script>";
    echo '<noscript><meta http-equiv="refresh" content="0;url=' . htmlspecialchars($url, ENT_QUOTES) . '"></noscript>';
    exit();
}

// If already logged in, send straight to portfolio home
if (isset($_SESSION['user_id'])) {
    redirectTo('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please enter both your email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password_hash FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            redirectTo('index.php');
        } else {
            $error = "Invalid email or password.";
        }
    }
}

include 'includes/header.php';
?>


<main class="auth-wrapper">
  <div class="auth-card">
    <!-- <span class="auth-eyebrow">WELCOME BACK</span> -->
    <h1 class="auth-title">Sign In</h1>
    <p class="auth-subtitle">Access the graphic design portfolio and commission portal.</p>

    <!-- Keep your existing PHP error message echo here if you have one -->

    <form method="POST" action="login.php" class="auth-form">
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="you@example.com" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required>
      </div>

      <button type="submit" class="auth-btn">Sign In</button>
    </form>

    <p class="auth-footer">
      Don't have an account yet? <a href="register.php">Create one here.</a>
    </p>
  </div>
</main>

<?php include 'includes/footer.php'; ?>