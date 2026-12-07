<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    $_SESSION['redirect'] = "cafe.php";
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "rainbow_funland");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Initialize cart session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT * FROM food_items WHERE name LIKE '%$search%'";
$result = $conn->query($sql);

$loggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cafe - Rainbow Funland</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #fbc2eb, #a6c1ee);
            color: #fff;
        }
        nav {
            background-color: #ffd6f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        nav h1 {
            font-size: 28px;
            color: #ff3399;
            margin: 0;
        }
        nav .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        nav a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 12px;
            transition: background-color 0.3s ease;
            position: relative;
        }
        nav a:hover {
            background-color: #ffe0f0;
        }
        .dropdown {
            position: relative;
            display: inline-block;
        }
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #ffd6f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            border-radius: 12px;
            z-index: 1;
        }
        .dropdown-content a {
            display: block;
            padding: 10px 20px;
            color: #333;
            text-decoration: none;
            border-radius: 0;
        }
        .dropdown-content a:hover {
            background-color: #ffe0f0;
        }
        .dropdown:hover .dropdown-content {
            display: block;
        }

        .carousel-container {
            width: 90%;
            max-width: 1000px;
            margin: 30px auto;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.3);
        }
        .carousel-images {
            display: flex;
            width: 300%;
            animation: slide 6s infinite;
        }
        .carousel-images img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            flex: 0 0 100%;
        }
        @keyframes slide {
            0% { transform: translateX(0%); }
            33% { transform: translateX(-100%); }
            66% { transform: translateX(-200%); }
            100% { transform: translateX(0%); }
        }

        .food-section {
            padding: 20px;
            max-width: 1100px;
            margin: auto;
        }
        .search-box {
            text-align: center;
            margin-bottom: 20px;
        }
        .search-box input {
            padding: 10px;
            width: 300px;
            font-size: 16px;
            border-radius: 8px;
            border: none;
        }
        .food-items {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }
        .food-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            border-radius: 15px;
            overflow: hidden;
            text-align: center;
            padding: 10px;
            color: white;
        }
        .food-card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 10px;
        }
        .food-card h3 {
            margin: 10px 0 5px;
        }
        .food-card button {
            background: #ff6ec4;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .food-card button:hover {
            background: #e559b8;
        }
        .view-cart {
            text-align: center;
            margin-top: 30px;
        }
        .view-cart a {
            padding: 10px 20px;
            background-color: #00c6ff;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<nav>
    <h1>🌈 Rainbow Funland</h1>
    <div class="nav-links">
      <a href="home.php">Home</a>
      <a href="about.php">About</a>
      <div class="dropdown">
          <a href="#">Cafe ▾</a>
          <div class="dropdown-content">
              <a href="cafe.php">Food Menu</a>
              <a href="table_reservation.php">Table Reservation</a>
          </div>
      </div>
      <a href="<?php echo $loggedIn ? 'banquet.php' : 'login.php?redirect=banquet.php'; ?>">Banquet Hall</a>
      <a href="<?php echo $loggedIn ? 'playzone.php' : 'login.php?redirect=playzone.php'; ?>">Playzone</a>
      <a href="contact.php">Contact Us</a>
      <a href="feedback.php">Feedback</a>
      <a href="admin.php">Admin</a>
    </div>
</nav>

<div class="carousel-container">
    <div class="carousel-images">
        <img src="images/slide1.jpg" alt="Slide 1">
        <img src="images/slide2.jpg" alt="Slide 2">
        <img src="images/slide3.jpg" alt="Slide 3">
    </div>
</div>

<div class="food-section">
    <div class="search-box">
        <form method="GET">
            <input type="text" name="search" placeholder="Search your favorite food..." value="<?= htmlspecialchars($search) ?>" />
        </form>
    </div>

    <div class="food-items">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="food-card">
                    <img src="images/<?= $row['image'] ?>" alt="<?= $row['name'] ?>" />
                    <h3><?= $row['name'] ?></h3>
                    <p>₹<?= $row['price'] ?></p>
                    <form action="add_to_cart.php" method="POST" target="hidden_iframe">
    <input type="hidden" name="food_id" value="<?= $row['id'] ?>" />
    <button type="submit">Add to Cart</button>
</form>

                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-results">No food items found for "<?= htmlspecialchars($search) ?>"</div>
        <?php endif; ?>
    </div>
    

    <div class="view-cart">
      <a href="cart.php">🛒 View Cart</a>
      <br><br>
    </div>
</div>
<iframe name="hidden_iframe" style="display:none;"></iframe>

</body>
</html>
