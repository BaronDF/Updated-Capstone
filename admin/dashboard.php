<?php
session_start();
include "../db.php";

//Authentication Check 04/20/26
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] !== "admin") {
    header("Location: ../dashboard.php");
    exit();
}

//Shows Admin Credentials 04/20/26
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result_user = $stmt->get_result();
$user = $result_user->fetch_assoc();

$username = $user['name'] ?? 'Admin';

//04/20/26
$sql = "SELECT * FROM modules";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" type="text/css" href="../style.css">
</head>

<body>


<h2>Welcome, <?php echo htmlspecialchars($username); ?></h2>

<!-- Nav Bar 04/20/26 -->
<div class="admin-nav">
    <a href="add_modules.php">Add Modules</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="#" id="logOut" class="logout">Log out</a>
</div>

<hr>

<!-- Module Section 04/20/26 -->
<?php if (mysqli_num_rows($result) == 0): ?>
    <p>No modules uploaded yet.</p>
<?php endif; ?>

<?php while ($row = mysqli_fetch_assoc($result)): ?>
    <div style="margin-bottom:15px; padding:10px; border:1px solid #ccc;">

        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
        <p><?php echo htmlspecialchars($row['author']); ?></p>

        <?php if (!empty($row['file_path'])): ?>
            <a href="../<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank">
                View File
            </a>
        <?php else: ?>
            <p>No file uploaded</p>
        <?php endif; ?>

    </div>
<?php endwhile; ?>

<script src="script.js"></script>
</body>
</html>