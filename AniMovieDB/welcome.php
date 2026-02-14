<?php
require_once 'templates/header.php';
?>
<div class="row align-items-center" style="min-height: 80vh;">
  <div class="col-md-6 text-center">
    <img src="assets/images/cartoon_movie_bg.svg" alt="Cartoon Movie" style="max-width:80%;border-radius:2rem;box-shadow:0 0 30px #507687;">
  </div>
  <div class="col-md-6">
    <h1 style="color:#384b70;font-size:3rem;font-weight:bold;">Welcome to AniMovieDB</h1>
    <p style="color:#507687;font-size:1.3rem;">Your place to discover, track, and review anime movies and series.<br>Enjoy a fun cartoon+movie themed experience!</p>
    <a href="index.php" class="btn btn-primary btn-lg me-2">Continue</a>
    <a href="auth/login.php" class="btn btn-danger btn-lg">Login</a>
    <a href="auth/register.php" class="btn btn-primary btn-lg">Create Account</a>
  </div>
</div>
<?php require_once 'templates/footer.php'; ?>