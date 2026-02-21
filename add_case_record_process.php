<?php
session_start();
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("INSERT INTO case_records (police_station_id, case_number, fir_number, case_title, complainant_name, accused_names, investigating_officer, case_status, case_description, date_filed, date_closed, document_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $station_id = $_SESSION['police_id'];
    $docPath = '';
    if ($_FILES['document']['name']) {
        $docPath = "uploads/" . basename($_FILES['document']['name']);
        move_uploaded_file($_FILES['document']['tmp_name'], $docPath);
    }

    $stmt->bind_param("issssssssssss",
        $station_id,
        $_POST['case_number'],
        $_POST['fir_number'],
        $_POST['case_title'],
        $_POST['complainant_name'],
        $_POST['accused_names'],
        $_POST['investigating_officer'],
        $_POST['case_status'],
        $_POST['case_description'],
        $_POST['date_filed'],
        $_POST['date_closed'],
        $docPath
    );

    $stmt->execute();
    header("Location: case_records_list.php?success=1");
    exit();
}
?>
