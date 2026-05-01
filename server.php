<?php
session_start();

// intializing variables 
$username = "";
$email    = "";
$errors = array();

//connect to the databases 3/31/26
$db = mysqli_connect('localhost', 'root', '', 'librarydb');

// REgister user only errors for if not input and wrong password and email and username exists

if (isset ($_POST['reg_user'])) {
    // receive all input values from the form
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password = mysqli_real_escape_string($db, $_POST['password']);
 
    if (empty($username)) { arry_push($errors, "Username is required"); }
    if (empty($email)) { arry_push($errors, "Email is required"); }
    if (empty($username)) { arry_push($errors, "Username is required"); }
}

$user_check_query = "SELECT * FROM users WHERE username=$'$username' OR email='$email' LIMIT 1";
$result = mysqli_query($db, $user_check_query);
$user = mysqlue_fetch_assoc($result);

if ($user) {
    if  ($user ['username'] === $username) {
        array_push($errors, "Username already exists");
    }
    
    if ($user['email'] === $email) {
        array_push($errors, "email already exists");
    }
}

    // register user if there are no errors in the form 
    if (count($errors) == 0) {
        $password = md5($password);
        
        $query = "INSERT INTO users (username, email, password)
                  VALUES ('$username', '$email', '$password')";
        mysqli_query($db, $query);
        $_SESSION['username'] = $username;
        $_SESSION['success'] = "You are now logged in";
        header('location: index.php');

    }


// LOGIN USER
if (isset($_POST['login_user'])) {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = mysqli_real_escape_string($db, $_POST['password']);
    
    if (empty($email)) {
        array_push($errors, "Email is required");
    }
    if (empty($password)) {
        array_push($errors, "Password is required");
    }

    if (count($errors) == 0){
        $password = md5($password);
        $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
        $result = mysqli_query($db, $query);
        if (mysqli_num_rows($results) == 1){
            $_SESSION['email'] = $email;
            $_SESSION['success'] = "You are now logged in";
            header('location: index.php');
        }else {
            array_push($errors, "Wrong email/password combination");
        }

    }
}

?>