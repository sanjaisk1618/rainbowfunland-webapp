<?php
// Handle delete
if (isset($_GET['delete_contact'])) {
    $id = $_GET['delete_contact'];
    $conn->query("DELETE FROM contact_queries WHERE id = $id");
    echo "<script>location.href='admin_dashboard.php#contact';</script>";
}
?>

<h2>Contact Queries</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Message</th>
        <th>Submitted At</th>
        <th>Action</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM contact_queries ORDER BY id DESC");
    while ($row = $result->fetch_assoc()):
    ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['phone'] ?></td>
        <td><?= $row['message'] ?></td>
        <td><?= $row['submitted_at'] ?></td>
        <td><a class="delete" href="?delete_contact=<?= $row['id'] ?>" onclick="return confirm('Delete this query?')">Delete</a></td>
    </tr>
    <?php endwhile; ?>
</table>
