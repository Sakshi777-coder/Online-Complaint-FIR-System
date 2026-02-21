<?php
session_start();
if (!isset($_SESSION['police_id'])) {
    header("Location: policelogin.php");
    exit();
}

// ─── Fetch the station name for this police_id ───
$stationName = '';
$conn = new mysqli("localhost","root","","user_registration");
if (!$conn->connect_error) {
    $stmt = $conn->prepare("
      SELECT name 
        FROM police_stations 
       WHERE station_id = ?
    ");
    $stmt->bind_param("i", $_SESSION['police_id']);
    $stmt->execute();
    $stmt->bind_result($stationName);
    $stmt->fetch();
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($stationName); ?> Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: url('policedashdd.jpg') no-repeat center center fixed;
      background-size: cover;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }
    .logout-btn {
      position: absolute;
      top: 20px;
      right: 30px;
      font-size: 22px;
      color: white;
      text-decoration: none;
      background-color: rgba(0,0,0,0.6);
      padding: 10px 14px;
      border-radius: 50%;
      transition: background 0.3s ease;
    }
    .logout-btn:hover {
      background-color: rgba(123, 10, 49, 0.9);
    }
    h1,h2 {
      text-align: center;
      margin-top: 70px;
      color: white;
      text-shadow: 1px 1px 2px black;
    }
    .center-container {
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap: wrap;
      gap: 20px;
      padding: 50px 1%;
      min-height: 100vh;
    }
    .card {
      width: 280px;
      background: rgba(173,216,230,0.85);
      border: 1px solid rgba(255,255,255,0.3);
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
      text-align: center;
      padding: 30px 20px;
      color: #000;
      transition: transform 0.3s ease, background 0.3s ease;
      height: 100%;
    }
    .card:hover {
      transform: scale(1.05);
      background: rgba(173,216,230,1);
    }
    .card h5 {
      margin-bottom: 10px;
      font-weight: bold;
      font-size: 18px;
    }
    .card p {
      font-size: 14px;
      color: #333;
    }
    a.card-link {
      text-decoration: none;
    }
  </style>
</head>
<body>

<?php
  // Logout handler
  if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: policelogin.php");
    exit();
  }
?>

<!-- Logout icon -->
<a href="?logout=1" class="logout-btn" title="Logout">
  <i class="fas fa-sign-out-alt"></i>
</a>

<!-- Dashboard title showing station name -->
<h1> Police Dashboard</h1>
<h2><?php echo htmlspecialchars($stationName); ?> police Station</h2>

<!-- Card Options -->
<div class="center-container">
  <a href="view_complaints.php" class="card-link">
    <div class="card">
      <h5>📋 View Complaints</h5>
      <p>Check and respond to public complaints.</p>
    </div>
  </a>
  <a href="manage_fir.php" class="card-link">
    <div class="card">
      <h5>📑 Manage FIRs</h5>
      <p>View and update FIR records.</p>
    </div>
  </a>
  
  <a href="case_records_list.php" class="card-link">
    <div class="card">
      <h5>📚 Case Records</h5>
      <p>View all existing case files.</p>
    </div>
  </a>
  <a href="edit_police_profile.php" class="card-link">
    <div class="card">
      <h5>👮 Edit Profile</h5>
      <p>Update station details securely.</p>
    </div>
  </a>
</div>

</body>
</html>
