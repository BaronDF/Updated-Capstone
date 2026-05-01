<?php
include "db.php";
session_start();

$token = $_POST['token'];
$password = $_POST['password'];

$hashedToken = hash("sha256", $token);

// Find user
$stmt = $conn->prepare("SELECT * FROM users WHERE reset_token=? AND reset_expires > NOW()");
$stmt->bind_param("s", $hashedToken);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Invalid or expired token");
}

$row = $result->fetch_assoc();

// Hash new password
$newPassword = password_hash($password, PASSWORD_DEFAULT);

// Update password + clear token + reset attempts
$stmt = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, reset_expires=NULL, failed_attempts=0, lockout_time=NULL WHERE id=?");
$stmt->bind_param("si", $newPassword, $row['id']);
$stmt->execute();

// Redirect to login
$_SESSION['login_error'] = "Password updated. You can now log in.";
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