<?php
// Handle delete
if (isset($_GET['delete_user'])) {
    $id = $_GET['delete_user'];
    $conn->query("DELETE FROM users WHERE id = $id");
    echo "<script>location.href='admin_dashboard.php#users';</script>";
}
?>

<h2>USERS DETAIL</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>EMAIL</th>
        <th>PASSWORD</th>
        <th>Action</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM users ORDER BY id DESC");
    while ($row = $result->fetch_assoc()):
    ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['password'] ?></td>
        <td><a class="delete" href="?delete_user=<?= $row['id'] ?>" onclick="return confirm('Delete this membership?')">Delete</a></td>
    </tr>
    <?php endwhile; ?>
</table>
