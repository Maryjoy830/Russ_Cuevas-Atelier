<?php 
	session_start();
	$logged_fname = $_SESSION['fullname'] ?? null;
	$logged_email = $_SESSION['email'] ?? null;

  if (isset($_GET['logOut'])) {
    session_destroy();
    echo "<script>
        alert('You have logged out successfully.');
        window.location.href = 'RC.php';
    </script>";
    exit();
}

include 'config.php'; 

$profileImage = "img/user.png";

// if (!empty($logged_email)) {
//     $stmt = $conn->prepare("SELECT profile_image FROM users WHERE email = ?");
//     $stmt->bind_param("s", $logged_email);
//     $stmt->execute();
//     $stmt->bind_result($user_profile_image);
//     $stmt->fetch();
//     $stmt->close();
    
//     if (!empty($user_profile_image) && file_exists($user_profile_image)) {
//         $profileImage = $user_profile_image;
//     }
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Couture Shop Appointment</title>
  <link rel="stylesheet" href="style2.css">

  <style>

  .custom-footer {
    background: #fff8f5; /* subtle off-white background */
    border-top: 1px solid #ccc;
    padding: 40px 10%;
    font-family: 'Playfair Display', serif;
    color: #4c4c4c;
}

.footer-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: flex-start;
    gap: 40px;
    margin-bottom: 30px;
}

.footer-box {
    flex: 1;
    min-width: 250px;
}

.image-box img {
    width: 100%;
    max-width: 250px;
    border: 1px solid #ccc;
    border-radius: 8px;
}

.info-box .logo {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    margin-bottom: 10px;
}

.logo-text {
    font-size: 32px;
    font-weight: bold;
    letter-spacing: 1px;
    color: #333;
}

.logo-subtext {
    font-size: 16px;
    margin-top: -5px;
    color: #777;
}

.info-box p {
    margin: 8px 0;
    font-size: 14px;
    line-height: 1.6;
}

.note {
    font-style: italic;
    color: #666;
}

.social-icons {
    margin-top: 20px;
    display: flex;
    gap: 15px;
}

.social-icons a img {
    width: 28px;
    height: 28px;
    transition: transform 0.3s ease;
}

.social-icons a img:hover {
    transform: scale(1.1);
}

.links-box {
    display: flex;
    flex-direction: column;
    gap: 10px;
    font-size: 14px;
}

.links-box a {
    color: #666;
    text-decoration: none;
    transition: color 0.3s ease, border-bottom 0.3s ease;
    border-bottom: 1px solid transparent;
    padding-bottom: 2px;
}

