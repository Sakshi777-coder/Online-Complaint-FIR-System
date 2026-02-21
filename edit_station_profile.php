<?php
session_start();

// Check login session
if (!isset($_SESSION['station_id'])) {
    header("Location: station_login.php?redirected=1");
    exit();
}

include 'includes/db.php'; // Fix the path if your file is in myproject/

$station_id = $_SESSION['station_id'];

// Update profile
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $headofstaff = $_POST['headofstaff'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $sql = "UPDATE police_stations SET name=?, headofstaff=?, email=?, address=? WHERE station_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $name, $headofstaff, $email, $address, $station_id);
    $stmt->execute();

    $success = true;
}

// Fetch profile
$sql = "SELECT * FROM police_stations WHERE station_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $station_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Station Profile</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f2f2f2;
        }
        .container {
            max-width: 600px;
            background: white;
            padding: 30px;
            margin: 50px auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #003366;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-top: 5px;
        }
        textarea {
            resize: vertical;
        }
        button {
            margin-top: 20px;
            background-color: #003366;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #00509e;
        }
        .success {
            text-align: center;
            color: green;
            margin-bottom: 10px;
        }
        .back-link {
            margin-top: 15px;
            text-align: center;
        }
        .back-link a {
            text-decoration: none;
            color: #003366;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Station Profile</h2>

        <?php if (isset($success) && $success): ?>
            <div class="success">Profile updated successfully.</div>
        <?php endif; ?>

        <form method="POST">
            <label>Station Name:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>

            <label>Head of Staff:</label>
            <input type="text" name="headofstaff" value="<?= htmlspecialchars($row['headofstaff']) ?>" required>

            <label>Email Address:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" required>

            <label>Address:</label>
            <textarea name="address" rows="4" required><?= htmlspecialchars($row['address']) ?></textarea>

            <button type="submit">Update Profile</button>
        </form>

        <div class="back-link">
            <a href="policedashboard.html">← Back to Dashboard</a>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>
