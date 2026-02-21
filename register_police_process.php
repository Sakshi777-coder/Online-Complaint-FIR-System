<?php
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $headofstaff = $_POST['headofstaff'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password !== $confirm) {
        echo "<script>alert('Error: Passwords do not match.'); window.location.href='register_police.php';</script>";
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO police_stations (name, headofstaff, email, address, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $headofstaff, $email, $address, $hashedPassword);

    if ($stmt->execute()) {
        // ✅ redirect after success
        echo "<script>alert('Police Station Registered Successfully!'); window.location.href='policelogin.php';</script>";
        exit;
    } else {
        // ✅ show error using JS safely
        echo "<script>alert('Failed to register: " . addslashes($stmt->error) . "'); window.location.href='register_police.php';</script>";
        exit;
    }

    $stmt->close();
}
?>
