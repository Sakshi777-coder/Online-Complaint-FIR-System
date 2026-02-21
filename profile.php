<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "user_registration");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$user_sql  = "SELECT name, email FROM users WHERE user_id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result()->fetch_assoc();

// Complaints
$complaint_sql = "SELECT * FROM complaints WHERE user_id = ? ORDER BY created_at DESC";
$c_stmt        = $conn->prepare($complaint_sql);
$c_stmt->bind_param("i", $user_id);
$c_stmt->execute();
$complaints    = $c_stmt->get_result();

// FIRs
$fir_sql = "SELECT * FROM firs WHERE user_id = ? ORDER BY created_at DESC";
$f_stmt  = $conn->prepare($fir_sql);
$f_stmt->bind_param("i", $user_id);
$f_stmt->execute();
$firs    = $f_stmt->get_result();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f0f2f5;
      font-family: 'Segoe UI', sans-serif;
    }
    .profile-card {
      max-width: 800px;
      margin: 40px auto 20px;
    }
    .section {
      margin-top: 2rem;
    }
    .table thead {
      background-color: #0d6efd;
      color: #fff;
    }
    .table-hover tbody tr:hover {
      background-color: #f1f1f1;
    }
  </style>
</head>
<body>

<div class="container">
  <!-- PROFILE CARD -->
  <div class="card profile-card shadow-sm">
    <div class="card-body d-flex justify-content-between align-items-center">
      <div>
        <h2 class="card-title mb-1">Welcome, <?= htmlspecialchars($user_result['name']) ?></h2>
        <p class="card-text text-muted mb-0"><?= htmlspecialchars($user_result['email']) ?></p>
      </div>
      <div>
        <a href="edit_user_profile.php" class="btn btn-outline-primary">Edit Profile</a>
      </div>
    </div>
  </div>

  <!-- COMPLAINTS SECTION -->
  <div class="section">
    <h3>My Complaints</h3>
    <?php if ($complaints->num_rows): ?>
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>Type</th>
              <th>Description</th>
              <th>Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $complaints->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['complaint_type']) ?></td>
              <td><?= htmlspecialchars($row['complaint']) ?></td>
              <td><?= htmlspecialchars($row['created_at']) ?></td>
              <td>
                <span class="badge 
                  <?= $row['status']==='Solved' ? 'bg-success'
                     : ($row['status']==='In Progress' ? 'bg-warning'
                     : ($row['status']==='Unsolved' ? 'bg-danger'
                     : 'bg-secondary')) ?>">
                  <?= htmlspecialchars($row['status'] ?? 'Pending') ?>
                </span>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-muted">You haven’t filed any complaints yet.</p>
    <?php endif; ?>
  </div>

  <!-- FIRS SECTION -->
  <div class="section">
    <h3>My FIRs</h3>
    <?php if ($firs->num_rows): ?>
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>FIR Number</th>
              <th>Incident Description</th>
              <th>Date</th>
              <th>Status</th>
              <th>Image</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $firs->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['fir_number']) ?></td>
              <td><?= htmlspecialchars($row['incident_description']) ?></td>
              <td><?= htmlspecialchars($row['created_at']) ?></td>
              <td>
                <span class="badge 
                  <?= $row['status']==='Solved' ? 'bg-success'
                     : ($row['status']==='Pending' ? 'bg-secondary' 
                     : 'bg-warning') ?>">
                  <?= htmlspecialchars($row['status'] ?? 'Pending') ?>
                </span>
              </td>
              <td>
                <?php if (!empty($row['image'])): ?>
                  <a href="<?= htmlspecialchars($row['image']) ?>" target="_blank" class="btn btn-sm btn-outline-info">View</a>
                <?php else: ?>
                  <span class="text-muted">—</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-muted">You haven’t filed any FIRs yet.</p>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
