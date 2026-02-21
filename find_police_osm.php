<?php
$conn = new mysqli("localhost", "root", "", "user_registration"); // ✅ Replace with your DB name

$lat = $_POST['latitude'];
$lng = $_POST['longitude'];
$radius = 5; // km

$sql = "
    SELECT station_name, address,
    (6371 * acos(
      cos(radians(?)) * cos(radians(latitude)) *
      cos(radians(longitude) - radians(?)) +
      sin(radians(?)) * sin(radians(latitude))
    )) AS distance
    FROM police_stationsloc
    WHERE is_registered = 1
    HAVING distance < ?
    ORDER BY distance ASC
    LIMIT 5
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("dddd", $lat, $lng, $lat, $radius);
$stmt->execute();
$result = $stmt->get_result();

echo "<h2>Nearby Registered Police Stations</h2>";
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<p><strong>{$row['station_name']}</strong><br>{$row['address']}<br>Distance: " . round($row['distance'], 2) . " km</p><hr>";
    }
} else {
    echo "No registered police stations found within $radius km.";
}
?>
