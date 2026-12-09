<?php
require_once 'includes/auth_check.php';
require_once 'includes/db.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message_text = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($subject) || empty($message_text)) {
        $error = "Please complete all fields before sending.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please provide a valid email address.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message_text]);
        $success = "Thank you! Your message has been saved and sent to Trudy Gill.";
    }
}

include 'includes/header.php';
?>

<main class="gallery-main">
  <section class="contact-section">
    <div class="gallery-header">
      <span class="section-eyebrow">05 / GET IN TOUCH</span>
      <h1 class="gallery-title">Contact &amp; Inquiries</h1>
      <p class="gallery-subtitle">
        Have a question about a Photoshop or Illustrator technique, or want to collaborate on a project? Send a message below.
      </p>
    </div>

    <div class="contact-container">
      <!-- Keep your existing PHP success/error alert echoes here -->

      <div class="form-panel">
        <form method="POST" action="contact.php" class="styled-form">
          <div class="form-row-2">
            <div class="form-group">
              <label for="name">Your Name</label>
              <input type="text" id="name" name="name" required
                     value="<?= htmlspecialchars($_SESSION['username'] ?? '') ?>">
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
            <textarea id="message" name="message" rows="5" placeholder="Write your message here..." required></textarea>
          </div>

          <button type="submit" class="btn-primary">Send Message</button>
        </form>
      </div>
    </div>
  </section>
</main>

<?php include 'includes/footer.php'; ?>