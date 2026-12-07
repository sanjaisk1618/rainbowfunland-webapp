<?php
// Handle delete
if (isset($_GET['delete_reservation'])) {
    $id = $_GET['delete_reservation'];
    $conn->query("DELETE FROM table_reservations WHERE id = $id");
    echo "<script>location.href='admin_dashboard.php#tables';</script>";
}
?>

<h2>Table Reservations</h2>
<table>
    <tr>
        <th>ID</th>
        <th>User id</th>
        <th>Reservation Date</th>
        <th>Time</th>
        <th>Persons</th>
        <th>Advance Money</th>
        <th>status</th>
        <th>Action</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM table_reservations ORDER BY id DESC");
    while ($row = $result->fetch_assoc()):
    ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['user_id'] ?></td>
        <td><?= $row['date'] ?></td>
        <td><?= $row['time'] ?></td>
        <td><?= $row['guests'] ?></td>
        <td><?= $row['advance_payment'] ?></td>
        <td><?= $row['status'] ?></td>
        <td><a class="delete" href="?delete_reservation=<?= $row['id'] ?>" onclick="return confirm('Delete this reservation?')">Delete</a></td>
    </tr>
    <?php endwhile; ?>
</table>
