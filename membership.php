<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['user_email'];
$message = '';

// Generate a new membership if payment is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['payment_id'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $payment_id = $_POST['payment_id'];

    // Generate unique code
    $membership_code = strtoupper(substr(md5(time() . rand()), 0, 10));

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO playzone_memberships (user_email, name, phone, address, payment_id, membership_code, remaining_plays) VALUES (?, ?, ?, ?, ?, ?, 10)");
    $stmt->bind_param("ssssss", $user_email, $name, $phone, $address, $payment_id, $membership_code);

    if ($stmt->execute()) {
        $message = "🎉 Membership Purchased Successfully!<br>Your Code: <strong>$membership_code</strong>";
    } else {
        $message = "❌ Error creating membership.";
    }
}

// Check if already has a membership
$check_existing = $conn->prepare("SELECT membership_code FROM playzone_memberships WHERE user_email = ?");
$check_existing->bind_param("s", $user_email);
$check_existing->execute();
$check_existing->store_result();

if ($check_existing->num_rows > 0 && !$message) {
    $check_existing->bind_result($existing_code);
    $check_existing->fetch();
    $message = "⚠️ You already have a membership.<br>Your Code: <strong>$existing_code</strong>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buy Membership - Playzone | Rainbow Funland</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to bottom right, #ffccff, #ccffff);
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

        form input, form textarea {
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
    <h2>Buy Membership (₹2000 for 10 Plays)</h2>

    <?php if ($message): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <?php if ($check_existing->num_rows == 0 && !$message): ?>
    <form id="membership-form" method="POST">
        <input type="text" name="name" id="name" placeholder="Your Full Name" required>
        <input type="text" name="phone" id="phone" placeholder="Phone Number" required pattern="[0-9]{10}">
        <textarea name="address" id="address" placeholder="Your Address" rows="3" required></textarea>
        <input type="hidden" name="payment_id" id="payment_id">
        <button type="button" id="pay-btn">Pay ₹2000 & Buy Membership</button>
    </form>
    <?php endif; ?>

    <a class="back-link" href="playzone.php">← Go Back to Playzone</a>
</div>

<script>
document.getElementById('pay-btn').onclick = function(e) {
    e.preventDefault();

    const name = document.getElementById("name").value;
    const phone = document.getElementById("phone").value;
    const address = document.getElementById("address").value;

    if (!name || !phone || !address) {
        alert("Please fill all fields.");
        return;
    }

    var options = {
        "key": "rzp_test_BpFK8pfvx3ZXhD",
        "amount": 200000,
        "currency": "INR",
        "name": "Rainbow Funland",
        "description": "Playzone Membership",
        "handler": function (response) {
            document.getElementById("payment_id").value = response.razorpay_payment_id;
            document.getElementById("membership-form").submit();
        },
        "prefill": {
            "name": name,
            "contact": phone
        },
        "theme": {
            "color": "#00cc99"
        }
    };

    var rzp = new Razorpay(options);
    rzp.open();
};
</script>

</body>
</html>
