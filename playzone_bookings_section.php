<?php
// Handle delete
if (isset($_GET['delete_playzone_booking'])) {
    $id = $_GET['delete_playzone_booking'];
    $conn->query("DELETE FROM playzone_bookings WHERE id = $id");
    echo "<script>location.href='admin_dashboard.php#playzone';</script>";
}
?>

<h2>Playzone Bookings</h2>
<table>
    <tr>
        <th>ID</th>
        <th>User Email</th>
        <th>Date</th>
        <th>Time</th>
        <th>Persons</th>
        <th>Membership Used</th>
        <th>Price</th>
        <th>Payment Status</th>
        <th>Booked At</th>
        <th>Action</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM playzone_bookings ORDER BY id DESC");
    while ($row = $result->fetch_assoc()):
    ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['user_email'] ?></td>
        <td><?= $row['date'] ?></td>
        <td><?= $row['time'] ?></td>
        <td><?= $row['persons'] ?></td>
        <td><?= $row['membership_used'] ?: 'No' ?></td>
        <td>₹<?= $row['price'] ?></td>
        <td><?= $row['payment_status'] ?></td>
        <td><?= $row['booking_time'] ?></td>
        <td><a class="delete" href="?delete_playzone_bookings=<?= $row['id'] ?>" onclick="return confirm('Delete this booking?')">Delete</a></td>
    </tr>
    <?php endwhile; ?>
</table>
