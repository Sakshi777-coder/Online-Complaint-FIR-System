<?php
// register.php
session_start();
$response = null;

// 1) Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // grab & trim
    $name             = trim($_POST['name'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $mobile           = trim($_POST['mobile'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // basic checks
    if ($name === '' || $email === '' || $mobile === '' || $password === '' || $confirm_password === '') {
        $response = ['icon'=>'error','title'=>'Oops…','text'=>'All fields are required.'];
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response = ['icon'=>'error','title'=>'Oops…','text'=>'Please enter a valid email address.'];
    } elseif ($password !== $confirm_password) {
        $response = ['icon'=>'error','title'=>'Oops…','text'=>'Passwords do not match.'];
    } else {
        // connect
        $conn = new mysqli('localhost','root','','user_registration');
        if ($conn->connect_error) {
            $response = ['icon'=>'error','title'=>'Error','text'=>'DB connection failed: '.$conn->connect_error];
        } else {
            // check for duplicate email
            $chk = $conn->prepare("SELECT 1 FROM users WHERE email = ?");
            $chk->bind_param('s',$email);
            $chk->execute();
            $chk->store_result();
            if ($chk->num_rows > 0) {
                $response = ['icon'=>'error','title'=>'Oops…','text'=>'That email is already registered.'];
                $chk->close();
                $conn->close();
            } else {
                $chk->close();
                // now do the insert
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("
                    INSERT INTO users (name, email, mobile, password)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->bind_param('ssss',$name,$email,$mobile,$hash);
                if ($stmt->execute()) {
                    $response = ['icon'=>'success','title'=>'Success!','text'=>'Registration complete.'];
                } else {
                    $response = ['icon'=>'error','title'=>'Oops…','text'=>'Failed to register: '.$stmt->error];
                }
                $stmt->close();
                $conn->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration Form</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <!-- Bootstrap & SweetAlert2 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      background: #22499e;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      font-family: Arial, sans-serif;
    }
    .container {
      background: white;
      padding: 30px;
      border-radius: 8px;
      width: 100%;
      max-width: 500px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .container h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    .btn-register {
      background: #242481;
      color: #eee;
      width: 100%;
    }
    .btn-register:hover {
      background: #9a1349;
    }
    .station-link {
      text-align: center;
      margin-top: 15px;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Registration Form For User</h2>
  <form method="POST" novalidate>
    <label for="name">Full Name</label>
    <input id="name" name="name" type="text" class="form-control mb-3" required>

    <label for="email">Email</label>
    <input id="email" name="email" type="email" class="form-control mb-3" required>

    <label for="mobile">Mobile Number</label>
    <input id="mobile" name="mobile" type="tel" pattern="[6-9][0-9]{9}"
           title="Enter a valid 10-digit mobile number starting with 6-9"
           class="form-control mb-3" required>

    <label for="password">Password</label>
    <input id="password" name="password" type="password" class="form-control mb-3" required>

    <label for="confirm_password">Confirm Password</label>
    <input id="confirm_password" name="confirm_password" type="password"
           class="form-control mb-3" required>

    <button type="submit" class="btn btn-register mb-2">Register</button>
  </form>

  <div class="station-link">
    <a href="policestation.html">
      <img src="POLICE-STATION.jpg" alt="Police Station Registration" style="width:60px;height:60px;">
      <div style="color:#242481;font-weight:bold;">Police Station Registration</div>
    </a>
  </div>
</div>

<?php if ($response): ?>
<script>
  Swal.fire({
    icon:   '<?=addslashes($response['icon'])?>',
    title:  '<?=addslashes($response['title'])?>',
    text:   '<?=addslashes($response['text'])?>',
    confirmButtonColor: '#242481'
  }).then(() => {
    <?php if ($response['icon']==='success'): ?>
      window.location.href = 'login.php';
    <?php endif; ?>
  });
</script>
<?php endif; ?>

</body>
</html>
