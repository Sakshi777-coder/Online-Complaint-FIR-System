<?php
session_start();
// ─── require login ───
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$response = ['status'=>'','message'=>''];

$conn = new mysqli("localhost","root","","user_registration");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// ─── handle POST ───
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $mobile  = trim($_POST['mobile'] ?? '');
    $pass    = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name===''|| $email===''|| $mobile==='') {
        $response = ['status'=>'error','message'=>'Name, email & mobile are required.'];
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response = ['status'=>'error','message'=>'Invalid email address.'];
    } elseif (!preg_match('/^[6-9]\d{9}$/',$mobile)) {
        $response = ['status'=>'error','message'=>'Mobile must be 10 digits starting with 6–9.'];
    } elseif ($pass !== '' && $pass !== $confirm) {
        $response = ['status'=>'error','message'=>'Passwords do not match.'];
    } else {
        // build SQL
        if ($pass !== '') {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $sql  = "UPDATE users 
                       SET name=?, email=?, mobile=?, password=?
                     WHERE user_id=?";
        } else {
            $sql  = "UPDATE users 
                       SET name=?, email=?, mobile=?
                     WHERE user_id=?";
        }

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            $response = ['status'=>'error','message'=>"SQL error: ".$conn->error];
        } else {
            if ($pass !== '') {
                $stmt->bind_param("ssssi", $name, $email, $mobile, $hash, $user_id);
            } else {
                $stmt->bind_param("sssi", $name, $email, $mobile, $user_id);
            }
            if ($stmt->execute()) {
                $_SESSION['user_name'] = $name;
                $response = ['status'=>'success','message'=>'Profile updated!'];
            } else {
                $response = ['status'=>'error','message'=>'DB error: '.$stmt->error];
            }
            $stmt->close();
        }
    }
}

// ─── fetch current ■────────
$stmt = $conn->prepare("SELECT name,email,mobile FROM users WHERE user_id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$current = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Profile</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="styleproject.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    .form-container { max-width:500px; margin:50px auto; background:#fff; padding:30px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
    .form-container h1 { margin-bottom:20px; }
    .form-container label { display:block; margin-top:15px; font-weight:600; }
    .form-container input { width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:4px; }
    .form-container button { margin-top:20px; padding:10px 20px; background:#242481; color:#fff; border:none; border-radius:4px; cursor:pointer; width:100%; }
    .form-container button:hover { background:#9a1349; }
  </style>
</head>
<body>
  <div class="form-container">
    <h1>Edit Profile</h1>
    <form method="POST" novalidate>
      <label for="name">Full Name</label>
      <input id="name" name="name" type="text" value="<?= htmlspecialchars($current['name']) ?>" required>

      <label for="email">Email Address</label>
      <input id="email" name="email" type="email" value="<?= htmlspecialchars($current['email']) ?>" required>

      <label for="mobile">Mobile Number</label>
      <input id="mobile" name="mobile" type="tel" pattern="[6-9][0-9]{9}" value="<?= htmlspecialchars($current['mobile']) ?>" required>

      <label for="password">New Password (leave blank to keep current)</label>
      <input id="password" name="password" type="password" placeholder="••••••••">

      <label for="confirm_password">Confirm New Password</label>
      <input id="confirm_password" name="confirm_password" type="password" placeholder="••••••••">

      <button type="submit">Save Changes</button>
    </form>
  </div>

  <?php if ($response['status']): ?>
  <script>
    Swal.fire({
      icon:   '<?= $response['status'] ?>',
      title:  '<?= $response['status']==='success' ? 'Success' : 'Error' ?>',
      text:   '<?= addslashes($response['message']) ?>',
      timer:  <?= $response['status']==='success' ? 1500 : 2500 ?>,
      showConfirmButton: <?= $response['status']==='success' ? 'false' : 'true' ?>
    }).then(() => {
      <?php if ($response['status']==='success'): ?>
        window.location.href = 'profile.php';
      <?php endif; ?>
    });
  </script>
  <?php endif; ?>
</body>
</html>
