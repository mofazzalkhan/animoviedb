<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
requireLogin();
require_once 'templates/header_enhanced.php';

$conn = connectDB();
$user_id = $_SESSION['user_id'];

// Handle watchlist actions
if (isset($_GET['action']) && isset($_GET['title_id'])) {
    $action = $_GET['action'];
    $title_id = (int)$_GET['title_id'];
    
    if ($action === 'add' && isset($_GET['status'])) {
        $status = $_GET['status'];
        $stmt = $conn->prepare("INSERT INTO watchlist (user_id, title_id, status) VALUES (?, ?, ?) 
                               ON DUPLICATE KEY UPDATE status = ?");
        $stmt->bind_param("iiss", $user_id, $title_id, $status, $status);
        $stmt->execute();
        
        $_SESSION['success'] = "Anime added to your watchlist!";
    } elseif ($action === 'remove') {
        $stmt = $conn->prepare("DELETE FROM watchlist WHERE user_id = ? AND title_id = ?");
        $stmt->bind_param("ii", $user_id, $title_id);
        $stmt->execute();
        
        $_SESSION['success'] = "Anime removed from your watchlist!";
    } elseif ($action === 'update_progress') {
        $progress = (int)$_POST['progress'];
        $stmt = $conn->prepare("UPDATE watchlist SET progress = ? WHERE user_id = ? AND title_id = ?");
        $stmt->bind_param("iii", $progress, $user_id, $title_id);
        $stmt->execute();
        
        $_SESSION['success'] = "Progress updated!";
    }
    
    header("Location: watchlist.php");
    exit();
}

// Get watchlist items
$watchlist_query = "SELECT w.*, t.title, t.episodes, t.poster_url, t.status as title_status,
                           s.name as studio_name
                    FROM watchlist w
                    JOIN titles t ON w.title_id = t.id
                    LEFT JOIN studios s ON t.studio_id = s.id
                    WHERE w.user_id = ?
                    ORDER BY 
                        CASE w.status 
                            WHEN 'Watching' THEN 1
                            WHEN 'Planning' THEN 2
                            WHEN 'Completed' THEN 3
                            WHEN 'Dropped' THEN 4
                        END,
                        w.updated_at DESC";
$stmt = $conn->prepare($watchlist_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$watchlist_result = $stmt->get_result();

// Stats
$stats_query = "SELECT status, COUNT(*) as count FROM watchlist WHERE user_id = ? GROUP BY status";
$stmt = $conn->prepare($stats_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stats_result = $stmt->get_result();

$stats = [
    'Planning' => 0,
    'Watching' => 0,
    'Completed' => 0,
    'Dropped' => 0,
    'total' => 0
];

while ($stat = $stats_result->fetch_assoc()) {
    $stats[$stat['status']] = $stat['count'];
    $stats['total'] += $stat['count'];
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--primary);">My Watchlist</h2>
    <div class="btn-group">
        <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
            Filter by Status
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="?filter=all">All (<?php echo $stats['total']; ?>)</a></li>
            <li><a class="dropdown-item" href="?filter=Watching">Watching (<?php echo $stats['Watching']; ?>)</a></li>
            <li><a class="dropdown-item" href="?filter=Planning">Planning (<?php echo $stats['Planning']; ?>)</a></li>
            <li><a class="dropdown-item" href="?filter=Completed">Completed (<?php echo $stats['Completed']; ?>)</a></li>
            <li><a class="dropdown-item" href="?filter=Dropped">Dropped (<?php echo $stats['Dropped']; ?>)</a></li>
        </ul>
    </div>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 col-6 mb-3">
        <div class="card text-center bg-primary text-white">
            <div class="card-body">
                <h3><?php echo $stats['total']; ?></h3>
                <p class="mb-0">Total</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card text-center bg-warning text-dark">
            <div class="card-body">
                <h3><?php echo $stats['Watching']; ?></h3>
                <p class="mb-0">Watching</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card text-center bg-success text-white">
            <div class="card-body">
                <h3><?php echo $stats['Completed']; ?></h3>
                <p class="mb-0">Completed</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card text-center bg-info text-white">
            <div class="card-body">
                <h3><?php echo $stats['Planning']; ?></h3>
                <p class="mb-0">Planning</p>
            </div>
        </div>
    </div>
</div>

<!-- Watchlist Items -->
<?php if ($watchlist_result->num_rows > 0): ?>
    <div class="row">
        <?php while ($item = $watchlist_result->fetch_assoc()): ?>
            <div class="col-lg-6 mb-4">
                <div class="card h-100">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <?php if (!empty($item['poster_url'])): ?>
                                <img src="<?php echo h($item['poster_url']); ?>" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="<?php echo h($item['title']); ?>">
                            <?php else: ?>
                                <div class="d-flex align-items-center justify-content-center bg-light h-100">
                                    <i class="fas fa-image fa-2x text-muted"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title"><?php echo h($item['title']); ?></h5>
                                    <span class="badge 
                                        <?php echo $item['status'] == 'Completed' ? 'bg-success' : 
                                              ($item['status'] == 'Watching' ? 'bg-warning' : 
                                              ($item['status'] == 'Planning' ? 'bg-info' : 'bg-secondary')); ?>">
                                        <?php echo $item['status']; ?>
                                    </span>
                                </div>
                                
                                <?php if ($item['studio_name']): ?>
                                    <p class="card-text small text-muted mb-2">
                                        <i class="fas fa-building me-1"></i><?php echo h($item['studio_name']); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if ($item['status'] === 'Watching' && $item['episodes'] > 1): ?>
                                    <div class="mb-3">
                                        <label class="form-label small">
                                            Progress: <?php echo $item['progress']; ?> / <?php echo $item['episodes']; ?> episodes
                                        </label>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar" style="width: <?php echo min(100, ($item['progress'] / $item['episodes']) * 100); ?>%"></div>
                                        </div>
                                        <form method="POST" action="watchlist.php?action=update_progress&title_id=<?php echo $item['title_id']; ?>" class="mt-1">
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="progress" class="form-control" min="0" max="<?php echo $item['episodes']; ?>" value="<?php echo $item['progress']; ?>">
                                                <button class="btn btn-outline-primary" type="submit">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($item['rating']): ?>
                                    <div class="mb-2">
                                        <span class="star-rating small">
                                            <?php for ($i = 1; $i <= 10; $i++): ?>
                                                <i class="fas fa-star<?php echo $i <= $item['rating'] ? '' : '-empty'; ?>"></i>
                                            <?php endfor; ?>
                                            <span class="ms-1">(<?php echo $item['rating']; ?>/10)</span>
                                        </span>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="btn-group btn-group-sm">
                                    <a href="view_title.php?id=<?php echo $item['title_id']; ?>" class="btn btn-outline-primary">View</a>
                                    <a href="add_review.php?title_id=<?php echo $item['title_id']; ?>" class="btn btn-outline-success">Review</a>
                                    <a href="watchlist.php?action=remove&title_id=<?php echo $item['title_id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Remove from watchlist?')">Remove</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <div class="text-center py-5">
        <i class="fas fa-bookmark fa-4x text-muted mb-3"></i>
        <h4>Your watchlist is empty</h4>
        <p class="text-muted">Start adding anime to track your progress!</p>
        <a href="titles.php" class="btn btn-primary">Browse Anime</a>
    </div>
<?php endif; ?>

<?php
$conn->close();
require_once 'templates/footer.php';
?>