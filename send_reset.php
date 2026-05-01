<?php
include "db.php";
session_start();

date_default_timezone_set('Asia/Manila'); 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// PHPMailer
require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

if (!isset($_POST['email']) || empty(trim($_POST['email']))) {
    $_SESSION['login_error'] = "Please enter your email.";
    header("Location: login.php");
    exit();
}

$email = trim($_POST['email']);

// ✅ Check user + get reset_expires
$stmt = $conn->prepare("SELECT id, reset_expires FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Generic message (prevents email enumeration)
$genericMsg = "A reset link has been sent. Please check your email.";

if ($result->num_rows === 0) {
    $_SESSION['login_error'] = $genericMsg;
    header("Location: login.php");
    exit();
}

$user = $result->fetch_assoc();

// ✅ Cooldown check (5 minutes)
if (!empty($user['reset_expires']) && strtotime($user['reset_expires']) > time()) {
    $remaining = strtotime($user['reset_expires']) - time();
    $minutes = ceil($remaining / 60);

    $_SESSION['login_error'] = "Please wait {$minutes} minute(s) before requesting again.";
    header("Location: login.php");
    exit();
}

// ✅ Generate Reset Token
$token = bin2hex(random_bytes(32));
$hashedToken = hash("sha256", $token);
$expires = date("Y-m-d H:i:s", strtotime("+5 minutes"));

// ✅ Store Token
$stmt = $conn->prepare("UPDATE users SET reset_token=?, reset_expires=? WHERE email=?");
$stmt->bind_param("sss", $hashedToken, $expires, $email);
$stmt->execute();

// ✅ IMPORTANT: Use your actual domain in production
$resetLink = "http://localhost/Capstone/reset_password.php?token=" . $token;

$mail = new PHPMailer(true);

try {
    // SMTP config
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'ICASAdmin2526@gmail.com';
    $mail->Password = 'mjxx cndj tdfc drms'; // replace with Gmail App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Sender/Recipient
    $mail->setFrom('ICASAdmin2526@gmail.com', 'Library System');
    $mail->addAddress($email);

    // Email Content
    $mail->isHTML(true);
    $mail->Subject = 'Password Reset Request';
    $mail->Body = "
        <h3>Password Reset</h3>
        <p>You requested a password reset.</p>
        <p>Click the link below to reset your password:</p>
        <p><a href='$resetLink'>$resetLink</a></p>
        <p>This link will expire in 5 minutes.</p>
    ";

    // Send Email
    if (!$mail->send()) {
        throw new Exception($mail->ErrorInfo);
    }

    $_SESSION['login_error'] = $genericMsg;

} catch (Exception $e) {
    error_log("PHPMailer Error: " . $mail->ErrorInfo);
    $_SESSION['login_error'] = "Something went wrong. Please try again later.";
}

header("Location: login.php");
exit();
?>

<!DOCTYPE html>
<html>
<head>  
    <meta charset="utf-8";>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
    <link rel ="stylesheet" type = "text/css" href="style.css">
</head>
<body>

</body>
</html>