.links-box a:hover {
    color: #000;
    border-bottom: 1px solid #000;
}
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --primary-color: #2a2a36;
      --secondary-color: #37383c;
      --background-color: #f7f7f7;
      --text-color: #000;
      --white-color: #fff;
    }

    body {
      font-family: "PT Serif", serif;
      background-color: #fdfcfa;
      color: #333;
      min-height: 100vh;
      padding-top: 100px;
    }

    .main-container {
      display: flex;
      gap: 40px;
      margin-top: 100px;
      justify-content: center;
      align-items: flex-start;
      padding: 60px 40px 40px;
      flex-wrap: nowrap;
      max-width: 1200px;
      margin: 0 auto;
    }

    .appointment-container,
    .rules-container {
      width: 50%;
      border-radius: 16px;
      padding: 40px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    .appointment-container {
      background: #fff;
      text-align: center;
    }

    .appointment-container h2 {
      font-size: 28px;
      margin-bottom: 30px;
      color: #000;
      font-weight: 600;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    label {
      text-align: left;
      font-size: 18px;
      color: #000;
      margin-bottom: 4px;
    }

    input[type="text"],
    input[type="email"],
    input[type="date"],
    select,
    textarea {
      padding: 12px 14px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 18px;
      background-color: #fafafa;
      transition: border-color 0.3s, box-shadow 0.3s;
      font-family: "PT Serif", serif;
    }

    input:focus,
    textarea:focus,
    select:focus {
      border-color: #d29c7c;
      outline: none;
      box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.2);
    }

    textarea {
      resize: vertical;
    }

    button[type="submit"],
    #btnCancel {
      width: 100%;
      padding: 15px;
      font-family: "PT Serif", serif;
      background-color: var(--primary-color);
      color: var(--white-color);
      border: none;
      border-radius: 6px;
      font-size: 18px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      text-align: center;
      text-decoration: none;
      display: inline-block;
    }

    button[type="submit"]:hover,
    #btnCancel:hover {
      background-color: var(--secondary-color);
    }

    .rules-container {
      background: #000;
      color: #fff;
    }

    .rules-container h3 {
      font-size: 22px;
      margin-bottom: 20px;
      border-bottom: 2px solid #fff;
      padding-bottom: 10px;
      font-weight: 600;
    }

    .rules-container ul {
      list-style-type: disc;
      padding-left: 20px;
      font-size: 18px;
      line-height: 1.8;
    }

    .rules-container li {
      margin-bottom: 10px;
    }

    @media (max-width: 900px) {
      .main-container {
        flex-direction: column;
        align-items: stretch;
      }

      .appointment-container,
      .rules-container {
        width: 100%;
      }
    }

    /* MODAL STYLING */
    .modal {
      display: none;
      position: fixed;
      z-index: 9999;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.6);
    }

    .modal-content {
      background-color: #fff;
      margin: 15% auto;
      padding: 30px;
      border: 1px solid #888;
      border-radius: 12px;
      width: 90%;
      max-width: 400px;
      text-align: center;
    }

    .modal-content h2 {
      margin-bottom: 20px;
    }

    .modal-content button {
      margin: 10px;
      padding: 10px 20px;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }

    .btn-login {
      background-color: var(--primary-color);
      color: white;
    }

    .btn-cancel {
      background-color: #aaa;
      color: white;
    }

    .btn-login:hover {
      background-color: var(--secondary-color);
    }

    .btn-cancel:hover {
      background-color: #888;
    }

    /* DROPDOWN FOR ABOUT US */
    .about-dropdown-wrapper {
      position: relative;
      display: inline-block;
    }

    #aboutDropdown {
     position: absolute;
    top: 100%;
    left: 0;
    background-color: rgb(0, 0, 0);
    color: white;
    display: none;
    list-style: none;
    padding: 0;
    margin: 0;
    border: 1px solid white;
    min-width: 200px;
    z-index: 999;
    }

    #aboutDropdown li {
      padding: 10px 15px;
      cursor: pointer;
      color: white;
    }

    #aboutDropdown li:hover {
      background-color: #333;
    }

    /* Profile Picture Upload Styles */
.profile-container {
    position: relative;
    display: inline-block;
    z-index: 1001;
}

.profile-image {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    cursor: pointer;
    transition: all 0.3s ease;
}

.profile-image:hover {
    opacity: 0.8;
    transform: scale(1.05);
}

/* Updated Login Dropdown Styles with Hover */
.dropdown {
  position: relative;
  display: inline-block;
}

.dropdown-content {
  position: relative;
}

.dropdown-content .dropdown-menu {
  position: absolute;
  top: 100%;
  right: 0;
  background-color: rgb(0, 0, 0);
  color: white;
  list-style: none;
  padding: 0;
  margin: 0;
  border: 1px solid white;
  min-width: 150px;
  z-index: 999;
  border-radius: 5px;
  opacity: 0;
  visibility: hidden;
  transform: translateY(-10px);
  transition: all 0.3s ease;
}

/* Show dropdown on hover */
.dropdown:hover .dropdown-menu {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
  display: block !important;
}

.dropdown-content .dropdown-menu li {
  padding: 10px 15px;
  cursor: pointer;
  color: white;
  transition: background-color 0.3s ease;
}

.dropdown-content .dropdown-menu li:hover {
  background-color: #333;
}

.dropdown-content .dropdown-menu a {
  color: white;
  text-decoration: none;
  display: block;
}

.dropdown-content .dropdown-menu a:hover {
  color: white;
}

/* Ensure the dropdown appears above other elements */
.icons .dropdown {
  z-index: 1000;
}

.camera-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
    cursor: pointer;
    pointer-events: none;
}

.profile-container:hover .camera-overlay {
    opacity: 1;
    pointer-events: all;
}

.camera-icon {
    color: white;
    font-size: 16px;
}

#profileImageInput {
    display: none;
}

/* Modal Styles for Profile Upload */
.profile-modal {
    display: none;
    position: fixed;
    z-index: 10000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(5px);
}

.profile-modal-content {
    background-color: #fff;
    margin: 10% auto;
    padding: 30px;
    border-radius: 15px;
    width: 90%;
    max-width: 400px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    animation: modalSlideIn 0.3s ease;
}

