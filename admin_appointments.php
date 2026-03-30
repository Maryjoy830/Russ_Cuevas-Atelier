<?php
// Show errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);


// DB connection
$conn = new mysqli("localhost", "root", "", "calendly_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);


// Connect to user_db for user management
$user_conn = new mysqli("localhost", "root", "", "user_db");
if ($user_conn->connect_error) die("Connection failed: " . $user_conn->connect_error);


// Include PHPMailer
require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


// Function to send email
function sendEmail($to, $subject, $body) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'russcuevascouture08@gmail.com';        // Your Gmail address
        $mail->Password   = 'nilc wpfr xxqs cfjr';                  // Your Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;


        $mail->setFrom('russcuevascouture08@gmail.com', 'Appointment Admin'); // Match sender to SMTP user
        $mail->addAddress($to);


        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;


        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}


// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Appointment actions
    if (isset($_POST['appointment_action'], $_POST['id'])) {
        $id = intval($_POST['id']);
        $action = $_POST['appointment_action'];


        $result = $conn->query("SELECT * FROM appointment_requests WHERE id = $id");
        if ($result->num_rows === 0) {
            echo json_encode(['message' => 'Appointment not found.']);
            exit;
        }
        $row = $result->fetch_assoc();
        $email = $row['email'];
        $name = $row['name'];


        if ($action === 'confirm') {
            $stmt = $conn->prepare("UPDATE appointment_requests SET status = 'Confirmed' WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();


            $subject = "Appointment Confirmed";
            $body = "Hi $name,<br><br>Your appointment on <b>{$row['date']}</b> at <b>{$row['time']}</b> has been <strong>confirmed</strong>.<br><br>Thank you!";
            sendEmail($email, $subject, $body);


            echo json_encode(['message' => "Appointment confirmed and email sent.", 'status' => 'Confirmed']);
            exit;
        } elseif ($action === 'reschedule' && isset($_POST['new_date'], $_POST['new_time'])) {
            $new_date = $_POST['new_date'];
            $new_time = $_POST['new_time'];
            $stmt = $conn->prepare("UPDATE appointment_requests SET date = ?, time = ?, status = 'Rescheduled' WHERE id = ?");
            $stmt->bind_param("ssi", $new_date, $new_time, $id);
            $stmt->execute();


            $subject = "Appointment Rescheduled";
            $body = "Hi $name,<br><br>Your appointment has been <strong>rescheduled</strong> to <b>$new_date</b> at <b>$new_time</b>.<br><br>Thank you!";
            sendEmail($email, $subject, $body);


            echo json_encode(['message' => "Appointment rescheduled and email sent.", 'status' => 'Rescheduled']);
            exit;
        } elseif ($action === 'cancel') {
            $stmt = $conn->prepare("UPDATE appointment_requests SET status = 'Cancelled' WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();


            $subject = "Appointment Cancelled";
            $body = "Hi $name,<br><br>Your appointment on <b>{$row['date']}</b> at <b>{$row['time']}</b> has been <strong>cancelled</strong>.<br><br>If this is a mistake, feel free to rebook.";
            sendEmail($email, $subject, $body);


            echo json_encode(['message' => "Appointment cancelled and email sent.", 'status' => 'Cancelled']);
            exit;
        } elseif ($action === 'delete') {
            $stmt = $conn->prepare("DELETE FROM appointment_requests WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();


            echo json_encode(['message' => "Appointment deleted.", 'status' => 'Deleted']);
            exit;
        }
    }


    // Quote requests: delete and send quote
    if (isset($_POST['quote_action'], $_POST['id'])) {
        $id = intval($_POST['id']);
        $action = $_POST['quote_action'];


        if ($action === 'delete') {
            $stmt = $conn->prepare("DELETE FROM quote_requests WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();


            echo json_encode(['message' => 'Quote request deleted.']);
            exit;
        }


        if ($action === 'send_quote' && isset($_POST['price_quote'])) {
            $price_quote = trim($_POST['price_quote']);


            $stmt = $conn->prepare("UPDATE quote_requests SET price_quote = ? WHERE id = ?");
            $stmt->bind_param("si", $price_quote, $id);
            $stmt->execute();


            $result = $conn->query("SELECT name, email FROM quote_requests WHERE id = $id");
            if ($result->num_rows === 0) {
                echo json_encode(['message' => 'Quote request not found.']);
                exit;
            }
            $row = $result->fetch_assoc();


            $to = $row['email'];
            $name = $row['name'];
            $subject = "Your Price Quote from Russ Cuevas Couture";
            $body = "
                Hi $name,<br><br>
                Thank you for your quote request.<br>
                We are pleased to provide you with a price quote of: <strong>₱ $price_quote</strong>.<br><br>
                Please reply if you have any questions or would like to proceed.<br><br>
                Best regards,<br>
                Russ Cuevas Couture
            ";


            $mailSent = sendEmail($to, $subject, $body);
            if ($mailSent) {
                echo json_encode(['message' => 'Price quote sent and saved.']);
            } else {
                echo json_encode(['message' => 'Failed to send email, but quote was saved.']);
            }
            exit;
        }
    }
   
    // User account actions
    if (isset($_POST['user_action'], $_POST['user_id'])) {
        $user_id = intval($_POST['user_id']);
        $action = $_POST['user_action'];


        if ($action === 'delete') {
            $stmt = $user_conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();


            echo json_encode(['message' => 'User account deleted.']);
            exit;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['filter_start_date'], $_POST['filter_end_date'])) {
    $start_date = $_POST['filter_start_date'];
    $end_date = $_POST['filter_end_date'];

    // Validate and sanitize dates
    $start_date = date('Y-m-d', strtotime($start_date));
    $end_date = date('Y-m-d', strtotime($end_date));

    // Use the correct table and column names
    $sql = "SELECT * FROM appointment_requests WHERE date BETWEEN ? AND ? ORDER BY date ASC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ss', $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();

    // Output HTML rows
while ($row = $result->fetch_assoc()) {
    $status_class = 'row-status-' . htmlspecialchars($row['status']); // sanitize for safety
    echo "<tr id='appointment-row-{$row['id']}' class='{$status_class}'>";
    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
    echo "<td>" . htmlspecialchars($row['date']) . "</td>";
    echo "<td>" . htmlspecialchars($row['time']) . "</td>";
    echo "<td>" . htmlspecialchars($row['notes']) . "</td>";
    echo "<td>" . htmlspecialchars($row['status']) . "</td>";
    echo "<td>
            <input type='date' id='date-{$row['id']}'>
            <input type='time' id='time-{$row['id']}'>
            <button class='btn btn-reschedule' onclick='reschedule({$row['id']})'>Reschedule</button>
            <button class='btn btn-confirm' onclick='confirmAppointment({$row['id']})'>Confirm</button>
            <button class='btn btn-cancel' onclick='cancelAppointment({$row['id']})'>Cancel</button>
            <button class='btn btn-delete' onclick='deleteAppointment({$row['id']})'>Delete</button>
          </td>";
    echo "</tr>";
}

    exit(); // Only return the filtered rows
}


// Fetch data for display
$appointments = $conn->query("SELECT * FROM appointment_requests ORDER BY date, time");
$quotes = $conn->query("SELECT * FROM quote_requests ORDER BY submitted_at DESC");
$users = $user_conn->query("SELECT * FROM users ORDER BY created_at ASC");
?>


<!DOCTYPE html>
<html lang="en">
<head>
   
<meta charset="UTF-8" />
<title>Admin - Manage Appointments, Quotes & Users</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>


<style>
    body {
    font-family: 'Segoe UI', sans-serif;
    background: #f1f3f5;
    padding: 30px;
}
h1 {
    text-align: center;
    color: #000;            /* White text */
    padding: 15px 0;
    font-family: 'Georgia', serif; /* Changed font style */
    font-size: 28px;
    border-radius: 5px;
    margin-bottom: 30px;
}


/* Tabs */
.tabs {
    display: flex;
    border-bottom: 2px solid #ccc;
    margin-bottom: 20px;
}
.tab {
    padding: 10px 20px;
    cursor: pointer;
    background-color: #f9f9f9;
    border: 1px solid #ccc;
    border-radius: 5px 5px 0 0;
    user-select: none;
}
.tab.active {
    background-color: #fff;
    border-bottom: none;
    font-weight: bold;
}
.tab-content {
    display: none;
}
.tab-content.active {
    display: block;
}


table {
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    margin-top: 20px;
    border-collapse: collapse;
}
th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}
th {
    background:rgb(0, 0, 0);
    color: white;
}


input[type="date"], input[type="time"], input.price-quote-input {
    padding: 6px;
    border: 1px solid #ccc;
    border-radius: 5px;
}
input.price-quote-input {
    width: 100px;
    margin-right: 6px;
    height:30px;
    text-align: center;        
    line-height: 30px;          
    vertical-align: middle;      
    padding: 0;                  
}


/* Buttons */
.btn {
    padding: 8px 12px;
    margin: 2px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.9rem;
    font-weight: bold;
    transition: all 0.3s ease;
}

.btn-reschedule {
    background-color: #5a5a5a; /* dark light gray */
    color: white;
    border: 1px solid #555;
}
.btn-reschedule:hover {
    background-color: #7d7d7d;
    box-shadow: 0 2px 4px rgba(0,0,0,0.4);
}

.btn-confirm {
    background-color: #2e2e2e; /* color of previous reschedule */
    color: white;
    border: 1px solid #444;
}
.btn-confirm:hover {
    background-color: #444;
    box-shadow: 0 2px 4px rgba(0,0,0,0.5);
}

.btn-cancel {
    background-color: #dcdcdc; /* light light gray */
    color: #111;
    border: 1px solid #bbb;
}
.btn-cancel:hover {
    background-color: #cfcfcf;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.btn-delete {
    background-color: #555;
    color: white;
    border: 1px solid #444;
}
.btn-delete:hover {
    background-color: #444;
    box-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.btn-send-quote {
    background-color: #222;
    color: white;
    border: 1px solid #444;
}
.btn-send-quote:hover {
    background-color: #333;
    box-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

/* Table row styles based on status (monochrome) */
tr.row-status-Confirmed {
    background-color: #2e2e2e; /* match .btn-confirm */
    color: #fff;
    border-left: 4px solid #444;
}
tr.row-status-Confirmed input,
tr.row-status-Confirmed button {
    color: #111;
    background-color: #f9f9f9;
    border: 1px solid #ddd;
}

tr.row-status-Rescheduled {
    background-color: #5a5a5a; /* dark light gray */
    color: #fff;
    border-left: 4px solid #555;
}
tr.row-status-Rescheduled input,
tr.row-status-Rescheduled button {
    color: #111;
    background-color: #f6f6f6;
    border: 1px solid #ddd;
}

tr.row-status-Cancelled {
    background-color: #dcdcdc; /* light light gray */
    color: #111;
    border-left: 4px solid #bbb;
}
tr.row-status-Cancelled input,
tr.row-status-Cancelled button {
    color: #111;
    background-color: #fff;
    border: 1px solid #ccc;
}

tr.row-status-Deleted {
    background-color: #888;
    color: white;
    border-left: 4px solid #666;
    opacity: 0.8;
}
tr.row-status-Deleted input,
tr.row-status-Deleted button {
    color: #111;
    background-color: #f5f5f5;
    border: 1px solid #ddd;
}

/* Bottom borders */
tr.row-status-Confirmed td { border-bottom: 1px solid #444; }
tr.row-status-Rescheduled td { border-bottom: 1px solid #555; }
tr.row-status-Cancelled td { border-bottom: 1px solid #bbb; }
tr.row-status-Deleted td { border-bottom: 1px solid #666; }

/* Hover effects for rows */
tr.row-status-Confirmed:hover { background-color: #444; }
tr.row-status-Rescheduled:hover { background-color: #7d7d7d; }
tr.row-status-Cancelled:hover { background-color: #cfcfcf; }
tr.row-status-Deleted:hover { background-color: #777; }



/* Price quote cell colored green if price quote exists */
.price-quote-filled {
    background-color:rgb(48, 49, 48);
    color: white;
}
.price-quote-filled input.price-quote-input {
    background-color: transparent;
    color: white;
    border-color: white;
}


/* Add animation for row updates */
@keyframes highlight {
    0% { background-color: transparent; }
    50% { background-color: rgba(255, 255, 0, 0.3); }
    100% { background-color: transparent; }
}
.highlight {
    animation: highlight 2s;
}


/* Password field style */
.password-field {
    font-family: monospace;
    color: #888;
    letter-spacing: 1px;
}

#filter-container {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 15px;
}

#filter-container label {
    font-weight: bold;
}

#filter-container input[type="date"] {
    padding: 5px;
    width: 160px;
    font-size: 14px;
}

#filter-container button {
    padding: 6px 14px;
    font-size: 14px;
    cursor: pointer;
    border: 1px solid #ccc;
    background-color: #f1f1f1;
    border-radius: 4px;
    transition: background-color 0.3s;
}

#filter-container button:hover {
    background-color: #e2e2e2;
}

</style>
</head>
<body>


<h1>Manage Appointments, Quote Requests & Users</h1>

<div id="filter-container">
    <label for="filter-start-date">Start Date:</label>
    <input type="date" id="filter-start-date" name="start_date">

    <label for="filter-end-date">End Date:</label>
    <input type="date" id="filter-end-date" name="end_date">

    <button id="filter-btn" data-tab="appointments">Filter</button>
    <button id="clear-filter-btn">Clear</button>
</div>



<div class="tabs">
    <div class="tab active" data-tab="appointments">Appointments</div>
    <div class="tab" data-tab="quotes">Quote Requests</div>
    <div class="tab" data-tab="users">User Accounts</div>
</div>


<div class="tab-content active" id="appointments">
    <table>
        <thead>
            <tr>
                <th>Name</th><th>Email</th><th>Date</th><th>Time</th><th>Notes</th><th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $appointments->fetch_assoc()): 
            $statusClass = $row['status']; // Default to current status
        ?>
            <tr id="appointment-row-<?= $row['id'] ?>" class="row-status-<?= htmlspecialchars($statusClass) ?>">
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['date']) ?></td>
                <td><?= htmlspecialchars($row['time']) ?></td>
                <td><?= htmlspecialchars($row['notes']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td>
                    <input type="date" id="date-<?= $row['id'] ?>">
                    <input type="time" id="time-<?= $row['id'] ?>">
                    <button class="btn btn-reschedule" onclick="reschedule(<?= $row['id'] ?>)">Reschedule</button>
                    <button class="btn btn-confirm" onclick="confirmAppointment(<?= $row['id'] ?>)">Confirm</button>
                    <button class="btn btn-cancel" onclick="cancelAppointment(<?= $row['id'] ?>)">Cancel</button>
                    <button class="btn btn-delete" onclick="deleteAppointment(<?= $row['id'] ?>)">Delete</button>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>


<div class="tab-content" id="quotes">
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Service Type</th>
                <th>Materials</th><th>Project Details</th><th>Price Quote</th><th>Submitted At</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $quotes->fetch_assoc()): ?>
            <tr id="quote-row-<?= $row['id'] ?>">
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['service_type']) ?></td>
                <td><?= htmlspecialchars($row['materials']) ?></td>
                <td class="quote-details"><?= nl2br(htmlspecialchars($row['project_details'])) ?></td>
                <td class="<?= !empty($row['price_quote']) ? 'price-quote-filled' : '' ?>">
                    <input type="number" id="price-quote-<?= $row['id'] ?>" class="price-quote-input" placeholder="Enter price" value="<?= htmlspecialchars($row['price_quote'] ?? '') ?>">
                    <button class="btn btn-send-quote" onclick="sendQuote(<?= $row['id'] ?>)">Send Quote</button>
                </td>
                <td><?= htmlspecialchars($row['submitted_at']) ?></td>
                <td>
                    <button class="btn btn-delete" onclick="deleteQuote(<?= $row['id'] ?>)">Delete</button>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>


<div class="tab-content" id="users">
    <table>
        <thead>
            <tr>
                <th>Full Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Contact</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $users->fetch_assoc()): ?>
            <tr id="user-row-<?= $row['id'] ?>">
                <td><?= htmlspecialchars($row['fullname']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['address']) ?></td>
                <td><?= htmlspecialchars($row['contact']) ?></td>
                <td><?= htmlspecialchars($row['created_at']) ?></td>
                <td>
                    <button class="btn btn-delete" onclick="deleteUser(<?= $row['id'] ?>, '<?= htmlspecialchars($row['fullname']) ?>')">Delete User</button>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>


<script>
document.addEventListener('DOMContentLoaded', () => {
    const storedTab = localStorage.getItem('activeTab') || 'appointments';


    // Set active tab based on localStorage
    setActiveTab(storedTab);


    document.querySelectorAll('.tab').forEach(tab => {
        tab.addEventListener('click', () => {
            const target = tab.getAttribute('data-tab');
            localStorage.setItem('activeTab', target);
            setActiveTab(target);
        });
    });
});


// Function to set active tab
function setActiveTab(tabId) {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(tc => tc.classList.remove('active'));


    const tab = document.querySelector(`.tab[data-tab="${tabId}"]`);
    const content = document.getElementById(tabId);


    if (tab && content) {
        tab.classList.add('active');
        content.classList.add('active');
    }
}


function showToast(message, isSuccess = true) {
    const toast = document.createElement('div');
    toast.textContent = message;
    toast.style.position = 'fixed';
    toast.style.bottom = '30px';
    toast.style.right = '30px';
    toast.style.backgroundColor = isSuccess ? '#28a745' : '#dc3545';
    toast.style.color = 'white';
    toast.style.padding = '15px 25px';
    toast.style.borderRadius = '5px';
    toast.style.zIndex = '9999';
    toast.style.fontWeight = 'bold';
    document.body.appendChild(toast);
    setTimeout(() => document.body.removeChild(toast), 3000);
}


// Update row appearance based on status
function updateRowStatus(id, status) {
    const row = document.getElementById('appointment-row-' + id);
    if (!row) return;
   
    // Remove any existing status classes
    row.classList.remove('row-status-Confirmed', 'row-status-Rescheduled', 'row-status-Cancelled', 'row-status-Deleted');
   
    // Add highlight animation
    row.classList.add('highlight');
   
    // If status is not 'Deleted', update the status cell and add appropriate class
    if (status !== 'Deleted') {
        // Update status text
        const statusCell = row.querySelector('td:nth-child(5)');
        statusCell.textContent = status;
       
        // Add appropriate class to entire row
        row.classList.add('row-status-' + status);
       
        // If this is a reschedule that includes new date/time, update those cells too
        if (status === 'Rescheduled') {
            const newDate = document.getElementById('date-' + id).value;
            const newTime = document.getElementById('time-' + id).value;
            if (newDate) row.querySelector('td:nth-child(3)').textContent = newDate;
            if (newTime) row.querySelector('td:nth-child(4)').textContent = newTime;
        }
    } else {
        // For deleted rows, we'll just add the deleted class and then remove it after animation
        row.classList.add('row-status-Deleted');
        setTimeout(() => {
            row.style.display = 'none';
        }, 2000);
    }
}


// Appointment action helpers
function sendAppointmentAction(id, action, date=null, time=null) {
    const formData = new FormData();
    formData.append('id', id);
    formData.append('appointment_action', action);
    if(date) formData.append('new_date', date);
    if(time) formData.append('new_time', time);


    fetch('admin_appointments.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        showToast(data.message, true);
       
        // Update the row status immediately without reloading
        if (data.status) {
            updateRowStatus(id, data.status);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred.', false);
    });
}


function reschedule(id) {
    const date = document.getElementById('date-'+id).value;
    const time = document.getElementById('time-'+id).value;
    if(!date || !time) {
        showToast('Please select both date and time.', false);
        return;
    }
    sendAppointmentAction(id, 'reschedule', date, time);
}
function confirmAppointment(id) { sendAppointmentAction(id, 'confirm'); }
function cancelAppointment(id) { sendAppointmentAction(id, 'cancel'); }
function deleteAppointment(id) {
    if(confirm('Are you sure you want to delete this appointment?')) {
        sendAppointmentAction(id, 'delete');
    }
}


// Quote request helpers
function deleteQuote(id) {
    if(!confirm('Are you sure you want to delete this quote request?')) return;


    const formData = new FormData();
    formData.append('id', id);
    formData.append('quote_action', 'delete');


    fetch('admin_appointments.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        showToast(data.message, true);
       
        // Add visual effect for deleted quote row
        const row = document.getElementById('quote-row-' + id);
        if (row) {
            row.classList.add('highlight');
            setTimeout(() => {
                row.style.display = 'none';
            }, 2000);
        }
    })
    .catch(() => showToast('An error occurred.', false));
}


function sendQuote(id) {
    const priceInput = document.getElementById('price-quote-' + id);
    const price = priceInput.value.trim();
    if(price === '') {
        showToast('Please enter a price before sending.', false);
        return;
    }


    const formData = new FormData();
    formData.append('id', id);
    formData.append('quote_action', 'send_quote');
    formData.append('price_quote', price);


    fetch('admin_appointments.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        showToast(data.message, data.message.toLowerCase().includes('sent'));
       
        // Update the UI to show that price quote is filled
        if(data.message.toLowerCase().includes('sent')) {
            const cell = priceInput.parentElement;
            cell.classList.add('price-quote-filled');
            cell.classList.add('highlight');
        }
    })
    .catch(() => showToast('An error occurred.', false));
}


// User account helpers
function deleteUser(id, name) {
    if(!confirm(`Are you sure you want to delete user ${name}'s account?`)) return;


    const formData = new FormData();
    formData.append('user_id', id);
    formData.append('user_action', 'delete');


    fetch('admin_appointments.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        showToast(data.message, true);
       
        // Add visual effect for deleted user row
        const row = document.getElementById('user-row-' + id);
        if (row) {
            row.classList.add('highlight');
            setTimeout(() => {
                row.style.display = 'none';
            }, 2000);
        }
    })
    .catch(() => showToast('An error occurred.', false));
}


document.addEventListener('DOMContentLoaded', () => {
    const filterBtn = document.getElementById('filter-btn');
    const clearFilterBtn = document.getElementById('clear-filter-btn');
    const startDateInput = document.getElementById('filter-start-date');
    const endDateInput = document.getElementById('filter-end-date');

    filterBtn.addEventListener('click', () => {
        const startDate = startDateInput.value;
        const endDate = endDateInput.value;

        if (!startDate || !endDate) {
            showToast('Please select both start and end dates.', false);
            return;
        }

        if (startDate > endDate) {
            showToast('Start date cannot be after end date.', false);
            return;
        }

        const formData = new FormData();
        formData.append('filter_start_date', startDate);
        formData.append('filter_end_date', endDate);

        fetch('admin_appointments.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.text();
        })
        .then(html => {
            const activeTab = document.querySelector('.tab-content.active');
            const table = activeTab?.querySelector('table');
            const tbody = table?.querySelector('tbody');

            if (!tbody) {
                showToast('Could not find table body to update.', false);
                return;
            }

            tbody.innerHTML = html;
            showToast('Filter applied successfully.', true);
        })
        .catch(error => {
            console.error('Filter error:', error);
            showToast('An error occurred while filtering.', false);
        });
    });

    clearFilterBtn.addEventListener('click', () => {
        startDateInput.value = '';
        endDateInput.value = '';
        location.reload(); // Optionally re-fetch default data without reload
    });

    document.querySelectorAll('.tab').forEach(tab => {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(tc => tc.classList.remove('active'));

            this.classList.add('active');
            const targetTabContent = document.getElementById(this.dataset.tab);
            if (targetTabContent) targetTabContent.classList.add('active');

            // Update filter button data-tab for contextual filtering if needed
            filterBtn.dataset.tab = this.dataset.tab;
        });
    });
});

