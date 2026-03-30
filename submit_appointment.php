<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function showMessageBox($message, $success = true) {
    $bgColor = $success ? "#d4edda" : "#f8d7da";
    $borderColor = $success ? "#28a745" : "#dc3545";
    $textColor = $success ? "#155724" : "#721c24";

    echo "
    <div style='
        max-width: 500px;
        margin: 100px auto;
        padding: 20px;
        border: 2px solid $borderColor;
        border-radius: 10px;
        background-color: $bgColor;
        color: $textColor;
        font-family: Arial, sans-serif;
        text-align: center;
    '>
        <h3>" . ($success ? "Success" : "Error") . "</h3>
        <p>$message</p>
        <a href='getAppointment.php' style='
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background-color: $borderColor;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        '>Back to Booking</a>
    </div>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $date = isset($_POST['date']) ? trim($_POST['date']) : '';
    $time = isset($_POST['time']) ? trim($_POST['time']) : '';
    $notes = isset($_POST['notes']) ? trim($_POST['notes']) : '';

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        showMessageBox("The email address you provided is not valid.", false);
    }

    // Connect to DB
    $conn = new mysqli("localhost", "root", "", "calendly_db");
    if ($conn->connect_error) {
        showMessageBox("Failed to connect to the database.", false);
    }

    // Check for duplicate appointment (same date and time)
    $checkStmt = $conn->prepare("SELECT COUNT(*) FROM appointment_requests WHERE date = ? AND time = ?");
    $checkStmt->bind_param("ss", $date, $time);
    $checkStmt->execute();
    $checkStmt->bind_result($count);
    $checkStmt->fetch();
    $checkStmt->close();

    if ($count > 0) {
        showMessageBox("Sorry, an appointment already exists for $date at $time. Please choose a different slot.", false);
    }

    // Proceed to send email and insert appointment
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'russcuevascouture08@gmail.com';
        $mail->Password   = 'nilc wpfr xxqs cfjr';  // Consider moving this out to env variable for security
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('russcuevascouture08@gmail.com', 'Couture Shop');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = "Appointment Request Received - Couture Shop";
        $mail->Body = "
            <p>Dear " . htmlspecialchars($name, ENT_QUOTES) . ",</p>
            <p>Thank you for booking an appointment with us at Couture Shop.</p>
            <p><strong>Date:</strong> $date<br><strong>Time:</strong> $time</p>
            <p>We will get back to you soon.</p>";
        $mail->AltBody = "Thank you for your appointment.";

        $mail->send();

        $stmt = $conn->prepare("INSERT INTO appointment_requests (name, email, date, time, notes, status) VALUES (?, ?, ?, ?, ?, ?)");
        $status = "Pending";
        $stmt->bind_param("ssssss", $name, $email, $date, $time, $notes, $status);

        if ($stmt->execute()) {
            showMessageBox("Your appointment was submitted successfully. Please check your email.");
        } else {
            showMessageBox("Database error: Unable to save your appointment.", false);
        }

        $stmt->close();
        $conn->close();

    } catch (Exception $e) {
        showMessageBox("Email could not be sent. Error: {$mail->ErrorInfo}", false);
    }
}
?>