@keyframes modalSlideIn {
    from {
        transform: translateY(-50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.modal-close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    line-height: 1;
}

.modal-close:hover {
    color: #000;
}

.profile-preview {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    margin: 20px auto;
    border: 3px solid #ddd;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f5f5f5;
}

.profile-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.file-input-wrapper {
    position: relative;
    display: inline-block;
    margin: 20px 0;
}

.file-input-btn {
    background: linear-gradient(45deg,rgb(78, 78, 78),rgb(170, 170, 170));
    color: white;
    padding: 12px 24px;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    font-size: 14px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
}

.file-input-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
}

.upload-btn {
    background: linear-gradient(45deg, #28a745, #20c997);
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    font-size: 14px;
    margin: 0 10px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
}

.upload-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
}

.cancel-btn {
    background: linear-gradient(45deg, #6c757d, #5a6268);
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    font-size: 14px;
    margin: 0 10px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
}

.cancel-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
}
  </style>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      let today = new Date();
      let maxDate = new Date();
      maxDate.setDate(today.getDate() + 30);
      let minDate = today.toISOString().split('T')[0];
      let maxDateStr = maxDate.toISOString().split('T')[0];

      const dateInput = document.getElementById("date");
      dateInput.setAttribute("min", minDate);
      dateInput.setAttribute("max", maxDateStr);

      dateInput.addEventListener("input", function (e) {
        let selectedDate = new Date(e.target.value);
        if (selectedDate.getDay() === 0) {
          alert("Appointments cannot be scheduled on Sundays.");
          e.target.setCustomValidity("Invalid date: Sunday");
        } else {
          e.target.setCustomValidity("");
        }
      });

      // Toggle dropdown menus
      document.querySelector(".about-btn").addEventListener("click", function () {
        let dropdown = document.getElementById("aboutDropdown");
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
      });

      document.querySelector(".login-btn").addEventListener("click", function () {
        let dropdown = document.getElementById("loginDropdown");
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
      });

      // If email is empty, show modal
      <?php if (empty($logged_email)) : ?>
        document.getElementById("loginModal").style.display = "block";
      <?php endif; ?>
    });
  </script>
</head>

<body>
  <header>
    <nav class="navbar">
      <a href="RC.php" class="logo">
               <img src="img/russ.jpg" alt="Russ Cuevas Logo">

      </a>

      <div class="menu-toggle" id="mobile-menu">
        <span class="bar"></span><span class="bar"></span><span class="bar"></span>
      </div>

      <div class="navbtns">
        <a href="RC.php">Gallery</a>

      

        <a href="getAppointment.php">Book Appointment</a>
        <a href="getAQuote.php">Get A Quote</a>
          <div class="about-dropdown-wrapper">
          <a class="about-btn">About Us</a>
          <ul class="dropdown-menu" id="aboutDropdown" style="display: none;">
            <li onclick="location.href = 'faq.php';">FAQ</li>
            <li onclick="location.href = 'terms.php';">Terms and Conditions</li>
            <li onclick="location.href = 'privacy.php';">Privacy Policy</li>
          </ul>
        </div>
      </div>

      <div class="icons">
  <div class="dropdown">
    <a class="login-btn">
      <div class="profile-container">
        <img src="<?php echo $profileImage; ?>" alt="User Profile" class="profile-image" id="profileImg">
      </div>
    </a>
    
    <div class="dropdown-content">
      <ul class="dropdown-menu" id="loginDropdown" style="display: none;">
        <?php if (empty($logged_email)) { ?>
          <a href="login.php"><li>Log In</li></a>
          <a href="signup.php"><li>Sign Up</li></a>
        <?php } else { ?>
          <a href="?logOut"><li>Log Out</li></a>
        <?php } ?>
      </ul>
    </div>
  </div>
</div>

