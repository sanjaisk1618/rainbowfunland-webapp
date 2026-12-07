<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    $_SESSION['redirect'] = "reservation.php";
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reserve Table - Rainbow Funland</title>
    <style>
        body {
            background: linear-gradient(to right, #ffdde1, #ee9ca7);
            font-family: 'Segoe UI', sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 600px;
            margin: 80px auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #ff3399;
            margin-bottom: 20px;
        }
        form input, form select, form button {
            width: 100%;
            padding: 12px;
            margin: 12px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        form button {
            background: #ff6ec4;
            color: white;
            border: none;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        form button:hover {
            background: #e55eb0;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Reserve Your Table 🍽️</h2>
    <form action="process_reservation.php" method="POST">
        <label for="date">Reservation Date:</label>
        <input type="date" name="date" id="date" min="<?= date('Y-m-d') ?>" required>

        <label for="time">Reservation Time:</label>
        <input type="time" name="time" required>

        <label for="guests">Number of Guests:</label>
        <input type="number" name="guests" min="1" required>

        <label for="advance_payment">Advance Payment (₹500 minimum):</label>
        <input type="number" name="advance_payment" min="500" required>

        <button type="submit">Reserve and Pay</button>
    </form>
</div>

</body>
</html>
