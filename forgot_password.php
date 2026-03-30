<?php
require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
//require __DIR__ ."/vendor/autoload.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
//use Infobip\Configuration;
//use Infobip\Api\SmsApi;
//use Infobip\Model\SmsDestination;
//use Infobip\Model\SmsTextualMessage;
//use Infobip\Model\SmsAdvancedTextualRequest;
//commented use and requires are for infobip api support

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config.php';

if (!isset($conn) || $conn->connect_error) {
    die("Database connection failed. Please check your config.php file.");
}

$errors = [
  'login' => $_SESSION['login_error'] ?? '',
  'email' => $_SESSION['email_error'] ?? '',
  'phone' => $_SESSION['phone_error'] ?? '',
  'otp' => $_SESSION['otp_error'] ?? '',
  'general' => $_SESSION['general_error'] ?? ''
];

unset($_SESSION['login_error'], $_SESSION['email_error'], $_SESSION['phone_error'], $_SESSION['otp_error'], $_SESSION['general_error']);

function showError($error) {
  return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

$show_otp_form = isset($_SESSION['show_otp_form']) ? $_SESSION['show_otp_form'] : false;
$verification_method = isset($_SESSION['verification_method']) ? $_SESSION['verification_method'] : '';
$contact_value = isset($_SESSION['contact_value']) ? $_SESSION['contact_value'] : '';

function sendOTP($method, $contact) {
  // Generate 6-digit OTP
  $otp = rand(100000, 999999);
  
  // Store OTP in session
  $_SESSION['generated_otp'] = $otp;
  $_SESSION['otp_expiry'] = time() + (10 * 60); // OTP valid for 10 minutes
  
  if ($method === 'phone') {
    error_log("OTP sent via SMS to $contact: $otp");
	//$base_url = "d9493l.api.infobip.com";
	//$api_key = "550b3cc2899ba3beee5b3c76547d4149-fac20303-a495-4123-91b1-7e5afd444a6e";
	//$sms_configuration = new Configuration(host: $base_url, apiKey: $api_key);
	//$api = new SmsApi(config: $sms_configuration);
	//$destination = new SmsDestination(to: $contact);
	//$sms_body = 'Your verification code is: ' . $otp . '. You only have a limited time of 10 minutes to put this code';
	//$sms_body = new SmsTextualMessage(
	//	destinations: [$destination],
	//	text: $sms_body,
	//	from: "Russ Cuevas Couture"
	//);
	//$request = new SmsAdvancedTextualRequest(messages: [$sms_body]);
	
	//$response = $api->sendSmsMessage($request);
  } else {
	
	$email_body = 'Your verification code is: <b>' . $otp . '</b> <br>You only have a limited time of 10 minutes to put this code';
	$mail = new PHPMailer(true);
	try{
			
		$mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'russcuevascouture08@gmail.com';
        $mail->Password   = 'nilc wpfr xxqs cfjr'; // App password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('russcuevascouture08@gmail.com', 'Couture Shop');
        $mail->addAddress($contact);

        $mail->isHTML(true);

		$mail->WordWrap = 50;                                 // Set word wrap to 50 characters                                  // Set email format to HTML
		$mail->Subject = 'Password Reset Verification';
		$mail->Body    = $email_body;

		if(!$mail->send()) {
			error_log("Failed to send email to $contact");
		}
	} catch (Exception $e) {
		$error_emailmessage = "Message could not be sent. \nMailer Error: \n" . $mail->ErrorInfo;
		error_log($error_emailmessage);
	}
    
  }
  
  return $otp;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Handle change verification method
  if (isset($_POST['change_method'])) {
    // Reset the OTP form state
    $_SESSION['show_otp_form'] = false;
    unset($_SESSION['generated_otp'], $_SESSION['otp_expiry'], $_SESSION['verification_method'], $_SESSION['contact_value']);
    
    // Redirect to the forgot password page
    header("Location: forgot_password.php");
    exit();
  }
  
  if (isset($_POST['send_code'])) {
    $verification_method = $_POST['verification_method'] ?? '';
    $_SESSION['verification_method'] = $verification_method;
    
    if ($verification_method === 'email') {
      $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
      if (!$email) {
        $_SESSION['email_error'] = "Please enter a valid email address";
        header("Location: forgot_password.php");
        exit();
      }
      
      try {
        // Check if email exists in database
        $stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
        if (!$stmt) {
          throw new Exception("Database prepare failed: " . $conn->error);
        }
        
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows == 0) {
          $_SESSION['email_error'] = "Email not found in our records";
          header("Location: forgot_password.php");
          exit();
        }
        
        $_SESSION['contact_value'] = $email;
        $_SESSION['user_email'] = $email; // Store for password reset
        
        // Send OTP to email
        $otp = sendOTP('email', $email);
        
        // Update the users table if otp_code and otp_expiration columns exist
        $columns_result = $conn->query("SHOW COLUMNS FROM users LIKE 'otp_code'");
        if ($columns_result && $columns_result->num_rows > 0) {
          // Update the OTP in the database
          $expiry_time = date('Y-m-d H:i:s', $_SESSION['otp_expiry']);
          $update_stmt = $conn->prepare("UPDATE users SET otp_code = ?, otp_expiration = ? WHERE email = ?");
          $update_stmt->bind_param("sss", $otp, $expiry_time, $email);
          $update_stmt->execute();
        }
        
        
        // Simulate email sending
        $_SESSION['show_otp_form'] = true;
        header("Location: forgot_password.php");
        exit();
      } catch (Exception $e) {
        $_SESSION['general_error'] = "System error: " . $e->getMessage();
        header("Location: forgot_password.php");
        exit();
      }
      
    } elseif ($verification_method === 'phone') {
      $phone = preg_replace('/[^0-9]/', '', $_POST['phone'] ?? '');
      if (strlen($phone) < 10) {
        $_SESSION['phone_error'] = "Please enter a valid phone number";
        header("Location: forgot_password.php");
        exit();
      }
      
      try {
        // Check if phone exists in database
        $stmt = $conn->prepare("SELECT email FROM users WHERE contact = ?");
        if (!$stmt) {
          throw new Exception("Database prepare failed: " . $conn->error);
        }
        
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows == 0) {
          $_SESSION['phone_error'] = "Phone number not found in our records";
          header("Location: forgot_password.php");
          exit();
        }
  
        $stmt = $conn->prepare("SELECT email FROM users WHERE contact = ?");
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        $_SESSION['contact_value'] = $phone;
        $_SESSION['user_email'] = $user['email']; 
   
        $otp = sendOTP('phone', $phone);
        
        $columns_result = $conn->query("SHOW COLUMNS FROM users LIKE 'otp_code'");
        if ($columns_result && $columns_result->num_rows > 0) {
          // Update the OTP in the database
          $expiry_time = date('Y-m-d H:i:s', $_SESSION['otp_expiry']);
          $update_stmt = $conn->prepare("UPDATE users SET otp_code = ?, otp_expiration = ? WHERE email = ?");
          $update_stmt->bind_param("sss", $otp, $expiry_time, $user['email']);
          $update_stmt->execute();
        }
        
        
        // Simulate SMS sending
        $_SESSION['show_otp_form'] = true;
        header("Location: forgot_password.php");
        exit();
      } catch (Exception $e) {
        $_SESSION['general_error'] = "System error: " . $e->getMessage();
        header("Location: forgot_password.php");
        exit();
      }
    } else {
      $_SESSION['general_error'] = "Please select a verification method";
      header("Location: forgot_password.php");
      exit();
    }
  }
  
  // Handle OTP verification
  if (isset($_POST['verify_otp'])) {
    $user_otp = $_POST['otp'] ?? '';
    $stored_otp = $_SESSION['generated_otp'] ?? '';
    $otp_expiry = $_SESSION['otp_expiry'] ?? 0;
    
    if (empty($user_otp)) {
      $_SESSION['otp_error'] = "Please enter the OTP";
      header("Location: forgot_password.php");
      exit();
    }
    
    if (time() > $otp_expiry) {
      $_SESSION['otp_error'] = "OTP has expired. Please request a new one";
      $_SESSION['show_otp_form'] = false;
      header("Location: forgot_password.php");
      exit();
    }
    
    if ($user_otp != $stored_otp) {
      $_SESSION['otp_error'] = "Invalid OTP. Please try again";
      header("Location: forgot_password.php");
      exit();
    }
    
    // OTP verified successfully
    $_SESSION['otp_verified'] = true;
    $_SESSION['show_otp_form'] = false;
    
    // Redirect to reset password page
    header("Location: reset_password.php");
    exit();
  }
  
  // Handle resend OTP
  if (isset($_POST['resend_otp'])) {
    $method = $_SESSION['verification_method'] ?? '';
    $contact = $_SESSION['contact_value'] ?? '';
    
    if (empty($method) || empty($contact)) {
      $_SESSION['general_error'] = "Session expired. Please try again.";
      $_SESSION['show_otp_form'] = false;
      header("Location: forgot_password.php");
      exit();
    }
    
    // Send new OTP
    $new_otp = sendOTP($method, $contact);
    
    $_SESSION['otp_resent'] = true;
    $_SESSION['show_otp_form'] = true;
    header("Location: forgot_password.php");
    exit();
  }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password | Russ Cuevas</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
  
  <style>
    :root {
      --primary-color: #000000;
      --secondary-color: #ffffff;
      --accent-color: #444444;
      --border-color: #dddddd;
      --error-color: #ff3333;
      --success-color: #33cc33;
      --primary-color_: #2a2a36;
      --secondary-color_: #37383c;
      --background-color: #f7f7f7;
      --text-color: #000;
      --white-color: #fff;
    }
    
    body {
      background-color: #f5f5f5;
      font-family: "PT Serif", serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      padding: 20px;
    }
    
    .forgotpass-container {
      width: 100%;
      max-width: 480px;
      padding: 30px;
      border-radius: 8px;
      font-size: 16px;
      box-shadow: 0 0 20px rgba(0,0,0,0.1);
      background-color: var(--secondary-color);
    }
    
    .forgotpass-container h1 {
      text-align: center;
      margin-bottom: 30px;
      color: var(--primary-color);
      font-size: 32px;
    }
    
    .email-container {
      background-color: #f9f9f9;
      border: 1px solid #e9e9e9;
      border-radius: 6px;
      padding: 20px;
      margin-bottom: 25px;
      text-align: center;
    }
    
    .email-container p {
      margin: 0 0 15px 0;
      font-size: 16px;
    }
    
    .email-address {
      font-weight: bold;
      color: var(--primary-color);
      word-break: break-all;
    }
    
    .verification-code-input {
      width: 100%;
      padding: 14px;
      border: 1px solid var(--border-color);
      border-radius: 4px;
      font-size: 18px;
      text-align: center;
      margin-bottom: 20px;
      letter-spacing: 2px;
    }
    
    .code-expiry {
      color: #777;
      font-size: 14px;
      margin-bottom: 20px;
      text-align: center;
    }
    
    .method-selector {
      display: none;
      margin-bottom: 20px;
      border-radius: 5px;
      overflow: hidden;
      height: 50px;
      border: 1px solid var(--border-color);
    }
    
    .method-selector label {
      flex: 1;
      padding: 14px;
      text-align: center;
      cursor: pointer;
      font-size: 18px;
      transition: all 0.3s ease;
      background: var(--secondary-color);
      color: var(--primary-color);
      height: 100%;
    }
    
    .method-selector input[type="radio"] {
      display: none;
    }
    
    .method-selector input[type="radio"]:checked + label {
      background: var(--primary-color);
      color: var(--secondary-color);
    }
    
    .input-field {
      margin-bottom: 20px;
    }
    
    .input-field label {
      display: block;
      margin-bottom: 8px;
      font-size: 18px;
      color: var(--primary-color);
    }
    
    .input-field input {
      width: 100%;
      padding: 12px;
      border: 1px solid var(--border-color);
      border-radius: 4px;
      font-size: 18px;
      text-transform: none !important;
    }
    
    .input-field input:focus {
      outline: none;
      border-color: var(--primary-color);
    }
    
    .otp-inputs {
      display: flex;
      justify-content: space-between;
      margin-bottom: 20px;
    }
    
    .otp-input {
      width: 40px;
      height: 40px;
      text-align: center;
      font-size: 1.2rem;
      border: 1px solid var(--border-color);
      border-radius: 5px;
      text-transform: none !important;
    }
    
    .otp-timer {
      font-size: 0.9rem;
      text-align: center;
      margin-bottom: 20px;
      color: var(--accent-color);
    }
    
    .error-message {
      color: var(--error-color);
      font-size: 0.9rem;
      margin-top: 5px;
    }
    
    .success-message {
      color: var(--success-color);
      font-size: 1rem;
      margin-top: 5px;
      text-align: center;
    }
    
    .form-buttons {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .form-buttons button {
      padding: 12px 25px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
      font-family: "PT Serif", serif;
      transition: all 0.3s ease;
    }
    
    .form-buttons button:first-child {
      background-color: var(--primary-color);
      color: var(--secondary-color);
    }
    
    .form-buttons button:first-child:hover {
      background-color: #333333;
    }
    
    .form-buttons button:last-child {
      background-color: #f1f1f1;
      color: var(--primary-color);
    }
    
    .form-buttons button:last-child:hover {
      background-color: #dddddd;
    }
    
    .form-buttons button:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }
    
    .button-primary {
      width: 100%;
      padding: 15px;
      font-family: "PT Serif", serif;
      background-color: var(--primary-color_);
      color: var(--white-color);
      border: none;
      border-radius: 6px;
      font-size: 18px;
      margin-top: 10px;
      font-weight: 500;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    
    .button-primary:hover {
      background-color: var(--secondary-color_);
    }
    
    .login-links {
      display: flex;
      justify-content: center;
      margin-top: 20px;
    }
    
    .login-link {
      color: var(--primary-color);
      text-decoration: none;
      font-size: 16px;
    }
    
    .login-link:hover {
      text-decoration: underline;
    }
    
    .text-button {
      background: none;
      border: none;
      color: var(--primary-color);
      text-decoration: none;
      cursor: pointer;
      font-size: 16px;
      padding: 0;
      font-family: inherit;
    }
    
    .text-button:hover {
      text-decoration: underline;
    }
    
    h1, h3 {
      color: var(--primary-color);
      
    }
    
    h3 {
      margin-bottom: 20px;
    }
  </style>
</head>
<body>
  <!-- Forgot Password Form -->
  <div class="forgotpass-container">
    <h1>Forgot Password</h1>
    
    <?php if (isset($_SESSION['otp_resent']) && $_SESSION['otp_resent']): ?>
      <p class="success-message">OTP has been resent successfully!</p>
      <?php unset($_SESSION['otp_resent']); ?>
    <?php endif; ?>
    
    <?php echo showError($errors['general']); ?>
    
    <?php if (!$show_otp_form): ?>
    <!-- Step 1: Select verification method and submit contact info -->
    <form action="forgot_password.php" method="post">
      <div class="method-selector">
        <input type="radio" id="email-method" name="verification_method" value="email" checked style="display: none;">
        <label for="email-method">Email Verification</label>
      </div>
      
      <div class="input-field email-field">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="Enter your registered email" required>
        <?php echo showError($errors['email']); ?>
      </div>
      
      <div class="input-field phone-field" style="display: none;">
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" placeholder="Enter your registered phone number">
        <?php echo showError($errors['phone']); ?>
      </div>
      
      <button type="submit" name="send_code" id="sendCodeBtn" class="button-primary">Send Verification Code</button>
      
      <div class="login-links">
        <a href="login.php" class="login-link">Back to Login</a>
      </div>
    </form>
    
    <?php else: ?>
    <!-- Step 2: OTP Verification -->
    <form action="forgot_password.php" method="post">
      <h3>Email Verification</h3>
      
      <div class="email-container">
        <p>We've Sent A Verification Code To</p>
        <p class="email-address"><?php echo htmlspecialchars($contact_value); ?></p>
        <div class="input-field" style="margin-top: 20px; margin-bottom: 10px;">
          <input type="text" id="otp" name="otp" class="verification-code-input" placeholder="Enter 6-digit verification code" maxlength="6" required>
        </div>
        <div class="code-expiry">
          Code Expires In: <span id="timer">9:21</span>
        </div>
      </div>
      
      <?php echo showError($errors['otp']); ?>
      
      <div class="form-buttons">
        <button type="submit" name="verify_otp">Verify Code</button>
        <button type="submit" name="resend_otp" id="resendBtn">Resend Code</button>
      </div>
      
    
    </form>
    <?php endif; ?>
    
  </div>

  <script>
    // Toggle visibility of email/phone fields based on selected method
    document.addEventListener('DOMContentLoaded', function() {
      const emailRadio = document.getElementById('email-method');
      const phoneRadio = document.getElementById('phone-method');
      const emailField = document.querySelector('.email-field');
      const phoneField = document.querySelector('.phone-field');
      
      if (emailRadio && phoneRadio) {
        emailRadio.addEventListener('change', function() {
          emailField.style.display = 'block';
          phoneField.style.display = 'none';
          document.getElementById('email').required = true;
          document.getElementById('phone').required = false;
        });
        
        phoneRadio.addEventListener('change', function() {
          emailField.style.display = 'none';
          phoneField.style.display = 'block';
          document.getElementById('email').required = false;
          document.getElementById('phone').required = true;
        });
      }
      
      // OTP Timer functionality
      const timerDisplay = document.getElementById('timer');
      const resendBtn = document.getElementById('resendBtn');
      
      if (timerDisplay && resendBtn) {
        let timeLeft = 600; // 10 minutes in seconds
        
        const countdown = setInterval(function() {
          if (timeLeft <= 0) {
            clearInterval(countdown);
            timerDisplay.textContent = "Expired";
            resendBtn.disabled = false;
            return;
          }
          
          const minutes = Math.floor(timeLeft / 60);
          const seconds = timeLeft % 60;
          
          timerDisplay.textContent = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
          timeLeft--;
        }, 1000);
        
        // Enable resend button after 1 minute
        setTimeout(function() {
          resendBtn.disabled = false;
        }, 60000);
      }
    });
  </script>
</body>
</html>