<?php 
include "db.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Required Fields (Updated Code 04-20-26)
    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = "Please fill in all fields";
        header("Location: login.php");
        exit();
    }

    // Get user (Updated Code 04-20-26)
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        //Ban Status Checker (Updated Code 04-20-26)
        if (isset($row['status']) && $row['status'] === 'banned') {
            $_SESSION['login_error'] = "Your account has been banned. Contact admin.";
            header("Location: login.php");
            exit();
        }
        
        // Lockout check (Updated Code 04-20-26)
    
        if ($row['lockout_time'] && strtotime($row['lockout_time']) > time()) {
            $_SESSION['login_error'] = "Too many failed attempts. Try again in 5 minutes.";
            header("Location: login.php");
            exit();
        }

        // Password verification (Updated Code 04-20-26)
        if (password_verify($password, $row['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];

            // Reset failed attempts (Updated Code 04-20-26)
            $reset = $conn->prepare("UPDATE users SET failed_attempts=0, lockout_time=NULL WHERE id=?");
            $reset->bind_param("i", $row['id']);
            $reset->execute();

            // Password rehash (Updated Code 04-20-26)
            if (password_needs_rehash($row['password'], PASSWORD_DEFAULT)) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $update = $conn->prepare("UPDATE users SET password=? WHERE id=?");
                $update->bind_param("si", $newHash, $row['id']);
                $update->execute();
            }

            // Redirect by role (Updated Code 04-20-26)
            if ($row['role'] === "admin") {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: dashboard.php");
            }

            exit();

        } else {

            // Failed attempts (Updated Code 04-20-26)
            $attempts = isset($row['failed_attempts']) ? $row['failed_attempts'] + 1 : 1;
            $attempts = min($attempts, 5);

            if ($attempts >= 5) {
                $lockTime = date("Y-m-d H:i:s", strtotime("+5 minutes"));
                $update = $conn->prepare("UPDATE users SET failed_attempts=?, lockout_time=? WHERE id=?");
                $update->bind_param("isi", $attempts, $lockTime, $row['id']);
            } else {
                $update = $conn->prepare("UPDATE users SET failed_attempts=? WHERE id=?");
                $update->bind_param("ii", $attempts, $row['id']);
            }

            $update->execute();

            sleep(1);

            $_SESSION['login_error'] = "Incorrect email or password";
            header("Location: login.php");
            exit();
        }

    } else {
        $_SESSION['login_error'] = "Incorrect email or password";
        header("Location: login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head >
    <meta charset="utf-8";>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
    <link rel ="stylesheet" type = "text/css" href="style.css">
</head>
<body > <!-- adding the class for mabasa ng css para hindi sya magalaw yung iba -->
   
<!--adding icon link for any informition 3/30/2026 -->
   

            <!-- for now add new text login 3/25/2026 -->
            
             <h1 class = "newlogin">Login</h1>
    <form class="login" action="login.php" method= "post">
  <!--Updated Code (Error message) 04-01-26-->
     <?php if (isset($_SESSION['login_error'])):?>
            <p class = "loginerror" style ="color:red;"><?= $_SESSION['login_error'];
            unset($_SESSION['login_error']); ?></p> 
        <?php endif; ?>             
      
        <input class = "ttype" type="email" name="email" placeholder = "Enter your email"><br>
             <!-- for now add i add a class = "ttype" up and down para mabasa ng css  3/25/2026 -->
        <input class = "ttype" type="password" name="password" placeholder = "Enter a password"><br>
        <button class = "signin" type = "submit">Sign In</button>
          <!--adding icon link for any informition 3/30/2026 --> 
    <a class ="social-icons" href="https://www.facebook.com/jonnel.dadapii" target="_blank">
         <ion-icon name="logo-facebook" size="large"></ion-icon>   
    </a>
    <a class ="social-icons2" href="https://www.instagram.com/reels/DWcHw_aD9At/" target="_blank">
        <ion-icon name="logo-instagram" size="large"></ion-icon>   
    </a>
    <a class ="social-icons3" href="https://www.tiktok.com/@rainnnn67cole/video/7591776052649676053?q=urban%20legend&t=1774882287449" target="_blank">
        <ion-icon name="logo-tiktok" size="large"></ion-icon>
    </a>
    
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <!-- new sign up are connect in reguster.php -->
    <p class="nigga">
        Not yet have account? <a href="register.php" >
            Sign up
        </a><br>
        <a href="forgot.php">Forgot Password?</a>
     </p>
     <!--Updated Code 04/20/26 Forgot Password-->
     
    </form>
    <!-- the text box my nigga  3/26/2026 -->
    <p class="comment"> In today’s fast-paced and technology-driven world, access to education should be simple, organized, and available to everyone. Our Library Website is designed to be a centralized digital space where students from different college levels can access lessons in one place. This platform aims to make learning more accessible, engaging, and convenient for all.
    </p> 
        <p class="image-box" src="image only/623413962_122274726614219360_4105992920009194675_n.jpg"></p>
         <!-- for now a add a new following for more informition date 3/25/2026 -->
    <h2 class = "Followformore">Follow for more informition</h2>
</body>
</html>