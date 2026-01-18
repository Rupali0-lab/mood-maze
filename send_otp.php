<?php
session_start();
require_once 'db.php';

$mode = $_POST['mode'] ?? '';
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$name = trim($_POST['name'] ?? '');

if (!$mode || !$email) {
  die('Invalid request.');
}

if ($mode === 'register') {
  // Check if email exists
  $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $stmt->store_result();
  if ($stmt->num_rows > 0) {
    $stmt->close();
    die('Email already registered. <a href="login.html">Login instead</a>.');
  }
  $stmt->close();

  // Create user
  $hash = password_hash($password, PASSWORD_DEFAULT);
  $stmt = $conn->prepare("INSERT INTO users(name, email, password_hash) VALUES (?,?,?)");
  $stmt->bind_param("sss", $name, $email, $hash);
  if (!$stmt->execute()) {
    die('Could not create user.');
  }
  $user_id = $stmt->insert_id;
  $stmt->close();

  $_SESSION['pending_user_id'] = $user_id;
  $_SESSION['pending_email'] = $email;

} elseif ($mode === 'login') {
  // Verify user
  $stmt = $conn->prepare("SELECT id, password FROM users WHERE email=?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $stmt->bind_result($uid, $phash);
  if (!$stmt->fetch()) {
    $stmt->close();
    die('Not registered. Please <a href="register.html">register</a> first.');
  }
  $stmt->close();

  if (!password_verify($password, $phash)) {
    die('Wrong password. <a href="login.html">Try again</a>.');
  }

  $_SESSION['pending_user_id'] = $uid;
  $_SESSION['pending_email'] = $email;

} else {
  die('Unknown mode.');
}

// Generate a simple (fake) OTP and show it on screen (no email now)
$otp = random_int(1000, 9999);
$_SESSION['otp'] = $otp;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Verify OTP – MoodMaze</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>OTP Verification</h2>
  <p class="center">Your OTP is: <b><?php echo htmlspecialchars($otp); ?></b></p>
  <form class="card" action="verify_otp.php" method="post">
    <label>Enter OTP</label>
    <input type="text" name="otp" required>
    <input type="submit" value="Verify & Start Quiz">
  </form>
</div>
</body>
</html>
