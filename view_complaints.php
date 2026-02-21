<?php
session_start();
// 🔒 Only police stations can view/manage complaints

if (!isset($_SESSION['police_id'])) {
  header("Location: policelogin.php?redirected=1");
  exit();
}


// —— Connect to DB —— 
$conn = new mysqli("localhost","root","","user_registration");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// —— Fetch distinct complaint types for the dropdown —— 
$typeOptions = [];
$typeRes = $conn->query("SELECT DISTINCT complaint_type FROM complaints ORDER BY complaint_type");
while ($row = $typeRes->fetch_assoc()) {
    $typeOptions[] = $row['complaint_type'];
}

// —— Build filtering conditions —— 
$filters     = [];
$paramTypes  = '';
$paramValues = [];

// Filter by type?
if (!empty($_GET['type'])) {
    $filters[]     = "complaint_type = ?";
    $paramTypes   .= 's';
    $paramValues[] = $_GET['type'];
}

// Filter by status?
if (!empty($_GET['status'])) {
    $filters[]     = "status = ?";
    $paramTypes   .= 's';
    $paramValues[] = $_GET['status'];
}

// Filter by gender?
if (!empty($_GET['gender'])) {
    $filters[]     = "gender = ?";
    $paramTypes   .= 's';
    $paramValues[] = $_GET['gender'];
}

// Filter by exact date?
if (!empty($_GET['date'])) {
    $filters[]     = "DATE(created_at) = ?";
    $paramTypes   .= 's';
    $paramValues[] = $_GET['date'];
}

// —— Compose SQL —— 
$sql = "
    SELECT
      id,
      complaint_type,
      complaint        AS description,
      gender,
      status,
      remarks,
      created_at       AS date_submitted
    FROM complaints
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
  <title>View Complaints</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body { font-family: Arial, sans-serif; background:#f1f1f1; margin:0; padding:0; }
    .container { max-width:1000px; margin:30px auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
    h2 { text-align:center; color:#003366; margin-top:0; }
    .filters { display:flex; flex-wrap:wrap; gap:10px; margin:20px 0; }
    .filters > * { flex:1; min-width:120px; padding:8px; font-size:1rem; border:1px solid #ccc; border-radius:4px; }
    .filters button { background:#003366; color:#fff; border:none; cursor:pointer; }
    .filters button.reset { background:#6c757d; }
    .filters button:hover { opacity:0.9; }
    table { width:100%; border-collapse:collapse; margin-top:10px; }
    th, td { padding:12px; border:1px solid #ddd; text-align:left; }
    th { background:#003366; color:#fff; }
    tr:nth-child(even) { background:#f9f9f9; }
    a.edit { color:#007bff; text-decoration:none; }
    a.edit:hover { text-decoration:underline; }
    .back { text-align:center; margin-top:20px; }
    .back a { color:#003366; text-decoration:none; font-weight:bold; }
    .back a:hover { text-decoration:underline; }
    @media(max-width:600px){ .filters { flex-direction:column; } }
  </style>
</head>
<body>
  <div class="container">
    <h2>Complaints Assigned to Your Station</h2>

    <!-- 🔍 Filters -->
    <form method="GET" class="filters">
      <select name="type">
        <option value="">-- All Types --</option>
        <?php foreach($typeOptions as $opt): ?>
          <option value="<?= htmlspecialchars($opt) ?>"
            <?= (isset($_GET['type']) && $_GET['type']==$opt) ? 'selected':''?>>
            <?= htmlspecialchars(ucfirst(str_replace('_',' ',$opt)))?>
          </option>
        <?php endforeach; ?>
      </select>

      <select name="status">
        <option value="">-- All Statuses --</option>
        <?php foreach(['Pending','In Progress','Solved','Unsolved'] as $st): ?>
          <option value="<?= $st ?>" <?= (isset($_GET['status'])&&$_GET['status']==$st)?'selected':''?>>
            <?= $st ?>
          </option>
        <?php endforeach; ?>
      </select>

      <select name="gender">
        <option value="">-- All Genders --</option>
        <?php foreach(['male','female','other'] as $g): ?>
          <option value="<?= $g ?>" <?= (isset($_GET['gender'])&&$_GET['gender']==$g)?'selected':''?>>
            <?= ucfirst($g) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <input type="date" name="date" value="<?= htmlspecialchars($_GET['date']??'') ?>">

      <button type="submit">Filter</button>
      <button type="button" class="reset" onclick="window.location='view_complaints.php'">Reset</button>
    </form>

    <?php if ($result->num_rows): ?>
      <table>
        <tr>
          <th>#</th><th>Type</th><th>Description</th><th>Date</th>
          <th>Gender</th><th>Status</th><th>Remarks</th><th>Action</th>
        </tr>
        <?php $i=1; while($r=$result->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($r['complaint_type']) ?></td>
            <td><?= htmlspecialchars($r['description']) ?></td>
            <td><?= htmlspecialchars($r['date_submitted']) ?></td>
            <td><?= ucfirst(htmlspecialchars($r['gender'])) ?></td>
            <td><?= htmlspecialchars($r['status']) ?></td>
            <td><?= nl2br(htmlspecialchars($r['remarks'])) ?></td>
            <td><a class="edit" href="edit_complaint.php?id=<?= $r['id'] ?>">Edit</a></td>
          </tr>
        <?php endwhile; ?>
      </table>
    <?php else: ?>
      <p style="text-align:center; color:#666; padding:20px;">No complaints found.</p>
    <?php endif; ?>

    <div class="back">
      <a href="police_dashboard.php">← Back to Dashboard</a>
    </div>
  </div>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
