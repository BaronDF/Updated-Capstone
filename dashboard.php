<?php 
include "db.php";

session_start();
if (isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];

}else {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head >
    <h1 class="welcome">Welcome to the HomePage</h1>
    <meta charset="utf-8";>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
    <link rel ="stylesheet" type = "text/css" href="style.css">
</head>
  <div class="niggalogo2">
        <img src="image only/623413962_122274726614219360_4105992920009194675_n.jpg" alt="Library Logo">
    </div>
    
   
    <header class="navbarnigga">
        
    <!-- menu -->
    <nav class="menu">
        <a href="#">Home</a>
        <a href="#">Courses ▼</a>
        <a href="#">Resources</a>
        <a href="#">About</a>
    </nav>
    <!-- for new icon -->
        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <!-- Search Bar -->
   <div class="boxsearch2">
        <input type="text" placeholder="Search...">
        <span class="search-icon"><ion-icon  class="icon" name="search-outline" ></ion-icon></span>
    </div>
    

<body class="scroll" >
    
    <div class = "main">
    <div class ="child"></div>
    <div class ="child" ></div>
    <div class ="child"></div>
    <div class ="child"></div>
    </div>

    <div class="child2"></div>

</body>
<a href="#" class = "logout" id="logOut">Log out</a>
<script src="script.js"></script>
</html>
