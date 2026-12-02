<?php
require_once __DIR__ . '/includes/db_connect.php';
$pageTitle = 'Table Reservation | Savanna Table';
$success = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date = $_POST['reservation_date'] ?? '';
    $time = $_POST['reservation_time'] ?? '';
    $guests = filter_input(INPUT_POST, 'guests', FILTER_VALIDATE_INT);
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || $date === '' || $time === '' || !$guests || $guests < 1 || $guests > 20) {
        $error = 'Please complete every field with valid information. Guest count must be between 1 and 20.';
    } elseif ($date < date('Y-m-d')) {
        $error = 'Please choose today or a future date.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO reservations (customer_name, email, phone, reservation_date, reservation_time, guests) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $date, $time, $guests]);
        $success = true;
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">SAVE YOUR SEAT</span><h1>Let's make it<br><em>a date.</em></h1><p>Tell us when you would like to visit.</p></div></section>
<section class="section"><div class="container form-layout"><div><span class="eyebrow">TABLE RESERVATION</span><h2>Good food tastes<br>better together.</h2><p>Complete the form and our team will receive your reservation request. For same-day changes, please call +250 788 123 456.</p><div class="contact-highlight"><strong>Opening hours</strong><p>Mon–Fri 10 AM–10 PM<br>Sat–Sun 9 AM–11 PM</p></div></div>
<div class="form-card">
<?php if ($success): ?><div class="alert success">Thank you, <?= htmlspecialchars($name) ?>! Your reservation request has been received. We look forward to welcoming you.</div><?php endif; ?>
<?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="POST" action="reservation.php" class="site-form">
<label>Full name<input type="text" name="customer_name" required maxlength="100" value="<?= htmlspecialchars($_POST['customer_name'] ?? '') ?>"></label>
<label>Email address<input type="email" name="email" required maxlength="100" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></label>
<label>Telephone number<input type="tel" name="phone" required maxlength="20" placeholder="+250 7... " value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"></label>
<div class="form-row"><label>Reservation date<input type="date" name="reservation_date" min="<?= date('Y-m-d') ?>" required value="<?= htmlspecialchars($_POST['reservation_date'] ?? '') ?>"></label><label>Reservation time<input type="time" name="reservation_time" required value="<?= htmlspecialchars($_POST['reservation_time'] ?? '') ?>"></label></div>
<label>Number of guests<select name="guests" required><option value="">Select guests</option><?php for($i=1;$i<=20;$i++): ?><option value="<?= $i ?>" <?= (($_POST['guests'] ?? '') == $i) ? 'selected' : '' ?>><?= $i ?> <?= $i === 1 ? 'guest' : 'guests' ?></option><?php endfor; ?></select></label>
<button class="btn btn-primary btn-full" type="submit">Send reservation request</button></form></div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
