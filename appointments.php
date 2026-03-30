<?php
// Include PHPMailer
require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Database config
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "calendly_db";

// Create DB connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Show styled black & white message box using PT Serif font
function showMessageBox($message, $success = true) {
    $bgColor = "#ffffff";
    $borderColor = "#000000";
    $textColor = "#000000";

    echo "
    <style>
        @import url('https://fonts.googleapis.com/css2?family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&display=swap');
    </style>
    <div style='
        max-width: 500px;
        margin: 100px auto;
        padding: 20px;
        border: 2px solid $borderColor;
        border-radius: 10px;
        background-color: $bgColor;
        color: $textColor;
        font-family: \"PT Serif\", serif;
        font-size: 18px;
        text-align: center;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    '>
        <h3 style='margin-top: 0; font-weight: 700;'>" . ($success ? "Success" : "Error") . "</h3>
        <p style='margin-bottom: 20px;'>$message</p>
        <a href='getAppointment.php' style='
            display: inline-block;
            padding: 10px 25px;
            background-color: #000000;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 700;
            font-family: \"PT Serif\", serif;
        '>Back to Booking</a>
    </div>";
    exit;
}

// Email sending function with formatted content and container box
function sendEmail($email, $name, $subject, $body) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'russcuevascouture08@gmail.com';
        $mail->Password   = 'nilc wpfr xxqs cfjr'; // Your app password here
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('russcuevascouture08@gmail.com', 'Couture Shop');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        // Email body with PT Serif font and black & white styling inside a container box
        $mail->Body = "
        <html>
        <head>
            <style>
                @import url('https://fonts.googleapis.com/css2?family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&display=swap');
                body {
                    font-family: 'PT Serif', serif;
                    color: #000000;
                    background-color: #ffffff;
                    padding: 20px;
                }
                .container {
                    border: 2px solid #000000;
                    padding: 20px;
                    border-radius: 10px;
                    background-color: #ffffff;
                    box-shadow: 0 0 10px rgba(0,0,0,0.1);
                    max-width: 600px;
                    margin: 0 auto;
                }
                h2 {
                    font-weight: 700;
                }
                p {
                    font-size: 16px;
                    line-height: 1.5;
                }
                .footer {
                    margin-top: 30px;
                    font-size: 14px;
                    color: #555555;
                }
            </style>
        </head>
        <body>
            <div class='container'>
                $body
            </div>
            <div class='footer'>
                <p>Best regards,<br>Couture Shop</p>
            </div>
        </body>
        </html>
        ";

        $mail->AltBody = strip_tags($body . "\n\nBest regards,\nCouture Shop");

        $mail->send();
    } catch (Exception $e) {
        showMessageBox("Email could not be sent. Mailer Error: {$mail->ErrorInfo}", false);
    }
}

// Process Confirm action
if (isset($_POST['confirm'])) {
    $id = intval($_POST['id']);
    $status = "Confirmed";

    $stmt = $conn->prepare("UPDATE appointment_requests SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    $stmt = $conn->prepare("SELECT email, name, date, time FROM appointment_requests WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $email = $row['email'];
    $name = htmlspecialchars($row['name']);
    $date = htmlspecialchars($row['date']);
    $time = htmlspecialchars($row['time']);

    $subject = "Your Appointment Has Been Confirmed";
    $body = "<h2>Dear $name,</h2><p>Your appointment has been confirmed for <strong>$date at $time</strong>.</p>";
    sendEmail($email, $name, $subject, $body);

    showMessageBox("Appointment confirmed and email sent.");
}

// Process Reschedule action
if (isset($_POST['reschedule'])) {
    $id = intval($_POST['id']);
    $newDate = $_POST['new_date'];
    $newTime = $_POST['new_time'];
    $status = "Confirmed";

    $stmt = $conn->prepare("UPDATE appointment_requests SET date = ?, time = ?, status = ? WHERE id = ?");
    $stmt->bind_param("sssi", $newDate, $newTime, $status, $id);
    $stmt->execute();

    $stmt = $conn->prepare("SELECT email, name FROM appointment_requests WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $email = $row['email'];
    $name = htmlspecialchars($row['name']);
    $newDate = htmlspecialchars($newDate);
    $newTime = htmlspecialchars($newTime);

    $subject = "Your Appointment Has Been Rescheduled";
    $body = "<h2>Dear $name,</h2><p>Your appointment has been rescheduled to <strong>$newDate at $newTime</strong>.</p>";
    sendEmail($email, $name, $subject, $body);

    showMessageBox("Appointment has been rescheduled and email sent.");
}

// Process Cancel action
if (isset($_POST['cancel'])) {
    $id = intval($_POST['id']);
    $status = "Cancelled";

    $stmt = $conn->prepare("UPDATE appointment_requests SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    $stmt = $conn->prepare("SELECT email, name FROM appointment_requests WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $email = $row['email'];
    $name = htmlspecialchars($row['name']);

    $subject = "Your Appointment Has Been Cancelled";
    $body = "<h2>Dear $name,</h2><p>Your appointment has been cancelled.</p>";
    sendEmail($email, $name, $subject, $body);

    showMessageBox("Appointment has been cancelled and email sent.");
}

// Process Delete action
if (isset($_POST['delete'])) {
    $id = intval($_POST['id']);

    $stmt = $conn->prepare("DELETE FROM appointment_requests WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    showMessageBox("Appointment has been deleted.");
}

$conn->close();
?>
