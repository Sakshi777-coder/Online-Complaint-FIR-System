<?php
// edit_fir.php
session_start();

// 1) Only allow police stations in
// new — use the same session key your login sets
if (!isset($_SESSION['police_id'])) {
  header("Location: policelogin.php");
  exit();
}


$conn = new mysqli("localhost","root","","user_registration");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2) Get FIR id, bail out if missing
$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header("Location: manage_fir.php");
    exit();
}

// 3) If form submitted, update only status & remarks
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $status  = $_POST['status'];
    $remarks = $_POST['remarks'];
    $stmt = $conn->prepare("UPDATE firs SET status = ?, remarks = ? WHERE id = ?");
    $stmt->bind_param("ssi", $status, $remarks, $id);
    $stmt->execute();
    header("Location: manage_fir.php");
    exit();
}

// 4) Otherwise, load the FIR
$stmt = $conn->prepare("
    SELECT f.*, u.name AS complainant
      FROM firs f
      JOIN users u ON u.user_id = f.user_id
     WHERE f.id = ?
");
$stmt->bind_param("i",$id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();
if (!$r) {
    die("FIR not found.");
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit FIR #<?= htmlspecialchars($r['fir_number']) ?></title>
  <link rel="stylesheet" href="styleproject.css">
  <style>
    body { background:#f8f9fa; font-family:Arial,sans-serif }
    .container { max-width:700px; margin:40px auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
    label { display:block; margin-top:15px; font-weight:600; }
    input[readonly], textarea[readonly] { background:#eee; }
    select, textarea, input { width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:4px; }
    button, .btn-cancel { margin-top:20px; padding:10px 20px; border:none; border-radius:4px; cursor:pointer; }
    button { background:#007bff; color:#fff; }
    .btn-cancel { background:#6c757d; color:#fff; text-decoration:none; display:inline-block; margin-left:10px; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Edit FIR</h1>
    <form method="POST">
      <label>FIR Number</label>
      <input type="text" value="<?= htmlspecialchars($r['fir_number']) ?>" readonly>

      <label>Complainant</label>
      <input type="text" value="<?= htmlspecialchars($r['complainant']) ?>" readonly>

      <label>Incident On</label>
      <input type="text" value="<?= htmlspecialchars($r['incident_date'] . ' @ ' . $r['incident_time']) ?>" readonly>

      <label>Location</label>
      <textarea readonly><?= htmlspecialchars($r['incident_location']) ?></textarea>

      <label>Description</label>
      <textarea readonly><?= htmlspecialchars($r['incident_description']) ?></textarea>

      <label>Status</label>
      <select name="status" required>
        <?php
          foreach (['Pending','In Progress','Solved','Unsolved'] as $st) {
            $sel = ($r['status']==$st ? ' selected' : '');
            echo "<option value=\"$st\"$sel>$st</option>";
          }
        ?>
      </select>

      <label>Remarks</label>
      <textarea name="remarks"><?= htmlspecialchars($r['remarks']) ?></textarea>

      <button type="submit">Save Changes</button>
      <a class="btn-cancel" href="manage_fir.php">Cancel</a>
    </form>
  </div>
</body>
</html>
