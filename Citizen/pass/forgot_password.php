<!DOCTYPE html>
<html>

<head>
    <title>Verify Details</title>
    <link rel="stylesheet" href="../Citizen.css">
</head>

<body>
    <div class="reg_box">
        <div class="log">
            <img src="../../assets/logo.png" alt="Municipal Waste logo" class="log">
        </div>
        <h2>Verify Details</h2>
        <form method="POST" action="verify_user.php">
            <label>Username:</label>
            <input type="text" name="name" placeholder="Enter your username" required><br><br>
            <label>Phone Number:</label>
            <input type="text" name="phone" placeholder="Enter phone number" required><br><br>
            <label>NIC:</label>
            <input type="text" name="nic" placeholder="Enter NIC" required><br><br>
             <button type="submit" name="verify" class="verify">Verify</button>
            <a href="../login/login.php" >
                <button type="button" class="cancel">CANCEL</button>
            </a>
        </form>
    </div>
</body>
</html>
