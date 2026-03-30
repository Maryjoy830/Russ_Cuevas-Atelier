<?php
session_start();
require_once 'config.php'; // Include database connection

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

// Check if user is authorized to access this page
if (!isset($_SESSION['otp_verified']) || $_SESSION['otp_verified'] !== true) {
    // Redirect to forgot password page if not verified
    header("Location: forgot_password.php");
    exit();
}

// Make sure we have the user's email stored from verification
if (!isset($_SESSION['user_email'])) {
    $_SESSION['general_error'] = "User information missing. Please try the password reset process again.";
    header("Location: forgot_password.php");
    exit();
}

$errors = [
    'password' => $_SESSION['password_error'] ?? '',
    'confirm' => $_SESSION['confirm_error'] ?? '',
    'general' => $_SESSION['general_error'] ?? '',
];

// Reset session errors
if (isset($_SESSION['password_error'])) unset($_SESSION['password_error']);
if (isset($_SESSION['confirm_error'])) unset($_SESSION['confirm_error']);
if (isset($_SESSION['general_error'])) unset($_SESSION['general_error']);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $has_error = false;
    
    // Validate password
    if (strlen($password) < 8) {
        $_SESSION['password_error'] = "Password must be at least 8 characters long";
        $has_error = true;
    }
    
    // Validate password confirmation
    if ($password !== $confirm_password) {
        $_SESSION['confirm_error'] = "Passwords do not match";
        $has_error = true;
    }
    
    if (!$has_error) {
        // Update user's password in the database
        $email = $_SESSION['user_email'];
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $hashed_password, $email);
        
        if ($stmt->execute()) {
            $_SESSION['password_reset_success'] = true;
            
            // Clear verification sessions
            unset($_SESSION['otp_verified']);
            unset($_SESSION['verification_method']);
            unset($_SESSION['contact_value']);
            unset($_SESSION['user_email']);
            unset($_SESSION['generated_otp']);
            unset($_SESSION['otp_expiry']);
            
            // Redirect to login page with success message
            $_SESSION['login_error'] = "Password has been reset successfully. Please login with your new password.";
            header("Location: login.php");
            exit();
        } else {
            $_SESSION['general_error'] = "Failed to update password. Please try again.";
            header("Location: reset_password.php");
            exit();
        }
    } else {
        // Redirect back to this page to show errors
        header("Location: reset_password.php");
        exit();
    }
}

