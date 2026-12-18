<?php
/**
 * Contact & Inquiries Page (contact.php)
 * Authenticates the user session, validates contact form submissions,
 * and stores messages in the MySQL `contact_messages` table via PDO.
 */
require_once 'includes/auth_check.php';
require_once 'includes/db.php';

$success = '';
$error = '';

// Initialize form values (pre-fill name from active session)
$name = $_SESSION['username'] ?? '';
$email = '';
$subject = '';
$message_text = '';

// Handle POST form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message_text = trim($_POST['message'] ?? '');

    // Server-side validation for required fields and email format
    if (empty($name) || empty($email) || empty($subject) || empty($message_text)) {
        $error = "Please complete all fields before sending.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please provide a valid email address.";
    } else {
        // Insert sanitized message into MySQL using a parameterized prepared statement
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message_text]);

        $success = "Thank you! Your message has been saved and sent to Trudy Gill.";

        // Reset fields after successful submission
        $email = '';
        $subject = '';
        $message_text = '';
    }
}

include 'includes/header.php';
?>

<?php
// Keep your existing top PHP session, auth_check, db connection, and form processing logic intact
// require 'includes/header.php';
?>

<main class="gallery-main">
  <section class="inquiries-section">
    <div class="about-editorial-center">
      <span class="eyebrow">03 / Inquiries</span>
      <h1 class="editorial-heading">Let’s make something good.</h1>
      <p class="editorial-copy">
        Have a question about a Photoshop or Illustrator technique, or want to collaborate on a poster, brand identity, or custom illustration? Send a message below.
      </p>

      <div class="spec-table">
        <div class="spec-row">
          <span class="spec-key">Email</span>
          <span class="spec-val">hello@trudygill.design</span>
        </div>
        <div class="spec-row">
          <span class="spec-key">Focus</span>
          <span class="spec-val">Custom Illustrations, Poster Art, Visual Identity</span>
        </div>
        <div class="spec-row">
          <span class="spec-key">Reply Time</span>
          <span class="spec-val">Within two working days</span>
        </div>
      </div>

      <?php if (!empty($success_msg)): ?>
        <div class="alert alert-success" style="width: 100%; text-align: left;"><?= htmlspecialchars($success_msg) ?></div>
      <?php endif; ?>

      <?php if (!empty($error_msg)): ?>
        <div class="alert alert-error" style="width: 100%; text-align: left;"><?= htmlspecialchars($error_msg) ?></div>
      <?php endif; ?>

      <div class="form-panel inquiry-form-wrap">
        <form method="POST" action="contact.php" class="styled-form">
          <div class="form-row-2">
            <div class="form-group">
              <label for="name">Your Name</label>
              <input type="text" id="name" name="name" value="<?= htmlspecialchars($_SESSION['username'] ?? '') ?>" required>
            </div>
            <div class="form-group">
              <label for="email">Email Address</label>
              <input type="email" id="email" name="email" placeholder="you@example.com" required>
            </div>
          </div>

          <div class="form-group">
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" placeholder="e.g. Portfolio Feedback or Collaboration" required>
          </div>

          <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" placeholder="Tell me about your project, timeline, or question..." required></textarea>
          </div>

          <div class="about-cta-wrap">
            <button type="submit" class="btn-primary">Send Message &nearr;</button>
          </div>
        </form>
      </div>
    </div>
  </section>
</main>

<?php require 'includes/footer.php'; ?>