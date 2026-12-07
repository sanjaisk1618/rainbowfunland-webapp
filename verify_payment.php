<?php
require('razorpay-php/Razorpay.php'); // Include the GitHub SDK

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

header('Content-Type: application/json');

$input = json_decode(file_get_contents("php://input"), true);

// Your Razorpay credentials
$keyId = 'rzp_test_BpFK8pfvx3ZXhD';
$keySecret = 'HpM3O4m00OZtmaVCmKT26KkS';

$api = new Api($keyId, $keySecret);

// Get values from JS fetch
$paymentId = $input['razorpay_payment_id'];
$name = $input['name'];
$phone = $input['phone'];
$address = $input['address'];

// Basic validation
if (!$paymentId || !$name || !$phone) {
    echo json_encode(['status' => 'failure', 'error' => 'Missing data']);
    exit;
}

try {
    // Get payment details
    $payment = $api->payment->fetch($paymentId);

    if ($payment->status === 'captured' || $payment->status === 'authorized') {
        $conn = new mysqli("localhost", "root", "", "rainbow_funland");

        // Create unique membership code
        $membership_code = uniqid("MEM");

        // Store membership
        $stmt = $conn->prepare("INSERT INTO playzone_memberships (user_name, user_phone, user_address, membership_code, plays_left) VALUES (?, ?, ?, ?, 10)");
        $stmt->bind_param("ssss", $name, $phone, $address, $membership_code);
        $stmt->execute();

        echo json_encode(['status' => 'success', 'membership_code' => $membership_code]);
    } else {
        echo json_encode(['status' => 'failure', 'error' => 'Payment not successful']);
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'failure', 'error' => $e->getMessage()]);
}
