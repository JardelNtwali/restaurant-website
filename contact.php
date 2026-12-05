<?php
require_once __DIR__ . '/includes/db_connect.php';
$pageTitle = 'Contact Us'; $success = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['customer_name'] ?? ''); $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? ''); $message = trim($_POST['message'] ?? '');
    if ($name === '' || !filter_var($email,FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
        $error = 'Please complete every field and enter a valid email address.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (customer_name,email,subject,message) VALUES (?,?,?,?)");
            $stmt->execute([$name,$email,$subject,$message]); $success = true;
        } catch (PDOException $e) { $error = 'Your message could not be saved. Please check the database setup and try again.'; }
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><span class="eyebrow">WE'D LOVE TO HEAR FROM YOU</span><h1>Contact Us</h1><p>Questions, feedback or a special request? Send us a message.</p></section>
<section class="section contact-grid">
  <div class="contact-info"><span class="eyebrow">GET IN TOUCH</span><h2>Let's talk.</h2><p>Reach out using the details below or send us a message through the form.</p>
    <div class="contact-line"><span class="contact-icon">⌖</span><div><strong>Address</strong><p>Kigali, Rwanda</p></div></div>
    <div class="contact-line"><span class="contact-icon">☎</span><div><strong>Telephone</strong><p>+250 788 000 000</p></div></div>
    <div class="contact-line"><span class="contact-icon">✉</span><div><strong>Email</strong><p>hello@ntwalihub.com</p></div></div>
    <div class="map-placeholder">NTWALI Hub <span>Kigali · Rwanda</span></div>
  </div>
  <div class="form-card">
  <?php if ($success): ?><div class="success-message"><h3>Message sent!</h3><p>Thank you for contacting NTWALI Hub. Your message has been saved.</p><a class="text-link" href="index.php">Return to home →</a></div>
  <?php else: ?>
  <?php if ($error): ?><p class="error-message"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
  <form method="POST" action="contact.php" class="site-form" id="contactForm">
    <label>Full name<input type="text" name="customer_name" required maxlength="100" value="<?php echo htmlspecialchars($_POST['customer_name'] ?? ''); ?>"></label>
    <label>Email address<input type="email" name="email" required maxlength="100" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"></label>
    <label>Subject<input type="text" name="subject" required maxlength="150" value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>"></label>
    <label>Your message<textarea name="message" rows="5" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea></label>
    <button class="btn btn-primary" type="submit">Send message</button>
  </form>
  <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
