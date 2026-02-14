<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'templates/header_enhanced.php';

$conn = connectDB();

// Pagination setup
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// Get total studios count
$total_studios = $conn->query("SELECT COUNT(*) as count FROM studios")->fetch_assoc()['count'];
$total_pages = ceil($total_studios / $limit);

// Get studios with pagination
$studios_query = "SELECT s.*, 
                 (SELECT COUNT(*) FROM titles WHERE studio_id = s.id) as title_count
                 FROM studios s 
                 ORDER BY s.name ASC 
                 LIMIT $limit OFFSET $offset";
$studios_result = $conn->query($studios_query);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--primary);">Anime Studios</h2>
    <?php if (isAdmin()): ?>
        <a href="add_studio.php" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Add Studio
        </a>
    <?php endif; ?>
</div>

<!-- Studios Grid -->
<div class="row">
    <?php if ($studios_result->num_rows > 0): ?>
        <?php while ($studio = $studios_result->fetch_assoc()): ?>
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <?php if (!empty($studio['logo_url'])): ?>
                            <img src="<?php echo h($studio['logo_url']); ?>" class="mb-3" style="max-height: 80px; max-width: 100%;" alt="<?php echo h($studio['name']); ?>">
                        <?php else: ?>
                            <div class="mb-3" style="height: 80px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-building fa-3x text-muted"></i>
                            </div>
                        <?php endif; ?>
                        <h5 class="card-title"><?php echo h($studio['name']); ?></h5>
                        <p class="card-text text-muted small">
                            Founded: <?php echo h($studio['founded_year'] ?: 'Unknown'); ?><br>
                            Titles: <?php echo h($studio['title_count']); ?>
                        </p>
                        <a href="view_studio.php?id=<?php echo $studio['id']; ?>" class="btn btn-primary btn-sm">View Studio</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle me-2"></i>No studios found.
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
    <nav aria-label="Studio pagination">
        <ul class="pagination justify-content-center">
            <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="studios.php?page=<?php echo $page - 1; ?>">Previous</a>
                </li>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                    <a class="page-link" href="studios.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
                <li class="page-item">
                    <a class="page-link" href="studios.php?page=<?php echo $page + 1; ?>">Next</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>

<?php
$conn->close();
require_once 'templates/footer.php';
?>