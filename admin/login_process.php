<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$correct_username = "admin";  //for checking 
$correct_password = "456";

$error = "";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['username']?? '';
    $password = $_POST['password']?? '';

    if($username ===$correct_username && $password === $correct_password){
        $_SESSION['admin'] = $username;
        header("Location:dashboard.php");
        exit();
    }else {
         $_SESSION['error'] = "Incorrect username or password";
        header("Location: login.php");
        exit();
    }
}
?>