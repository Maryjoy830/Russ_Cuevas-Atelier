<?php
	session_start();
	$logged_fname = $_SESSION['fullname'] ?? null;
	$logged_email = $_SESSION['email'] ?? null;
	$logged_cnum = $_SESSION['cnum'] ?? null;
	
	if (isset($_GET['logOut'])){
		$_SESSION['email'] = null;
		$_SESSION['cnum'] = null;
		$_SESSION['fullname'] = null;
		$logged_email = null;
		$logged_cnum = null;
		$logged_fname = null;
	}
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style2.css">
    <title>FAQ - Russ Cuevas Artelier</title>
    
    <!-- React, ReactDOM, and Babel Scripts -->
    <script src="https://unpkg.com/react@17/umd/react.development.js"></script>
    <script src="https://unpkg.com/react-dom@17/umd/react-dom.development.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    
    <!-- Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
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
        @import url('https://fonts.googleapis.com/css2?family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&display=swap');

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .page-content {
            max-width: 100%;
            width: 1200px;
            margin: 50px auto;
            padding: 20px 30px;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .page-title {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 30px;
            color: #4a4a4a;
            text-align: center;
        }

        h2 {
            font-size: 22px;
            margin-top: 30px;
            color:rgb(0, 0, 0);
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            font-weight:bold
        }

        p {
            font-size: 16px;
            line-height: 1.6;
            margin: 15px 0;
        }

        a {
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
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

    <main class="quote-page">
			 <main class="page-content">
        <h1 class="page-title">Term and Conditions</h1>
        <p><center>These Terms govern your use of our site and services. By accessing or using our site, you agree to comply with these Terms.</p>
        </center>
        <h2>The Site is an Online Store</h2>
        <p>The Site is an online store. The Company provides The Site to allow buyers to purchase products listed on the site.</p>
        <p>You agree to release the Company from any responsibility for any dispute that arises with another user of The Site. You agree that The Company cannot be deemed liable for your use of The Site. You agree to use The Company’s products and services at your own risk.</p>
    
        <h2>User Eligibility and Responsibility</h2>
        <p>The Company’s products and services are available only to persons 18 years of age or older. Please do not use the site if you do not satisfy this condition.</p>
        <p>The Company reserves the right to refuse service at its own discretion at any time.</p>
        <p>You agree to the following hyperlinked policies: <a href="privacy.php">Privacy Policy</a>.</p>
        <p>You are responsible for all activity created under your account. You agree to keep your password private and inform The Company if there has been a breach of your account.</p>
        <p>You agree to keep your account information, and any content you create, accurate, current, and complete.</p>
        <p>You agree to comply with all applicable domestic and international laws regarding your use of The Site and not to use The Site for illegal activities.</p>
        <p>You agree not to engage in any activity that negatively impacts The Company’s branding, revenue, or the quality of its products and services.</p>
    
        <h2>Buying</h2>
        <p>You agree to pay for all orders or cancel the order within the time allocated by the seller.</p>
    
        <h2>Intellectual Property</h2>
        <p>The Company reserves the right to remove user-created content that impacts its own intellectual property at its own discretion.</p>
    
        <h2>No Guarantee</h2>
        <p>The Company reserves the right to perform maintenance on The Site as required.</p>
        <p>The Company does not guarantee continuous, uninterrupted access to The Site.</p>
        <p>The Company does not guarantee that private information will remain private, as third parties may unlawfully intercept access or private communications and transmissions.</p>
        <p>You agree not to hold The Company liable for the impact of downtime caused by maintenance or any unscheduled system activity.</p>
    
        <h2>Indemnity</h2>
        <p>You agree to indemnify and hold The Company harmless from any claim or demand arising out of your breach of this agreement or the documents it incorporates by reference, or your violation of any law or the rights of a third party.</p>
    
        <h2>No Agency</h2>
        <p>The terms and provisions of this Agreement shall not be interpreted as creating an agency, partnership, joint venture, employee-employer, or franchisor-franchisee relationship between yourself and The Company. A Member may not bind or obligate The Company without The Company’s prior written consent.</p>
    
        <h2>Law of Choice</h2>
        <p>The Company will comply with the relevant laws and regulations of the Republic of the Philippines.</p>
        </main>
    </main>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu').addEventListener('click', function() {
            document.querySelector('.navbtns').classList.toggle('active');
            this.classList.toggle('active');
        });
		
		document.querySelector('.login-btn').addEventListener('click', function () {
    const dropdown = document.getElementById('loginDropdown');
    dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
  });
  
  document.querySelector('.about-btn').addEventListener('click', function () {
    const dropdown = document.getElementById('aboutDropdown');
    dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
  });

  // Close dropdowns when clicking outside
  document.addEventListener('click', function(event) {
	const isLoginBtn = event.target.closest('.login-btn');
	const isLoginDropdown = event.target.closest('#loginDropdown');
	const isAboutBtn = event.target.closest('.about-btn');
	const isAboutDropdown = event.target.closest('#aboutDropdown');
    
    // If click is outside gallery button and dropdown
	if (!isLoginBtn && !isLoginDropdown) {
      document.getElementById('loginDropdown').style.display = 'none';
    }
	if (!isAboutBtn && !isAboutDropdown) {
      document.getElementById('aboutDropdown').style.display = 'none';
    }
  });
  
  
    </script>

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
</html>
