<?php
session_start();
$conn = new mysqli("localhost", "root", "", "rainbow_funland");

if (!isset($_SESSION['order_user']) || !isset($_SESSION['cart'])) {
    die("Invalid access.");
}

$user = $_SESSION['order_user'];
$cart = $_SESSION['cart'];
$ids = implode(',', array_map('intval', $cart));
$total = 0;

$result = $conn->query("SELECT * FROM food_items WHERE id IN ($ids)");
while ($row = $result->fetch_assoc()) {
    $total += $row['price'];
}

$stmt = $conn->prepare("INSERT INTO food_orders (user_name, phone, address, food_ids, total, payment_id, status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
$stmt->bind_param("ssssds", $user['name'], $user['phone'], $user['address'], $ids, $total, $_GET['payment_id']);
$stmt->execute();

unset($_SESSION['cart']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmed</title>
    <style>
        body { font-family: sans-serif; background: #d4fc79; padding: 50px; text-align: center; }
        h2 { color: #2f4858; }
    </style>
</head>
<body>
    <h2>🎉 Order Confirmed!</h2>
    <p>Payment ID: <b><?= htmlspecialchars($_GET['payment_id']) ?></b></p>
    <p>We are preparing your food. Thank you!</p>
    <a href="cafe.php">Back to Cafe</a>
</body>
</html>
