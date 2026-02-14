<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: /AniMovieDB/dashboard.php");
    exit();
}

require_once '../config/database.php';
require_once '../includes/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $identifier = trim($_POST['identifier']);
    $password = $_POST['password'];
    
    if(empty($identifier) || empty($password)) {
        $error = "Please fill in all fields";
    } else {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT id, username, email, password, role_id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $identifier, $identifier);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role_id'] = $user['role_id'];
                
                $stmt->close();
                $conn->close();
                
                header("Location: /AniMovieDB/dashboard.php");
                exit();
            } else {
                $error = "Invalid password";
            }
        } else {
            $error = "User not found";
        }
        
        $stmt->close();
        $conn->close();
    }
}
?>
<div class="row justify-content-center align-items-center" style="min-height:60vh;">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header" style="background-color:#384b70;color:#FCFAEE;">
                <h2>Login</h2>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST">
                                <div class="mb-3">
                                    <label for="identifier" class="form-label">Email or Username</label>
                                    <input type="text" class="form-control" id="identifier" name="identifier" required>
                                </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                <p class="mt-3 text-center">
                    Don't have an account? <a href="register.php" style="color:#B9001F;">Register here</a>
                </p>
            </div>
        </div>
    </div>
</div>
<?php require_once '../templates/footer.php'; ?>