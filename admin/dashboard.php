<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h1>Welcome Admin! </h1>

<p>You are successfully logged in.</p>

<a href="logout_process.php">Logout</a>

</body>
</html>