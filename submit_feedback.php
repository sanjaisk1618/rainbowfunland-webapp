<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $feedback = trim($_POST['feedback']);
  $rating = (int) $_POST['rating'];
  $email = $_SESSION['user_email'] ?? 'Anonymous';

  if (!empty($feedback) && $rating >= 1 && $rating <= 5) {
    $stmt = $conn->prepare("INSERT INTO feedback (user_email, message, rating) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $email, $feedback, $rating);
    $stmt->execute();
    $stmt->close();
    header("Location: feedback.php?submitted=1");
    exit;
  } else {
    echo "Invalid input!";
  }
}
?>
