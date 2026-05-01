<?php 
//Updated Code 04-01-26
session_start();
if ($_SERVER ['REQUEST_METHOD'] === 'POST'){
    $_SESSION = [];
    session_destroy();

    header("Location: login.php");
    exit;
}
?>