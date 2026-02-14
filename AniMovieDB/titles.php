<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'templates/header.php';

$conn = connectDB();
$query = "SELECT t.*, c.name as creator_name FROM titles t LEFT JOIN creators c ON t.creator_id = c.id ORDER BY t.created_at DESC";
$result = $conn->query($query);
?>
<h2>Anime Titles</h2>
<a href="add_title.php" class="btn btn-success mb-3">Add New Title</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Title</th>
            <th>Creator</th>
            <th>Year</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo h($row['title']); ?></td>
            <td><?php echo h($row['creator_name']); ?></td>
            <td><?php echo h($row['release_year']); ?></td>
            <td><?php echo h($row['status']); ?></td>
            <td>
                <a href="view_title.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">View</a>
                <?php if (isAdmin()): ?>
                    <a href="edit_title.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete_title.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php
$conn->close();
require_once 'templates/footer.php';
?>