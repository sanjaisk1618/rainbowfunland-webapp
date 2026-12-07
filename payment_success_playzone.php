<?php
session_start();
header('Content-Type: application/json');
include 'db.php';

if (!isset($_SESSION['user_email'])) {
    echo json_encode(["status" => "error", "error" => "User not logged in"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);
$payment_id = $data['payment_id'] ?? '';

if (!$payment_id) {
    echo json_encode(["status" => "error", "error" => "Payment ID missing"]);
    exit();
}

$user_email = $_SESSION['user_email'];
$booking_time = date("Y-m-d H:i:s");

// Insert into bookings table
$stmt = $conn->prepare("INSERT INTO playzone_bookings (user_email, payment_id, booking_time) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $user_email, $payment_id, $booking_time);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "error" => "Database error"]);
}
?>
