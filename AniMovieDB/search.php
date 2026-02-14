<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'templates/header_enhanced.php';

$conn = connectDB();
$search_query = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$genre = isset($_GET['genre']) ? (int)$_GET['genre'] : 0;
$year = isset($_GET['year']) ? (int)$_GET['year'] : 0;

// Get genres for filter
$genres_result = $conn->query("SELECT id, name FROM genres ORDER BY name");

// Build search query
$where_conditions = [];
$params = [];
$types = '';

if (!empty($search_query)) {
    if ($category === 'all' || $category === 'titles') {
        $where_conditions[] = "t.title LIKE ?";
        $params[] = "%$search_query%";
        $types .= 's';
    }
    if ($category === 'all' || $category === 'creators') {
        $where_conditions[] = "c.name LIKE ?";
        $params[] = "%$search_query%";
        $types .= 's';
    }
    if ($category === 'all' || $category === 'studios') {
        $where_conditions[] = "s.name LIKE ?";
        $params[] = "%$search_query%";
        $types .= 's';
    }
}

if ($genre > 0) {
    $where_conditions[] = "tg.genre_id = ?";
    $params[] = $genre;
    $types .= 'i';
}

if ($year > 0) {
    $where_conditions[] = "t.release_year = ?";
    $params[] = $year;
    $types .= 'i';
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' OR ', $where_conditions) : '';

// Get search results
$search_sql = "SELECT DISTINCT t.*, c.name as creator_name, s.name as studio_name,
                      (SELECT AVG(rating) FROM reviews WHERE title_id = t.id) as avg_rating
               FROM titles t
               LEFT JOIN creators c ON t.creator_id = c.id
               LEFT JOIN studios s ON t.studio_id = s.id
               LEFT JOIN title_genres tg ON t.id = tg.title_id
               $where_clause
               ORDER BY t.title ASC
               LIMIT 50";

$stmt = $conn->prepare($search_sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$results = $stmt->get_result();
?>

<div class="row">
    <!-- Search Filters -->
    <div class="col-md-3">
        <div class="card mb-4">
            <div class="card-header">Filters</div>
            <div class="card-body">
                <form method="GET" action="search.php">
                    <input type="hidden" name="q" value="<?php echo h($search_query); ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="all" <?php echo $category === 'all' ? 'selected' : ''; ?>>All Categories</option>
                            <option value="titles" <?php echo $category === 'titles' ? 'selected' : ''; ?>>Titles Only</option>
                            <option value="creators" <?php echo $category === 'creators' ? 'selected' : ''; ?>>Creators Only</option>
                            <option value="studios" <?php echo $category === 'studios' ? 'selected' : ''; ?>>Studios Only</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Genre</label>
                        <select name="genre" class="form-select">
                            <option value="0">All Genres</option>
                            <?php while ($genre_row = $genres_result->fetch_assoc()): ?>
                                <option value="<?php echo $genre_row['id']; ?>" 
                                    <?php echo $genre == $genre_row['id'] ? 'selected' : ''; ?>>
                                    <?php echo h($genre_row['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Release Year</label>
                        <input type="number" name="year" class="form-control" value="<?php echo $year ?: ''; ?>" placeholder="e.g., 2020" min="1900" max="2030">
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Search Results -->
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 style="color: var(--primary);">
                Search Results
                <?php if (!empty($search_query)): ?>
                    for "<?php echo h($search_query); ?>"
                <?php endif; ?>
            </h2>
            <span class="text-muted"><?php echo $results->num_rows; ?> results</span>
        </div>

        <?php if ($results->num_rows > 0): ?>
            <div class="row">
                <?php while ($anime = $results->fetch_assoc()): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="row g-0">
                                <div class="col-4">
                                    <?php if (!empty($anime['poster_url'])): ?>
                                        <img src="<?php echo h($anime['poster_url']); ?>" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="<?php echo h($anime['title']); ?>">
                                    <?php else: ?>
                                        <div class="d-flex align-items-center justify-content-center bg-light h-100">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-8">
                                    <div class="card-body">
                                        <h6 class="card-title"><?php echo h($anime['title']); ?></h6>
                                        <p class="card-text small text-muted mb-1">
                                            <?php echo h($anime['release_year']); ?>
                                            <?php if ($anime['episodes'] > 1): ?>
                                                • <?php echo h($anime['episodes']); ?> eps
                                            <?php endif; ?>
                                        </p>
                                        <?php if ($anime['creator_name']): ?>
                                            <p class="card-text small mb-1">
                                                <strong>Creator:</strong> <?php echo h($anime['creator_name']); ?>
                                            </p>
                                        <?php endif; ?>
                                        <?php if ($anime['studio_name']): ?>
                                            <p class="card-text small mb-2">
                                                <strong>Studio:</strong> <?php echo h($anime['studio_name']); ?>
                                            </p>
                                        <?php endif; ?>
                                        <?php if ($anime['avg_rating']): ?>
                                            <div class="star-rating small text-warning">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fas fa-star<?php echo $i <= ($anime['avg_rating'] / 2) ? '' : '-empty'; ?>"></i>
                                                <?php endfor; ?>
                                                <span class="text-muted ms-1">(<?php echo number_format($anime['avg_rating'], 1); ?>)</span>
                                            </div>
                                        <?php endif; ?>
                                        <a href="view_title.php?id=<?php echo $anime['id']; ?>" class="btn btn-primary btn-sm mt-2">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-search fa-4x text-muted mb-3"></i>
                <h4>No results found</h4>
                <p class="text-muted">Try adjusting your search terms or filters.</p>
                <a href="titles.php" class="btn btn-primary">Browse All Anime</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$conn->close();
require_once 'templates/footer.php';
?>