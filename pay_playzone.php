<?php
session_start();
require_once 'db_connection.php'; // Include your DB connection file

if (!isset($_SESSION['booking_data'])) {
    header("Location: book_playzone.php");
    exit();
}

$booking = $_SESSION['booking_data'];
$user_email = $booking['user_email'];
$amount = $booking['price'] * 100; // Razorpay expects amount in paise

// Razorpay credentials
$keyId = 'YOUR_RAZORPAY_KEY_ID'; // Replace with your actual Razorpay key ID
$keySecret = 'YOUR_RAZORPAY_KEY_SECRET';

// Create Razorpay order
$orderData = [
    'receipt' => uniqid(),
    'amount' => $amount,
    'currency' => 'INR',
    'payment_capture' => 1
];

$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERPWD, $keyId . ':' . $keySecret);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($orderData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
if (curl_errno($ch)) {
    die('Curl error: ' . curl_error($ch));
}
curl_close($ch);

$order = json_decode($response, true);
if (!isset($order['id'])) {
    die('Failed to create Razorpay order.');
}

$_SESSION['razorpay_order_id'] = $order['id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Playzone Payment - Rainbow Funland</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body style="font-family: Arial, sans-serif; background: #f0f0f0; padding: 50px; text-align: center;">

    <div style="background: #fff; max-width: 500px; margin: auto; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="color: #444;">Playzone Booking Payment</h2>
        <p style="font-size: 16px; color: #666;">Please wait, redirecting to secure payment...</p>
        <p><strong>Amount:</strong> ₹<?= $booking['price'] ?></p>
        <p><strong>User:</strong> <?= htmlspecialchars($user_email) ?></p>
    </div>

    <script>
        var options = {
            "key": "<?= $keyId ?>",
            "amount": "<?= $amount ?>",
            "currency": "INR",
            "name": "Rainbow Funland",
            "description": "Playzone Booking Payment",
            "order_id": "<?= $order['id'] ?>",
            "handler": function (response){
                $.post("payment_success_playzone.php", {
                    razorpay_payment_id: response.razorpay_payment_id,
                    razorpay_order_id: response.razorpay_order_id,
                    razorpay_signature: response.razorpay_signature
                }, function(data){
                    alert("Payment successful!");
                    window.location.href = "playzone.php?status=paid";
                }).fail(function() {
                    alert("Oops! Something went wrong after payment.");
                    window.location.href = "playzone.php?status=failed";
                });
            },
            "prefill": {
                "email": "<?= htmlspecialchars($user_email) ?>"
            },
            "theme": {
                "color": "#F37254"
            }
        };
        var rzp = new Razorpay(options);
        rzp.open();
    </script>
</body>
</html>
