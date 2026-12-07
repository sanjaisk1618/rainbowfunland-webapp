<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rainbow Funland Admin Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f9f9f9;
        }

        header {
            background-color: #ff3399;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 26px;
            font-weight: bold;
        }

        nav {
            background: #fff;
            padding: 10px 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        nav a {
            margin-right: 20px;
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }

        nav a:hover {
            color: #ff3399;
        }

        .container {
            padding: 30px;
        }

        section {
            background: white;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
        }

        section h2 {
            color: #ff3399;
            border-bottom: 2px solid #ff3399;
            padding-bottom: 8px;
        }

        form input, form select {
            padding: 6px 10px;
            margin: 6px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        form button {
            background: #ff3399;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        form button:hover {
            background: #e02983;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table, th, td {
            border: 1px solid #eee;
        }

        th, td {
            padding: 8px;
            text-align: center;
        }

        a.delete {
            color: red;
            text-decoration: none;
        }

        a.delete:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header>Rainbow Funland Admin Dashboard</header>
    <<nav>
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <a href="#banquet">Banquet Bookings</a>
            <a href="#cafe">Cafe Orders</a>
            <a href="#table">Table Reservations</a>
            <a href="#playzone">Playzone Bookings</a>
            <a href="#memberships">Memberships</a>
            <a href="#contact">Contact</a>
            <a href="#feedback">Feedback</a>
            <a href="#users">Users</a>
        </div>
        <div>
            <a href="logout.php" style="color: white; background: #ff3399; padding: 6px 12px; border-radius: 4px;">Logout</a>
        </div>
    </div>
</nav>

    <div class="container">
        <section id="banquet"><?php include 'banquet_section.php'; ?></section>
        <section id="cafe"><?php include 'cafe_orders_section.php'; ?></section>
        <section id="table"><?php include 'table_reservations_section.php'; ?></section>
        <section id="playzone"><?php include 'playzone_bookings_section.php'; ?></section>
        <section id="memberships"><?php include 'playzone_memberships_section.php'; ?></section>
        <section id="contact"><?php include 'contact_queries_section.php'; ?></section>
        <section id="feedback"><?php include 'feedback_section.php'; ?></section>
        <section id="users"><?php include 'users_section.php'; ?></section>
    </div>
</body>
</html>
