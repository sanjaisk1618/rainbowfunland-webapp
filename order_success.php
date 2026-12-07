<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Successful - Rainbow Funland</title>
    <style>
        body {
            background: linear-gradient(to right, #ffecd2, #fcb69f);
            font-family: 'Comic Sans MS', cursive, sans-serif;
            text-align: center;
            padding-top: 100px;
            color: #444;
        }

        .box {
            background: white;
            padding: 40px;
            margin: 0 auto;
            width: 400px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }

        .box h1 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #ff4d4d;
        }

        .box p {
            font-size: 18px;
            margin-bottom: 30px;
        }

        a {
            text-decoration: none;
            color: white;
            background: #ff4d4d;
            padding: 10px 20px;
            border-radius: 10px;
            transition: background 0.3s ease;
        }

        a:hover {
            background: #cc0000;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1>🎉 Order Placed Successfully!</h1>
        <p>Thank you for ordering at Rainbow Funland Cafe.</p>
        <a href="cafe.php">Go back to Cafe</a>
    </div>
</body>
</html>
