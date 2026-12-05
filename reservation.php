<?php
require_once __DIR__ . '/includes/db_connect.php';
$pageTitle = 'Table Reservation';
$success = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date = $_POST['reservation_date'] ?? '';
    $time = $_POST['reservation_time'] ?? '';
    $guests = filter_var($_POST['guests'] ?? '', FILTER_VALIDATE_INT);
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || $date === '' || $time === '' || !$guests || $guests < 1 || $guests > 30) {
        $error = 'Please complete all fields with valid information. Guest count must be between 1 and 30.';
    } elseif ($date < date('Y-m-d')) {
        $error = 'Please choose today or a future date.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO reservations (customer_name,email,phone,reservation_date,reservation_time,guests) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$name,$email,$phone,$date,$time,$guests]);
            $success = true;
        } catch (PDOException $e) { $error = 'We could not save your reservation. Please check that the database is set up correctly.'; }
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><span class="eyebrow">PLAN YOUR VISIT</span><h1>Reserve a Table</h1><p>Choose your preferred date and time. We'll be happy to welcome you.</p></section>
<section class="section form-section"><div class="form-aside"><span class="eyebrow">A SEAT FOR YOU</span><h2>Let's make it a lovely visit.</h2><p>Send your reservation request using the form. Please provide a reachable phone number so the team can follow up if needed.</p><div class="aside-detail"><strong>Need help?</strong><span>Call +250 788 000 000</span><span>hello@ntwalihub.com</span></div></div>
<div class="form-card">
<?php if ($success): ?><div class="success-message"><h3>Reservation received!</h3><p>Thank you. Your reservation details have been saved successfully.</p><a class="text-link" href="index.php">Return to home →</a></div>
<?php else: ?>
<?php if ($error): ?><p class="error-message"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
<form method="POST" action="reservation.php" class="site-form" id="reservationForm">
<label>Full name<input type="text" name="customer_name" required maxlength="100" value="<?php echo htmlspecialchars($_POST['customer_name'] ?? ''); ?>"></label>
<label>Email address<input type="email" name="email" required maxlength="100" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"></label>
<label>Telephone number<input type="tel" name="phone" required maxlength="20" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"></label>
<div class="form-row"><label>Reservation date<input type="date" name="reservation_date" min="<?php echo date('Y-m-d'); ?>" required value="<?php echo htmlspecialchars($_POST['reservation_date'] ?? ''); ?>"></label><label>Reservation time<input type="time" name="reservation_time" required value="<?php echo htmlspecialchars($_POST['reservation_time'] ?? ''); ?>"></label></div>
<label>Number of guests<input type="number" name="guests" min="1" max="30" required value="<?php echo htmlspecialchars($_POST['guests'] ?? '2'); ?>"></label>
<button class="btn btn-primary" type="submit">Send reservation</button>
</form>
<?php endif; ?>
</div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
