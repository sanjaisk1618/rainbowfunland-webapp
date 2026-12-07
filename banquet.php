<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    $_SESSION['redirect'] = "banquet.php";
    header("Location: login.php");
    exit();
}

$loggedIn = true;

$conn = new mysqli("localhost", "root", "", "rainbow_funland");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch all booked dates
$booked_dates = [];
$fetch = $conn->query("SELECT event_date FROM banquet_bookings");
while ($row = $fetch->fetch_assoc()) {
    $booked_dates[] = date('Y-m-d', strtotime($row['event_date']));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Banquet Hall Booking - Rainbow Funland</title>

    <!-- Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #d9a7c7, #fffcdc);
            color: #333;
        }

        nav {
            background-color: #ffd6f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        nav h2 {
            font-size: 28px;
            color: #ff3399;
            margin: 0;
        }

        .nav-links {
            display: flex;
            gap: 15px;
        }

        nav a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 12px;
            transition: background-color 0.3s ease;
        }

        nav a:hover {
            background-color: #ffe0f0;
        }

        h1 {
            text-align: center;
            margin-top: 20px;
            color: #b30059;
        }

        form {
            max-width: 500px;
            margin: 30px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
        }

        input, select, button {
            width: 100%;
            margin: 10px 0;
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        button {
            background-color: #ff3399;
            color: white;
            border: none;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #cc0066;
        }

        .info {
            text-align: center;
            margin-bottom: 20px;
            color: #555;
            font-size: 14px;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav>
  <h2>🌈 Rainbow Funland</h2>
  <div class="nav-links">
    <a href="home.php">Home</a>
    <a href="about.php">About</a>
    <a href="<?php echo $loggedIn ? 'cafe.php' : 'login.php?redirect=cafe.php'; ?>">Cafe</a>
    <a href="<?php echo $loggedIn ? 'banquet.php' : 'login.php?redirect=banquet.php'; ?>">Banquet Hall</a>
    <a href="<?php echo $loggedIn ? 'playzone.php' : 'login.php?redirect=playzone.php'; ?>">Playzone</a>
    <a href="contact.php">Contact Us</a>
    <a href="feedback.php">Feedback</a>
    <a href="admin.php">Admin</a>
  </div>
</nav>

<h1>🎉 Book Banquet Hall</h1>

<form id="bookingForm">
    <input type="text" name="name" placeholder="Your Name" required />
    <input type="email" name="email" placeholder="Your Email" required />
    <input type="text" name="phone" placeholder="Your Phone Number" required />
    
    <select name="event_type" required>
        <option value="">-- Select Event Type --</option>
        <option value="Birthday">Birthday</option>
        <option value="Meeting">Meeting</option>
        <option value="Ear Piercing">Ear Piercing</option>
        <option value="Others">Others</option>
    </select>

    <input type="text" id="event_date" name="event_date" placeholder="Select Date" required readonly />
    <input type="number" name="advance_payment" placeholder="Advance Payment Amount (₹)" required min="1" />

    <button type="submit">Pay & Confirm Booking</button>
</form>

<!-- Razorpay -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
const bookedDates = <?= json_encode($booked_dates) ?>;

flatpickr("#event_date", {
    minDate: "today",
    dateFormat: "Y-m-d",
    disable: bookedDates,
    onDayCreate: function(dObj, dStr, fp, dayElem){
        const date = dayElem.dateObj.toISOString().split('T')[0];
        if (bookedDates.includes(date)) {
            dayElem.style.background = "#ff6666";
            dayElem.style.color = "white";
            dayElem.style.borderRadius = "50%";
        }
    }
});

document.getElementById("bookingForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(this);
    const data = {};
    formData.forEach((value, key) => data[key] = value);

    if (!data.name || !data.phone || !data.email || !data.event_type || !data.event_date || !data.advance_payment) {
        alert("Please fill all required fields.");
        return;
    }

    fetch("create_order.php", {
        method: "POST",
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(order => {
        const options = {
            "key": "rzp_test_BpFK8pfvx3ZXhD", // Replace with your actual Razorpay Key
            "amount": order.amount,
            "currency": "INR",
            "name": "Rainbow Funland",
            "description": "Banquet Booking",
            "order_id": order.id,
            "handler": function (response) {
                fetch("process_banquet_booking.php", {
                    method: "POST",
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_order_id: response.razorpay_order_id,
                        ...data
                    })
                })
                .then(res => res.text())
                .then(msg => {
                    alert("🎉 Booking successful!");
                    window.location.href = "banquet_success.php";
                });
            },
            "prefill": {
                "name": data.name,
                "email": data.email,
                "contact": data.phone
            },
            "theme": {
                "color": "#ff3399"
            }
        };
        const rzp = new Razorpay(options);
        rzp.open();
    });
});
</script>

</body>
</html>
