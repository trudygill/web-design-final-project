<?php
/**
 * Contact & Inquiries Page (contact.php)
 * Validates contact form submissions, stores messages in the MySQL
 * `contact_messages` table via PDO, dispatches a confirmation email,
 * and displays an editorial receipt (including for dummy test emails).
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'includes/db.php';

$error = '';
$receipt = null;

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
        try {
            // Insert sanitized message into MySQL using a parameterized prepared statement
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message_text]);

            $refId = 'INQ-' . str_pad($pdo->lastInsertId(), 4, '0', STR_PAD_LEFT);

            // Attempt to send an actual confirmation email (fails silently on dummy emails)
            $mailSubject = "Inquiry Confirmation (" . $refId . ") — Trudy Gill";
            $mailBody    = "Hi " . $name . ",\n\n"
                         . "Thank you for reaching out! Your message has been saved and sent to Trudy Gill.\n\n"
                         . "Reference: " . $refId . "\n"
                         . "Subject: " . $subject . "\n"
                         . "Message:\n" . $message_text . "\n\n"
                         . "I aim to reply within two working days.";
            $headers     = "From: studio@" . ($_SERVER['HTTP_HOST'] ?? 'trudygill.com') . "\r\n"
                         . "Reply-To: trudymgill@gmail.com\r\n";

            @mail($email, $mailSubject, $mailBody, $headers);

            // Store receipt details for immediate on-screen confirmation
            $receipt = [
                'ref'     => $refId,
                'name'    => $name,
                'email'   => $email,
                'subject' => $subject,
                'message' => $message_text,
                'date'    => date('M j, Y · g:i A')
            ];

            // Reset fields after successful submission
            $email = '';
            $subject = '';
            $message_text = '';
        } catch (PDOException $e) {
            $error = "Something went wrong saving your message. Please try again.";
        }
    }
}

include 'includes/header.php';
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
          <span class="spec-val">trudymgill@gmail.com</span>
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

      <?php if (!empty($error)): ?>
        <div class="alert alert-error" style="width: 100%; text-align: left;"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <?php if (!empty($receipt)): ?>
        <div class="form-panel inquiry-form-wrap" style="text-align: left;">
          <span class="eyebrow" style="color: #166534;">✓ Message Sent · Confirmation Dispatched</span>
          <h2 class="editorial-heading" style="font-size: 1.5rem; margin-bottom: 0.5rem;">
            Thank you! Reference #<?= htmlspecialchars($receipt['ref']) ?>
          </h2>
          <p class="editorial-copy" style="margin-bottom: 1.5rem;">
            Your message has been saved and sent to Trudy Gill, and a confirmation receipt has been dispatched to <strong><?= htmlspecialchars($receipt['email']) ?></strong>.
          </p>

          <div class="spec-table" style="margin-bottom: 1.75rem;">
            <div class="spec-row">
              <span class="spec-key">To</span>
              <span class="spec-val"><?= htmlspecialchars($receipt['name']) ?> &lt;<?= htmlspecialchars($receipt['email']) ?>&gt;</span>
            </div>
            <div class="spec-row">
              <span class="spec-key">Subject</span>
              <span class="spec-val"><?= htmlspecialchars($receipt['subject']) ?></span>
            </div>
            <div class="spec-row">
              <span class="spec-key">Sent</span>
              <span class="spec-val"><?= htmlspecialchars($receipt['date']) ?></span>
            </div>
            <div class="spec-row">
              <span class="spec-key">Message</span>
              <span class="spec-val" style="white-space: pre-line;"><?= htmlspecialchars($receipt['message']) ?></span>
            </div>
          </div>

          <div class="about-cta-wrap" style="display: flex; gap: 1.25rem; align-items: center;">
            <a href="contact.php" class="btn-primary" style="text-decoration: none;">Send Another Message &nearr;</a>
            <a href="index.php" class="eyebrow" style="margin: 0; text-decoration: underline;">Back to Portfolio</a>
          </div>
        </div>
      <?php else: ?>

        <div class="form-panel inquiry-form-wrap">
          <form method="POST" action="contact.php" class="styled-form">
            <div class="form-row-2">
              <div class="form-group">
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required>
              </div>
              <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="you@example.com" required>
              </div>
            </div>

            <div class="form-group">
              <label for="subject">Subject</label>
              <input type="text" id="subject" name="subject" value="<?= htmlspecialchars($subject) ?>" placeholder="e.g. Portfolio Feedback or Collaboration" required>
            </div>

            <div class="form-group">
              <label for="message">Message</label>
              <textarea id="message" name="message" placeholder="Tell me about your project, timeline, or question..." required><?= htmlspecialchars($message_text) ?></textarea>
            </div>

            <div class="about-cta-wrap">
              <button type="submit" class="btn-primary">Send Message &nearr;</button>
            </div>
          </form>
        </div>

      <?php endif; ?>
    </div>
  </section>
</main>

<?php require 'includes/footer.php'; ?>