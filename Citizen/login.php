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
            <input type="text" name="nic" placeholder="Enter NIC Number" required>
            <label>Password:</label>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit" name="login" class="login">Login</button><br><br>
           <a href="../Main.php"> <button type="button" class="return">Back To Main</button></a>
            </form>
        </form>
    </div>
</body>

</html>