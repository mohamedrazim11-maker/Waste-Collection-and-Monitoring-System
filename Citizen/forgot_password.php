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
        <form method="POST" action="verify_user.php" id="forgotForm">
            <label>Username:</label>
            <input type="text" name="name" id="name" placeholder="Enter your username" ><br><br>
            <span id="nameError" style="color:red; font-size:12px; display:block;"></span><br>
            
            <label>Phone Number:</label>
            <input type="text" name="phone" id="phone" placeholder="Enter phone number" ><br><br>
           <span id="phoneError" style="color:red; font-size:12px; display:block;"></span><br>

            <label>NIC:</label>
            <input type="text" name="nic" id="nic" placeholder="Enter NIC" ><br><br>
            <span id="nicError" style="color:red; font-size:12px; display:block;"></span><br>

            <button type="submit" name="verify" class="verify">Verify</button>
            <a href="login.php" >
                <button type="button" class="cancel">Cancel</button>
            </a>
        </form>
    </div>
    <script src="forgot_password.js"></script>
</body>
</html>
