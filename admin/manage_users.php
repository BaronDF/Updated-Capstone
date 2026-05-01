<?php
session_start();
include "../db.php";

//04-20-26
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] !== "admin") {
    header("Location: ../dashboard.php");
    exit();
}

//04-20-26 Ban/Unban Logic
if (isset($_GET['ban'])) {
    $id = (int) $_GET['ban'];

    if ($id === (int)$_SESSION['user_id']) {
        $_SESSION['error'] = "You cannot ban yourself.";
        header("Location: manage_users.php");
        exit();
    }

    $stmt = $conn->prepare("UPDATE users SET status='banned' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage_users.php");
    exit();
}

if (isset($_GET['unban'])) {
    $id = (int) $_GET['unban'];

    $stmt = $conn->prepare("UPDATE users SET status='active' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage_users.php");
    exit();
}

//04-20-26 Search Logic
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

if (!empty($search)) {
    $stmt = $conn->prepare("
        SELECT id, name, email, role, status 
        FROM users 
        WHERE name LIKE ? OR email LIKE ?
        ORDER BY id DESC
    ");
    $like = "%$search%";
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT id, name, email, role, status FROM users ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<!-- Navigation Bar 04-20-26 -->
<nav class="admin-navbar" style="margin-bottom:15px;">

    <a href="dashboard.php">Dashboard</a>
    <a href="add_modules.php">Add Module</a>

    <!-- Search Bar 04-20-26 -->
    <form method="GET">
    <input type="text" name="search" placeholder="Search users..."
           value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
    </form>

    <a href="#" id="logOut" class="logout">Log out</a>

</nav>

<h2>Manage Users</h2>

<br>

<!-- Error Messages 04-20-26 -->
<?php if (isset($_SESSION['error'])): ?>
    <p style="color:red;"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></p>
<?php endif; ?>

<!-- User Table 04-20-26 -->
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['role']); ?></td>
            <td>
                <?php if ($row['status'] === 'banned'): ?>
                    <span style="color:red;">Banned</span>
                <?php else: ?>
                    <span style="color:green;">Active</span>
                <?php endif; ?>
            </td>
            <td>

                <?php if ($row['id'] == $_SESSION['user_id']): ?>
                    <em>Current User</em>

                <?php elseif ($row['status'] === 'banned'): ?>
                    <a href="manage_users.php?unban=<?php echo $row['id']; ?>"
                       style="color:green;">Unban</a>

                <?php else: ?>
                    <a href="manage_users.php?ban=<?php echo $row['id']; ?>"
                       onclick="return confirm('Ban this user?');"
                       style="color:red;">Ban</a>
                <?php endif; ?>

            </td>
        </tr>
    <?php endwhile; ?>
</table>
</body>
<script src="script.js"></script>
</html>