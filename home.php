<?php
session_start();
$loggedIn = isset($_SESSION['user_email']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Rainbow Funland</title>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Baloo 2', cursive;
      background-color: #fff0fb;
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

    .hero {
      background: url('assets/funland.jpg') no-repeat center center/cover;
      height: 90vh;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      text-align: center;
    }

    .hero::after {
      content: '';
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.3);
      z-index: 1;
    }

    .hero-content {
      position: relative;
      z-index: 2;
      background: rgba(255, 255, 255, 0.5); /* Translucent, no blur */
      padding: 40px 50px;
      border-radius: 20px;
      box-shadow: 0 0 25px rgba(255, 255, 255, 0.7);
      max-width: 650px;
      margin: 0 auto;
      animation: fadeIn 1.5s ease;
    }

    .hero h1 {
      font-size: 3rem;
      color: #ffffff;
      margin-bottom: 15px;
      text-shadow: 0 0 12px #ffffff, 0 0 22px #ff66b3;
    }

    .hero p {
      font-size: 1.4rem;
      color: #fefefe;
      text-shadow: 0 0 10px #ffb3d9;
      margin-bottom: 25px;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .btn-login-book {
      display: inline-block;
      background-color: #ff66b2;
      color: white;
      padding: 14px 28px;
      font-size: 18px;
      border-radius: 15px;
      text-decoration: none;
      transition: 0.3s ease;
    }

    .btn-login-book:hover {
      background-color: #ff3399;
    }

    .modules {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 30px;
      padding: 60px 20px;
      background-color: #fff;
    }

    .card {
      width: 280px;
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.1);
      text-align: center;
      padding: 20px;
      transition: transform 0.3s;
    }

    .card:hover {
      transform: scale(1.05);
    }

    .card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 15px;
    }

    .card h3 {
      color: #ff3399;
      margin-bottom: 10px;
    }

    .card a {
      display: inline-block;
      background-color: #66ccff;
      color: white;
      padding: 10px 20px;
      border-radius: 20px;
      text-decoration: none;
      transition: background-color 0.3s;
    }

    .card a:hover {
      background-color: #4db8ff;
    }

    footer {
      background-color: #ffd6f9;
      text-align: center;
      padding: 20px;
      font-size: 14px;
      color: #444;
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
      <a href="admin_dashboard.php">Admin</a>
    </div>
  </nav>

  <section class="hero">
    <div class="hero-content">
      <h1>Welcome to Rainbow Funland!</h1>
      <p>A magical place for celebrations, food, and fun activities for kids!</p>
      <a class="btn-login-book" href="<?php echo $loggedIn ? 'home.php' : 'login.php?redirect=home.php'; ?>">Login and Book</a>
    </div>
  </section>

  <section class="modules">
    <div class="card">
      <img src="assets/cafe.jpg" alt="Cafe">
      <h3>Cafe</h3>
      <a href="<?php echo $loggedIn ? 'cafe.php' : 'login.php?redirect=cafe.php'; ?>">Explore Cafe</a>
    </div>
    <div class="card">
      <img src="assets/banquet.jpg" alt="Banquet Hall">
      <h3>Banquet Hall</h3>
      <a href="<?php echo $loggedIn ? 'banquet.php' : 'login.php?redirect=banquet.php'; ?>">Book Hall</a>
    </div>
    <div class="card">
      <img src="assets/slide.jpg" alt="Playzone">
      <h3>Kids Playzone</h3>
      <a href="<?php echo $loggedIn ? 'playzone.php' : 'login.php?redirect=playzone.php'; ?>">Book Timeslot</a>
    </div>
 </section>

<footer>
  &copy; 2025 Rainbow Funland. All rights reserved.
</footer>

</body>
</html>