<?php
session_start();

// Check if admin is logged in (optional, add your own check here)
// if (!isset($_SESSION['admin_logged_in'])) {
//   header("Location: admin_login.php");
//   exit();
//}

$mysqli = new mysqli('localhost', 'root', '', 'rainbow_funland');

// Fetch counts for quick stats
// $playzoneCount = $mysqli->query("SELECT COUNT(*) as total FROM playzone_bookings")->fetch_assoc()['total'];
$banquetCount = $mysqli->query("SELECT COUNT(*) as total FROM banquet_bookings")->fetch_assoc()['total'];
$cafeOrders = $mysqli->query("SELECT COUNT(*) as total FROM food_orders")->fetch_assoc()['total'];
$tableReservations = $mysqli->query("SELECT COUNT(*) as total FROM table_reservations")->fetch_assoc()['total'];
// $membershipSales = $mysqli->query("SELECT COUNT(*) as total FROM memberships")->fetch_assoc()['total'];
// $contactMessages = $mysqli->query("SELECT COUNT(*) as total FROM contacts")->fetch_assoc()['total'];
// $feedbacks = $mysqli->query("SELECT COUNT(*) as total FROM feedbacks")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Rainbow Funland</title>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      font-family: 'Baloo 2', cursive;
    }
    body {
      display: flex;
      min-height: 100vh;
      background: #f7f7ff;
    }
    .sidebar {
      width: 250px;
      background: #ffd6f9;
      padding: 20px;
      display: flex;
      flex-direction: column;
      gap: 20px;
      box-shadow: 2px 0 5px rgba(0,0,0,0.1);
    }
    .sidebar h2 {
      text-align: center;
      color: #ff3399;
      margin-bottom: 30px;
    }
    .sidebar a {
      text-decoration: none;
      font-size: 18px;
      color: #333;
      padding: 12px;
      border-radius: 10px;
      transition: 0.3s;
    }
    .sidebar a:hover {
      background: #ffeaf7;
    }
    .main {
      flex: 1;
      padding: 30px;
    }
    .topbar {
      display: flex;
      justify-content: space-between;
      margin-bottom: 30px;
      align-items: center;
    }
    .topbar h1 {
      color: #ff3399;
      font-size: 28px;
    }
    .topbar a {
      background: #ff3399;
      color: white;
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 20px;
    }
    .stats {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      margin-bottom: 30px;
    }
    .card {
      flex: 1;
      background: #fff;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      min-width: 200px;
      text-align: center;
    }
    .card h2 {
      margin-bottom: 10px;
      color: #666;
    }
    .card p {
      font-size: 26px;
      color: #ff3399;
    }
    table {
      width: 100%;
      background: #fff;
      border-collapse: collapse;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      border-radius: 10px;
      overflow: hidden;
    }
    th, td {
      padding: 15px;
      border-bottom: 1px solid #eee;
      text-align: left;
    }
    th {
      background: #ffd6f9;
      color: #333;
    }
    tr:hover {
      background: #f9f9f9;
    }
    .section-title {
      margin-top: 40px;
      margin-bottom: 15px;
      font-size: 24px;
      color: #444;
      border-bottom: 2px solid #ffd6f9;
      display: inline-block;
      padding-bottom: 5px;
    }
    .btn-confirm {
      background: #28a745;
      color: white;
      padding: 6px 12px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .btn-cancel {
      background: #dc3545;
      color: white;
      padding: 6px 12px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
  </style>
</head>

<body>

<div class="sidebar">
  <h2>Admin Panel</h2>
  <a href="#dashboard">Dashboard</a>
  <a href="#playzone">Playzone Bookings</a>
  <a href="#banquet">Banquet Bookings</a>
  <a href="#table">Table Reservations</a>
  <a href="#cafe">Cafe Orders</a>
  <a href="#membership">Memberships</a>
  <a href="#contact">Contacts</a>
  <a href="#feedback">Feedbacks</a>
  <a href="logout.php">Logout</a>
</div>

<div class="main">
  <div class="topbar">
    <h1>Welcome, Admin 🎉</h1>
    <a href="home.php">Go to Website</a>
  </div>

  <div id="dashboard" class="stats">
    <div class="card">
      <h2>Playzone Bookings</h2>
      <p><?php echo $playzoneCount; ?></p>
    </div>
    <div class="card">
      <h2>Banquet Bookings</h2>
      <p><?php echo $banquetCount; ?></p>
    </div>
    <div class="card">
      <h2>Cafe Orders</h2>
      <p><?php echo $cafeOrders; ?></p>
    </div>
    <div class="card">
      <h2>Table Reservations</h2>
      <p><?php echo $tableReservations; ?></p>
    </div>
    <div class="card">
      <h2>Membership Sales</h2>
      <p><?php echo $membershipSales; ?></p>
    </div>
    <div class="card">
      <h2>Contact Messages</h2>
      <p><?php echo $contactMessages; ?></p>
    </div>
    <div class="card">
      <h2>Feedbacks</h2>
      <p><?php echo $feedbacks; ?></p>
    </div>
  </div>

  <div id="playzone">
    <h2 class="section-title">Playzone Bookings</h2>
    <?php include 'admin_sections/playzone_table.php'; ?>
  </div>

  <div id="banquet">
    <h2 class="section-title">Banquet Hall Bookings</h2>
    <?php include 'admin_sections/banquet.php'; ?>
  </div>

  <div id="table">
    <h2 class="section-title">Table Reservations</h2>
    <?php include 'admin_sections/table_reservation_table.php'; ?>
  </div>

  <div id="cafe">
    <h2 class="section-title">Cafe Orders</h2>
    <?php include 'admin_sections/cafe_orders_table.php'; ?>
  </div>

  <div id="membership">
    <h2 class="section-title">Membership Sales</h2>
    <?php include 'admin_sections/membership_sales_table.php'; ?>
  </div>

  <div id="contact">
    <h2 class="section-title">Contact Messages</h2>
    <?php include 'admin_sections/contact_table.php'; ?>
  </div>

  <div id="feedback">
    <h2 class="section-title">Feedbacks</h2>
    <?php include 'admin_sections/feedback_table.php'; ?>
  </div>

</div>

</body>
</html>
