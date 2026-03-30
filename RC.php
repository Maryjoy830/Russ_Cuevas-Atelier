<?php
session_start();
$logged_email = $_SESSION['email'] ?? null;

include 'config.php'; 

if (isset($_POST['upload_profile']) && !empty($logged_email)) {
    $target_dir = "uploads/profiles/";
    
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($_FILES["profile_image"]["name"], PATHINFO_EXTENSION));
    $new_filename = "profile_" . md5($logged_email . time()) . "." . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    $upload_ok = 1;
    $error_message = "";
    
    $check = getimagesize($_FILES["profile_image"]["tmp_name"]);
    if($check === false) {
        $error_message = "File is not an image.";
        $upload_ok = 0;
    }
    
    if ($_FILES["profile_image"]["size"] > 5000000) {
        $error_message = "Sorry, your file is too large. Maximum size is 5MB.";
        $upload_ok = 0;
    }
    
    if($file_extension != "jpg" && $file_extension != "png" && $file_extension != "jpeg" && $file_extension != "gif" ) {
        $error_message = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $upload_ok = 0;
    }
    
    if ($upload_ok == 0) {
        echo "<script>alert('Error: " . $error_message . "');</script>";
    } else {
        if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
            // Delete old profile image if exists
            $stmt = $conn->prepare("SELECT profile_image FROM users WHERE email = ?");
            $stmt->bind_param("s", $logged_email);
            $stmt->execute();
            $stmt->bind_result($old_image);
            $stmt->fetch();
            $stmt->close();
            
            if (!empty($old_image) && file_exists($old_image) && $old_image != "img/user.png") {
                unlink($old_image);
            }
            
            $stmt = $conn->prepare("UPDATE users SET profile_image = ? WHERE email = ?");
            $stmt->bind_param("ss", $target_file, $logged_email);
            
            if ($stmt->execute()) {
                echo "<script>
                    alert('Profile picture updated successfully!');
                    window.location.href = 'RC.php';
                </script>";
            } else {
                echo "<script>alert('Error updating profile picture in database.');</script>";
            }
            $stmt->close();
        } else {
            echo "<script>alert('Sorry, there was an error uploading your file.');</script>";
        }
    }
}

// Logout handling
if (isset($_GET['logOut'])) {
    $_SESSION['email'] = null;
    $_SESSION['cnum'] = null;
    $_SESSION['fullname'] = null;
    $logged_email = null;

    session_destroy();
    echo "<script>
        alert('You have logged out successfully.');
        window.location.href = 'RC.php';
    </script>";
    exit();
}

// Set default profile image
$profileImage = "img/userr.png";

// // Fetch profile image if user is logged in
// if (!empty($logged_email)) {
//     $stmt = $conn->prepare("SELECT profile_image FROM users WHERE email = ?");
//     $stmt->bind_param("s", $logged_email);
//     $stmt->execute();
//     $stmt->bind_result($imagePath);
//     if ($stmt->fetch() && !empty($imagePath)) {
//         $profileImage = $imagePath;
//     }
//     $stmt->close();
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Russ Cuevas</title>

  <link rel="stylesheet" href="style2.css">
  <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
  <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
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
      <a class="gallery-btn">Gallery </button>
      <ul class="dropdown-menu" id="galleryDropdown" style="display: none;">
        <li>Bridal
          <ul class="sub-menu" style="padding-left: 30px">
            <li onclick="loadGallery('Wedding Gown')">Wedding Gown</li>
            <li onclick="loadGallery('Principal Sponsor')">Principal Sponsor</li>
          </ul>
        </li>
        <li>Evening Wear
          <ul class="sub-menu" style="padding-left: 30px">
            <li onclick="loadGallery('Evening Gown')">Evening Gown</li>
            <li onclick="loadGallery('Formal Wear')">Formal Wear</li>
          </ul>
        </li>
        <li onclick="loadGallery('Prom')">Prom</li>
      </ul>
	 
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
        <?php if (!empty($logged_email)) { ?>
          <div class="camera-overlay" onclick="openProfileModal()">
            <span class="camera-icon">📷</span>
          </div>
        <?php } ?>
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

    </nav>  
  </header>

