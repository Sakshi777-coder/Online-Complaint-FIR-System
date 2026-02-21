<?php
session_start();
// new — use the same session key your login sets
if (!isset($_SESSION['police_id'])) {
  header("Location: policelogin.php");
  exit();
}


$conn = new mysqli("localhost","root","","user_registration");
if ($conn->connect_error) die("DB error: ".$conn->connect_error);

$id = intval($_GET['id'] ?? 0);
if (!$id) {
  header("Location: view_complaints.php");
  exit();
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $status  = $_POST['status'];
  $remarks = $_POST['remarks'];
  $u = $conn->prepare("UPDATE complaints SET status=?, remarks=? WHERE id=?");
  $u->bind_param("ssi",$status,$remarks,$id);
  $u->execute();
  header("Location: view_complaints.php");
  exit();
}

$stmt = $conn->prepare("SELECT complaint_type, complaint, status, remarks FROM complaints WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc() or die("Not found");
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Complaint #<?= $id ?></title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f8; margin:0; padding:0; }
    .container {
      max-width: 600px;
      margin: 50px auto;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 30px;
    }
    h1 {
      margin-bottom: 20px;
      color: #333;
      font-size: 1.8rem;
      text-align: center;
    }
    .form-group { margin-bottom: 15px; }
    .form-group label {
      display: block;
      margin-bottom: 5px;
      font-weight: 600;
      color: #555;
    }
    .form-group input[type="text"],
    .form-group textarea,
    .form-group select {
      width: 100%;
      padding: 10px;
      font-size: 1rem;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
    }
    .form-group textarea { resize: vertical; min-height: 80px; }
    .form-group input[readonly],
    .form-group textarea[readonly] {
      background-color: #e9ecef;
      cursor: not-allowed;
    }
    .button-group {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 20px;
    }
    .button-group button,
    .button-group a {
      padding: 10px 20px;
      font-size: 1rem;
      border-radius: 4px;
      text-decoration: none;
      text-align: center;
      border: none;
    }
    .button-group button {
      background-color: #007bff;
      color: #fff;
      cursor: pointer;
    }
    .button-group button:hover {
      background-color: #0056b3;
    }
    .button-group a {
      background-color: #6c757d;
      color: #fff;
    }
    .button-group a:hover {
      background-color: #5a6268;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Edit Complaint #<?= $id ?></h1>
    <form method="POST">
      <div class="form-group">
        <label>Type</label>
        <input type="text" value="<?= htmlspecialchars($r['complaint_type']) ?>" readonly>
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea readonly><?= htmlspecialchars($r['complaint']) ?></textarea>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status" required>
          <?php 
            $options = ['Pending','In Progress','Solved','Unsolved'];
            foreach($options as $st): 
          ?>
            <option value="<?= $st ?>" <?= $r['status']===$st?'selected':'' ?>>
              <?= $st ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Remarks</label>
        <textarea name="remarks" placeholder="Add any notes…"><?= htmlspecialchars($r['remarks']) ?></textarea>
      </div>
      <div class="button-group">
        <a href="view_complaints.php">Cancel</a>
        <button type="submit">Save Changes</button>
      </div>
    </form>
  </div>
</body>
</html>
