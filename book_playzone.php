<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['user_email'];
$message = '';
$show_payment_form = true;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_date = $_POST['date'];
    $booking_time = $_POST['time'];
    $persons = $_POST['persons'];
    $membership_code = trim($_POST['membership_code']);

    if (!empty($membership_code)) {
        // Check if the membership code is valid and has remaining plays
        $stmt = $conn->prepare("SELECT id, remaining_plays FROM playzone_memberships WHERE membership_code = ? AND user_email = ?");
        $stmt->bind_param("ss", $membership_code, $user_email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $membership = $result->fetch_assoc();
            if ($membership['remaining_plays'] > 0) {
                // Deduct one play
                $new_remaining = $membership['remaining_plays'] - 1;
                $update_stmt = $conn->prepare("UPDATE playzone_memberships SET remaining_plays = ? WHERE id = ?");
                $update_stmt->bind_param("ii", $new_remaining, $membership['id']);
                $update_stmt->execute();

                // Insert booking
                $insert_stmt = $conn->prepare("INSERT INTO playzone_bookings (user_email, date, time, persons, membership_used, price, payment_status) VALUES (?, ?, ?, ?, 1, 0, 'Confirmed')");
                $insert_stmt->bind_param("sssi", $user_email, $booking_date, $booking_time, $persons);
                $insert_stmt->execute();

                $message = "✅ Booking confirmed using membership code. Remaining plays: $new_remaining.";
                $show_payment_form = false;
            } else {
                $message = "❌ Membership code has no remaining plays.";
            }
        } else {
            $message = "❌ Invalid membership code.";
        }
    } else {
        // Proceed to payment
        $show_payment_form = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Playzone Slot</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ffecd2, #fcb69f);
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 500px;
            margin: 80px auto;
            background-color: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #ff3399;
        }
        form input, form select {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }
        button {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            background-color: #00cc99;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #009977;
        }
        .message {
            margin-top: 20px;
            padding: 12px;
            background-color: #f0f0f0;
            border-left: 5px solid #00cc99;
            font-size: 16px;
            color: #333;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            font-weight: bold;
            text-decoration: none;
            color: #0066cc;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Book Your Playzone Slot</h2>

    <?php if ($message): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <?php if ($show_payment_form): ?>
    <form id="booking-form" method="POST">
        <label for="date">Date:</label>
        <input type="date" name="date" id="date" required>

        <label for="time">Time Slot:</label>
        <select name="time" id="time" required>
            <option value="10:00 AM">10:00 AM</option>
            <option value="11:00 AM">11:00 AM</option>
            <option value="12:00 PM">12:00 PM</option>
            <!-- Add more time slots as needed -->
        </select>

        <label for="persons">Number of Persons:</label>
        <input type="number" name="persons" id="persons" min="1" required>

        <label for="membership_code">Membership Code (if any):</label>
        <input type="text" name="membership_code" id="membership_code" placeholder="Enter your membership code">

        <input type="hidden" name="payment_id" id="payment_id">
        <button type="submit" id="pay-btn">Book Now</button>
    </form>
    <?php endif; ?>

    <a class="back-link" href="playzone.php">← Go Back to Playzone</a>
</div>

<script>
document.getElementById('booking-form').addEventListener('submit', function(e) {
    var membershipCode = document.getElementById('membership_code').value.trim();
    if (membershipCode === '') {
        e.preventDefault();
        var options = {
            "key": "rzp_test_BpFK8pfvx3ZXhD",
            "amount": 30000,
            "currency": "INR",
            "name": "Rainbow Funland",
            "description": "Playzone Slot Booking",
            "handler": function (response) {
                document.getElementById("payment_id").value = response.razorpay_payment_id;
                document.getElementById("booking-form").submit();
            },
            "prefill": {
                "name": "",
                "email": ""
            },
            "theme": {
                "color": "#00cc99"
            }
        };
        var rzp = new Razorpay(options);
        rzp.open();
    }
});
</script>

</body>
</html>