function showError($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Russ Cuevas</title>
	<link rel="stylesheet" href="style2.css">
	 <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
	 <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
	 <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    
    <style>
        .reset-password-container {
            max-width: 480px;
            margin: 150px auto;
            padding: 30px;
            height: 440px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            background-color: white;
        }
        
        
        .input-field {
            margin-bottom: 20px;
        }
        
        
        .password-field {
            position: relative;
        }
        
        .password-field i {
            position: absolute;
            right: 15px;
            top: 40px;
            cursor: pointer;
            color: #888;
        }
        
        .password-strength {
            margin-top: 5px;
            height: 5px;
            background: #eee;
            border-radius: 3px;
            margin-bottom: 10px;
        }
        
        .password-strength-meter {
            height: 100%;
            border-radius: 3px;
            transition: width 0.3s ease;
            
        }

        .Con_pass {
            width: 100%;
            padding: 10px;
            margin-bottom: 0px;
            border: 1px solid #000;
            border-radius: 6px;
            font-size: 18px;
        }
        
        .Pass{
            width: 100%;
            padding: 10px;
            margin-bottom: 0px;
            border: 1px solid #000;
            border-radius: 6px;
            font-size: 18px;
        }
        .weak {
            background-color: #e74c3c;
            width: 25%;
        }
        
        .medium {
            background-color: #f39c12;
            width: 50%;
        }
        
        .strong {
            background-color: #3498db;
            width: 75%;
        }
        
        .very-strong {
            background-color: #2ecc71;
            width: 100%;
        }
        
        .password-info {
            font-size: 0.8rem;
            color: #888;
        }
        
        .error-message {
            color: #e74c3c;
            font-size: 0.9rem;
            margin-top: 5px;
        }
        
        .login-button button {
            width: 100%;
            padding: 15px;
            font-family: Playfair Display, serif;
            background-color: var(--primary-color);
            color: var(--white-color);
            border: none;
            border-radius: 6px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        .login-button button:hover {
           background-color: var(--secondary-color);
        }

        .reset-password-container h1 {
            text-align: center;
            font-size: 40px;
            color: #111;
            margin-bottom: 2rem;
            letter-spacing: 2px;
        }
    </style>
</head>
<body>

    <!-- Header copied in directly -->
    <header>
  <nav class="navbar">
    <a href="RC.php" class="logo">
      <img src="img/RC_logo.jpg" alt="Russ Cuevas Logo">
    </a>

    <div class="menu-toggle" id="mobile-menu">
      <span class="bar"></span>
      <span class="bar"></span>
      <span class="bar"></span>
    </div>

    <div class="navbtns">
      <a href="RC.php">Gallery</a>
      <a class="about-btn">About Us</button>
		<ul class="dropdown-menu" id="aboutDropdown" style="display: none;">
			
				<li onclick="location.href = 'faq.php';">FAQ</li>
				<li onclick="location.href = 'terms.php';">Terms and Conditions</li>
				<li onclick="location.href = 'privacy.php';">Private Policy</li>
		</ul>
      <a href="getAppointment.php">Book Appointment</a>
      <a href="getAQuote.php">Get A Quote</a>
    </div>
	
	 <div class="icons">
  <div class="dropdown">
    <a class="login-btn">
      <img src="img/user.png" alt="User Profile" width="40" height="40">
    </a>
    <div class="dropdown-content">
      <ul class="dropdown-menu" id="loginDropdown" style="display: none;">
        <?php if (empty($logged_email)) { ?>
          <a href="login.php"><li>Log In</li></a>
        <?php } else { ?>
          <a href="?logOut"><li>Log Out</li></a>
        <?php } ?>
        <a href="signup.php"><li>Sign Up</li></a>
      </ul>
    </div>
  </div>
</div>

    

  </nav>
</header>

    <!-- Reset Password Form -->
    <div class="reset-password-container">
       <center> <h1 >Reset Password</h1></center>
        
        <?php echo showError($errors['general']); ?>
        
        <form action="reset_password.php" method="post">
            <div class="password-field input-field">
                <label for="password">New Password</label><br>
                <input class = "Pass" type="password" id="password" name="password" placeholder="Enter new password" required>
                <i class="fas fa-eye-slash toggle-password" data-target="password"></i><br>
                <?php echo showError($errors['password']); ?>
                
                <div class="password-strength">
                    <div class="password-strength-meter" id="passwordStrengthMeter"></div>
                </div>
                
                <p class="password-info" id="passwordInfo">Password should be at least 8 characters</p>
            </div>
            
            <div class="password-field input-field">
                <label for="confirm_password">Confirm Password</label><br>
                <input class="Con_pass" type="password" id="confirm_password" name="confirm_password" placeholder="Confirm new password" required>
                <i class="fas fa-eye-slash toggle-password" data-target="confirm_password"></i>
                <?php echo showError($errors['confirm']); ?>
            </div>
            
            <div class="login-button">
                <button type="submit">Reset Password</button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle password visibility
            const toggleButtons = document.querySelectorAll('.toggle-password');
            
            toggleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const passwordInput = document.getElementById(targetId);
                    
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        this.classList.remove('fa-eye-slash');
                        this.classList.add('fa-eye');
                    } else {
                        passwordInput.type = 'password';
                        this.classList.remove('fa-eye');
                        this.classList.add('fa-eye-slash');
                    }
                });
            });
            
            // Password strength checker
            const passwordInput = document.getElementById('password');
            const strengthMeter = document.getElementById('passwordStrengthMeter');
            const passwordInfo = document.getElementById('passwordInfo');
            
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                let tips = [];
                
                // Length check
                if (password.length >= 8) {
                    strength += 1;
                } else {
                    tips.push("at least 8 characters");
                }
                
                // Uppercase check
                if (/[A-Z]/.test(password)) {
                    strength += 1;
                } else {
                    tips.push("uppercase letter");
                }
                
                // Lowercase check
                if (/[a-z]/.test(password)) {
                    strength += 1;
                } else {
                    tips.push("lowercase letter");
                }
                
                // Number check
                if (/[0-9]/.test(password)) {
                    strength += 1;
                } else {
                    tips.push("number");
                }
                
                // Special character check
                if (/[^A-Za-z0-9]/.test(password)) {
                    strength += 1;
                } else {
                    tips.push("special character");
                }
                
                // Update strength meter
                strengthMeter.className = 'password-strength-meter';
                
                if (password.length === 0) {
                    strengthMeter.style.width = '0%';
                    passwordInfo.textContent = "Password should be at least 8 characters";
                } else {
                    if (strength <= 2) {
                        strengthMeter.classList.add('weak');
                        passwordInfo.textContent = "Weak - Add " + tips.join(", ");
                    } else if (strength === 3) {
                        strengthMeter.classList.add('medium');
                        passwordInfo.textContent = "Medium - Add " + tips.join(", ");
                    } else if (strength === 4) {
                        strengthMeter.classList.add('strong');
                        passwordInfo.textContent = "Strong - Add " + tips.join(", ");
                    } else {
                        strengthMeter.classList.add('very-strong');
                        passwordInfo.textContent = "Very Strong";
                    }
                }
            });
            
            // Check password match
            const confirmInput = document.getElementById('confirm_password');
            
            confirmInput.addEventListener('input', function() {
                if (passwordInput.value !== this.value) {
                    this.setCustomValidity('Passwords do not match');
                } else {
                    this.setCustomValidity('');
                }
            });
        });
		
		// Mobile menu toggle
	  document.getElementById('mobile-menu').addEventListener('click', function () {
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
</body>
</html>