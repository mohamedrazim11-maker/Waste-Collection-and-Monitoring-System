
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citizen Registration</title>
    <link rel="stylesheet" href="Citizen.css">
    
</head>

<body>
    <div class="reg_box">
        <div class="logo">
             <img src="../assets/logo.png" alt="Municipal Waste logo" class="reg-logo">
        </div>
        <h2>Citizen Registration</h2>
          <?php
           if(isset($_GET['msg'])){
               if($_GET['msg'] == "success"){
                   echo "<p style='color:green;'>Registration successful!</p>";
               }
               elseif($_GET['msg'] == "error"){
                   echo "<p style='color:red;'>Cannot Register</p>";
              }
              elseif($_GET['msg'] == "avail"){
                   echo "<p style='color:red;'>Already Registered</p>";
              }
           }
?>
        

        <form method="POST" action="Registration_sample.php">
            <label>NIC Number:</label>
            <input type="text" name="nic" id="nic" placeholder="Enter NIC Number" required>
            <span id="nicError" style="color:red; font-size:12px; display:block;"></span>

        <label>Phone Number:</label>
        <input type="text" name="phone" id="phone" placeholder="Enter phone Number" required>
        <span id="phoneError" style="color:red; font-size:12px; display:block;"></span>

            <label>District:</label>
            <select name="district" id="district" required>
                <option value="">Select District</option>
                <option value="Colombo">Colombo</option>
                <option value="Kurunegala">Kurunegala</option>
                <option value="Kalutara" >Kalutara</option>
                <option value="Puttalam">Puttalam</option>
                <option value="Hambantota" >Hambantota</option>
                <option value="Galle" >Galle</option>
            </select>
                <span id="districtError" style="color:red; font-size:12px; display:block;"></span>    

            <label>Username:</label>
            <input type="text" name="name" id="name" placeholder="Enter Username" required>
            <span id="nameError" style="color:red; font-size:12px; display:block;"></span>

            <label>Password:</label>
            <input type="password" name="password" id="password" placeholder="Enter Password" required>
            <span id="passwordError" style="color:red; font-size:12px; display:block;"></span>

            <button type="submit" class="return" >Register</button>
        </form>
        <div class="loginlink">
        <a href="login.php">Already have an account? Login</a>
        </div>
    </div>

    <script src="Registration.js" ></script>
</body>
   

</html>