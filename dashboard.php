
<?php
session_start();

// ─── Fetch latest 5 feedbacks ───
$sliderFeedback = [];
$conn_fb = new mysqli("localhost","root","","user_registration");
if (!$conn_fb->connect_error) {
    $rs = $conn_fb->query("
      SELECT u.name, f.message 
        FROM feedback f
        JOIN users u ON f.user_id = u.user_id
       ORDER BY f.id DESC
       LIMIT 5
    ");
    while ($r = $rs->fetch_assoc()) {
        $sliderFeedback[] = $r;
    }
    $conn_fb->close();
}
?>

<!DOCTYPE html>

<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="styleproject.css">
  <title>User Dashboard</title>
  <style>
    .profile-dropdown {
      position: absolute;
      top: 70px;
      right: 20px;
      background: white;
      border: 1px solid #ccc;
      border-radius: 6px;
      display: none;
      z-index: 9999;
      width: 150px;
    }
    .profile-dropdown a {
      display: block;
      padding: 10px;
      text-decoration: none;
      color: #333;
    }
    .profile-dropdown a:hover {
      background-color: #f0f0f0;
    }
    .profile-icon {
      position: absolute;
      top: 10px;
      right: 20px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
      font-weight: bold;
      color: #333;
    }


/* ─── Feedback Slider Styles (edited) ─── */


.feedback-slider {
  position: relative;
  margin: 40px auto;
  top: unset;
  left: unset;
  transform: none;
  width: 90%;
  max-width: 500px;
  background: rgba(0,51,102,0.85);
  color: #fff;
  padding: 15px 20px;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.3);
  text-align: center;
  z-index: 1;
  font-style: italic;
}

.feedback-slider .slide {
  display: none;
  opacity: 0;
  transition: opacity 0.8s ease;
}
.feedback-slider .slide.active {
  display: block;
  opacity: 1;
}
.feedback-slider .slide p {
  margin: 0 0 8px;
}
.feedback-slider .slide span {
  display: block;
  font-size: 0.9rem;
  font-style: normal;
  font-weight: bold;
  color: #e0e0e0;
}



  </style>
</head>
<body>

<section class="headone">

  

  <nav>
    <div class="nav-link">
      <ul>
        <!--<li><a href="dashboard.php">Home</a></li>-->
        <li><a href="FIR.php">FIR</a></li>
        <li><a href="Complaint.php">Complaint</a></li>
        <li><a href="find_station.php">Find Police Stations</a></li>
        <li><a href="my_complaints.php">My Complaints</a></li>
        <li class="dropdown">
          <a href="#">Notifications</a>
          <div class="dropdown-content" id="notification-box">
            <p>Loading...</p>
          </div>
        </li>
      </ul>
    </div>


<!-- Profile Icon -->
<?php if (isset($_SESSION['user_id'])): ?>
  <div class="profile-icon" onclick="toggleDropdown()">
    <img width="50" height="50" src="https://img.icons8.com/stickers/100/user-male-circle.png" alt="Profile" />
    <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
  </div>
  <div class="profile-dropdown" id="dropdown-menu">
    <a href="profile.php">My Profile</a>
    <a href="dashboard.php?logout=1">Logout</a>
  </div>
<?php else: ?>
  <div class="profile-icon">
    <a href="login.php">Login</a>
  </div>
<?php endif; ?>


  </nav>

   <div class="webcote">
    <h1><b>Online Complaint and FIR Submission</b></h1>
    <p style="font-size: 35px;"><b>WELCOME!</b></p>
     
  </div> 
</section>

<div class="about-section">
  <h2>ABOUT US</h2>
  <p>
    The Crime reporting and Online complaint, FIR Register platform is made to allow Indian citizens to register their complaints or FIRs from anywhere.
    It provides a transparent and efficient mechanism for addressing public concerns.
    Citizens may submit online by specifying details such as name, address, email ID, mobile phone number, ID proof, etc.
  </p>
</div>

<!-- ─── Feedback Slider ─── -->

<?php if (count($sliderFeedback)): ?>
<div class="feedback-slider" id="feedbackSlider">
  <?php foreach ($sliderFeedback as $i => $fb): ?>
    <div class="slide<?= $i===0 ? ' active' : '' ?>">
      <p>"<?= htmlspecialchars($fb['message']) ?>"</p>
      <span>&mdash; <?= htmlspecialchars($fb['name']) ?></span>
    </div>
  <?php endforeach; ?>
</div>


  <?php endif; ?>

<footer class="footer">
  <div class="footer-container">
    <div class="footer-links">
      <a href="#">Help</a>
      <a href="#">Contact Us</a>
      <a href="feedback.php">Feedback</a>
      <a href="#">Disclaimer</a>
    </div>
    <div class="footer-helplines">
      <p><strong>National Helpline Numbers:</strong></p>
      <ul>
        <li>Police: 100</li>
        <li>Women Helpline: 1091</li>
        <li>Child Helpline: 1098</li>
        <li>Cyber Crime: 1930</li>
        <li>Disaster Management: 108</li>
      </ul>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> Online Complaint and FIR System | All rights reserved.</p>
    </div>
  </div>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  function fetchNotifications() {
    $.ajax({
      url: "includes/get_notifications.php",
      method: "GET",
      dataType: "json",
      success: function(data) {
        let html = "";
        if (!data || data.length === 0) {
          html = "<p>No new notifications</p>";
        } else {
          data.forEach(msg => {
            html += "<p>" + msg + "</p>";
          });
        }
        $("#notification-box").html(html);
      },
      error: function(xhr, status, error) {
        console.error("AJAX error:", error);
        $("#notification-box").html("<p>Error loading notifications</p>");
      }
    });
  }
  fetchNotifications();
  setInterval(fetchNotifications, 10000);

  function toggleDropdown() {
    const dropdown = document.getElementById('dropdown-menu');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
  }

  // ─── Feedback slider rotation ───
  ;(function(){
    const slides = document.querySelectorAll('#feedbackSlider .slide');
    if (!slides.length) return;
    let idx = 0;
    setInterval(() => {
      slides[idx].classList.remove('active');
      idx = (idx + 1) % slides.length;
      slides[idx].classList.add('active');
    }, 5000);
  })();
</script>

<?php
if (isset($_GET['logout']) && $_GET['logout'] == 1) {
  session_unset();
  session_destroy();
  echo "<script>window.location.href='dashboard.php';</script>";
  exit();
}
?>

</body>
</html>
