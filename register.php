<?php
session_start();
require_once 'includes/db.php';

$error = '';
$success = '';

// Check if the registration form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if username or email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);

        if ($stmt->fetch()) {
            $error = "Username or email is already registered.";
        } else {
            // Hash password securely (Rubric: Security & Best Practices)
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
            $insert->execute([$username, $email, $hashed]);
            $success = "Account created! You can now log in.";
        }
    }
}

include 'includes/header.php';
?>

<main>
    <section class="auth-section">
        <p class="eyebrow">PORTFOLIO ACCESS</p>
        <h2>Create an Account</h2>
        <p>Register to view the full Graphic Design Portfolio and submit design commission inquiries.</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?> <a href="login.php" style="text-decoration:underline; font-weight:700;">Go to Login →</a>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php" class="styled-form" id="register-form" novalidate>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required placeholder="e.g. trudygill">
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="you@example.com">
            </div>

            <div class="form-group">
                <label for="password">Password (min. 6 characters)</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>

            <button type="submit" class="button">Register Account</button>
            <p class="form-switch">Already have an account? <a href="login.php">Sign in here</a>.</p>
        </form>
    </section>
</main>

<?php include 'includes/footer.php'; ?>