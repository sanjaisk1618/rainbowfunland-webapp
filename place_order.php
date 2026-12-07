<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Place Order - Rainbow Funland</title>
    <style>
        body { font-family: Arial; background: #fbc2eb; padding: 30px; color: #333; }
        form { background: white; padding: 30px; max-width: 500px; margin: auto; border-radius: 10px; }
        input, textarea { width: 100%; padding: 12px; margin-bottom: 20px; border-radius: 8px; border: 1px solid #ccc; }
        button { background: #00c6ff; color: white; padding: 12px; border: none; border-radius: 8px; font-weight: bold; }
    </style>
</head>
<body>
    <form action="payment.php" method="POST">
        <h2>Enter Delivery Details</h2>
        <input type="text" name="name" required placeholder="Full Name">
        <input type="text" name="phone" required placeholder="Phone Number">
        <textarea name="address" required placeholder="Delivery Address"></textarea>
        <button type="submit">Proceed to Payment</button>
    </form>
</body>
</html>
