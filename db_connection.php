<?php
$servername = "localhost";
$username = "root";         // default in XAMPP
$password = "";             // default is empty
$database = "db.php"; // ✅ replace with your actual DB name

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