function showToast(message, success) {
    const toast = document.createElement('div');
    toast.textContent = message;
    toast.style.cssText = `
        position: fixed;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        background-color: ${success ? '#28a745' : '#dc3545'};
        color: white;
        padding: 10px 20px;
        border-radius: 4px;
        z-index: 10000;
        opacity: 0.9;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    `;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

</script>


<button id="printTableBtn" style="
    position: fixed;
    bottom: 20px;
    left: 20px;
    padding: 10px 20px;
    background-color: #212529;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 0.95rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    z-index: 999;
">
    🖨️ Print Table
</button>

<script>
document.getElementById('printTableBtn').addEventListener('click', function () {
    const activeTab = document.querySelector('.tab-content.active');
    if (!activeTab) {
        alert("No active tab found.");
        return;
    }

    const table = activeTab.querySelector('table');
    if (!table) {
        alert("No table found in active tab.");
        return;
    }

    const clonedTable = table.cloneNode(true);

    // Remove "Actions" column
    const headers = clonedTable.querySelectorAll('thead th');
    let actionsColIndex = -1;
    headers.forEach((th, i) => {
        if (th.textContent.trim().toLowerCase() === 'actions') {
            actionsColIndex = i;
            th.remove();
        }
    });

    const rows = clonedTable.querySelectorAll('tbody tr');
    rows.forEach(row => {
        if (actionsColIndex !== -1 && row.cells[actionsColIndex]) {
            row.deleteCell(actionsColIndex);
        }

        // Color-code status
        const statusCell = Array.from(row.cells).find(cell =>
            /confirmed|rescheduled|cancelled/i.test(cell.textContent.trim())
        );

        if (statusCell) {
            const status = statusCell.textContent.trim().toLowerCase();
            switch (status) {
                case 'confirmed':
                    row.style.backgroundColor = '#d4edda'; // light green
                    break;
                case 'rescheduled':
                    row.style.backgroundColor = '#d1ecf1'; // light blue
                    break;
                case 'cancelled':
                    row.style.backgroundColor = '#fff3cd'; // light yellow
                    break;
            }
        }
    });

    // Temporary container
    const tempDiv = document.createElement('div');
    tempDiv.style.padding = '20px';
    tempDiv.style.background = '#fff';
    tempDiv.style.fontFamily = 'Segoe UI, sans-serif';
    tempDiv.innerHTML = '<h2 style="text-align:center;">Russ Cuevas Admin Reports</h2>';
    tempDiv.appendChild(clonedTable);
    document.body.appendChild(tempDiv);

    if (typeof html2canvas === 'undefined' || typeof window.jspdf === 'undefined') {
        alert("Missing html2canvas or jsPDF libraries.");
        document.body.removeChild(tempDiv);
        return;
    }

    html2canvas(tempDiv).then(canvas => {
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF('p', 'pt', 'a4');
    const imgData = canvas.toDataURL('image/png');

    const pageWidth = pdf.internal.pageSize.getWidth();
    const imgWidth = pageWidth - 40;
    const imgHeight = canvas.height * (imgWidth / canvas.width);

    pdf.addImage(imgData, 'PNG', 20, 20, imgWidth, imgHeight);

    // Auto-download with filename
    const filename = `RussCuevas_Report_${new Date().toISOString().slice(0, 10)}.pdf`;
    pdf.save(filename);

    // Clean up
    document.body.removeChild(tempDiv);
});
});
</script>
<script>
    const tabs = document.querySelectorAll('.tab');
    const filterContainer = document.getElementById('filter-container');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            // Remove 'active' class from all tabs
            tabs.forEach(t => t.classList.remove('active'));

            // Add 'active' class to clicked tab
            tab.classList.add('active');

            // Show filter container only if Appointments tab is active
            if (tab.dataset.tab === 'appointments') {
                filterContainer.style.display = 'block';
            } else {
                filterContainer.style.display = 'none';
            }
        });
    });

    // Optional: Hide filter container by default if Appointments is not the initial active tab
    if (document.querySelector('.tab.active').dataset.tab !== 'appointments') {
        filterContainer.style.display = 'none';
    }
</script>

</body>
</html>