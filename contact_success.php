<?php
session_start();
$name = isset($_SESSION['contact_name']) ? $_SESSION['contact_name'] : 'Guest';
unset($_SESSION['contact_name']);
$loggedIn = isset($_SESSION['user_email']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Message Sent - Rainbow Funland</title>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2&display=swap" rel="stylesheet">
  <style>
    body { margin: 0; font-family: 'Baloo 2', cursive; background: #fff0fb; color: #333; }
    nav { background: #ffd6f9; display: flex; justify-content: space-between; align-items: center; padding: 20px 50px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    nav h2 { font-size: 28px; color: #ff3399; margin: 0; }
    .nav-links { display: flex; gap: 15px; }
    nav a { text-decoration: none; color: #333; font-weight: bold; padding: 10px 20px; border-radius: 12px; transition: background-color 0.3s; }
    nav a:hover { background-color: #ffe0f0; }

    .success-container {
      padding: 60px 20px;
      max-width: 700px;
      margin: auto;
      background: #e6faff;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0, 153, 255, 0.2);
      text-align: center;
      margin-top: 50px;
    }

    .success-container h1 {
      color: #33ccff;
    }

    .success-container p {
      font-size: 1.2rem;
    }

    footer {
      background: #ffd6f9;
      text-align: center;
      padding: 20px;
      font-size: 14px;
      color: #444;
      margin-top: 40px;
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

<section class="success-container">
  <h1>Thank You, <?php echo htmlspecialchars($name); ?>! 🎉</h1>
  <p>Your message has been successfully submitted. We'll get back to you as soon as possible.</p>
</section>

<footer>
  &copy; 2025 Rainbow Funland. All rights reserved.
</footer>

</body>
</html>
