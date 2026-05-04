<?php
session_start();
if(!isset($_SESSION['reset_nic'])){
    header("Location: forgot_password.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Set New Password</title>
    <link rel="stylesheet" href="Citizen.css">
</head> 
<body>
    <div class="reg_box">
        <div class="log">
            <img src="../assets/logo.png" alt="Municipal Waste logo" class="log">
        </div>
        <h2>New Password</h2>
        <form method="POST" action="update_password.php">
            <label>New Password:</label>
            <input type="password" name="new_password" required><br><br>
            <label>Confirm Password:</label>
            <input type="password" name="confirm_password" required><br><br>
            <button class="update" type="submit" name="updatepassword">Update Password</button>
        </form>
    </div>
</body>
</html>