<!-- Profile Picture Upload Modal -->
<?php if (!empty($logged_email)) { ?>
<div id="profileModal" class="profile-modal">
  <div class="profile-modal-content">
    <span class="modal-close" onclick="closeProfileModal()">&times;</span>
    <h2>Update Profile Picture</h2>
    
    <form id="profileForm" method="POST" enctype="multipart/form-data" onsubmit="return validateProfileUpload()">
      <div class="profile-preview">
        <img src="<?php echo $profileImage; ?>" alt="Profile Preview" id="profilePreview">
      </div>
      
      <div class="file-input-wrapper">
        <button type="button" class="file-input-btn" onclick="document.getElementById('profileImageInput').click()">
          Choose Image
        </button>
        <input type="file" id="profileImageInput" name="profile_image" accept="image/*" onchange="previewImage(this)">
      </div>
      
      <div>
        <button type="submit" name="upload_profile" class="upload-btn">Upload</button>
        <button type="button" class="cancel-btn" onclick="closeProfileModal()">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
function validateProfileUpload() {
  var fileInput = document.getElementById('profileImageInput');
  if (!fileInput.files || fileInput.files.length === 0) {
    alert("Please select an image to upload.");
    return false; // Prevent form submission
  }
  return true; // Allow form to submit
}

function previewImage(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('profilePreview').src = e.target.result;
    }
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
<?php } ?>

<main class="home">
  <!-- Gallery Section -->
  <div class="gallery-section" id="gallerySection" style="display: none;">
    <div class="gallery-title" id="galleryTitle">Gallery</div>
    <div class="gallery-container" id="galleryContainer">
      <!-- Gallery Images Load Here -->
    </div>
  </div>

  <!-- Image Overlay -->
  <div id="imageOverlay" class="overlay">
    <button class="close-btn" onclick="closeOverlay()">×</buStton>
    <button class="nav-btn prev-btn" onclick="prevImage()">❮</button>
    <button class="nav-btn next-btn" onclick="nextImage()">❯</button>
    <div id="overlayImages">
      <!-- Carousel will be inserted here by JavaScript -->
    </div>
  </div>

  <!-- Main Slider -->
  <div class="slider">
    <div class="list">
      <div class="item">
        <img src="Collections/Slide1.png" alt="Slide 1">
      </div>
      <div class="item">
        <img src="Collections/Slide2.png" alt="Slide 2">
      </div>
      <div class="item">
        <img src="Collections/Slide3.png" alt="Slide 3">
      </div>
    </div>
    <ul class="dots">
      <li class="active"></li>
      <li></li>
      <li></li>
    </ul>

    <div class="home-overlay">
      <div class="home-content">
        <h1>Russ Cuevas Atelier</h1>
        <p>Quality work tailored to your needs</p>
        <div class="cta-container">
   <button class="book-btn" id="book-appointment" onclick="window.location.href='getAppointment.php'">
  Book an Appointment
