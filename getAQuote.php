<?php
session_start();
$logged_fname = $_SESSION['fullname'] ?? null;
$logged_email = $_SESSION['email'] ?? null;
$logged_cnum = $_SESSION['cnum'] ?? null;

if (isset($_GET['logOut'])) {
    $_SESSION['email'] = null;
    $_SESSION['cnum'] = null;
    $_SESSION['fullname'] = null;
    $logged_email = null;
    $logged_cnum = null;
    $logged_fname = null;
}

$conn = new mysqli("localhost", "root", "", "calendly_db");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["terms"])) {
    $name = $_POST["name"] ?? '';
    $email = $_POST["email"] ?? '';
    $phone = $_POST["phone"] ?? '';
    $service_type = $_POST["service-type"] ?? '';
    $materials = $_POST["materials"] ?? '';
    $details = $_POST["project_details"] ?? '';

    $stmt = $conn->prepare("INSERT INTO  quote_requests  (name, email, phone, service_type, materials, project_details,  submitted_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("ssssss", $name, $email, $phone, $service_type, $materials, $details);
    $stmt->execute();

    echo "<script>alert('Quote submitted successfully!');</script>";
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Get a Quote - Russ Cuevas Artelier</title>

  <link rel="stylesheet" href="style2.css"/>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet"/>

  <!-- React & Babel -->
  <script src="https://unpkg.com/react@17/umd/react.development.js"></script>
  <script src="https://unpkg.com/react-dom@17/umd/react-dom.development.js"></script>
  <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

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

  .modal1 {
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

    .modal-content1 {
      background-color: #fff;
      margin: 15% auto;
      padding: 30px;
      border: 1px solid #888;
      border-radius: 12px;
      width: 90%;
      max-width: 400px;
      text-align: center;
    }

    .modal-content1 h2 {
        margin-bottom: 20px;
  font-size: 1.5rem;
  font-weight: bold;
  color: #333;
  text-align: center;
    }

    .modal-content1 button {
      margin: 10px;
      padding: 10px 20px;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }

    .btn-login1 {
      background-color: var(--primary-color);
      color: white;
    }

    .btn-cancel1 {
      background-color: #aaa;
      color: white;
    }

    .btn-login1:hover {
      background-color: var(--secondary-color);
    }

    .btn-cancel1:hover {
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
</head>

<body>
    <div id="loginModal" class="modal1">
  <div class="modal-content1">
<h2>Please log in to book an appointment.</h2>
    <button class="btn-login1" onclick="window.location.href='login.php'">Log In</button>
    <button class="btn-cancel1" onclick="window.location.href='RC.php'">Cancel</button>
  </div>
</div>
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
  <div class="quote-container">
    <div class="quote-content">
      <h1>Get a Custom Quote</h1>
      <p>Fill out the form below and we'll get back to you with a personalized estimate.</p>

      <form id="quote-form" class="quote-form" method="POST">
        <div class="form-group">
          <label for="name">Full Name</label>
          <input type="text" id="name" name="name" 
            value="<?php echo htmlspecialchars($logged_fname ?? ''); ?>" 
            readonly required>
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" 
            value="<?php echo htmlspecialchars($logged_email ?? ''); ?>" 
            readonly required>
        </div>

        <div class="form-group">
          <label for="phone">Phone Number</label>
          <input type="tel" id="phone" name="phone" 
            value="<?php echo htmlspecialchars($logged_cnum ?? ''); ?>">
        </div>

        <div class="form-group">
          <label for="service-type">Service Type</label>
          <select id="service-type" name="service-type" required>
            <option value="">Select a Category</option>
            <option value="Wedding Gown">Wedding Gown</option>  
            <option value="Bridesmaids">Bridesmaids</option>
            <option value="Evening Gown">Evening Gown</option>
            <option value="Formal Wear">Formal Wear</option>
            <option value="Prom Dress">Prom Dress</option>                          
            <option value="other">Other</option>
          </select>
        </div>

        <!-- React renders the material selector here -->
        <div id="materials-selection-root"></div>

        <!-- Hidden input for React to set selected material -->
        <input type="hidden" id="materials" name="materials">

        <div class="form-group">
          <label for="details">Project Details</label>
          <textarea id="project_details" name="project_details" rows="4" placeholder="Describe your project..."></textarea>
        </div>

        <div class="form-group checkbox-group">
          <input type="checkbox" id="terms" name="terms" required>
          <label for="terms">I agree to the terms of service and privacy policy</label>
        </div>

        <button type="submit" class="submit-btn">Request Quote</button>
      </form>
    </div>
  </div>
</main>

<script type="text/babel">
const { useState } = React;

  const materialData = [
   {
                id: 'tulle',
                name: 'Tulle',
                image: 'img/tulle.jpg', // Updated path
                description: 'A lightweight, fine netting made of various fibers. Soft and ethereal, perfect for creating volume and delicate layering in garments.',
                characteristics: [
                    'Lightweight',
                    'Translucent',
                    'Creates volume',
                    'Versatile for layering'
                ]
            },
            {
                id: 'chiffon',
                name: 'Chiffon',
                image: 'img/chiffon.jpg', // Updated path
                description: 'A sheer, lightweight fabric with a soft flow. Known for its elegant drape and slightly rough texture.',
                characteristics: [
                    'Extremely lightweight',
                    'Sheer and delicate',
                    'Soft drape',
                    'Ideal for flowing designs'
                ]
            },
            {
                id: 'silk',
                name: 'Silk',
                image: 'img/silk.jfif', // Updated path
                description: 'A luxurious natural fiber known for its smooth texture, beautiful luster, and excellent draping qualities.',
                characteristics: [
                    'Smooth texture',
                    'Natural sheen',
                    'Excellent drape',
                    'Temperature regulating'
                ]
            },
            {
                id: 'mikado',
                name: 'Mikado',
                image: 'img/mikado.avif', // Updated path
                description: 'A heavyweight silk blend fabric with a subtle sheen and structured feel. Perfect for more architectural designs.',
                characteristics: [
                    'Structured',
                    'Heavyweight',
                    'Subtle sheen',
                    'Holds shape well'
                ]
            },
            {
                id: 'gazar',
                name: 'Gazar',
                image: 'img/gazar.jpg', // Updated path
                description: 'A crisp, lightweight silk or synthetic fabric with a distinctive structure. Known for its architectural qualities and ability to hold dramatic shapes.',
                characteristics: [
                    'Crisp texture',
                    'Lightweight yet structured',
                    'Holds bold silhouettes',
                    'Ideal for sculptural designs'
                ]
            },
            {
                id: 'embroidered-lace',
                name: 'Embroidered Lace',
                image: 'img/embroidered-lace.jpg', // Updated path
                description: 'An intricate fabric featuring delicate embroidery on a fine mesh or net background. Adds elegant, detailed texture and romantic quality to garments.',
                characteristics: [
                    'Intricate detailed design',
                    'Delicate and feminine',
                    'Adds textural interest',
                    'Versatile for decorative elements'
                ]
            }
  ];

  function MaterialSelector() {
  const [selected, setSelected] = useState('');

  const handleSelect = (id) => {
    setSelected(id);
    document.getElementById("materials").value = id; // pass to PHP
  };

  return (
    <div className="material-selector">
      <h3>Select Preferred Material</h3>
      <div className="material-grid">
        {materials.map(mat => (
          <div key={mat.id} className={`material-card ${selected === mat.id ? 'selected' : ''}`} onClick={() => handleSelect(mat.id)}>
            <img src={mat.image} alt={mat.name} />
            <h4>{mat.name}</h4>
            <p>{mat.description}</p>
            <ul>
              {mat.characteristics.map((c, i) => <li key={i}>{c}</li>)}
            </ul>
          </div>
        ))}
      </div>
    </div>
  );
}

const MaterialsChecklist = () => {
  const [hovered, setHovered] = React.useState(null);
  const [selected, setSelected] = React.useState([]);

  const toggleMaterial = (id) => {
    const updated = selected.includes(id)
      ? selected.filter(x => x !== id)
      : [...selected, id];
    setSelected(updated);

    // 🔁 Update the hidden input with the selected materials
    document.getElementById("materials").value = updated.join(", ");
  };

  return (
    <div className="materials-section mt-6">
      <h2 className="text-xl font-semibold mb-4">Select Materials</h2>
      <div className="flex flex-col md:flex-row bg-gray-100 p-4 rounded-lg">
        <div className="md:w-1/2 space-y-4">
          {materialData.map(mat => (
            <div key={mat.id}
              onMouseEnter={() => setHovered(mat)}
              onMouseLeave={() => setHovered(null)}
className={`flex items-center p-4 rounded-lg shadow-md w-70 mr-8 ${selected.includes(mat.id) ? 'ring-2 ring-purple-500' : ''}`}

            >
              <input
                type="checkbox"
                checked={selected.includes(mat.id)}
                onChange={() => toggleMaterial(mat.id)}
                className="mr-4"
              />
              <span>{mat.name}</span>
            </div>
          ))}
        </div>
        <div className="md:w-1/2 mt-4 md:mt-0 p-4 bg-white rounded-lg shadow-lg">
          {hovered ? (
            <>
              <img src={hovered.image} alt={hovered.name} className="w-full h-48 object-cover rounded" />
              <h3 className="text-lg font-bold mt-2">{hovered.name}</h3>
              <p>{hovered.description}</p>
              <ul className="list-disc ml-4 text-gray-700 pl-2">
                {hovered.characteristics.map((ch, idx) => <li key={idx}>{ch}</li>)}
              </ul>
            </>
          ) : (
            <p className="text-gray-500">Hover over a material to see its details.</p>
          )}
        </div>
      </div>
    </div>
  );
};


  ReactDOM.render(<MaterialsChecklist />, document.getElementById("materials-selection-root"));
</script>

<!-- Modal script -->
<script>
  <?php if (empty($logged_email)): ?>
    window.onload = function() {
      document.getElementById("loginModal").style.display = "block";
    };
  <?php endif; ?>
       document.querySelector(".about-btn").addEventListener("click", function () {
        let dropdown = document.getElementById("aboutDropdown");
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
      });
      document.querySelector('.login-btn').addEventListener('click', function () {
    const dropdown = document.getElementById('loginDropdown');
    dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
  });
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
