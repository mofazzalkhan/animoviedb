<?php
// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['role_id']) && $_SESSION['role_id'] === 1;
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /AniMovieDB/auth/login.php");
        exit();
    }
}

// Redirect if not admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header("Location: /AniMovieDB/index.php");
        exit();
    }
}

// Sanitize output
function h($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Generate pagination links
function generatePagination($current_page, $total_pages, $url) {
    $pagination = '<nav aria-label="Page navigation"><ul class="pagination">';
    
    // Previous button
    $prev_disabled = ($current_page <= 1) ? ' disabled' : '';
    $pagination .= sprintf(
        '<li class="page-item%s"><a class="page-link" href="%s?page=%d">Previous</a></li>',
        $prev_disabled,
        $url,
        $current_page - 1
    );
    
    // Page numbers
    for ($i = 1; $i <= $total_pages; $i++) {
        $active = ($i === $current_page) ? ' active' : '';
        $pagination .= sprintf(
            '<li class="page-item%s"><a class="page-link" href="%s?page=%d">%d</a></li>',
            $active,
            $url,
            $i,
            $i
        );
    }
    
    // Next button
    $next_disabled = ($current_page >= $total_pages) ? ' disabled' : '';
    $pagination .= sprintf(
        '<li class="page-item%s"><a class="page-link" href="%s?page=%d">Next</a></li>',
        $next_disabled,
        $url,
        $current_page + 1
    );
    
    $pagination .= '</ul></nav>';
    return $pagination;
}
?>