</button>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Scripts -->
<script>
  // Profile Picture Upload Functions
  function openProfileModal() {
    document.getElementById('profileModal').style.display = 'block';
    // Prevent the dropdown from opening
    event.stopPropagation();
  }

  function validateUpload() {
  const fileInput = document.getElementById('profile_image');
  if (!fileInput.value) {
    alert("You need to choose a photo first!");
    return false; // prevent form from submitting
  }
  return true; // allow form submission
}

  function closeProfileModal() {
    document.getElementById('profileModal').style.display = 'none';
    // Reset the file input and preview
    document.getElementById('profileImageInput').value = '';
    document.getElementById('profilePreview').src = document.getElementById('profileImg').src;
  }

  function previewImage(input) {
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        document.getElementById('profilePreview').src = e.target.result;
      };
      reader.readAsDataURL(input.files[0]);
    }
  }

  // Close modal when clicking outside
  window.onclick = function(event) {
    const modal = document.getElementById('profileModal');
    if (event.target === modal) {
      closeProfileModal();
    }
  }

  // Mobile menu toggle
  document.getElementById('mobile-menu').addEventListener('click', function () {
    document.querySelector('.navbtns').classList.toggle('active');
    this.classList.toggle('active');
  });

  // Gallery dropdown toggle
  document.querySelector('.gallery-btn').addEventListener('click', function () {
    const dropdown = document.getElementById('galleryDropdown');
    dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
  });
  
  // Keep click functionality for login button as backup (optional)
  document.querySelector('.login-btn').addEventListener('click', function (e) {
    // Only handle click if it's not on the camera overlay
    if (!e.target.closest('.camera-overlay')) {
      const dropdown = document.getElementById('loginDropdown');
      if (dropdown.style.display === 'none' || !dropdown.style.display) {
        dropdown.style.display = 'block';
      } else {
        dropdown.style.display = 'none';
      }
    }
  });
  
  document.querySelector('.about-btn').addEventListener('click', function () {
    const dropdown = document.getElementById('aboutDropdown');
    dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
  });

  // Updated click outside handler - excluding hover-controlled dropdown
  document.addEventListener('click', function(event) {
    const isGalleryBtn = event.target.closest('.gallery-btn');
    const isDropdown = event.target.closest('#galleryDropdown');
    const isAboutBtn = event.target.closest('.about-btn');
    const isAboutDropdown = event.target.closest('#aboutDropdown');
    
    // If click is outside gallery button and dropdown
    if (!isGalleryBtn && !isDropdown) {
      document.getElementById('galleryDropdown').style.display = 'none';
    }
    
    if (!isAboutBtn && !isAboutDropdown) {
      document.getElementById('aboutDropdown').style.display = 'none';
    }
    
    // Note: Login dropdown is now handled by CSS hover, so we don't need click-outside handling for it
  });

  // Gallery and Overlay Logic
  let currentImages = [];
  let currentIndex = 0;

  const galleryImages = {
  "Wedding Gown": [
    { thumbnail: "Collections/WeddingDressA1.png", images: ["Collections/WeddingDressA1.png", "Collections/WeddingDressA2.png", "Collections/WeddingDressA3.png"] },
    { thumbnail: "Collections/WeddingDressB1.jpg", images: ["Collections/WeddingDressB1.jpg", "Collections/WeddingDressB2.jpg", "Collections/WeddingDressB3.jpg"] },
    { thumbnail: "Collections/WeddingDressC1.jpg", images: ["Collections/WeddingDressC1.jpg", "Collections/WeddingDressC2.jpg", "Collections/WeddingDressC3.jpg"] },
    { thumbnail: "Collections/WeddingDressD1.png", images: ["Collections/WeddingDressD2.png", "Collections/WeddingDressD3.png", "Collections/WeddingDressD4.png"] }
  ],
  "Principal Sponsor": [
    { thumbnail: "Collections/Sponsor (4).jpg", images: ["Collections/PrincipleSpn2.jpg", "Collections/PrincipleSpn2.jpg", "Collections/PrincipleSpn3.jpg"] },
    { thumbnail: "Collections/Sponsor (1).jpg", images: ["Collections/Sponsor (1).jpg", "Collections/Sponsor (1).jpg"] },
    { thumbnail: "Collections/Sponsor (2).jpg", images: ["img/aweb2.jpg", "img/aweb3.jpg", "img/aweb2.jpg"] },
    { thumbnail: "Collections/Sponsor (3).jpg", images: ["Collections/Sponsor (4).jpg", "Collections/Sponsor (1).jpg", "img/aweb2.jpg"] }
  ],
  "Evening Gown": [
    { thumbnail: "Collections/BlueDress1.png", images: ["Collections/BlueDress1.png", "Collections/BlueDress2.png", "Collections/BlueDress3.png"] },
    { thumbnail: "Collections/Cath.jpg", images: ["Collections/Cath2.png", "Collections/Cath3.png", "Collections/Cath4.png"] },
    { thumbnail: "Collections/ModelBragais4.png", images: ["Collections/ModelBragais1.png", "Collections/ModelBragais2.png", "Collections/ModelBragais3.png"] },
    { thumbnail: "Collections/Modern1.jpeg", images: ["Collections/Modern2A.png", "Collections/Modern2B.png", "Collections/Modern3.png","Collections/Modern5.jpg"] },
    { thumbnail: "Collections/Modernph1.jpg", images: ["Collections/Modernph2.png", "Collections/Modernph3.png", "Collections/Modernph4.png", "Collections/Modernph5.png", "Collections/Modernph6.png", "Collections/Modernph7.png", "Collections/Modernph8.png"] },
    { thumbnail: "Collections/MaongModernphAll.png", images: ["Collections/MaongModernph.png", "Collections/MaongModernph3.png", "Collections/MaongModernph4.png"] }
  ],
  "Formal Wear": [
    { thumbnail: "Collections/Formal (1).jpg", images: ["Collections/Prom (2).jpg", "Collections/Prom (3).jpg", "Collections/Prom (4).jpg"] },
    { thumbnail: "Collections/Formal (2).jpg", images: ["Collections/Prom (2).jpg", "Collections/Prom (3).jpg", "Collections/Prom (4).jpg"] },
    { thumbnail: "Collections/Formal (3).jpg", images: ["Collections/Prom (2).jpg", "Collections/Prom (3).jpg", "Collections/Prom (4).jpg"] },
    { thumbnail: "Collections/Formal (4).jpg", images: ["Collections/Prom (2).jpg", "Collections/Prom (3).jpg", "Collections/Prom (4).jpg"] }
  ],
  "Prom": [
    { thumbnail: "Collections/Prom (1).jpg", images: ["Collections/Prom (2).jpg", "Collections/Prom (3).jpg", "Collections/Prom (4).jpg"] },
    { thumbnail: "Collections/Prom (2).jpg", images: ["img/aweb2.jpg", "img/aweb3.jpg", "img/aweb2.jpg"] },
    { thumbnail: "Collections/Prom (5).jpg", images: ["img/aweb2.jpg", "img/aweb3.jpg", "img/aweb2.jpg"] },
    { thumbnail: "Collections/Prom (6).jpg", images: ["img/aweb2.jpg", "img/aweb3.jpg", "img/aweb2.jpg"] }
  ]
};

  function loadGallery(category) {
    const galleryTitle = document.getElementById("galleryTitle");
    const galleryContainer = document.getElementById("galleryContainer");
    const gallerySection = document.getElementById("gallerySection");
    const homeSection = document.querySelector(".slider"); // Get the home slider section

    // Close the dropdown menu
    document.getElementById('galleryDropdown').style.display = 'none';
    
    // Close mobile menu if open
    document.querySelector('.navbtns').classList.remove('active');
    document.getElementById('mobile-menu').classList.remove('active');
    
    // Hide home section and show gallery
    if (homeSection) {
      homeSection.style.display = "none";
    }

    galleryTitle.textContent = `Collections - ${category}`;
    galleryContainer.innerHTML = "";

    if (galleryImages[category]) {
      galleryImages[category].forEach(item => {
        const div = document.createElement("div");
        div.className = "gallery-item";

        const img = document.createElement("img");
        img.src = item.thumbnail;
        img.alt = category;

        img.addEventListener("click", function () {
          const overlay = document.getElementById("imageOverlay");
          const overlayImages = document.getElementById("overlayImages");

          overlayImages.innerHTML = "";
          currentImages = item.images;
          currentIndex = 0;

          // Create carousel container
          const carouselContainer = document.createElement("div");
          carouselContainer.className = "carousel-container";
          
          // Create carousel slider
          const carouselSlider = document.createElement("div");
          carouselSlider.className = "carousel-slider";
          
          // Create slides for each image
          currentImages.forEach((img, index) => {
            const slide = document.createElement("div");
            slide.className = "carousel-slide";
            
            // Position slides relative to center
            const offset = index - currentIndex;
            const width = 300; // Base width for slides
            
            slide.style.width = (index === currentIndex) ? '400px' : '500px';
            slide.style.left = `calc(50% - 175px + ${offset * (width * 0.8)}px)`;
            
            if (index === currentIndex) {
              slide.classList.add("active");
            }
            
            const imgElement = document.createElement("img");
            imgElement.src = img;
            imgElement.alt = category;
            
            slide.appendChild(imgElement);
            carouselSlider.appendChild(slide);
          });
          
          carouselContainer.appendChild(carouselSlider);
          overlayImages.appendChild(carouselContainer);
          
          overlay.style.display = "flex";
        });

        div.appendChild(img);
        galleryContainer.appendChild(div);
      });

      gallerySection.style.display = "block";
    }
  }

  // Add a function to go back to home from gallery
  function returnToHome() {
    document.getElementById("gallerySection").style.display = "none";
    document.querySelector(".slider").style.display = "block";
  }

  function closeOverlay() {
    document.getElementById("imageOverlay").style.display = "none";
  }

  function updateCarousel() {
    if (currentImages.length === 0) return;
    
    const slides = document.querySelectorAll('.carousel-slide');
    
    slides.forEach((slide, index) => {
      // Reset classes
      slide.classList.remove("active");
      
      // Position slides
      const offset = index - currentIndex;
      const width = 400; // Base width for slides
      
      // Set size based on position
      slide.style.width = (index === currentIndex) ? '400px' : '400px';
      
      // Position horizontally
      slide.style.left = `calc(50% - 175px + ${offset * (width * 0.8)}px)`;
      
      // Add active class to current slide
      if (index === currentIndex) {
        slide.classList.add("active");
      }
      
      // Set z-index based on distance from active
      slide.style.zIndex = 10 - Math.abs(offset);
      
      // Set opacity based on distance
      if (Math.abs(offset) > 2) {
        slide.style.opacity = 0;
      } else if (Math.abs(offset) > 1) {
        slide.style.opacity = 0.3;
      } else if (Math.abs(offset) === 1) {
        slide.style.opacity = 0.7;
      } else {
        slide.style.opacity = 1;
      }
    });
  }

  function prevImage() {
    if (currentImages.length <= 1) return;
    
    currentIndex = (currentIndex - 1 + currentImages.length) % currentImages.length;
    updateCarousel();
  }

  function nextImage() {
    if (currentImages.length <= 1) return;
    
    currentIndex = (currentIndex + 1) % currentImages.length;
    updateCarousel();
  }

  // Add keyboard event listeners for navigation
  document.addEventListener('keydown', function(e) {
    if (document.getElementById("imageOverlay").style.display === "flex") {
      if (e.key === "ArrowLeft") {
        prevImage();
      } else if (e.key === "ArrowRight") {
        nextImage();
      } else if (e.key === "Escape") {
        closeOverlay();
      }
    }
  });

  // Main slider initialization
  let slider = document.querySelector('.slider .list');
  let items = document.querySelectorAll('.slider .list .item');
  let dots = document.querySelectorAll('.slider .dots li');
  let active = 0;
  let lengthItems = items.length - 1;

  // Initialize slider
  function reloadSlider() {
  items.forEach(item => item.classList.remove('active'));
  dots.forEach(dot => dot.classList.remove('active'));

  items[active].classList.add('active');
  dots[active].classList.add('active');

  slider.style.left = `-${active * 100}vw`;
}

  // Auto slide
  let autoSlide = setInterval(() => {
    active = active >= lengthItems ? 0 : active + 1;
    reloadSlider();
  }, 5000);

  // Click on dots
  dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
      active = index;
      reloadSlider();
      clearInterval(autoSlide);
      autoSlide = setInterval(() => {
        active = active >= lengthItems ? 0 : active + 1;
        reloadSlider();
      }, 5000);
    });
  });

  // Initialize slider on page load
  reloadSlider();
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