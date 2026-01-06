<?php
// DB config include
include '../config.php';

// POST data
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$subject = trim($_POST['subject']);
$message = trim($_POST['message']);
$ip = $_SERVER['REMOTE_ADDR'];

// Validation
if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    die('Error: All fields required!');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Error: Invalid email!');
}

// Step 1: Store in DB
$db_success = false;
try {
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message, ip_address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $subject, $message, $ip);
    $db_success = $stmt->execute();
    $stmt->close();
} catch (Exception $e) {
    error_log("DB Error: " . $e->getMessage());
}

// Step 2: Send Email with PHPMailer (SMTP)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require '../assets/vendor/PHPMailer/src/Exception.php';
require '../assets/vendor/PHPMailer/src/PHPMailer.php';
require '../assets/vendor/PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';  // Gmail SMTP
    $mail->SMTPAuth = true;
    $mail->Username = 'your-gmail@gmail.com';  // Tera Gmail
    $mail->Password = 'your-app-password';  // Gmail App Password (not regular password – generate from Google account > Security > App passwords)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Recipients
    $mail->setFrom($email, $name);
    $mail->addAddress('principal@gndec.ac.in', 'GNE Principal');  // Admin email
    $mail->addReplyTo($email, $name);

    // Content
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = "
    <h2>New Contact from GNE Website</h2>
    <p><strong>Name:</strong> $name</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Subject:</strong> $subject</p>
    <p><strong>Message:</strong><br>$message</p>
    <p><strong>IP:</strong> $ip</p>
    ";

    $mail->send();
    $email_success = true;
} catch (Exception $e) {
    error_log("Email Error: " . $mail->ErrorInfo);
    $email_success = false;
}

$conn->close();

// Response
if ($db_success && $email_success) {
    echo 'Your message has been sent and stored. Thank you!';
} elseif ($db_success) {
    echo 'Message stored in DB, but email failed. We\'ll get back to you!';
} else {
    echo 'Error sending message. Try again later.';
}
?>