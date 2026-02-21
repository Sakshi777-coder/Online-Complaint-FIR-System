<?php
session_start();
if (!isset($_SESSION['police_id'])) header("Location: police_login.php");
?>
<form method="POST" action="add_case_record_process.php" enctype="multipart/form-data">
    <input type="text" name="case_number" placeholder="Case Number" required>
    <input type="text" name="fir_number" placeholder="FIR Number">
    <input type="text" name="case_title" placeholder="Case Title" required>
    <input type="text" name="complainant_name" placeholder="Complainant Name" required>
    <textarea name="accused_names" placeholder="Accused Names"></textarea>
    <input type="text" name="investigating_officer" placeholder="Investigating Officer" required>
    <select name="case_status">
        <option value="Pending">Pending</option>
        <option value="Under Investigation">Under Investigation</option>
        <option value="Closed">Closed</option>
    </select>
    <textarea name="case_description" placeholder="Case Description"></textarea>
    <input type="date" name="date_filed" required>
    <input type="date" name="date_closed">
    <input type="file" name="document">
    <button type="submit">Save Case</button>
</form>
