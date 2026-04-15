<?php
/*session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}*/
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="Citizen.css">
</head>
<body>
    <div class="reg_box" style="max-width: 600px;">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h1>
        <p>You are now logged into the Municipal Waste Management System.</p>
        <hr>
        <a href="logout.php" style="color: #6c5ce7; font-weight: bold; text-decoration: none;">Logout</a>
    </div>
</body>
</html>