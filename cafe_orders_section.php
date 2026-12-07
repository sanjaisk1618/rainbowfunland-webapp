<?php
// Handle delete
if (isset($_GET['delete_order'])) {
    $id = $_GET['delete_order'];
    $conn->query("DELETE FROM food_orders WHERE id = $id");
    echo "<script>location.href='admin_dashboard.php#cafe';</script>";
}
?>

<h2>Cafe Orders</h2>
<table>
    <tr>
        <th>ID</th>
        <th>User Name</th>
        <th>Total Price</th>
        <th>Order Time</th>
        <th>Action</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM food_orders ORDER BY id DESC");
    while ($row = $result->fetch_assoc()):
    ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['user_name'] ?></td>
        <td>₹<?= $row['total'] ?></td>
        <td><?= $row['order_time'] ?></td>
        <td><a class="delete" href="?delete_order=<?= $row['id'] ?>" onclick="return confirm('Delete this order?')">Delete</a></td>
    </tr>
    <?php endwhile; ?>
</table>
