<?php
session_start();
// (no login guard if it’s public)
$db = new mysqli('localhost','root','','user_registration');
if($db->connect_error) die("DB error");

// build filters
$conds = []; $types = ''; $vals = [];
if(!empty($_GET['s_no'])) {
  $conds[] = "s_no = ?";
  $types .= 'i';
  $vals[]  = (int)$_GET['s_no'];
}
if(!empty($_GET['code'])) {
  $conds[] = "code = ?";
  $types .= 's';
  $vals[]  = $_GET['code'];
}
if(!empty($_GET['district'])) {
  $conds[] = "district LIKE ?";
  $types .= 's';
  $vals[]  = '%'.$_GET['district'].'%';
}
if(!empty($_GET['station'])) {
  $conds[] = "station LIKE ?";
  $types .= 's';
  $vals[]  = '%'.$_GET['station'].'%';
}

$sql = "SELECT * FROM police_stations";
if($conds) {
  $sql .= " WHERE " . implode(' AND ', $conds);
}
$sql .= " ORDER BY s_no";

$stmt = $db->prepare($sql);
if($stmt && $vals) $stmt->bind_param($types, ...$vals);
$stmt->execute();
$res = $stmt->get_result();
?>
<!DOCTYPE html>
<html><head>
  <meta charset="utf-8">
  <title>Find Police Stations</title>
  <style>
    body{font-family:Arial;background:#f1f1f1;padding:20px;}
    .filter,table{width:100%;max-width:1000px;margin:auto;}
    .filter input, .filter button{padding:8px;margin:4px;}
    table{border-collapse:collapse;margin-top:10px;}
    th,td{border:1px solid #ccc;padding:8px;}
    th{background:#003366;color:#fff;}
  </style>
</head><body>
  <h2 style="text-align:center;">Search Police Stations</h2>
  <form method="GET" class="filter">
    <input type="number" name="s_no"    placeholder="S.No."    value="<?=htmlspecialchars($_GET['s_no']??'')?>">
    <input type="text"   name="code"    placeholder="Code"    value="<?=htmlspecialchars($_GET['code']??'')?>">
    <input type="text"   name="district"placeholder="District"value="<?=htmlspecialchars($_GET['district']??'')?>">
    <input type="text"   name="station" placeholder="Station" value="<?=htmlspecialchars($_GET['station']??'')?>">
    <button type="submit">Search</button>
    <button type="button" onclick="window.location='findpolice.php'">Reset</button>
  </form>
  <?php if($res->num_rows): ?>
  <table>
    <tr><th>S.No.</th><th>District</th><th>Station</th><th>Code</th></tr>
    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
      <td><?=$r['s_no']?></td>
      <td><?=htmlspecialchars($r['district'])?></td>
      <td><?=htmlspecialchars($r['station'])?></td>
      <td><?=htmlspecialchars($r['code'])?></td>
    </tr>
    <?php endwhile; ?>
  </table>
  <?php else: ?>
    <p style="text-align:center;">No stations found.</p>
  <?php endif; ?>
</body></html>
<?php
$stmt->close();
$db->close();
?>
