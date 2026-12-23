<?php
function clean($v){ return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8'); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: register.html'); exit; }

$name    = clean($_POST['fullname'] ?? '');
$email   = clean($_POST['email'] ?? '');
$phone   = clean($_POST['phone'] ?? '');
$dob     = clean($_POST['dob'] ?? '');
$gender  = clean($_POST['gender'] ?? '');
$course  = clean($_POST['course'] ?? '');
$address = nl2br(clean($_POST['address'] ?? ''));
$interests = isset($_POST['interests']) ? implode(', ', array_map('clean', $_POST['interests'])) : 'None selected';

$errors = [];
if (strlen($name) < 3) $errors[] = 'Invalid name.';
if (!filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';
if (!preg_match('/^[6-9][0-9]{9}$/', $_POST['phone'] ?? '')) $errors[] = 'Invalid phone number.';
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registration Details</title><link rel="stylesheet" href="style.css"></head><body>
<div class="box">
<?php if ($errors): ?>
  <h1>Submission Error</h1>
  <?php foreach ($errors as $e) echo "<p style='color:#c62828'>$e</p>"; ?>
  <a class="btn" href="register.html">Go Back</a>
<?php else: ?>
  <div class="success">Registration submitted successfully on <?= date('d M Y, h:i A') ?></div>
  <h1>Registration Details</h1>
  <table>
    <tr><th>Full Name</th><td><?= $name ?></td></tr>
    <tr><th>Email</th><td><?= $email ?></td></tr>
    <tr><th>Mobile</th><td><?= $phone ?></td></tr>
    <tr><th>Date of Birth</th><td><?= $dob ?></td></tr>
    <tr><th>Gender</th><td><?= $gender ?></td></tr>
    <tr><th>Course</th><td><?= $course ?></td></tr>
    <tr><th>Interests</th><td><?= $interests ?></td></tr>
    <tr><th>Address</th><td><?= $address ?></td></tr>
  </table>
  <a class="btn" href="register.html">New Registration</a>
<?php endif; ?>
</div></body></html>
