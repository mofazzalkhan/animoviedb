<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
requireAdmin();

$conn = connectDB();
$error = '';

// Fetch creators for dropdown
$creators = $conn->query("SELECT id, name FROM creators ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $release_year = $_POST['release_year'];
    $episodes = $_POST['episodes'];
    $status = $_POST['status'];
    $creator_id = $_POST['creator_id'];
    $image_url = $_POST['image_url'];

    $stmt = $conn->prepare("INSERT INTO titles (title, description, release_year, episodes, status, creator_id, image_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssii sis", $title, $description, $release_year, $episodes, $status, $creator_id, $image_url);
    if ($stmt->execute()) {
        header("Location: titles.php");
        exit();
    } else {
        $error = "Failed to add title.";
    }
    $stmt->close();
}
require_once 'templates/header.php';
?>
<h2>Add New Anime Title</h2>
<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>
<form method="POST">
    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control" id="title" name="title" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" required></textarea>
    </div>
    <div class="mb-3">
        <label for="release_year" class="form-label">Release Year</label>
        <input type="number" class="form-control" id="release_year" name="release_year" required>
    </div>
    <div class="mb-3">
        <label for="episodes" class="form-label">Episodes</label>
        <input type="number" class="form-control" id="episodes" name="episodes" required>
    </div>
    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select class="form-control" id="status" name="status">
            <option value="Ongoing">Ongoing</option>
            <option value="Completed">Completed</option>
            <option value="Announced">Announced</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="creator_id" class="form-label">Creator</label>
        <select class="form-control" id="creator_id" name="creator_id" required>
            <?php while ($creator = $creators->fetch_assoc()): ?>
                <option value="<?php echo $creator['id']; ?>"><?php echo h($creator['name']); ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="image_url" class="form-label">Image URL</label>
        <input type="text" class="form-control" id="image_url" name="image_url">
    </div>
    <button type="submit" class="btn btn-primary">Add Title</button>
</form>
<?php
$conn->close();
require_once 'templates/footer.php';
?>