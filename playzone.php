<?php
session_start();
$loggedIn = isset($_SESSION['user_email']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Playzone - Rainbow Funland</title>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2&display=swap" rel="stylesheet">
  <style>
    body { margin: 0; font-family: 'Baloo 2', cursive; background: #fff0fb; color: #333; }
    nav { background: #ffd6f9; display: flex; justify-content: space-between; align-items: center; padding: 20px 50px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    nav h2 { font-size: 28px; color: #ff3399; margin: 0; }
    .nav-links { display: flex; gap: 15px; }
    nav a { text-decoration: none; color: #333; font-weight: bold; padding: 10px 20px; border-radius: 12px; transition: background-color 0.3s; }
    nav a:hover { background-color: #ffe0f0; }
    footer { background: #ffd6f9; text-align: center; padding: 20px; font-size: 14px; color: #444; margin-top: 40px; }

    .playzone-banner {
      background: url('assets/playzone_banner.jpg') no-repeat center/cover;
      height: 80vh;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      text-align: center;
    }

    .playzone-banner::after {
      content: '';
      position: absolute;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.3);
      top: 0; left: 0;
    }

    .playzone-content {
      position: relative;
      z-index: 2;
      background: rgba(255, 255, 255, 0.6);
      padding: 40px;
      border-radius: 20px;
      animation: fadeIn 1.5s;
    }

    .playzone-content h1 {
      color: #ff3399;
      font-size: 3rem;
      margin-bottom: 20px;
    }

    .playzone-content p {
      color: #555;
      font-size: 1.3rem;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .btn-book {
      margin-top: 30px;
      background: #66ccff;
      color: white;
      padding: 14px 28px;
      font-size: 18px;
      border-radius: 15px;
      text-decoration: none;
      transition: background-color 0.3s;
    }
    .btn-book:hover {
      background: #4db8ff;
    }

    .games-section {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 50px;
      padding: 60px 20px;
    }

    .game {
      background: #ffe6f9;
      border-radius: 20px;
      padding: 30px;
      max-width: 900px;
      width: 90%;
      box-shadow: 0 8px 20px rgba(255,182,193,0.2);
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }

    .game img {
      max-width: 300px;
      height: auto;
      border-radius: 20px;
      margin-bottom: 20px;
    }

    .game h2 {
      color: #ff3399;
      margin-bottom: 10px;
    }

    .game p {
      font-size: 1.1rem;
      color: #555;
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

<section class="playzone-banner">
  <div class="playzone-content">
    <h1>Kids' Playzone Adventures</h1>
    <p>Slides, trampolines, ball pits, and endless giggles await your little ones!</p>
   <!-- Inside .playzone-content -->
    <a href="book_playzone.php" class="btn-book">Book Your Timeslot</a>
    <a href="membership.php" class="btn-book" style="margin-left: 20px;">Buy Membership</a>

  </div>
</section>

<section class="games-section">
  <div class="game">
    <img src="assets/trampoline.jpg" alt="Trampoline">
    <h2>Trampoline Zone</h2>
    <p>
  Bounce into excitement on our super-safe trampoline zone! Specially designed for kids, this area features soft landing mats and gentle bounce surfaces that ensure hours of safe, high-flying fun. Whether they're flipping, hopping, or just enjoying the jump, it’s perfect for building energy and smiles.
</p>

  </div>

  <div class="game">
    <img src="assets/slide.jpg" alt="Slide">
    <h2>Colorful Slides</h2>
    <p>
  Slide into joy on our tall, twisty, and totally thrilling slides! Crafted in bright colors and smooth curves, they offer the perfect mix of adventure and safety. Kids can climb, slide, and race down while parents relax knowing it's built for giggles and safety.
</p>

  </div>

  <div class="game">
    <img src="assets/ballpit.jpg" alt="Ball Pit">
    <h2>Ball Pit Heaven</h2>
    <p>
  A sea of 10,000+ soft, non-toxic balls in every color imaginable! Our ball pit is a sensory paradise for younger kids to explore, roll, dive, and play. With soft padding all around, it’s a magical mini-ocean of laughter and learning through movement.
</p>

  </div>
</section>

<footer>
  &copy; 2025 Rainbow Funland. All rights reserved.
</footer>

</body>
</html>
