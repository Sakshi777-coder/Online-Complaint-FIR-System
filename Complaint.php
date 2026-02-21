<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Form</title>
    <link rel="stylesheet" href="complaintstyle.css">
</head>
<body>
    <div class="container">
        <h2>Complaint Registration</h2>

        <form id="complaintForm" class="complaint-form" method="POST">

            <label for="name">Your Name:</label>
            <input type="text" id="name" name="name" required placeholder="Enter your full name">

            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" required placeholder="Enter your email address">

            <label for="phone">Phone Number:</label>
            <input type="text" id="phone" name="phone" placeholder="Enter your phone number">

            <label for="complaint_type">Complaint Type:</label>
            <select id="complaint_type" name="complaint_type" required>
                <option value="">Select Complaint Type</option>
                <option value="theft">Theft</option>
                <option value="harassment">Harassment</option>
                <option value="lost_item">Lost Item</option>
                <option value="violence">Violence</option>
                <option value="other">Other</option>
            </select>

            <label for="complaint">Complaint Details:</label>
            <textarea id="complaint" name="complaint" rows="4" required placeholder="Describe your complaint here"></textarea>

            <!-- Gender Selection -->
            <label for="gender">Gender:</label>
            <div class="gender-options">
                <label>
                    <input type="radio" id="male" name="gender" value="male"> Male
                </label>
                <label>
                    <input type="radio" id="female" name="gender" value="female"> Female
                </label>
                <label>
                    <input type="radio" id="other" name="gender" value="other"> Other
                </label>
            </div>

            <button type="submit">Submit Complaint</button>
        </form>
    </div>

    <script>
        document.getElementById("complaintForm").addEventListener("submit", function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch("submit_complaint.php", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    alert(data.message);
                    window.location.href = "dashboard.php";
                } else {
                    alert(data.message);
                    if (data.message.includes("Unauthorized")) {
                        window.location.href = "login.php?redirected=1";
                    }
                }
            })
            .catch(err => {
                alert("Something went wrong.");
                console.error(err);
            });
        });
    </script>
</body>
</html>
