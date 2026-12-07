<?php
session_start();
include 'db.php';
require('razorpay-php/Razorpay.php');

use Razorpay\Api\Api;

header('Content-Type: application/json');

$user_email = $_SESSION['user_email'] ?? '';
$input = json_decode(file_get_contents("php://input"), true);

$keyId = "rzp_test_BpFK8pfvx3ZXhD";
$keySecret = "HpM3O4m00OZtmaVCmKT26KkS";

$payment_id = $input['payment_id'];
$name = $input['name'];
$phone = $input['phone'];
$address = $input['address'];

if (!$user_email || !$payment_id || !$name || !$phone || !$address) {
    echo json_encode(['status' => 'error', 'error' => 'Missing fields']);
    exit;
}

try {
    $api = new Api($keyId, $keySecret);
    $payment = $api->payment->fetch($payment_id);

    if ($payment->status == 'captured' || $payment->status == 'authorized') {
        // Check again if already has membership
        $stmt = $conn->prepare("SELECT id FROM playzone_memberships WHERE user_email = ?");
        $stmt->bind_param("s", $user_email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            echo json_encode(['status' => 'error', 'error' => 'Membership already exists']);
            exit;
        }

        // Generate unique membership code
        do {
            $membership_code = strtoupper(bin2hex(random_bytes(4)));
            $check = $conn->prepare("SELECT id FROM playzone_memberships WHERE membership_code = ?");
            $check->bind_param("s", $membership_code);
            $check->execute();
            $check->store_result();
        } while ($check->num_rows > 0);

        // Insert membership
        $purchase_date = date('Y-m-d');
        $status = 'active';
        $remaining_plays = 10;

        $insert = $conn->prepare("INSERT INTO playzone_memberships (user_email, name, phone, address, purchase_date, status, remaining_plays, membership_code) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $insert->bind_param("ssssssis", $user_email, $name, $phone, $address, $purchase_date, $status, $remaining_plays, $membership_code);
        $insert->execute();

        echo json_encode(['status' => 'success', 'membership_code' => $membership_code]);
    } else {
        echo json_encode(['status' => 'error', 'error' => 'Payment not completed']);
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'error' => $e->getMessage()]);
}
