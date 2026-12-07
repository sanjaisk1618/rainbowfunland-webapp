<?php
session_start();

require('razorpay-php/Razorpay.php');
use Razorpay\Api\Api;

$name = $_POST['name'];
$phone = $_POST['phone'];
$address = $_POST['address'];

$_SESSION['order_user'] = [
    'name' => $name,
    'phone' => $phone,
    'address' => $address
];

// Fetch cart items
$conn = new mysqli("localhost", "root", "", "rainbow_funland");
$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    die("Cart is empty");
}

$ids = implode(',', array_map('intval', $cart));
$result = $conn->query("SELECT * FROM food_items WHERE id IN ($ids)");

$total = 0;
while ($row = $result->fetch_assoc()) {
    $total += $row['price'];
}
$amount = $total * 100; // Razorpay in paise

$api = new Api("rzp_test_BpFK8pfvx3ZXhD", "HpM3O4m00OZtmaVCmKT26KkS");
$order = $api->order->create([
    'receipt' => uniqid(),
    'amount' => $amount,
    'currency' => 'INR'
]);

$_SESSION['razorpay_order_id'] = $order['id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pay with Razorpay</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
<script>
    var options = {
        "key": "rzp_test_BpFK8pfvx3ZXhD",
        "amount": "<?= $amount ?>",
        "currency": "INR",
        "name": "Rainbow Funland Cafe",
        "description": "Food Order Payment",
        "order_id": "<?= $order['id'] ?>",
        "handler": function (response){
            window.location.href = "payment_success.php?payment_id=" + response.razorpay_payment_id;
        },
        "prefill": {
            "name": "<?= $name ?>",
            "contact": "<?= $phone ?>"
        },
        "theme": {
            "color": "#3399cc"
        }
    };
    var rzp1 = new Razorpay(options);
    rzp1.open();
</script>
</body>
</html>
