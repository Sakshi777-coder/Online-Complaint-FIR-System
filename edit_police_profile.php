<?php
session_start();
// enforce a police‐station login
if (!isset($_SESSION['police_id'])) {
  header("Location: policelogin.php");
  exit();
}

$response = [
    'status'  => '',
    'message' => ''
];

$conn = new mysqli("localhost", "root", "", "user_registration");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ←— use the police station’s id, not “user_id”
$station_id = $_SESSION['police_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name           = trim($_POST['name'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $password       = $_POST['password'] ?? '';
    $confirm_pass   = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '') {
        $response = ['status'=>'error','message'=>'Name and email are required.'];
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response = ['status'=>'error','message'=>'Invalid email address.'];
    } elseif ($password !== '' && $password !== $confirm_pass) {
        $response = ['status'=>'error','message'=>'Passwords do not match.'];
    } else {
        // build the right UPDATE for your police_stations table
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql  = "UPDATE police_stations 
                       SET name=?, email=?, password=? 
                     WHERE station_id=?";
        } else {
            $sql  = "UPDATE police_stations 
                       SET name=?, email=? 
                     WHERE station_id=?";
        }

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            $response = ['status'=>'error','message'=>"SQL error: ".$conn->error];
        } else {
            if ($password !== '') {
                $stmt->bind_param("sssi", $name, $email, $hash, $station_id);
            } else {
                $stmt->bind_param("ssi", $name, $email, $station_id);
            }

            if ($stmt->execute()) {
                // update your session display name if you use it
                $_SESSION['station_name'] = $name;
                $response = ['status'=>'success','message'=>'Profile updated successfully!'];
            } else {
                $response = ['status'=>'error','message'=>'Database error: '.$stmt->error];
            }
            $stmt->close();
        }
    }
}

// pull current row from police_stations (not users)
$stmt = $conn->prepare("
  SELECT name, email 
    FROM police_stations 
   WHERE station_id=?
");
$stmt->bind_param("i", $station_id);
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
  <link rel="stylesheet" href="styleproject.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    .form-container { max-width:500px; margin:50px auto; background:#fff; padding:30px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
    .form-container h1 { margin-bottom:20px; }
    .form-container label { display:block; margin-top:15px; }
    .form-container input { width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:4px; }
    .form-container button { margin-top:20px; padding:10px 20px; background:#007bff; color:#fff; border:none; border-radius:4px; cursor:pointer; }
    .form-container button:hover { background:#0056b3; }
  </style>
</head>
<body>
  <div class="form-container">
    <h1>Edit Profile</h1>
    <form method="POST">
      <label for="name">Full Name</label>
      <input id="name" name="name" type="text" value="<?= htmlspecialchars($current['name']) ?>" required>

      <label for="email">Email Address</label>
      <input id="email" name="email" type="email" value="<?= htmlspecialchars($current['email']) ?>" required>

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
      title: "<?= $response['status']==='success' ? 'Success' : 'Error' ?>",
      text: "<?= $response['message'] ?>",
      icon: "<?= $response['status'] ?>",
      timer: <?= $response['status']==='success' ? 1500 : 2500 ?>,
      showConfirmButton: <?= $response['status']!=='success' ? 'true':'false' ?>
    }).then(() => {
      <?php if ($response['status']==='success'): ?>
        window.location.href = 'police_dashboard.php';
      <?php endif; ?>
    });
  </script>
  <?php endif; ?>
</body>
</html>
