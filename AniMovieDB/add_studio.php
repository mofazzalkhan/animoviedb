<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
requireAdmin();

$conn = connectDB();
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $founded_year = $_POST['founded_year'] ?: null;
    $country = $_POST['country'];
    $description = $_POST['description'];
    $logo_url = $_POST['logo_url'];

    $stmt = $conn->prepare("INSERT INTO studios (name, founded_year, country, description, logo_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sisss", $name, $founded_year, $country, $description, $logo_url);
    
    if ($stmt->execute()) {
        header("Location: studios.php");
        exit();
    } else {
        $error = "Failed to add studio.";
    }
    $stmt->close();
}

require_once 'templates/header_enhanced.php';
?>

<h2>Add New Studio</h2>
<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST" class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Studio Name</label>
        <input type="text" class="form-control" id="name" name="name" required>
    </div>
    <div class="col-md-6">
        <label for="founded_year" class="form-label">Founded Year</label>
        <input type="number" class="form-control" id="founded_year" name="founded_year" min="1900" max="2030">
    </div>
    <div class="col-12">
        <label for="country" class="form-label">Country</label>
        <input type="text" class="form-control" id="country" name="country">
    </div>
    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="4"></textarea>
    </div>
    <div class="col-12">
        <label for="logo_url" class="form-label">Logo URL</label>
        <input type="url" class="form-control" id="logo_url" name="logo_url">
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary">Add Studio</button>
        <a href="studios.php" class="btn btn-secondary">Cancel</a>
    </div>
</form>

<?php
$conn->close();
require_once 'templates/footer.php';
?>