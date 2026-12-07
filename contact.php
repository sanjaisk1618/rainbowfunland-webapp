<?php
session_start();
$loggedIn = isset($_SESSION['user_email']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - Rainbow Funland</title>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2&display=swap" rel="stylesheet">
  <style>
    /* SAME STYLES */
    body { margin: 0; font-family: 'Baloo 2', cursive; background: #fff0fb; color: #333; }
    nav { background: #ffd6f9; display: flex; justify-content: space-between; align-items: center; padding: 20px 50px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    nav h2 { font-size: 28px; color: #ff3399; margin: 0; }
    .nav-links { display: flex; gap: 15px; }
    nav a { text-decoration: none; color: #333; font-weight: bold; padding: 10px 20px; border-radius: 12px; transition: background-color 0.3s; }
    nav a:hover { background-color: #ffe0f0; }
    footer { background: #ffd6f9; text-align: center; padding: 20px; font-size: 14px; color: #444; margin-top: 40px; }

    .contact-container {
      padding: 60px 20px;
      max-width: 700px;
      margin: auto;
      background: #ffe6f9;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(255,105,180,0.2);
      text-align: center;
    }

    .contact-container h1 {
      color: #ff3399;
      margin-bottom: 20px;
    }

    .contact-container p {
      font-size: 1.2rem;
      margin-bottom: 30px;
    }

    .contact-container form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .contact-container input, .contact-container textarea {
      padding: 14px;
      border-radius: 10px;
      border: 1px solid #ccc;
      font-family: 'Baloo 2', cursive;
    }

    .contact-container button {
      background: #66ccff;
      color: white;
      padding: 12px;
      font-size: 18px;
      border: none;
      border-radius: 15px;
      cursor: pointer;
    }

    .contact-container button:hover {
      background: #4db8ff;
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

<section class="contact-container">
  <h1>Contact Us</h1>
  <p>Got a question, suggestion, or just want to say hi? We'd love to hear from you!</p>
  <form action="contact_submit.php" method="post">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
    <button type="submit">Send Message</button>
  </form>
</section>

<footer>
  &copy; 2025 Rainbow Funland. All rights reserved.
</footer>

</body>
</html>
