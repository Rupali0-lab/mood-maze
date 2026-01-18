<?php
session_start();
$posted = trim($_POST['otp'] ?? '');
if ($posted === '' || !isset($_SESSION['otp'], $_SESSION['pending_user_id'])) {
  die('Invalid request.');
}
if ($posted != $_SESSION['otp']) {
  die('❌ Invalid OTP. <a href="login.html">Try again</a>.');
}
// OTP OK → log user in
$_SESSION['user_id'] = (int)$_SESSION['pending_user_id'];
$_SESSION['user_email'] = $_SESSION['pending_email'] ?? '';

unset($_SESSION['otp'], $_SESSION['pending_user_id'], $_SESSION['pending_email']);

header('Location: quiz.html');
exit;
