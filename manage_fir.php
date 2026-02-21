<?php
session_start();
// 🔒 Only police stations can view/manage FIRs
// new — use the same session key your login sets
if (!isset($_SESSION['police_id'])) {
  header("Location: policelogin.php");
  exit();
}


// —— Connect to DB —— 
$conn = new mysqli("localhost","root","","user_registration");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// —— Fetch distinct statuses and locations for the dropdowns —— 
$statusOptions = [];
$rs1 = $conn->query("SELECT DISTINCT status FROM firs ORDER BY status");
while ($r = $rs1->fetch_assoc()) {
    $statusOptions[] = $r['status'];
}

$locOptions = [];
$rs2 = $conn->query("SELECT DISTINCT incident_location FROM firs ORDER BY incident_location");
while ($r = $rs2->fetch_assoc()) {
    $locOptions[] = $r['incident_location'];
}

// —— Build filtering conditions —— 
$filters     = [];
$paramTypes  = '';
$paramValues = [];

// Filter by ID?
if (!empty($_GET['id'])) {
    $filters[]     = "id = ?";
    $paramTypes   .= 'i';
    $paramValues[] = intval($_GET['id']);
}

// Filter by FIR Number (partial match)?
if (!empty($_GET['fir_number'])) {
    $filters[]     = "fir_number LIKE ?";
    $paramTypes   .= 's';
    $paramValues[] = '%' . $_GET['fir_number'] . '%';
}

// Status filter
if (!empty($_GET['status'])) {
    $filters[]     = "status = ?";
    $paramTypes   .= 's';
    $paramValues[] = $_GET['status'];
}

// Location filter
if (!empty($_GET['location'])) {
    $filters[]     = "incident_location = ?";
    $paramTypes   .= 's';
    $paramValues[] = $_GET['location'];
}

// Incident date filter
if (!empty($_GET['date'])) {
    $filters[]     = "DATE(incident_date) = ?";
    $paramTypes   .= 's';
    $paramValues[] = $_GET['date'];
}

// —— Compose SQL —— 
$sql = "
    SELECT 
      id,
      fir_number,
      incident_date,
      incident_time,
      incident_location,
      incident_description,
      complainant_name,
      created_at,
      status,
      remarks
    FROM firs
";
if ($filters) {
    $sql .= " WHERE " . implode(" AND ", $filters);
}
$sql .= " ORDER BY created_at DESC";

// —— Prepare & execute —— 
$stmt = $conn->prepare($sql);
if ($stmt && $paramValues) {
    $stmt->bind_param($paramTypes, ...$paramValues);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage FIRs</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body { font-family: Arial, sans-serif; background:#f9f9f9; margin:0; padding:0; }
    .container { max-width:1200px; margin:30px auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
    h2 { text-align:center; color:#003366; margin-top:0; }
    .filters { display:flex; flex-wrap:wrap; gap:10px; margin:20px 0; }
    .filters > * { flex:1; min-width:140px; padding:8px; font-size:1rem; border:1px solid #ccc; border-radius:4px; }
    .filters button { background:#003366; color:#fff; border:none; cursor:pointer; }
    .filters button.reset { background:#6c757d; }
    .filters button:hover { opacity:0.9; }
    table { width:100%; border-collapse:collapse; margin-top:10px; }
    th, td { padding:12px; border:1px solid #ddd; text-align:left; }
    th { background:#003366; color:#fff; }
    tr:nth-child(even) { background:#f9f9f9; }
    .btn-edit { padding:6px 12px; background:#337ab7; color:#fff; text-decoration:none; border-radius:4px; }
    .btn-edit:hover { background:#23527c; }
    .back-btn { text-align:center; margin-top:20px; }
    .back-btn a { display:inline-block; padding:10px 20px; background:#003366; color:#fff; text-decoration:none; border-radius:6px; font-weight:bold; }
    .back-btn a:hover { background:#00509e; }
    @media(max-width:600px){ .filters { flex-direction:column; } }
  </style>
</head>
<body>
  <div class="container">
    <h2>Manage FIRs</h2>

    <!-- 🔍 Filter Form -->
    <form method="GET" class="filters">
      <input 
        type="number" 
        name="id" 
        placeholder="ID" 
        value="<?= htmlspecialchars($_GET['id'] ?? '') ?>">
      <input 
        type="text" 
        name="fir_number" 
        placeholder="FIR Number" 
        value="<?= htmlspecialchars($_GET['fir_number'] ?? '') ?>">

      <select name="status">
        <option value="">-- All Statuses --</option>
        <?php foreach($statusOptions as $st): ?>
          <option value="<?= htmlspecialchars($st)?>"
            <?= (isset($_GET['status'])&&$_GET['status']==$st)?'selected':''?>>
            <?= htmlspecialchars(ucwords($st))?>
          </option>
        <?php endforeach; ?>
      </select>

      <select name="location">
        <option value="">-- All Locations --</option>
        <?php foreach($locOptions as $loc): ?>
          <option value="<?= htmlspecialchars($loc)?>"
            <?= (isset($_GET['location'])&&$_GET['location']==$loc)?'selected':''?>>
            <?= htmlspecialchars($loc)?>
          </option>
        <?php endforeach; ?>
      </select>

      <input type="date" name="date"
        value="<?= htmlspecialchars($_GET['date'] ?? '') ?>">

      <button type="submit">Filter</button>
      <button type="button" class="reset" onclick="window.location='manage_fir.php'">Reset</button>
    </form>

    <?php if ($result->num_rows): ?>
      <table>
        <tr>
          <th>ID</th>
          <th>FIR Number</th>
          <th>Incident Date</th>
          <th>Time</th>
          <th>Location</th>
          <th>Description</th>
          <th>Complainant</th>
          <th>Filed On</th>
          <th>Status</th>
          <th>Remarks</th>
          <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['fir_number']) ?></td>
          <td><?= htmlspecialchars($row['incident_date']) ?></td>
          <td><?= htmlspecialchars($row['incident_time']) ?></td>
          <td><?= htmlspecialchars($row['incident_location']) ?></td>
          <td><?= htmlspecialchars($row['incident_description']) ?></td>
          <td><?= htmlspecialchars($row['complainant_name']) ?></td>
          <td><?= htmlspecialchars($row['created_at']) ?></td>
          <td><?= htmlspecialchars(ucwords($row['status'] ?: 'pending')) ?></td>
          <td><?= nl2br(htmlspecialchars($row['remarks'] ?: '—')) ?></td>
          <td>
            <a class="btn-edit" href="edit_fir.php?id=<?= $row['id'] ?>">Edit</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </table>
    <?php else: ?>
      <p style="text-align:center; color:#666; padding:20px;">No FIRs found.</p>
    <?php endif; ?>

    <div class="back-btn">
      <a href="police_dashboard.php">← Back to Dashboard</a>
    </div>
  </div>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
