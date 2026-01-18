<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $score = $_POST['score'] ?? "No score received";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Quiz Result</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #eef2f7;
      text-align: center;
      padding: 50px;
    }
    .result-box {
      background: white;
      padding: 30px;
      border-radius: 15px;
      max-width: 500px;
      margin: auto;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    h2 {
      color: #333;
    }
    .score {
      font-size: 24px;
      font-weight: bold;
      color: #007bff;
    }
    .note {
      margin-top: 15px;
      font-size: 14px;
      color: gray;
    }
  </style>
</head>
<body>
  <div class="result-box">
    <h2>Your Quiz Result</h2>
    <p class="score">You scored: <?php echo htmlspecialchars($score); ?></p>
    <p class="note">(A copy of your result has been sent to your Gmail ✉️)</p>
  </div>
</body>
</html>
