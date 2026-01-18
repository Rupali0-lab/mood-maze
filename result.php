<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $totalQuestions = 20;
    $attempted = 0;
    $score = 0;

    for ($i = 1; $i <= $totalQuestions; $i++) {
        if (!empty($_POST["q$i"])) {
            $attempted++;
            // If multiple checkboxes → they come as array
            if (is_array($_POST["q$i"])) {
                foreach ($_POST["q$i"] as $val) {
                    $score += (int)$val;
                }
            } else {
                $score += (int)$_POST["q$i"];
            }
        }
    }

    // Mood logic based on score
    if ($score >= 45) {
        $mood = "🌞 Cheerful Mind";
        $message = "You are full of positivity and energy!";
    } elseif ($score >= 30) {
        $mood = "😊 Balanced Mind";
        $message = "You are calm, stable and balanced.";
    } elseif ($score >= 15) {
        $mood = "😟 Stressed Mind";
        $message = "You seem stressed. Remember to relax and recharge.";
    } else {
        $mood = "😔 Low Mood";
        $message = "It’s okay to feel low. Take care and talk to someone you trust.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Your Mood Result</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="result">
  <h2>MoodMaze Result</h2>
  <p><b>Questions Attempted:</b> <?php echo $attempted; ?>/<?php echo $totalQuestions; ?></p>
  <p><b>Total Score:</b> <?php echo $score; ?></p>
  <p><b>Your Mood:</b> <?php echo $mood; ?></p>
  <p><?php echo $message; ?></p>

  <p>You’ll be redirected to feedback page shortly...</p>
  <script>
    setTimeout(function() {
      window.location.href = "feedback.html";
    }, 4000);
  </script>
</body>
</html>
