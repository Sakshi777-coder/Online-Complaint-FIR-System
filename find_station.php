<?php
// find_station.php
session_start();

// 1) Connect
$conn = new mysqli("localhost","root","","user_registration");
if($conn->connect_error) {
  die("DB Error: ".$conn->connect_error);
}

// 2) Build filters
$conds = [];
$types = "";
$params = [];

if(!empty($_GET['s_no'])) {
  $conds[]    = "s_no = ?";
  $types     .= "i";
  $params[]   = (int)$_GET['s_no'];
}
if(!empty($_GET['district_name'])) {
  $conds[]    = "district_name LIKE ?";
  $types     .= "s";
  $params[]   = "%".$_GET['district_name']."%";
}
if(!empty($_GET['police_station_name'])) {
  $conds[]    = "police_station_name LIKE ?";
  $types     .= "s";
  $params[]   = "%".$_GET['police_station_name']."%";
}
if(!empty($_GET['code'])) {
  $conds[]    = "code = ?";
  $types     .= "s";
  $params[]   = $_GET['code'];
}

// 3) Pagination setup
$page     = max(1, intval($_GET['page'] ?? 1));
$perPage  = 10;
$offset   = ($page - 1) * $perPage;

// 4) Count total matching
$countSql = "SELECT COUNT(*) FROM police_station_list"
          . ($conds ? " WHERE ".implode(" AND ", $conds) : "");
$countStmt = $conn->prepare($countSql);
if($countStmt && $params) {
  $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$countStmt->bind_result($totalRows);
$countStmt->fetch();
$countStmt->close();

$totalPages = $totalRows ? ceil($totalRows / $perPage) : 1;

// 5) Fetch page
$sql = "SELECT id, s_no, district_name, police_station_name, code
        FROM police_station_list"
     . ($conds ? " WHERE ".implode(" AND ", $conds) : "")
     . " ORDER BY district_name, police_station_name
        LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);

// merge filter params + pagination
$allTypes  = $types . "ii";
$allParams = array_merge($params, [$perPage, $offset]);
if($stmt) {
  $stmt->bind_param($allTypes, ...$allParams);
}
$stmt->execute();
$res = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Find Police Stations</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="#">MyApp</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="find_station.php">Find Police Stations</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <h2 class="card-title mb-3">Find Police Stations</h2>
      <form method="GET" class="row g-2 mb-4">
        <div class="col-md-2">
          <input type="number" name="s_no" class="form-control" placeholder="S. No."
                 value="<?=htmlspecialchars($_GET['s_no']??'')?>">
        </div>
        <div class="col-md-3">
          <input type="text" name="district_name" class="form-control" placeholder="District"
                 value="<?=htmlspecialchars($_GET['district_name']??'')?>">
        </div>
        <div class="col-md-4">
          <input type="text" name="police_station_name" class="form-control" placeholder="Station Name"
                 value="<?=htmlspecialchars($_GET['police_station_name']??'')?>">
        </div>
        <div class="col-md-2">
          <input type="text" name="code" class="form-control" placeholder="Code"
                 value="<?=htmlspecialchars($_GET['code']??'')?>">
        </div>
        <div class="col-md-1 d-grid">
          <button type="submit" class="btn btn-primary">Search</button>
        </div>
        <div class="col-md-1 d-grid">
          <button type="button" class="btn btn-secondary"
                  onclick="location.href='find_station.php'">Reset</button>
        </div>
      </form>

      <?php if($res->num_rows): ?>
      <div class="table-responsive">
        <table class="table table-bordered">
          <thead class="table-dark">
            <tr>
              <th>#</th>
              <th>S. No.</th>
              <th>District</th>
              <th>Station Name</th>
              <th>Code</th>
            </tr>
          </thead>
          <tbody>
          <?php $i = $offset + 1; while($row = $res->fetch_assoc()): ?>
            <tr>
              <td><?= $i++ ?></td>
              <td><?=htmlspecialchars($row['s_no'])?></td>
              <td><?=htmlspecialchars($row['district_name'])?></td>
              <td><?=htmlspecialchars($row['police_station_name'])?></td>
              <td><?=htmlspecialchars($row['code'])?></td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>

      <!-- pagination -->
      <?php if($totalPages > 1): ?>
      <nav>
        <ul class="pagination justify-content-center">
          <li class="page-item <?=($page<=1?'disabled':'')?>">
            <a class="page-link" href="?<?=http_build_query(array_merge($_GET,['page'=>1]))?>">« First</a>
          </li>
          <li class="page-item <?=($page<=1?'disabled':'')?>">
            <a class="page-link"
               href="?<?=http_build_query(array_merge($_GET,['page'=>$page-1]))?>">‹ Prev</a>
          </li>
          <li class="page-item disabled">
            <span class="page-link">Page <?=$page?> of <?=$totalPages?></span>
          </li>
          <li class="page-item <?=($page>=$totalPages?'disabled':'')?>">
            <a class="page-link"
               href="?<?=http_build_query(array_merge($_GET,['page'=>$page+1]))?>">Next ›</a>
          </li>
          <li class="page-item <?=($page>=$totalPages?'disabled':'')?>">
            <a class="page-link"
               href="?<?=http_build_query(array_merge($_GET,['page'=>$totalPages]))?>">Last »</a>
          </li>
        </ul>
      </nav>
      <?php endif; ?>

      <?php else: ?>
        <p class="text-center">No stations found.</p>
      <?php endif; ?>

    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
