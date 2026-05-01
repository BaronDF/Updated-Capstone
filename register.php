<?php
include "db.php";
session_start();
$register_error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    if ($register_error) {
        $_SESSION['register_error'] = $register_error;
        header("Location: register.php");
        exit();
    }

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password']; //Updated Code 04-20-26
    $role = "user";

    //Validation for Username, Email, Password, Password Confirmation (Updated Code 04-20-26)
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $register_error = "All fields are required.";
    }
    elseif (strlen($password) < 10) {
        $register_error = "Password must be at least 10 characters long.";
    }
    elseif ($password !== $confirm_password) { // Updated Code 04-20-26
        $register_error = "Passwords do not match.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $register_error = "Invalid email format.";
    }
    else {

       //Email Duplication Checker Updated Code 04-20-26
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $register_error = "Email already exists.";
        } else {

            //Inserting User into the Database Updated Code 04-20-26
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)"
            );

            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }

            $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

            if ($stmt->execute()) {
                session_start();
                $_SESSION['email'] = $email;
                $_SESSION['role'] = $role;

                header("Location: dashboard.php");
                exit;
            }

            $stmt->close();
        }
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
</head>
 <!-- nag lagay lang ako ng register text  3/26/2026 -->
    <h4 class ="newregister">Register</h4>
     <!-- nag add ako ng class ="bading" nigga  3/26/2026 -->
    <form class="baronbading" action="register.php" method= "post">
         <!--Updated Code (Error message) 04-01-26 -->
        <?php if(!empty($register_error)) : ?>
            <p style ="color:red;"><?php echo $register_error;?></p>
        <?php endif; ?>
        <input class="bading" type="text" name="name" placeholder = "Enter a username"> <br>
        <input class="bading" type="email" name="email" placeholder = "Enter your email"><br>
        <input class="bading" type="password" name="password" placeholder = "Enter a password"><br>
        <input class="bading" type="password" name="confirm_password" placeholder="Confirm your password"><br>
        <input class="bading" type="text" name="role" value="user" hidden><br>
        <button class="signup"type = "submit">Sign Up</button>
        <p class="nigga2">You have already account? <a href="login.php" >
            Sign in
        </a></p>
    </form> <!-- the text box my nigga  3/26/2026 -->
     <p class="comment8"> In today’s fast-paced and technology-driven world, access to education should be simple, organized, and available to everyone. Our Library Website is designed to be a centralized digital space where students from different college levels can access lessons in one place. This platform aims to make learning more accessible, engaging, and convenient for all.
    </p> 

            
                             <!-- adding the image of icas3/26/2026 -->
    <div class="image-box2" src="image only/623413962_122274726614219360_4105992920009194675_n.jpg"></div>
</body>
</html>