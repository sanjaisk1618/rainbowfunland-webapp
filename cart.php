<?php
session_start();
$conn = new mysqli("localhost", "root", "", "rainbow_funland");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

$foodItems = [];
$total = 0;

if (!empty($cart)) {
    $ids = implode(',', array_map('intval', $cart));
    $sql = "SELECT * FROM food_items WHERE id IN ($ids)";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        $foodItems[] = $row;
        $total += $row['price'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Cart - Rainbow Funland</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #fbc2eb, #a6c1ee);
            color: white;
            margin: 0;
        }

        h2 {
            text-align: center;
            margin-top: 30px;
        }

        .cart-container {
            max-width: 900px;
            margin: auto;
            padding: 20px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            margin: 15px 0;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            overflow: hidden;
            padding: 10px;
        }

        .cart-item img {
            width: 120px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
            margin-right: 20px;
        }

        .cart-item h3 {
            margin: 0;
        }

        .total {
            text-align: center;
            font-size: 24px;
            margin: 30px 0;
        }

        .buttons {
            text-align: center;
            margin-top: 20px;
        }

        .buttons a {
            padding: 12px 20px;
            margin: 0 10px;
            text-decoration: none;
            background: #00c6ff;
            color: white;
            border-radius: 8px;
            font-weight: bold;
        }

        .buttons a.clear {
            background: #ff3b3b;
        }
    </style>
</head>
<body>

<h2>🛒 Your Food Cart</h2>
<div class="cart-container">
    <?php if (!empty($foodItems)): ?>
        <?php foreach ($foodItems as $item): ?>
            <div class="cart-item">
                <img src="images/<?= $item['image'] ?>" alt="<?= $item['name'] ?>">
                <div>
                    <h3><?= $item['name'] ?></h3>
                    <p>Price: ₹<?= $item['price'] ?></p>
                </div>
            </div>
        <?php endforeach; ?>
        <div class="total">Total: ₹<?= $total ?></div>

        <div class="buttons">
            <a href="place_order.php">Place Order</a>
            <a href="clear_cart.php" class="clear">Clear Cart</a>
        </div>
    <?php else: ?>
        <p style="text-align:center; font-size: 20px;">Your cart is empty.</p>
    <?php endif; ?>
</div>

</body>
</html>
