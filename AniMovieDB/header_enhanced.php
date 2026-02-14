<?php
session_start();
require_once __DIR__ . '/../config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AniMovieDB - Your Anime Database</title>
    <link rel="stylesheet" href="/AniMovieDB/assets/css/style_enhanced.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="/AniMovieDB">
                <i class="fas fa-film me-2"></i>AniMovieDB
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/AniMovieDB/index.php">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/AniMovieDB/titles.php">
                            <i class="fas fa-tv me-1"></i>Anime
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/AniMovieDB/creators.php">
                            <i class="fas fa-user me-1"></i>Creators
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/AniMovieDB/studios.php">
                            <i class="fas fa-building me-1"></i>Studios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/AniMovieDB/articles.php">
                            <i class="fas fa-newspaper me-1"></i>News
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/AniMovieDB/search.php">
                                <i class="fas fa-search"></i>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['username']); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/AniMovieDB/profile.php">
                                    <i class="fas fa-user-circle me-2"></i>Profile
                                </a></li>
                                <li><a class="dropdown-item" href="/AniMovieDB/watchlist.php">
                                    <i class="fas fa-bookmark me-2"></i>My Watchlist
                                </a></li>
                                <li><a class="dropdown-item" href="/AniMovieDB/favorites.php">
                                    <i class="fas fa-heart me-2"></i>Favorites
                                </a></li>
                                <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="/AniMovieDB/admin/">
                                        <i class="fas fa-cog me-2"></i>Admin Panel
                                    </a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/AniMovieDB/auth/logout.php">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/AniMovieDB/auth/login.php">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/AniMovieDB/auth/register.php">
                                <i class="fas fa-user-plus me-1"></i>Register
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">