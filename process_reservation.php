<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "rainbow_funland");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$date = $_POST['date'];
$time = $_POST['time'];
$guests = intval($_POST['guests']);
$advance_payment = intval($_POST['advance_payment']);

// Validate date (no past dates)
if (strtotime($date) < strtotime(date('Y-m-d'))) {
    echo "<script>alert('Reservation date cannot be in the past!'); window.location.href='reservation.php';</script>";
    exit();
}

// Validate minimum advance payment
if ($advance_payment < 500) {
    echo "<script>alert('Minimum advance payment is ₹500!'); window.location.href='reservation.php';</script>";
    exit();
}

// Check if already reserved (optional)
$check = $conn->prepare("SELECT * FROM table_reservations WHERE date = ? AND time = ?");
$check->bind_param("ss", $date, $time);
$check->execute();
$result = $check->get_result();
if ($result->num_rows > 0) {
    echo "<script>alert('Sorry! A reservation already exists for this time slot.'); window.location.href='reservation.php';</script>";
    exit();
}

// Save reservation
$stmt = $conn->prepare("INSERT INTO table_reservations (user_id, date, time, guests, advance_payment, status) VALUES (?, ?, ?, ?, ?, 'Booked')");
$stmt->bind_param("issii", $user_id, $date, $time, $guests, $advance_payment);

if ($stmt->execute()) {
    echo "<script>alert('Table Reserved Successfully! Thank you for the payment.'); window.location.href='cafe.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}
?>