<!-- If you want the profile upload functionality on this page too, add the modal: -->
<div id="profileModal" class="profile-modal">
    <div class="profile-modal-content">
        <span class="modal-close" onclick="closeProfileModal()">&times;</span>
        <h3>Update Profile Picture</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="profile-preview">
                <img src="<?php echo $profileImage; ?>" alt="Profile Preview" id="profilePreview">
            </div>
            <div class="file-input-wrapper">
                <input type="file" name="profile_image" id="profileImageInput" accept="image/*" onchange="previewImage()">
                <button type="button" class="file-input-btn" onclick="document.getElementById('profileImageInput').click()">
                    Choose Image
                </button>
            </div>
            <div>
                <button type="submit" name="upload_profile" class="upload-btn">Upload</button>
                <button type="button" class="cancel-btn" onclick="closeProfileModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>
    </nav>
  </header>

  <main class="main-container">
    <div class="appointment-container">
      <h2>Book an Appointment</h2>
      <form action="submit_appointment.php" method="POST">
        <label for="name">Name</label>
        <input type="text" id="name" name="name"
        value="<?php echo htmlspecialchars($logged_fname); ?>" required readonly>

        <label for="email">Email</label>
        <input type="email" id="email" name="email"
        value="<?php echo htmlspecialchars($logged_email); ?>" required readonly>

        <label for="date">Select Appointment Date</label>
        <input type="date" id="date" name="date" required>

        <label for="time">Select Appointment Time</label>
        <select id="time" name="time" required>
          <option value="09:00">09:00 AM</option>
          <option value="10:00">10:00 AM</option>
          <option value="11:00">11:00 AM</option>
          <option value="12:00">12:00 PM</option>
          <option value="13:00">01:00 PM</option>
          <option value="14:00">02:00 PM</option>
          <option value="15:00">03:00 PM</option>
          <option value="17:00">04:00 PM</option>
          <option value="18:00">05:00 PM</option>
          <option value="19:00">06:00 PM</option>
          <option value="20:00">07:00 PM</option>
        </select>

        <label for="notes">Additional Notes</label>
        <textarea id="notes" name="notes" placeholder="Any specific requests or questions?" rows="4"></textarea>

        <button type="submit">Submit Appointment</button>
        <a href="RC.php" id="btnCancel">Cancel</a>
      </form>
    </div>

    <div class="rules-container">
      <h3>Rules & Regulations</h3>
      <ul>
        <li>Arrive at least 10 minutes before your scheduled time.</li>
        <li>No appointments on Sundays.</li>
        <li>Rescheduling must be requested 24 hours in advance.</li>
        <li>Only one guest is allowed to accompany the client.</li>
        <li>Please wear appropriate attire during fittings.</li>
        <li>No refunds for missed appointments.</li>
      </ul>
    </div>
  </main>

  <!-- LOGIN MODAL -->
  <div id="loginModal" class="modal">
    <div class="modal-content">
      <h2>Please log in to book an appointment.</h2>
      <button class="btn-login" onclick="window.location.href='login.php'">Log In</button>
      <button class="btn-cancel" onclick="window.location.href='RC.php'">Cancel</button>
    </div>
  </div>

  <footer class="custom-footer">

        <div class="footer-container">
            <div class="footer-box image-box">
                <img src="css/images/russ.jpg" alt="Russ Cuevas" />
            </div>


            <div class="footer-box info-box">
                <div class="logo">
                    <span class="logo-text"> R | C</span>
                    <p class="logo-subtext">Russ Cuevas</p>
            </div>

            <p>Russ Cuevas Couture Kalawaan, Pasig City, Metro Manila, 1600, NCR, Philippines</p>
            <p><i class="fa-regular fa-calendar"></i> Monday - Saturday | 9AM - 7PM</p>
            <p class="note">Strictly by appoinment only.</p>
            <div class="social-icons">
                <a href="https://www.facebook.com/russcuevascouture"><img src="css/images/fb.png" alt="facebook" /></a>
                <a href="https://www.instagram.com/russcuevas/"><img src="css/images/ig.png" alt="instagram" /></a>
                <a href="https://www.tiktok.com/@russcuevas?lang=en"><img src="css/images/tiktok.png" alt="tiktok" /></a>
            </div>
        </div>

        <div class="footer-box links-box">
            <a href="faq.php">FAQ</a>
            <a href="privacy.php">PRIVACY POLICY</a>
            <a href="terms.php">TERMS & CONDITIONS</a>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2025 Russ Cuevas Couture. All Rights Reserved.</p>
    </div>

</footer>
</body>


<script>

  
let lastScrollTop = 0;
const header = document.querySelector("header");

window.addEventListener("scroll", function () {
    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

    if (scrollTop > lastScrollTop) {
        // Scrolling down
        header.classList.add("hide");
    } else {
        // Scrolling up
        header.classList.remove("hide");
    }

    lastScrollTop = scrollTop <= 0 ? 0 : scrollTop; // Avoid negative scroll
});
</script>
</html>
