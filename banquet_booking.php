<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    $_SESSION['redirect'] = "banquet_booking.php";
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "rainbow_funland");

// Fetch already booked dates
$booked_dates = [];
$sql = "SELECT event_date FROM banquet_bookings";
$result = $conn->query($sql);
while($row = $result->fetch_assoc()) {
    $booked_dates[] = $row['event_date'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Banquet Hall Booking - Rainbow Funland</title>
    <style>
        body {
            background: linear-gradient(to right, #d9a7c7, #fffcdc);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 600px;
            margin: 80px auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #cc0066;
            margin-bottom: 20px;
        }
        form input, form select, form button {
            width: 100%;
            padding: 12px;
            margin: 12px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        form button {
            background: #cc3399;
            color: white;
            border: none;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        form button:hover {
            background: #b32983;
        }
        .date-info {
            font-size: 14px;
            margin-top: 10px;
            text-align: center;
        }
        .red-date {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Book Banquet Hall 🎉</h2>
    <form action="process_banquet_booking.php" method="POST">
        <label for="event_type">Select Event:</label>
        <select name="event_type" required>
            <option value="">--Choose Event--</option>
            <option>Birthday Party</option>
            <option>Meeting</option>
            <option>Ear Piercing</option>
            <option>Others</option>
        </select>

        <label for="event_date">Select Date:</label>
        <input type="date" name="event_date" id="event_date" min="<?= date('Y-m-d') ?>" required>

        <label for="details">Event Details:</label>
        <input type="text" name="details" placeholder="Any special requirements?" required>

        <button type="submit">Book Now</button>
    </form>

    <div class="date-info">
        <p><span class="red-date">Red</span> = Already Booked | Normal = Available</p>
    </div>
</div>

<script>
// Booked dates from PHP to JS
var bookedDates = <?php echo json_encode($booked_dates); ?>;

// Add event listener to color booked dates
document.getElementById('event_date').addEventListener('input', function() {
    var selectedDate = this.value;
    if (bookedDates.includes(selectedDate)) {
        alert('Sorry! This date is already booked!');
        this.value = "";
    }
});
</script>

</body>
</html>
