<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'templates/header_enhanced.php';

$conn = connectDB();

// Get featured anime
$featured_query = "SELECT t.*, c.name as creator_name, s.name as studio_name, 
                  (SELECT AVG(rating) FROM reviews WHERE title_id = t.id) as avg_rating
                  FROM titles t 
                  LEFT JOIN creators c ON t.creator_id = c.id 
                  LEFT JOIN studios s ON t.studio_id = s.id 
                  ORDER BY t.created_at DESC LIMIT 6";
$featured_result = $conn->query($featured_query);

// Get latest articles
$articles_query = "SELECT a.*, u.username as author_name FROM articles a 
                  LEFT JOIN users u ON a.author_id = u.id 
                  WHERE a.is_published = TRUE 
                  ORDER BY a.published_at DESC LIMIT 3";
$articles_result = $conn->query($articles_query);

$welcome = isLoggedIn() ? 'Welcome back, ' . h($_SESSION['username']) . '!' : 'Welcome to AniMovieDB!';
?>
<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="hero-title">AniMovieDB</h1>
                <p class="hero-subtitle">Discover, track, and review your favorite anime movies and series.</p>
                <div class="mb-3">
                    <?php if (!isLoggedIn()): ?>
                        <a href="auth/login.php" class="btn btn-light btn-lg me-2">Login</a>
                        <a href="auth/register.php" class="btn btn-outline-light btn-lg">Create Account</a>
                    <?php else: ?>
                        <a href="dashboard.php" class="btn btn-light btn-lg me-2">Go to Dashboard</a>
                        <a href="titles.php" class="btn btn-outline-light btn-lg">Browse Anime</a>
                    <?php endif; ?>
                </div>
                <span class="fw-bold"><?php echo $welcome; ?></span>
            </div>
            <div class="col-md-6 text-center">
                <div class="search-container">
                    <form action="search.php" method="GET">
                        <div class="input-group">
                            <input type="text" class="form-control search-input" name="q" placeholder="Search anime, creators, studios...">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Featured Anime Section -->
<div class="row mb-5">
    <div class="col-12">
        <h2 class="mb-4" style="color: var(--primary);">Featured Anime</h2>
        <div class="row">
            <?php while ($anime = $featured_result->fetch_assoc()): ?>
                <div class="col-md-4 col-lg-2 mb-4">
                    <div class="card anime-card h-100">
                        <?php if (!empty($anime['poster_url'])): ?>
                            <img src="<?php echo h($anime['poster_url']); ?>" class="card-img-top anime-poster" alt="<?php echo h($anime['title']); ?>">
                        <?php else: ?>
                            <div class="card-img-top anime-poster d-flex align-items-center justify-content-center bg-light">
                                <i class="fas fa-image fa-3x text-muted"></i>
                            </div>
                        <?php endif; ?>
                        <div class="anime-badge rating-badge">
                            <?php echo $anime['avg_rating'] ? number_format($anime['avg_rating'], 1) : 'N/A'; ?>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title"><?php echo h($anime['title']); ?></h6>
                            <p class="card-text small text-muted">
                                <?php echo h($anime['release_year']); ?> • 
                                <?php echo h($anime['episodes']); ?> eps
                            </p>
                            <a href="view_title.php?id=<?php echo $anime['id']; ?>" class="btn btn-primary btn-sm w-100">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-3">
            <a href="titles.php" class="btn btn-outline-primary">View All Anime</a>
        </div>
    </div>
</div>

<!-- Latest News Section -->
<div class="row">
    <div class="col-md-8">
        <h3 class="mb-4" style="color: var(--primary);">Latest News</h3>
        <?php if ($articles_result->num_rows > 0): ?>
            <?php while ($article = $articles_result->fetch_assoc()): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo h($article['title']); ?></h5>
                        <p class="card-text"><?php echo substr(h($article['content']), 0, 150); ?>...</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                By <?php echo h($article['author_name']); ?> • 
                                <?php echo date('M j, Y', strtotime($article['published_at'])); ?>
                            </small>
                            <a href="view_article.php?id=<?php echo $article['id']; ?>" class="btn btn-primary btn-sm">Read More</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="alert alert-info">No articles available at the moment.</div>
        <?php endif; ?>
    </div>
    
    <!-- Quick Stats Sidebar -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Quick Stats</div>
            <div class="card-body">
                <?php
                $total_titles = $conn->query("SELECT COUNT(*) as count FROM titles")->fetch_assoc()['count'];
                $total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
                $total_reviews = $conn->query("SELECT COUNT(*) as count FROM reviews")->fetch_assoc()['count'];
                ?>
                <div class="mb-3">
                    <h6>Total Anime Titles</h6>
                    <div class="progress">
                        <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <span class="fw-bold"><?php echo $total_titles; ?></span>
                </div>
                <div class="mb-3">
                    <h6>Registered Users</h6>
                    <div class="progress">
                        <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <span class="fw-bold"><?php echo $total_users; ?></span>
                </div>
                <div class="mb-3">
                    <h6>Reviews Posted</h6>
                    <div class="progress">
                        <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <span class="fw-bold"><?php echo $total_reviews; ?></span>
                </div>
            </div>
        </div>
        
        <!-- Top Rated Anime -->
        <div class="card mt-4">
            <div class="card-header">Top Rated</div>
            <div class="card-body">
                <?php
                $top_rated_query = "SELECT t.id, t.title, AVG(r.rating) as avg_rating 
                                   FROM titles t 
                                   LEFT JOIN reviews r ON t.id = r.title_id 
                                   GROUP BY t.id 
                                   HAVING avg_rating IS NOT NULL 
                                   ORDER BY avg_rating DESC 
                                   LIMIT 5";
                $top_rated_result = $conn->query($top_rated_query);
                ?>
                <?php if ($top_rated_result->num_rows > 0): ?>
                    <?php while ($top = $top_rated_result->fetch_assoc()): ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <a href="view_title.php?id=<?php echo $top['id']; ?>" class="text-decoration-none">
                                <?php echo h($top['title']); ?>
                            </a>
                            <span class="badge bg-primary"><?php echo number_format($top['avg_rating'], 1); ?></span>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-muted">No ratings yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
require_once 'templates/footer.php';
?>