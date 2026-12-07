<?php
// Handle delete
if (isset($_GET['delete_feedback'])) {
    $id = $_GET['delete_feedback'];
    $conn->query("DELETE FROM feedback WHERE id = $id");
    echo "<script>location.href='admin_dashboard.php#feedback';</script>";
}
?>

<h2>Feedback</h2>
<table>
    <tr>
        <th>ID</th>
        <th>User Email</th>
        <th>Message</th>
        <th>Rating</th>
        <th>Submitted At</th>
        <th>Action</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM feedback ORDER BY id DESC");
    while ($row = $result->fetch_assoc()):
    ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['user_email'] ?></td>
        <td><?= $row['message'] ?></td>
        <td><?= $row['rating'] ?></td>
        <td><?= $row['submitted_at'] ?></td>
        <td><a class="delete" href="?delete_feedback=<?= $row['id'] ?>" onclick="return confirm('Delete this feedback?')">Delete</a></td>
    </tr>
    <?php endwhile; ?>
</table>
