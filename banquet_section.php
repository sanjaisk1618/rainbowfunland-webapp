<?php
// Handle insert
if (isset($_POST['add_banquet'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $event_type = $_POST['event_type'];
    $event_date = $_POST['event_date'];
    $advance_payment = $_POST['advance_payment'];

    $stmt = $conn->prepare("INSERT INTO banquet_bookings (name, email, phone, event_type, event_date, advance_payment) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssd", $name, $email, $phone, $event_type, $event_date, $advance_payment);
    $stmt->execute();
    $stmt->close();
    echo "<script>location.href='admin_dashboard.php#banquet';</script>";
}

// Handle delete
if (isset($_GET['delete_banquet'])) {
    $id = $_GET['delete_banquet'];
    $conn->query("DELETE FROM banquet_bookings WHERE id = $id");
    echo "<script>location.href='admin_dashboard.php#banquet';</script>";
}
?>

<h2>Banquet Bookings (Manual + Online)</h2>

<form method="post">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email">
    <input type="text" name="phone" placeholder="Phone" required>
    <input type="text" name="event_type" placeholder="Event Type" required>
    <input type="date" name="event_date" required>
    <input type="number" name="advance_payment" placeholder="Advance ₹" required>
    <button type="submit" name="add_banquet">Add Booking</button>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Event Type</th>
        <th>Event Date</th>
        <th>Advance (₹)</th>
        <th>Created At</th>
        <th>Action</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM banquet_bookings ORDER BY id DESC");
    while ($row = $result->fetch_assoc()):
    ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['phone'] ?></td>
        <td><?= $row['event_type'] ?></td>
        <td><?= $row['event_date'] ?></td>
        <td><?= $row['advance_payment'] ?></td>
        <td><?= $row['created_at'] ?></td>
        <td><a class="delete" href="?delete_banquet=<?= $row['id'] ?>" onclick="return confirm('Delete this booking?')">Delete</a></td>
    </tr>
    <?php endwhile; ?>
</table>
