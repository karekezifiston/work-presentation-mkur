<?php
require_once __DIR__ . '/includes/db_connect.php';
$pageTitle = 'Contact Us | Savanna Table';
$success = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
        $error = 'Please complete all fields and enter a valid email address.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO messages (customer_name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message]);
        $success = true;
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">WE'D LOVE TO HEAR FROM YOU</span><h1>Let's talk.</h1><p>Questions, feedback or a special request? Send us a message.</p></div></section>
<section class="section"><div class="container contact-grid"><div><span class="eyebrow">GET IN TOUCH</span><h2>We are just<br>a message away.</h2><div class="contact-detail"><span>VISIT</span><p>KG 7 Avenue, Kigali, Rwanda</p></div><div class="contact-detail"><span>CALL</span><p>+250 788 123 456</p></div><div class="contact-detail"><span>EMAIL</span><p>hello@savannatable.rw</p></div><div class="contact-detail"><span>HOURS</span><p>Daily, from 9:00 AM (weekends) / 10:00 AM (weekdays)</p></div></div>
<div class="form-card">
<?php if ($success): ?><div class="alert success">Your message has been sent successfully. Thank you for reaching out!</div><?php endif; ?>
<?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="POST" action="contact.php" class="site-form">
<label>Full name<input type="text" name="customer_name" maxlength="100" required value="<?= htmlspecialchars($_POST['customer_name'] ?? '') ?>"></label>
<label>Email address<input type="email" name="email" maxlength="100" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></label>
<label>Subject<input type="text" name="subject" maxlength="150" required value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>"></label>
<label>Your message<textarea name="message" rows="5" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea></label>
<button class="btn btn-primary btn-full" type="submit">Send message</button></form></div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
