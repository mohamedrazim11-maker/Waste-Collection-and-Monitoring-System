<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="Citizen.css">
</head> 
<body>
    <div class="reg_box">
        <div class="lo">
            <img src="../assets/logo.png" alt="Municipal Waste logo" class="lo">
        </div>
        <h2>Reset Account</h2>
        <form method="POST" action="verify_user.php">
            <label>Username:</label>
            <input type="text" name="name" placeholder="Enter your username" required><br><br>
            <label>Phone Number:</label>
            <input type="text" name="phone" placeholder="Enter phone number" required><br><br>
            <label>NIC:</label>
            <input type="text" name="nic" placeholder="Enter NIC" required><br><br>
            <button class="verify" type="submit" name="verify">Verify</button>
        </form>
    </div>
</body>
</html>
