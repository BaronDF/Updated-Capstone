<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "../db.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $title = $_POST['title'] ?? '';
    $author = $_POST['author'] ?? '';

    //File Validation (Updated Code 04-20-26)

    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== 0) {
        die("File upload error occurred. Code: " . $_FILES['file']['error']);
    }

    $fileName = basename($_FILES['file']['name']);
    $tmpName = $_FILES['file']['tmp_name'];
    $fileSize = $_FILES['file']['size'];

    // Getting File Extension (Updated Code 04-20-26)
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // List of Allowed File Types (Updated Code 04-20-26)
    $allowedTypes = ['pdf', 'docx', 'pptx'];

    if (!in_array($fileExt, $allowedTypes)) {
        die("Invalid file type. Allowed: PDF, DOCX, PPTX, JPG, PNG.");
    }

    // File size limit (5MB) (Updated Code 04-20-26)
    $maxSize = 5 * 1024 * 1024;

    if ($fileSize > $maxSize) {
        die("File is too large. Maximum size is 5MB.");
    }

    //File Upload (Updated Code 04-20-26)

    $fileName = time() . "_" . $fileName;

    $uploadDir = __DIR__ . "/../uploads/";
    $dbPath = "uploads/" . $fileName;
    $serverPath = $uploadDir . $fileName;

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (move_uploaded_file($tmpName, $serverPath)) {

        // (Updated Code 04-20-26)
        $stmt = $conn->prepare("INSERT INTO modules (title, author, file_path) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $author, $dbPath);

        if ($stmt->execute()) {
            echo "Upload successful";
        } else {
            echo "DB Error: " . $conn->error;
        }

    } else {
        echo "Failed to move uploaded file.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Module</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <!--Added a navbar for easy edit 04-15-26 -->
<nav class="admin-navbar">
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="#" id="logOut" class="logout">Log out</a>
</nav>

<div class="admin_add_modules">

    <form action="" method="post" enctype="multipart/form-data">

        <input type="text" name="title" placeholder="Title:" required><br>
        <input type="text" name="author" placeholder="Author:" required><br>
        <input type="file" name="file" required><br>

        <button type="submit">Add Book</button>

    </form>

</div>

</body>
<script src="script.js"></script>
</html>
