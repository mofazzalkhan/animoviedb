<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'templates/header_enhanced.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: studios.php");
    exit();
}

$conn = connectDB();
$studio_id = (int)$_GET['id'];

// Get studio details
$studio_query = "SELECT * FROM studios WHERE id = ?";
$stmt = $conn->prepare($studio_query);
$stmt->bind_param("i", $studio_id);
$stmt->execute();
$studio = $stmt->get_result()->fetch_assoc();

if (!$studio) {
    echo "<div class='alert alert-danger'>Studio not found.</div>";
    require_once 'templates/footer.php';
    exit();
}

// Get studio's titles
$titles_query = "SELECT t.*, c.name as creator_name,
                        (SELECT AVG(rating) FROM reviews WHERE title_id = t.id) as avg_rating
                 FROM titles t
                 LEFT JOIN creators c ON t.creator_id = c.id
                 WHERE t.studio_id = ?
                 ORDER BY t.release_year DESC";
$stmt = $conn->prepare($titles_query);
$stmt->bind_param("i", $studio_id);
$stmt->execute();
$titles_result = $stmt->get_result();
?>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <?php if (!empty($studio['logo_url'])): ?>
                    <img src="<?php echo h($studio['logo_url']); ?>" class="img-fluid mb-3" style="max-height: 150px;" alt="<?php echo h($studio['name']); ?>">
                <?php else: ?>
                    <div class="mb-3" style="height: 150px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-building fa-5x text-muted"></i>
                    </div>
                <?php endif; ?>
                <h3 style="color: var(--accent);"><?php echo h($studio['name']); ?></h3>
                
                <div class="text-start mt-4">
                    <?php if ($studio['founded_year']): ?>
                        <p><strong>Founded:</strong> <?php echo h($studio['founded_year']); ?></p>
                    <?php endif; ?>
                    <?php if ($studio['country']): ?>
                        <p><strong>Country:</strong> <?php echo h($studio['country']); ?></p>
                    <?php endif; ?>
                    <p><strong>Titles:</strong> <?php echo $titles_result->num_rows; ?></p>
                </div>
                
                <?php if (isAdmin()): ?>
                    <div class="mt-3">
                        <a href="edit_studio.php?id=<?php echo $studio_id; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete_studio.php?id=<?php echo $studio_id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this studio?')">Delete</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <?php if (!empty($studio['description'])): ?>
            <div class="card mb-4">
                <div class="card-header">About</div>
                <div class="card-body">
                    <p><?php echo nl2br(h($studio['description'])); ?></p>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Produced Titles</h5>
            </div>
            <div class="card-body">
                <?php if ($titles_result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Year</th>
                                    <th>Episodes</th>
                                    <th>Status</th>
                                    <th>Rating</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($title = $titles_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo h($title['title']); ?></strong>
                                            <?php if ($title['creator_name']): ?>
                                                <br><small class="text-muted">by <?php echo h($title['creator_name']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo h($title['release_year']); ?></td>
                                        <td><?php echo h($title['episodes']); ?></td>
                                        <td>
                                            <span class="badge 
                                                <?php echo $title['status'] == 'Completed' ? 'bg-success' : 
                                                      ($title['status'] == 'Ongoing' ? 'bg-warning' : 'bg-info'); ?>">
                                                <?php echo h($title['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($title['avg_rating']): ?>
                                                <span class="text-warning">
                                                    <i class="fas fa-star"></i> <?php echo number_format($title['avg_rating'], 1); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="view_title.php?id=<?php echo $title['id']; ?>" class="btn btn-primary btn-sm">View</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No titles found for this studio.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
require_once 'templates/footer.php';
?>