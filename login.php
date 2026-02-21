<?php
session_start();
header('Content-Type: text/html; charset=UTF-8');

// Database connection
$conn = new mysqli("localhost", "root", "", "user_registration");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $sql = "SELECT * FROM users WHERE email = ? OR name = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']   = $user['user_id'];
                $_SESSION['user_name'] = $user['name'];
                header("Location: dashboard.php");
                exit();
            } else {
                $_SESSION['login_error'] = "Incorrect password.";
            }
        } else {
            $_SESSION['login_error'] = "User not found.";
        }
        $stmt->close();
    } else {
        $_SESSION['login_error'] = "Please enter both username and password.";
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Login</title>
  <link rel="stylesheet" href="Loginstyle.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    /* extra button styling; move to Loginstyle.css if you prefer */
    .extra-login {
      text-align: center;
      margin-top: 15px;
    }
    .extra-login a {
      display: inline-block;
      margin: 0 8px;
      padding: 8px 16px;
      background-color: #353f6e;
      color: #fff;
      border-radius: 4px;
      text-decoration: none;
      font-weight: 500;
    }
    .extra-login a:hover {
      background-color: #89223f;
    }
  </style>
</head>
<body>

  <div class="login-container">
    <h2>User Login</h2>
    <form method="POST">
      <div class="form-group">
        <label for="username">Username</label>
        <input
          type="text"
          id="username"
          name="username"
          placeholder="Enter your username (email)"
          required
        >
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          placeholder="Enter your password"
          required
        >
      </div>

      <div class="form-group">
        <button type="submit">Login</button>
      </div>

      <div class="form-footer">
        <p>
          Don't have an account?
          <a href="register.php">Register</a>
        </p>
      </div>
    </form>

    <!-- Police Login button -->
    <div class="extra-login">
      <a href="policelogin.php">Police Login</a>
    </div>
  </div>

  <?php if (isset($_SESSION['login_error'])): ?>
    <script>
      Swal.fire("Login Error", "<?= $_SESSION['login_error'] ?>", "error");
    </script>
    <?php unset($_SESSION['login_error']); ?>
  <?php endif; ?>

</body>
</html>
