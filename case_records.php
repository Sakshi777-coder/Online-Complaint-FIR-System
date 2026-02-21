<?php
session_start();
include '../includes/db.php';

$station_id = $_SESSION['station_id'];

$sql = "SELECT cr.*, f.fir_number 
        FROM case_records cr 
        JOIN firs f ON cr.fir_id = f.fir_id 
        WHERE f.station_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $station_id);
$stmt->execute();
$result = $stmt->get_result();

echo "<h2>Case Records</h2>";
while ($row = $result->fetch_assoc()) {
    echo "<div>";
    echo "<h3>Case related to FIR: {$row['fir_number']}</h3>";
    echo "<p><strong>Officer:</strong> {$row['investigating_officer']}</p>";
    echo "<p>{$row['description']}</p>";
    echo "<p><strong>Status:</strong> {$row['status']}</p>";
    echo "</div><hr>";
}
?>
