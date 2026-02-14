<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'templates/header_enhanced.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: titles.php");
    exit();
}

$conn = connectDB();
$title_id = (int)$_GET['id'];

// Get title details
$title_query = "SELECT t.*, c.name as creator_name, c.biography as creator_bio, 
                       s.name as studio_name, s.country as studio_country,
                       (SELECT AVG(rating) FROM reviews WHERE title_id = t.id) as avg_rating,
                       (SELECT COUNT(*) FROM reviews WHERE title_id = t.id) as review_count
                FROM titles t 
                LEFT JOIN creators c ON t.creator_id = c.id 
                LEFT JOIN studios s ON t.studio_id = s.id 
                WHERE t.id = ?";
$stmt = $conn->prepare($title_query);
$stmt->bind_param("i", $title_id);
$stmt->execute();
$title = $stmt->get_result()->fetch_assoc();

if (!$title) {
    echo "<div class='alert alert-danger'>Anime title not found.</div>";
    require_once 'templates/footer.php';
    exit();
}

// Get genres
$genres_query = "SELECT g.name FROM genres g 
                 JOIN title_genres tg ON g.id = tg.genre_id 
                 WHERE tg.title_id = ?";
$stmt = $conn->prepare($genres_query);
$stmt->bind_param("i", $title_id);
$stmt->execute();
$genres_result = $stmt->get_result();

// Get recent reviews
$reviews_query = "SELECT r.*, u.username 
                  FROM reviews r 
                  JOIN users u ON r.user_id = u.id 
                  WHERE r.title_id = ? 
                  ORDER BY r.created_at DESC 
                  LIMIT 5";
$stmt = $conn->prepare($reviews_query);
$stmt->bind_param("i", $title_id);
$stmt->execute();
$reviews_result = $stmt->get_result();

// Check if user has this in watchlist
$in_watchlist = false;
$watchlist_status = '';
if (isLoggedIn()) {
    $watchlist_query = "SELECT status FROM watchlist WHERE user_id = ? AND title_id = ?";
    $stmt = $conn->prepare($watchlist_query);
    $stmt->bind_param("ii", $_SESSION['user_id'], $title_id);
    $stmt->execute();
    $watchlist_result = $stmt->get_result();
    if ($watchlist_result->num_rows > 0) {
        $in_watchlist = true;
        $watchlist_data = $watchlist_result->fetch_assoc();
        $watchlist_status = $watchlist_data['status'];
    }
}
?>

