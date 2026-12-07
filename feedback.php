<?php
session_start();
$loggedIn = isset($_SESSION['user_email']);
include 'db.php'; // Make sure this file connects to your DB
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Feedback - Rainbow Funland</title>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Baloo 2', cursive;
      background: #fff0fb;
      color: #333;
    }
    nav {
      background: #ffd6f9;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 50px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    nav h2 {
      font-size: 28px;
      color: #ff3399;
      margin: 0;
    }
    .nav-links {
      display: flex;
      gap: 15px;
    }
    nav a {
      text-decoration: none;
      color: #333;
      font-weight: bold;
      padding: 10px 20px;
      border-radius: 12px;
      transition: background-color 0.3s;
    }
    nav a:hover {
      background-color: #ffe0f0;
    }
    footer {
      background: #ffd6f9;
      text-align: center;
      padding: 20px;
      font-size: 14px;
      color: #444;
      margin-top: 40px;
    }
    .feedback-container {
      padding: 60px 20px;
      max-width: 700px;
      margin: auto;
      background: #ffe6f9;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(255,182,193,0.2);
      text-align: center;
    }
    .feedback-container h1 {
      color: #ff3399;
      margin-bottom: 20px;
    }
    .feedback-container p {
      font-size: 1.2rem;
      margin-bottom: 30px;
    }
    .feedback-container form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }
    .feedback-container textarea, .feedback-container select {
      padding: 14px;
      border-radius: 10px;
      border: 1px solid #ccc;
      font-family: 'Baloo 2', cursive;
    }
    .feedback-container button {
      background: #66ccff;
      color: white;
      padding: 12px;
      font-size: 18px;
      border: none;
      border-radius: 15px;
      cursor: pointer;
    }
    .feedback-container button:hover {
      background: #4db8ff;
    }
    .feedback-list {
      max-width: 700px;
      margin: 40px auto;
    }
    .feedback-item {
      background: #fff;
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 15px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .feedback-item strong {
      color: #ff3399;
    }
    .stars {
      color: gold;
      font-size: 18px;
    }
  </style>
</head>
<body>

<nav>
  <h2>🌈 Rainbow Funland</h2>
  <div class="nav-links">
    <a href="home.php">Home</a>
    <a href="about.php">About</a>
    <a href="<?php echo $loggedIn ? 'cafe.php' : 'login.php?redirect=cafe.php'; ?>">Cafe</a>
    <a href="<?php echo $loggedIn ? 'banquet.php' : 'login.php?redirect=banquet.php'; ?>">Banquet Hall</a>
    <a href="<?php echo $loggedIn ? 'playzone.php' : 'login.php?redirect=playzone.php'; ?>">Playzone</a>
    <a href="contact.php">Contact Us</a>
    <a href="feedback.php">Feedback</a>
    <a href="admin.php">Admin</a>
  </div>
</nav>

<section class="feedback-container">
  <h1>Feedback</h1>
  <p>Your opinions help us sparkle even more! ✨</p>
  <?php if (isset($_GET['submitted'])): ?>
    <p style="color: green; font-weight: bold;">Thanks for your feedback!</p>
  <?php endif; ?>
  <form action="submit_feedback.php" method="post">
    <textarea name="feedback" rows="6" placeholder="Your feedback..." required></textarea>
    <label for="rating">Rate us:</label>
    <select name="rating" id="rating" required>
      <option value="">--Select Stars--</option>
      <option value="5">⭐⭐⭐⭐⭐</option>
      <option value="4">⭐⭐⭐⭐</option>
      <option value="3">⭐⭐⭐</option>
      <option value="2">⭐⭐</option>
      <option value="1">⭐</option>
    </select>
    <button type="submit">Submit Feedback</button>
  </form>
</section>

<section class="feedback-list">
  <h2 style="text-align:center;">⭐ Visitor Feedback</h2>
  <?php
  $result = $conn->query("SELECT user_email, message, rating, submitted_at FROM feedback ORDER BY submitted_at DESC");
  while ($row = $result->fetch_assoc()):
    $stars = str_repeat("⭐", $row['rating']);
  ?>
    <div class="feedback-item">
      <p><strong><?php echo htmlspecialchars($row['user_email']); ?></strong> (<?php echo $row['submitted_at']; ?>)</p>
      <p class="stars"><?php echo $stars; ?></p>
      <p><?php echo nl2br(htmlspecialchars($row['message'])); ?></p>
    </div>
  <?php endwhile; ?>
</section>

<footer>
  &copy; 2025 Rainbow Funland. All rights reserved.
</footer>

</body>
</html>
