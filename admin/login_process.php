<?php
<<<<<<< HEAD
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
=======

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php?error=invalid_method');
    exit();
}

$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    header('Location: login.php?error=empty_fields');
    exit();
}

$validUsername = 'admin';
$validPassword = 'admin123';

if (!hash_equals($validUsername, $username) || !hash_equals($validPassword, $password)) {
    header('Location: login.php?error=invalid_credentials');
    exit();
}

start_admin_session();
$_SESSION['admin_logged_in'] = true;
$_SESSION['admin_username'] = $username;
$_SESSION['admin_login_at'] = date('Y-m-d H:i:s');

header('Location: dashboard.php');
exit();
>>>>>>> a0fbd10f2c5cb72e1f77a4920058434358217222
