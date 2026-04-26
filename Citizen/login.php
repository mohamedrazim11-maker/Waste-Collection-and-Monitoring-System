<!DOCTYPE html>
<html>

<head>
    <title>Citizen Login</title>
    <link rel="stylesheet" href="Citizen.css">
</head>

<body>
    <div class="reg_box">
        <div class="logo">
             <img src="../assets/logo.png" alt="Municipal Waste logo" class="login-logo">
        </div>
        <h2>Citizen Login</h2>
        <?php
        if(isset($_GET['msg'])){
               if($_GET['msg'] == "pwd"){
                   echo "<p style='color:red;'>Invalid Password!</p>";
               }
               elseif($_GET['msg'] == "nic"){
                   echo "<p style='color:red;'>Invalid NIC Number !</p>";
              }
              
           }
           ?>
        
        <form method="POST" action="login_process.php">
            <label>NIC Number:</label>
            <input type="text" name="nic" id="nic" placeholder="Enter NIC Number" required>
           <span id="nicError" style="color:red; font-size:12px; display:block;"></span>

            <label>Password:</label>
            <input type="password" name="password" id="password" placeholder="Enter Password" required>
            <span id="passwordError" style="color:red; font-size:12px; display:block;"></span>
           
            <button type="submit" name="login" class="login">Login</button><br><br>
           <a href="../Main.php"> <button type="button" class="return">Back To Main</button></a>
            
        </form>
    </div>
    <script src="login.js"></script>
</body>

</html>