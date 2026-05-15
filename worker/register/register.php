<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Worker Registration</title>
    <link rel="stylesheet" href="workerReg.css">
</head>

<body>
    <div class="reg_box">
        <div class="logo">
            <img src="../assets/logo.png" alt="Municipal Waste logo" class="reg-logo">
        </div>
        <h2>Worker Registration</h2>
        <?php
           if(isset($_GET['msg'])){
               if($_GET['msg'] == "Reg"){
                   echo "<p style='color:green;'>Registration successful!</p>";
               }
               elseif($_GET['msg'] == "error"){
                   echo "<p style='color:red;'>Cannot Register</p>";
              }
              elseif($_GET['msg'] == "not_found"){
                   echo "<p style='color:red;'>NIC Not Found</p>";
              }
              elseif($_GET['msg'] == "allreg"){
                   echo "<p style='color:red;'>All Ready Registered</p>";
              }
           }
        ?>

        <form method="POST" action="register_process.php">
            <label>NIC Number:</label>
            <input type="text" name="nicNUM" id="nic" placeholder="Enter NIC Number">
            <span id="nicError" style="color:red; font-size:12px; display:block;"></span>

            <label>District:</label>
            <select name="district" id="district">
                <option value="">Select District</option>
                <option value="Colombo">Colombo</option>
                <option value="Kurunegala">Kurunegala</option>
                <option value="Kalutara">Kalutara</option>
                <option value="Puttalam">Puttalam</option>
                <option value="Hambantota">Hambatota</option>
                <option value="Galle">Galle</option>
            </select>
            <span id="districtError" style="color:red; font-size:12px; display:block;"></span>

            <label>Username:</label>
            <input type="text" name="username" id="username" placeholder="Enter Username">
            <span id="usernameError" style="color:red; font-size:12px; display:block;"></span>

            <label>Phone Number:</label>
            <input type="text" name="phone" id="phone" placeholder="Enter phone Number" >
            <span id="phoneError" style="color:red; font-size:12px; display:block;"></span>

            <label>Email:</label>
            <input type="text" name="email" id="email" placeholder="Example@gmail.com">
            <span id="emailError" style="color:red; font-size:12px; display:block;"></span>

            <label>Age:</label>
            <input type="number" name="age" id="age" placeholder="Enter Age">
            <span id="ageError" style="color:red; font-size:12px; display:block;"></span>

            <label>Password:</label>
            <input type="password" name="password" id="password" placeholder="Enter Password">
            <span id="passwordError" style="color:red; font-size:12px; display:block;"></span>

            <button type="submit" class="register-btn">Register</button>
        </form>
           
        <div class="loginlink">
            <a href="login.php">Already have an account? Login</a>
        </div>
    </div>

    <script src="Registration.js"></script>
</body>

</html>