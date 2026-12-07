<?php
session_start();
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "rainbow_funland");
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$name = $conn->real_escape_string($data['name']);
$email = $conn->real_escape_string($data['email']);
$phone = $conn->real_escape_string($data['phone']);
$event_type = $conn->real_escape_string($data['event_type']);
$event_date = $conn->real_escape_string($data['event_date']);
$amount = (int)$data['advance_payment'];
$payment_id = $conn->real_escape_string($data['razorpay_payment_id']);
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("INSERT INTO banquet_bookings (user_id, name, email, phone, event_type, event_date, advance_payment, payment_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isssssis", $user_id, $name, $email, $phone, $event_type, $event_date, $amount, $payment_id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save booking']);
}
