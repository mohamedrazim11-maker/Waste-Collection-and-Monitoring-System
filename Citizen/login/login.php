<!DOCTYPE html>
<html>

<head>
    <title>Citizen Login</title>
    <link rel="stylesheet" href="../Citizen.css">
</head>

<body>
    <div class="log_box">
        <div class="logo">
             <img src="../../assets/logo.png" alt="Municipal Waste logo" class="login-logo">
        </div>
        <h2>Citizen Login</h2>
        <?php
        if(isset($_GET['msg'])){
               if($_GET['msg'] == "pwd"){
                   echo "<p style='color:red;'>Invalid Password!</p>";
               }
               elseif($_GET['msg'] == "nic"){
                   echo "<p style='color:red;'>Invalid NIC Number !</p>";
              }elseif($_GET['msg'] == "success"){
                echo "<p style='color:green; font-weight:bold;'>Password Updated! Please Login.</p>";
            }
            elseif($_GET['msg'] == "updt"){
                echo "<p style='color:green; font-weight:bold;'>Profile Updated! Please Login.</p>";
            }
              
           }
           ?>
        
        <form method="POST" action="login_process.php">
            <label>NIC Number:</label>
            
            <input type="text" name="nic" id="nic" placeholder="Enter NIC Number" >
           <span id="nicError" style="color:red; font-size:12px; display:block;"></span>

            <label>Password:</label>
            <input type="password" name="password" id="password" placeholder="Enter Password" >
            <span id="passwordError" style="color:red; font-size:12px; display:block;"></span>
           
            
            <a href="forgot_password.php" style="text-align:left; margin-bottom: 15px; display:block;">Forgot password?</a>

            
            <button type="submit" name="login" class="login">Login</button><br><br>
           <a href="../main/Main.php"> <button type="button" class="return">Back To Main</button></a>
            
        </form>
    </div>
    <script src="login.js"></script>
</body>

</html>