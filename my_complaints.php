<?php
session_start();

if (!isset($_SESSION['user_id'], $_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "user_registration");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$userId = $_SESSION['user_id'];

// Complaints
$complaintsQuery = $conn->prepare("SELECT complaint_type, complaint, created_at, status, remarks FROM complaints WHERE user_id = ?");

$complaintsQuery->bind_param("i", $userId);
$complaintsQuery->execute();
$complaints = $complaintsQuery->get_result();

// FIRs
$firsQuery = $conn->prepare("SELECT id, incident_description, incident_date, incident_time, status, remarks FROM firs WHERE user_id = ?");
$firsQuery->bind_param("i", $userId);
$firsQuery->execute();
$firs = $firsQuery->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Complaints & FIRs</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f4f7fa; color: #333; }
    nav { background: #1f3a93; padding: 10px; position: sticky; top: 0; }
    nav a { color: #fff; padding: 10px; text-decoration: none; }
    nav a:hover { background: #3a539b; }
    .container { max-width: 1000px; margin: 20px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .tabs button { padding: 10px 15px; border: none; cursor: pointer; background: none; }
    .tabs button.active { border-bottom: 2px solid #1f3a93; color: #1f3a93; }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { padding: 10px; border: 1px solid #ddd; }
    th { background: #1f3a93; color: white; }
    .hidden { display: none; }
    .back-btn { padding: 8px 15px; background: #1f3a93; color: #fff; border-radius: 5px; text-decoration: none; }
    .back-btn:hover { background: #3a539b; }
  </style>
</head>
<body>
  <nav>
    <a href="dashboard.php"><i class="fas fa-home"></i> Home</a>
    <a href="FIR.php"><i class="fas fa-file-alt"></i> FIR</a>
    <a href="Complaint.php"><i class="fas fa-edit"></i> Complaint</a>
    <a href="find_station.php"><i class="fas fa-search-location"></i> Find Stations</a>
    <a href="my_complaints.php"><i class="fas fa-folder-open"></i> My Complaints</a>
    <a href="logout.php" style="margin-left:auto;"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </nav>

  <div class="container">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>

    <div class="tabs">
      <button onclick="toggleView('complaints')" class="active" id="btn-complaints">My Complaints</button>
      <button onclick="toggleView('firs')" id="btn-firs">My FIRs</button>
    </div>

    <div id="section-complaints">
      <?php if ($complaints->num_rows > 0): ?>
        <table>
          <tr>
            <th>#</th>
            <th>Type</th>
            <th>Description</th>
            <th>Date</th>
            <th>Status</th>
            <th>Remarks</th>
          </tr>
          <?php $i=1; while($row = $complaints->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($row['complaint_type']) ?></td>
            <td><?= htmlspecialchars($row['complaint']) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td><?= htmlspecialchars($row['remarks']) ?></td>
          </tr>
          <?php endwhile; ?>
        </table>
      <?php else: ?>
        <p>No complaints filed yet.</p>
      <?php endif; ?>
    </div>

    <div id="section-firs" class="hidden">
      <?php if ($firs->num_rows > 0): ?>
        <table>
          <tr>
            <th>#</th>
            <th>FIR Number</th>
            <th>Description</th>
            <th>Date</th>
            <th>Status</th>
          </tr>
          <?php $j=1; while($row = $firs->fetch_assoc()): ?>
          <tr>
            <td><?= $j++ ?></td>
            <td><?= htmlspecialchars('FIR-' . str_pad($row['id'], 4, '0', STR_PAD_LEFT)) ?></td>
<td><?= htmlspecialchars($row['incident_description']) ?></td>
<td><?= htmlspecialchars($row['incident_date'] . ' ' . $row['incident_time']) ?></td>

            <td><?= htmlspecialchars($row['status']) ?></td>
          </tr>
          <?php endwhile; ?>
        </table>
      <?php else: ?>
        <p>No FIRs submitted yet.</p>
      <?php endif; ?>
    </div>

    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
  </div>

  <script>
    function toggleView(section) {
      document.getElementById('section-complaints').classList.toggle('hidden', section !== 'complaints');
      document.getElementById('section-firs').classList.toggle('hidden', section !== 'firs');
      document.getElementById('btn-complaints').classList.toggle('active', section === 'complaints');
      document.getElementById('btn-firs').classList.toggle('active', section === 'firs');
    }
  </script>
</body>
</html>

<?php
$complaintsQuery->close();
$firsQuery->close();
$conn->close();
?>
