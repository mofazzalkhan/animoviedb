<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
  $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
  $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];
  $role_id = isset($_POST['role_id']) && $_POST['role_id'] == '1' ? 1 : 2;
  if ($password !== $confirm_password) {
    $error = "Passwords do not match";
  } else {
    $conn = connectDB();
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
      $error = "Username or email already exists";
    } else {
      $hashed_password = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $conn->prepare("INSERT INTO users (username, email, phone, password, role_id) VALUES (?, ?, ?, ?, ?)");
      $stmt->bind_param("ssssi", $username, $email, $phone, $hashed_password, $role_id);
      if ($stmt->execute()) {
        header("Location: login.php");
        exit();
      } else {
        $error = "Registration failed";
      }
    }
    $stmt->close();
    $conn->close();
  }
}
require_once '../templates/header.php';
?>
<div class="row justify-content-center align-items-center" style="min-height:60vh;">
  <div class="col-md-6">
    <div class="card shadow">
      <div class="card-header" style="background-color:#384b70;color:#FCFAEE;">
        <h2>Create Account</h2>
      </div>
      <div class="card-body">
        <?php if ($error): ?>
          <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="mb-3">
            <label for="phone" class="form-label">Phone Number</label>
            <input type="text" class="form-control" id="phone" name="phone" required pattern="[0-9+\- ]{7,20}" title="Enter a valid phone number">
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
          </div>
          <div class="mb-3">
            <label for="confirm_password" class="form-label">Confirm Password</label>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
          </div>
          <div class="mb-3">
            <label for="role_id" class="form-label">User Type</label>
            <select class="form-control" id="role_id" name="role_id" required>
              <option value="2" selected>User</option>
              <option value="1">Admin</option>
            </select>
          </div>
          <button type="submit" class="btn btn-danger w-100">Create Account</button>
        </form>
        <p class="mt-3 text-center">
          Already have an account? <a href="login.php" style="color:#507687;">Login here</a>
        </p>
      </div>
    </div>
  </div>
</div>
<?php require_once '../templates/footer.php'; ?>