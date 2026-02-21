<?php
session_start();

// only logged-in users
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirected=feedback");
    exit();
}

$response = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg = trim($_POST['message'] ?? '');
    if ($msg === '') {
        $response = ['status'=>'error','text'=>'Please enter your feedback.'];
    } else {
        $conn = new mysqli("localhost","root","","user_registration");
        if ($conn->connect_error) {
            $response = ['status'=>'error','text'=>'DB connection failed.'];
        } else {
            $stmt = $conn->prepare("INSERT INTO feedback (user_id,message) VALUES (?,?)");
            $stmt->bind_param("is", $_SESSION['user_id'], $msg);
            if ($stmt->execute()) {
                $response = ['status'=>'success','text'=>'Thank you for your feedback!'];
            } else {
                $response = ['status'=>'error','text'=>'Failed to save: '.$stmt->error];
            }
            $stmt->close();
            $conn->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Feedback</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="styleproject.css"><!-- your main stylesheet -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      background: #f0f2f5;
      margin: 0;
      font-family: Arial, sans-serif;
    }
    .feedback-container {
      max-width: 600px;
      margin: 80px auto;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    .feedback-header {
      background: #003366;
      color: #fff;
      padding: 20px;
      text-align: center;
      font-size: 1.5rem;
    }
    .feedback-body {
      padding: 30px;
    }
    .feedback-body label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #333;
    }
    .feedback-body textarea {
      width: 100%;
      height: 160px;
      padding: 12px;
      font-size: 1rem;
      border: 1px solid #ccc;
      border-radius: 6px;
      resize: vertical;
      transition: border-color 0.2s;
    }
    .feedback-body textarea:focus {
      border-color: #003366;
      outline: none;
    }
    .feedback-footer {
      padding: 20px 30px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .feedback-footer a {
      text-decoration: none;
      color: #003366;
      font-weight: 600;
    }
    .feedback-footer a:hover {
      text-decoration: underline;
    }
    .feedback-footer button {
      background: #003366;
      color: #fff;
      border: none;
      padding: 12px 24px;
      font-size: 1rem;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.2s;
    }
    .feedback-footer button:hover {
      background: #00509e;
    }
  </style>
</head>
<body>

  <div class="feedback-container">
    <div class="feedback-header">
      We Value Your Feedback
    </div>
    <div class="feedback-body">
      <form method="POST">
        <label for="message">Tell us what you think:</label>
        <textarea name="message" id="message" placeholder="Let us know how we can improve…"><?=htmlspecialchars($_POST['message'] ?? '')?></textarea>
        <div class="feedback-footer">
          <a href="dashboard.php">← Back to Dashboard</a>
          <button type="submit">Send Feedback</button>
        </div>
      </form>
    </div>
  </div>

  <?php if ($response): ?>
  <script>
    Swal.fire({
      icon: '<?= $response['status'] ?>',
      title: '<?= $response['status']==='success' ? 'Thank You!' : 'Oops...' ?>',
      text: '<?= addslashes($response['text']) ?>',
      confirmButtonColor: '#003366'
    }).then(() => {
      <?php if ($response['status']==='success'): ?>
      window.location.href = 'dashboard.php';
      <?php endif; ?>
    });
  </script>
  <?php endif; ?>

</body>
</html>
