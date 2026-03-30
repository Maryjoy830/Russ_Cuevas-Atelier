<?php
session_start();

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Admin login check
    if ($email === 'admin@admin' && $password === 'admin') {
        header('Location: admin_appointments.php');
        exit();
    }

    // Otherwise, invalid credentials
    $_SESSION['login_error'] = "Invalid email or password.";
    header('Location: login.php');
    exit();
}

// Display login form with error message (this part should be in login.php)
$errors = [
    'login' => $_SESSION['login_error'] ?? '',
];
session_unset();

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
  <title>Login | Russ Cuevas</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">

</head>
<body>

  

  <!-- Login Form -->
  <div class="login-container">
    <h1>Login</h1>
    <form action="login_register.php" method="post">
      <?= showError($errors['login']); ?>

      <label for="email">Email</label>
      <input type="email" id="email" name="email" placeholder="Enter your email" required
        autocapitalize="off" autocomplete="off" autocorrect="off" required>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Enter your password" required
        autocapitalize="off" autocomplete="off" autocorrect="off" required>

      <div class="login-links">
          <a href="forgot_password.php" id="forgot-pass-link" class="login-link">Forgot your password?</a> 

      <div class="login-button">
          <button type="submit" name="login" id="loginbtn">Login</button>
      </div>

    
          <a href="signup.php" id="signup-link" class="login-link">Sign up for an account?</a>
    </div>
  </form>
</div>

</body>
</html>
