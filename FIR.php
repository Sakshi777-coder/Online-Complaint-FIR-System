<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$response = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) connect
    $conn = new mysqli("localhost", "root", "", "user_registration");
    if ($conn->connect_error) {
        $response = ["status"=>"error","message"=>"Database connection failed."];
    } else {
        // 2) pull in POST data (camelCase names match the form below)
        $user_id              = $_SESSION['user_id'];
        $complainant_name     = $_POST['complainantName']     ?? '';
        $complainant_address  = $_POST['complainantAddress']  ?? '';
        $complainant_contact  = $_POST['complainantContact']  ?? '';
        $complainant_email    = $_POST['complainantEmail']    ?? '';
        $incident_date        = $_POST['incidentDate']        ?? '';
        $incident_time        = $_POST['incidentTime']        ?? '';
        $incident_location    = $_POST['incidentLocation']    ?? '';
        $incident_description = $_POST['incidentDescription'] ?? '';
        $accused_name         = $_POST['accusedName']         ?? '';
        $accused_address      = $_POST['accusedAddress']      ?? '';
        $accused_contact      = $_POST['accusedContact']      ?? '';
        $fir_number           = uniqid("FIR-");
        $image_path           = "";

        // 3) handle file upload
        if (!empty($_FILES['firImage']['tmp_name']) && $_FILES['firImage']['error'] === UPLOAD_ERR_OK) {
            $dir = "uploads/";
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $fn     = basename($_FILES['firImage']['name']);
            $target = $dir . uniqid() . "_" . $fn;
            if (move_uploaded_file($_FILES['firImage']['tmp_name'], $target)) {
                $image_path = $target;
            } else {
                $response = ["status"=>"error","message"=>"Image upload failed."];
            }
        }

        // 4) only if no earlier error
        if (empty($response)) {
            // exactly 14 columns, 14 placeholders
            $sql = "INSERT INTO firs (
                        user_id,
                        complainant_name, complainant_address, complainant_contact, complainant_email,
                        incident_date, incident_time, incident_location, incident_description,
                        accused_name, accused_address, accused_contact,
                        fir_number, image
                    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                $response = ["status"=>"error","message"=>"Prepare failed: ".$conn->error];
            } else {
                // 1 i + 13 s = 14 types
                $stmt->bind_param(
                    "isssssssssssss",
                    $user_id,
                    $complainant_name,
                    $complainant_address,
                    $complainant_contact,
                    $complainant_email,
                    $incident_date,
                    $incident_time,
                    $incident_location,
                    $incident_description,
                    $accused_name,
                    $accused_address,
                    $accused_contact,
                    $fir_number,
                    $image_path
                );
                if ($stmt->execute()) {
                    // 🔔 Log a notification for this FIR
                    $note = $conn->prepare("
                        INSERT INTO notifications (user_id, message)
                        VALUES (?, ?)
                    ");
                    if ($note) {
                        $msg = "You submitted a new FIR ({$fir_number})";
                        $note->bind_param("is", $user_id, $msg);
                        $note->execute();
                        $note->close();
                    }
                    // end notification

                    $response = ["status"=>"success","message"=>"FIR submitted successfully!"];
                } else {
                    $response = ["status"=>"error","message"=>"Database error: ".$stmt->error];
                }
                $stmt->close();
            }
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FIR Registration</title>
  <link rel="stylesheet" href="Firstyle.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <div class="container">
    <h1>FIR Registration</h1>
    <form method="POST" enctype="multipart/form-data">
      <fieldset>
        <legend>Complainant Details</legend>
        <label>Name:</label>
        <input type="text" name="complainantName" required>
        <label>Address:</label>
        <input type="text" name="complainantAddress" required>
        <label>Contact:</label>
        <input type="tel" name="complainantContact" pattern="\d{10}" required>
        <label>Email:</label>
        <input type="email" name="complainantEmail" required>
      </fieldset>

      <fieldset>
        <legend>Incident Details</legend>
        <label>Date:</label>
        <input type="date" name="incidentDate" required>
        <label>Time:</label>
        <input type="time" name="incidentTime" required>
        <label>Location:</label>
        <input type="text" name="incidentLocation" required>
        <label>Description:</label>
        <textarea name="incidentDescription" rows="4" required></textarea>
      </fieldset>

      <fieldset>
        <legend>Accused Details (Optional)</legend>
        <label>Name:</label>
        <input type="text" name="accusedName">
        <label>Address:</label>
        <input type="text" name="accusedAddress">
        <label>Contact:</label>
        <input type="tel" name="accusedContact" pattern="\d{10}">
      </fieldset>

      <fieldset>
        <legend>Other Info</legend>
        <label>Upload Image (optional):</label>
        <input type="file" name="firImage" accept="image/*">
        <label>FIR Number:</label>
        <input type="text" value="Auto-generated" readonly>
      </fieldset>

      <button type="submit">Submit FIR</button>
    </form>
  </div>

  <?php if (!empty($response)): ?>
  <script>
    Swal.fire({
      title:   '<?= $response['status']==='success'? 'Success':'Error' ?>',
      text:    '<?= addslashes($response['message']) ?>',
      icon:    '<?= $response['status'] ?>',
      timer:   <?= $response['status']==='success'? 1500:2500 ?>,
      showConfirmButton: false
    }).then(() => {
      <?php if ($response['status']==='success'): ?>
        window.location.href = 'dashboard.php';
      <?php endif; ?>
    });
  </script>
  <?php endif; ?>
</body>
</html>
