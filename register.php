<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'includes/db.php';

$error = '';
$success = '';
$loginUrl = (isset($_GET['redirect']) && $_GET['redirect'] === 'commissions.php')
    ? 'login.php?redirect=commissions.php'
    : 'login.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? ($_POST['password_confirm'] ?? '');

    if (empty($username) || empty($email) || empty($password)) {
        $error = "Please fill out all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        try {
            $check = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
            $check->execute([$email, $username]);

            if ($check->fetch()) {
                $error = "An account with that email or username already exists.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
                $stmt->execute([$username, $email, $hash]);

                $success = "Your account has been created! Click below to sign in with your new credentials.";
            }
        } catch (PDOException $e) {
            $error = "Registration failed: " . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<main class="auth-wrapper">
  <div class="auth-card">
    <span class="auth-eyebrow">PORTFOLIO ACCESS</span>
    <h1 class="auth-title">Create an Account</h1>
    <p class="auth-subtitle">Register to submit design commission inquiries and track project requests.</p>

    <?php if (!empty($error)): ?>
      <div style="background: #fdf2f2; border: 1px solid #e0b4b4; color: #b91c1c; padding: 0.85rem 1rem; margin-bottom: 1.25rem; font-size: 0.9rem;">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
      <div style="background: #f2f8f4; border: 1px solid #b7d7c2; color: #166534; padding: 1.25rem; margin-bottom: 1.25rem;">
        <p style="font-weight: 600; font-size: 1rem; margin-bottom: 0.5rem;">Registration Complete</p>
        <p style="font-size: 0.9rem; line-height: 1.5; margin-bottom: 1.15rem;">
          <?= htmlspecialchars($success) ?>
        </p>
        <a href="<?= htmlspecialchars($loginUrl) ?>" class="auth-btn" style="display: inline-block; text-align: center; text-decoration: none;">
          Sign In Now
        </a>
      </div>
    <?php else: ?>

      <form method="POST" action="register.php<?= isset($_GET['redirect']) ? '?redirect=' . htmlspecialchars($_GET['redirect']) : '' ?>" class="auth-form">
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="you@example.com" required>
        </div>

        <div class="form-group">
          <label for="password">Password (Min. 6 Characters)</label>
          <input type="password" id="password" name="password" minlength="6" placeholder="••••••••" required>
        </div>

        <div class="form-group">
          <label for="confirm_password">Confirm Password</label>
          <input type="password" id="confirm_password" name="confirm_password" minlength="6" placeholder="••••••••" required>
        </div>

        <button type="submit" class="auth-btn">Register Account</button>
      </form>

      <p class="auth-footer">
        Already have an account? <a href="<?= htmlspecialchars($loginUrl) ?>">Sign in here.</a>
      </p>

    <?php endif; ?>
  </div>
</main>

<?php include 'includes/footer.php'; ?>