<div class="row">
    <!-- Title Details -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <?php if (!empty($title['poster_url'])): ?>
                <img src="<?php echo h($title['poster_url']); ?>" class="card-img-top" alt="<?php echo h($title['title']); ?>">
            <?php else: ?>
                <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 400px;">
                    <i class="fas fa-image fa-5x text-muted"></i>
                </div>
            <?php endif; ?>
            <div class="card-body">
                <?php if (isLoggedIn()): ?>
                    <div class="d-grid gap-2">
                        <?php if ($in_watchlist): ?>
                            <button class="btn btn-warning" disabled>
                                <i class="fas fa-bookmark me-1"></i>In Watchlist (<?php echo $watchlist_status; ?>)
                            </button>
                            <a href="watchlist.php?action=remove&title_id=<?php echo $title_id; ?>" class="btn btn-outline-danger btn-sm">
                                Remove from Watchlist
                            </a>
                        <?php else: ?>
                            <div class="dropdown">
                                <button class="btn btn-primary dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-plus me-1"></i>Add to Watchlist
                                </button>
                                <ul class="dropdown-menu w-100">
                                    <li><a class="dropdown-item" href="watchlist.php?action=add&title_id=<?php echo $title_id; ?>&status=Planning">Planning to Watch</a></li>
                                    <li><a class="dropdown-item" href="watchlist.php?action=add&title_id=<?php echo $title_id; ?>&status=Watching">Currently Watching</a></li>
                                    <li><a class="dropdown-item" href="watchlist.php?action=add&title_id=<?php echo $title_id; ?>&status=Completed">Completed</a></li>
                                    <li><a class="dropdown-item" href="watchlist.php?action=add&title_id=<?php echo $title_id; ?>&status=Dropped">Dropped</a></li>
                                </ul>
                            </div>
                        <?php endif; ?>
                        <a href="favorites.php?action=toggle&title_id=<?php echo $title_id; ?>" class="btn btn-outline-danger">
                            <i class="fas fa-heart me-1"></i>Add to Favorites
                        </a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        <a href="auth/login.php" class="text-decoration-none">Login</a> to add this to your watchlist or favorites.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h1 style="color: var(--accent);"><?php echo h($title['title']); ?></h1>
                    <?php if ($title['avg_rating']): ?>
                        <div class="text-end">
                            <div class="rating-badge fs-4"><?php echo number_format($title['avg_rating'], 1); ?></div>
                            <small class="text-muted"><?php echo $title['review_count']; ?> reviews</small>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <?php while ($genre = $genres_result->fetch_assoc()): ?>
                        <span class="badge bg-secondary me-1"><?php echo h($genre['name']); ?></span>
                    <?php endwhile; ?>
                </div>

                <p class="card-text"><?php echo nl2br(h($title['description'])); ?></p>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <h5>Details</h5>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Release Year:</strong></td>
                                <td><?php echo h($title['release_year']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Episodes:</strong></td>
                                <td><?php echo h($title['episodes']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    <span class="badge 
                                        <?php echo $title['status'] == 'Completed' ? 'bg-success' : 
                                              ($title['status'] == 'Ongoing' ? 'bg-warning' : 'bg-info'); ?>">
                                        <?php echo h($title['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php if ($title['duration']): ?>
                                <tr>
                                    <td><strong>Duration:</strong></td>
                                    <td><?php echo h($title['duration']); ?> minutes</td>
                                </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5>Production</h5>
                        <table class="table table-sm">
                            <?php if ($title['creator_name']): ?>
                                <tr>
                                    <td><strong>Creator:</strong></td>
                                    <td>
                                        <a href="view_creator.php?id=<?php echo $title['creator_id']; ?>" class="text-decoration-none">
                                            <?php echo h($title['creator_name']); ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <?php if ($title['studio_name']): ?>
                                <tr>
                                    <td><strong>Studio:</strong></td>
                                    <td>
                                        <a href="view_studio.php?id=<?php echo $title['studio_id']; ?>" class="text-decoration-none">
                                            <?php echo h($title['studio_name']); ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Reviews</h5>
                <?php if (isLoggedIn()): ?>
                    <a href="add_review.php?title_id=<?php echo $title_id; ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i>Write Review
                    </a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if ($reviews_result->num_rows > 0): ?>
                    <?php while ($review = $reviews_result->fetch_assoc()): ?>
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <strong><?php echo h($review['username']); ?></strong>
                                    <span class="star-rating ms-2">
                                        <?php for ($i = 1; $i <= 10; $i++): ?>
                                            <i class="fas fa-star<?php echo $i <= $review['rating'] ? '' : '-empty'; ?>"></i>
                                        <?php endfor; ?>
                                        <span class="ms-1">(<?php echo $review['rating']; ?>/10)</span>
                                    </span>
                                </div>
                                <small class="text-muted">
                                    <?php echo date('M j, Y', strtotime($review['created_at'])); ?>
                                </small>
                            </div>
                            <p class="mb-0"><?php echo nl2br(h($review['review_text'])); ?></p>
                        </div>
                    <?php endwhile; ?>
                    
                    <?php if ($title['review_count'] > 5): ?>
                        <div class="text-center">
                            <a href="reviews.php?title_id=<?php echo $title_id; ?>" class="btn btn-outline-primary btn-sm">
                                View All Reviews (<?php echo $title['review_count']; ?>)
                            </a>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="text-muted text-center">No reviews yet. Be the first to review this anime!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
require_once 'templates/footer.php';
?>