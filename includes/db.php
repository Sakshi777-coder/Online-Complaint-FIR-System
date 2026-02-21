<?php
$host = "localhost";
$username = "root";
$password = "";  // Use your actual password if any
$dbname = "user_registration"; // ✅ This must match your phpMyAdmin DB

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
