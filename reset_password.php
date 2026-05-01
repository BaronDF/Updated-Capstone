<?php
include "db.php";
session_start();

date_default_timezone_set('Asia/Manila');

// Syncing MYSQL Timezone 04-22-26
$conn->query("SET time_zone = '+08:00'");

// ✅ Validate token
if (!isset($_GET['token']) || empty($_GET['token'])) {
    die("Invalid request.");
}

$rawToken = $_GET['token'];
$hashedToken = hash("sha256", $rawToken);

// Validate token and Expiry directly in SQL  04-22-26
$stmt = $conn->prepare("
    SELECT id 
    FROM users 
    WHERE reset_token = ? 
    AND reset_expires > NOW() 
    LIMIT 1
");
$stmt->bind_param("s", $hashedToken);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Invalid or expired token.");
}

$user = $result->fetch_assoc();

$error = "";

// ✅ Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // ✅ Validation
    if (empty($password) || empty($confirm)) {
        $error = "All fields are required.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // ✅ Update password + invalidate token
        $stmt = $conn->prepare("
            UPDATE users 
            SET password = ?, reset_token = NULL, reset_expires = NULL 
            WHERE id = ?
        ");
        $stmt->bind_param("si", $hashedPassword, $user['id']);
        $stmt->execute();

        // Optional: destroy session
        session_destroy();

        echo "✅ Password successfully reset. <a href='login.php'>Login here</a>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8";>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
    <link rel ="stylesheet" type = "text/css" href="style.css">
    <title>Reset Password</title>
</head>
<body>

<h2>Reset Password</h2>

<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    <input type="password" name="password" placeholder="New Password" required><br><br>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required><br><br>
    <button type="submit">Update Password</button>
</form>

</body>
</html>