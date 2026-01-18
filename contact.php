<?php
session_start();
require_once 'db.php';

$done = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $message = trim($_POST['message'] ?? '');
  $user_id = $_SESSION['user_id'] ?? null;

  if ($name === '' || $email === '' || $message === '') {
    $error = 'Please fill all fields.';
  } else {
    $stmt = $conn->prepare("INSERT INTO feedback(user_id, name, email, message) VALUES (?,?,?,?)");
    if ($user_id) {
      $stmt->bind_param("isss", $user_id, $name, $email, $message);
    } else {
      // null user
      $null = NULL;
      $stmt->bind_param("isss", $null, $name, $email, $message);
    }
    $done = $stmt->execute();
    $stmt->close();
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact – MoodMaze</title>
  <link rel="stylesheet" href="style.css">
  <?php if ($done): ?>
  <script>
    setTimeout(function(){ window.location.href = 'index.html'; }, 3000);
  </script>
  <?php endif; ?>
</head>
<body class="contact-bg">
  <div class="container" style="background:transparent;">
    <h2 style="color:#fff;text-shadow:0 2px 8px rgba(0,0,0,.5);">Feedback</h2>

    <?php if ($done): ?>
      <div class="result-box" style="background:rgba(255,255,255,.95);">
        ✅ Thank you! Your feedback has been received. Redirecting to homepage…
      </div>
    <?php else: ?>
      <?php if ($error): ?>
        <div class="result-box" style="background:#fff3f3;border-color:#f44336;color:#b71c1c;">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <form class="card" method="post" action="contact.php" onsubmit="return validateContact();">
        <label>Name</label>
        <input type="text" id="name" name="name" required>
        <label>Email</label>
        <input type="email" id="email" name="email" required>
        <label>Your Message</label>
        <textarea id="message" name="message" rows="4" required></textarea>
        <input type="submit" value="Send Feedback">
      </form>
    <?php endif; ?>

    <p class="center" style="margin-top:14px;"><a href="index.html" class="btn">Back to Home</a></p>
  </div>

  <script>
    function validateContact(){
      var name = document.getElementById('name').value.trim();
      var email = document.getElementById('email').value.trim();
      var message = document.getElementById('message').value.trim();
      var namePattern = /^[A-Za-z ]{2,50}$/;
      var emailPattern = /^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i;
      if(!namePattern.test(name)){ alert('Name should be 2-50 letters only.'); return false; }
      if(!emailPattern.test(email)){ alert('Enter a valid email.'); return false; }
      if(message === ''){ alert('Please enter your message.'); return false; }
      return true;
    }
  </script>
</body>
</html>
