<?php
session_start();


if (!isset($_SESSION['worker'])) {
    header("Location: login.php");
    exit();
}

$worker = $_SESSION['worker'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Worker Dashboard</title>
</head>

<body>

<h2>Worker Dashboard</h2>

<p>Welcome, <?php echo $worker; ?> </p>

<hr>

<h3>System Status</h3>

<ul>
    <li>Logged in successfully</li>
    <li>Session active</li>
    <li>Access granted</li>
</ul>

<hr>

<h3>Account</h3>

<p>You are currently logged into the worker system.</p>

<br>


<a href="logout.php">
    <button type="button">Logout</button>
</a>

</body>
</html>
