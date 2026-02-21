<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) {
  echo json_encode([]);
  exit;
}
$conn = new mysqli("localhost","root","","user_registration");
if ($conn->connect_error) {
  echo json_encode([]);
  exit;
}
$stmt = $conn->prepare("
  SELECT message, created_at 
    FROM notifications
   WHERE user_id = ?
   ORDER BY created_at DESC
   LIMIT 5
");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();

$out = [];
while ($row = $res->fetch_assoc()) {
  $out[] = $row['message'] . ' &middot; ' 
         . date('H:i, M j', strtotime($row['created_at']));
}
echo json_encode($out);
