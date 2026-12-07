<?php
// Handle delete
if (isset($_GET['delete_membership'])) {
    $id = $_GET['delete_membership'];
    $conn->query("DELETE FROM playzone_memberships WHERE id = $id");
    echo "<script>location.href='admin_dashboard.php#memberships';</script>";
}
?>

<h2>Playzone Memberships</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Address</th>
        <th>Membership Code</th>
        <th>Plays Left</th>
        <th>Created At</th>
        <th>Action</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM playzone_memberships ORDER BY id DESC");
    while ($row = $result->fetch_assoc()):
    ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['phone'] ?></td>
        <td><?= $row['address'] ?></td>
        <td><?= $row['membership_code'] ?></td>
        <td><?= $row['remaining_plays'] ?></td>
        <td><?= $row['purchase_date'] ?></td>
        <td><a class="delete" href="?delete_membership=<?= $row['id'] ?>" onclick="return confirm('Delete this membership?')">Delete</a></td>
    </tr>
    <?php endwhile; ?>
</table>
