<?php
session_start();
$loggedIn = isset($_SESSION['user_email']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About - Rainbow Funland</title>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Baloo 2', cursive;
      background: linear-gradient(135deg, #fff0fb, #f9f0ff);
      color: #333;
    }

    nav {
      background-color: #ffd6f9;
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
      transition: background-color 0.3s ease;
    }

    nav a:hover {
      background-color: #ffe0f0;
    }

    .about-section {
      max-width: 1100px;
      margin: 60px auto;
      padding: 40px 30px;
      background: rgba(255, 255, 255, 0.6);
      box-shadow: 0 0 25px rgba(255, 204, 255, 0.5);
      border-radius: 25px;
    }

    .about-section h1 {
      text-align: center;
      font-size: 3rem;
      color: #ff3399;
      text-shadow: 0 0 12px #fff;
      margin-bottom: 30px;
    }

    .about-section p {
      font-size: 1.2rem;
      line-height: 1.8;
      color: #444;
      text-align: justify;
    }

    .features {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      margin-top: 40px;
      gap: 30px;
    }

    .feature-box {
      flex: 1 1 300px;
      background-color: #ffe6f9;
      border-radius: 20px;
      padding: 25px;
      box-shadow: 0 8px 15px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.3s;
    }

    .feature-box:hover {
      transform: translateY(-10px);
    }

    .feature-box h3 {
      color: #ff3399;
      margin-bottom: 10px;
    }

    .feature-box p {
      color: #555;
      font-size: 1rem;
    }

    footer {
      background-color: #ffd6f9;
      text-align: center;
      padding: 20px;
      font-size: 14px;
      color: #444;
      margin-top: 50px;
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

  <div class="about-section">
    <h1>About Rainbow Funland</h1>
    <p>
      Rainbow Funland is the ultimate destination for families, children, and celebration seekers! We blend colorful joy, exciting play zones, and delicious food under one magical roof. Our facility is designed with love to create unforgettable moments—from birthday parties to family dinners, from private events to hours of fun in our indoor playzone.
    </p>
    <p>
      Whether you're booking our vibrant banquet hall for your next celebration, enjoying mouthwatering treats at our cozy café, or letting your little ones explore and giggle in our creative kids play area — Rainbow Funland guarantees smiles, laughter, and memories that sparkle like a rainbow!
    </p>

    <div class="features">
      <div class="feature-box">
        <h3>🎂 Banquet Hall</h3>
        <p>Spacious and colorfully decorated, perfect for birthdays, baby showers, and fun events with catering and decor options.</p>
      </div>
      <div class="feature-box">
        <h3>☕ Rainbow Café</h3>
        <p>Explore 30+ delightful dishes and desserts. From snacks to full meals, our menu is made to please every tastebud.</p>
      </div>
      <div class="feature-box">
        <h3>🎠 Kids Playzone</h3>
        <p>Slides, soft play, ball pits, and more — all under safety-first supervision. A wonderland just for the little ones!</p>
      </div>
    </div>
  </div>

  <footer>
    &copy; 2025 Rainbow Funland. All rights reserved.
  </footer>
</body>
</html>
