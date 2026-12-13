<?php
session_start();
if (!isset($_SESSION['reset_nic'])) {
    header("Location: ../pass/forgot_password.php");
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="../Citizen.css">
</head>

<body>
    <div class="reg_box">
        <div class="log">
            <img src="../../assets/logo.png" alt="Municipal Waste logo" class="log">
        </div>
        <h2>Reset Password</h2>
        <form method="POST" action="update_password.php" id="resetForm">
            <label>New Password:</label>
            <input type="password" name="new_password" id="new_password"><br><br>
            <span id="passwordError" style="color:red; font-size:12px; display:block;"></span><br>

            <label>Confirm Password:</label>
            <input type="password" name="confirm_password" id="confirm_password"><br><br>
            <span id="confirmError" style="color:red; font-size:12px; display:block;"></span><br>

            <button type="submit" name="updatepassword" class="update">Update Password</button>
        </form>
        <a href="../login/login.php">
            <button type="button" class="cancel">Cancel</button>
        </a>
    </div>
    <script src="reset_password.js"></script>

</body>

</html>