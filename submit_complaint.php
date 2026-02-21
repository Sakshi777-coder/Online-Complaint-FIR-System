<?php
session_start();
header('Content-Type: application/json');

// 🔒 Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized. Please login first."]);
    exit();
}

$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "user_registration";

// 🔌 Connect to the database
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed."]);
    exit();
}

// ✅ Process only POST requests
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id        = $_SESSION['user_id'];
    $complaint_type = $_POST['complaint_type'] ?? '';
    $complaint      = $_POST['complaint'] ?? '';
    $gender         = $_POST['gender'] ?? '';

    // ✅ Basic validation
    if (empty($complaint_type) || empty($complaint) || empty($gender)) {
        echo json_encode(["status" => "error", "message" => "All required fields must be filled."]);
        exit();
    }

    // 📝 Insert into complaints (without station_id)
    $stmt = $conn->prepare(
      "INSERT INTO complaints (user_id, complaint_type, complaint, gender) 
       VALUES (?, ?, ?, ?)"
    );
    if ($stmt) {
        $stmt->bind_param("isss", $user_id, $complaint_type, $complaint, $gender);
        if ($stmt->execute()) {
            // 🔔 Insert a notification for this user
            $nid = $conn->prepare(
              "INSERT INTO notifications (user_id, message) 
               VALUES (?, ?)"
            );
            if ($nid) {
                $msg = "You submitted a new complaint ({$complaint_type})";
                $nid->bind_param("is", $user_id, $msg);
                $nid->execute();
                $nid->close();
            }

            echo json_encode(["status" => "success", "message" => "Complaint submitted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Execution failed: " . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(["status" => "error", "message" => "Statement preparation failed."]);
    }

    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>
