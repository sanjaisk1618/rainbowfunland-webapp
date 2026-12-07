<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require('razorpay-php/Razorpay.php'); // Make sure path is correct
use Razorpay\Api\Api;

header('Content-Type: application/json');

// Read JSON input
$input = json_decode(file_get_contents("php://input"), true);

// ✅ Replace these with your real Razorpay keys
$keyId = 'rzp_test_BpFK8pfvx3ZXhD';
$keySecret = 'HpM3O4m00OZtmaVCmKT26KkS'; // 🔁 Replace this!

try {
    $api = new Api($keyId, $keySecret);

    // Validate amount
    if (!isset($input['advance_payment']) || !is_numeric($input['advance_payment'])) {
        throw new Exception("Invalid payment amount.");
    }

    $amount = (int)$input['advance_payment'] * 100; // Convert ₹ to paise

    $order = $api->order->create([
        'receipt' => 'RCPT_' . uniqid(),
        'amount' => $amount,
        'currency' => 'INR',
        'payment_capture' => 1
    ]);

    echo json_encode([
        'id' => $order['id'],
        'amount' => $order['amount']
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
