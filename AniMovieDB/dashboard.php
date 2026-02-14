<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

require_once 'templates/header.php';
$conn = connectDB();
$user_id = $_SESSION['user_id'];
$user_query = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
$user_query->bind_param("i", $user_id);
$user_query->execute();
$user_result = $user_query->get_result()->fetch_assoc();
?>
<div class="row mt-4">
  <div class="col-md-4">
    <div class="card">
      <div class="card-header" style="background-color:#384b70;color:#FCFAEE;">Profile</div>
      <div class="card-body">
        <h5 class="card-title" style="color:#B9001F;">@<?php echo h($user_result['username']); ?></h5>
        <p class="card-text">Email: <?php echo h($user_result['email']); ?></p>
        <a href="auth/logout.php" class="btn btn-danger">Logout</a>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="row mb-3">
      <div class="col-md-4">
        <div class="card text-white bg-primary">
          <div class="card-body">
            <?php
            $watchlist_count = $conn->prepare("SELECT COUNT(*) as count FROM watchlist WHERE user_id = ?");
            $watchlist_count->bind_param("i", $user_id);
            $watchlist_count->execute();
            $count = $watchlist_count->get_result()->fetch_assoc()['count'];
            ?>
            <h3 class="card-title"><?php echo $count; ?></h3>
            <p class="card-text">In Watchlist</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-white" style="background-color: #B9001F;">
          <div class="card-body">
            <?php
            $reviews_count = $conn->prepare("SELECT COUNT(*) as count FROM reviews WHERE user_id = ?");
            $reviews_count->bind_param("i", $user_id);
            $reviews_count->execute();
            $count = $reviews_count->get_result()->fetch_assoc()['count'];
            ?>
            <h3 class="card-title"><?php echo $count; ?></h3>
            <p class="card-text">Reviews Written</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-white" style="background-color: #384b70;">
          <div class="card-body">
            <?php
            $avg_rating = $conn->prepare("SELECT AVG(rating) as avg FROM reviews WHERE user_id = ?");
            $avg_rating->bind_param("i", $user_id);
            $avg_rating->execute();
            $avg = $avg_rating->get_result()->fetch_assoc()['avg'];
            ?>
            <h3 class="card-title"><?php echo $avg ? number_format($avg, 1) : '0.0'; ?></h3>
            <p class="card-text">Average Rating</p>
          </div>
        </div>
      </div>
    </div>
    
    <div class="card mb-3">
      <div class="card-header" style="background-color:#507687;color:#FCFAEE;">Quick Links</div>
      <div class="card-body">
        <a href="titles.php" class="btn btn-primary me-2">Anime Titles</a>
        <a href="studios.php" class="btn btn-primary me-2">Studios</a>
        <a href="watchlist.php" class="btn btn-danger">My Watchlist</a>
      </div>
    </div>
    <div class="card">
      <div class="card-header" style="background-color:#384b70;color:#FCFAEE;">Recent Activity</div>
      <div class="card-body">
        <?php
        // Get recent watchlist items
        $watchlist_query = $conn->prepare("
            SELECT t.title, w.date_added 
            FROM watchlist w 
            JOIN titles t ON w.title_id = t.id 
            WHERE w.user_id = ? 
            ORDER BY w.date_added DESC 
            LIMIT 5
        ");
        $watchlist_query->bind_param("i", $user_id);
        $watchlist_query->execute();
        $watchlist_result = $watchlist_query->get_result();
        
        if ($watchlist_result->num_rows > 0) {
            echo '<h6 class="mb-3">Recent Watchlist Additions</h6>';
            echo '<ul class="list-unstyled">';
            while ($row = $watchlist_result->fetch_assoc()) {
                echo '<li class="mb-2"><i class="fas fa-plus text-success"></i> Added "' . 
                     h($row['title']) . '" to watchlist<br>' .
                     '<small class="text-muted">' . date('M j, Y', strtotime($row['date_added'])) . '</small></li>';
            }
            echo '</ul>';
        } else {
            echo '<p>No recent watchlist activity</p>';
        }

        // Get recent reviews
        $reviews_query = $conn->prepare("
            SELECT t.title, r.rating, r.date_added 
            FROM reviews r 
            JOIN titles t ON r.title_id = t.id 
            WHERE r.user_id = ? 
            ORDER BY r.date_added DESC 
            LIMIT 5
        ");
        $reviews_query->bind_param("i", $user_id);
        $reviews_query->execute();
        $reviews_result = $reviews_query->get_result();
        
        if ($reviews_result->num_rows > 0) {
            echo '<h6 class="mt-4 mb-3">Recent Reviews</h6>';
            echo '<ul class="list-unstyled">';
            while ($row = $reviews_result->fetch_assoc()) {
                echo '<li class="mb-2"><i class="fas fa-star text-warning"></i> Rated "' . 
                     h($row['title']) . '" ' . h($row['rating']) . '/5<br>' .
                     '<small class="text-muted">' . date('M j, Y', strtotime($row['date_added'])) . '</small></li>';
            }
            echo '</ul>';
        } else {
            echo '<p>No recent review activity</p>';
        }
        ?>
      </div>
    </div>
  </div>
</div>
<?php
$conn->close();
require_once 'templates/footer.php';
?>