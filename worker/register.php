
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Worker Registration</title>
    <link rel="stylesheet" href="workerReg.css">
    <script src="Registration.js"></script>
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

    

        <form method="POST" action="register_process_sample.php">
            <label>NIC Number:</label>
            <input type="text" name="nicNUM" placeholder="Enter NIC Number" required>

            <label>District:</label>
            <select name="district" required>
                <option value="">Select District</option>
                <option value="Colombo">Colombo</option>
                <option value="Kurunegala" >Kurunegala</option>
                <option value="Kalutara" >Kalutara</option>
                <option value="Puttalam">Puttalam</option>
                <option value="Hambantota">Hambatota</option>
                <option value="Galle">Galle</option>
            </select>

            <label>Username:</label>
            <input type="text" name="username" placeholder="Enter Username" required>
            <label>Email:</label>
            <input type="text" name="email" placeholder="Example@gmail.com" required>
            <label>Age:</label>
            <input type="number" name="age" placeholder="Enter Age" required>
            <label>Password:</label>
            <input type="password" name="password" placeholder="Enter Password" required>

            <button type="submit" class="register-btn">Register</button>
        </form>
           
        <div class="loginlink">
        <a href="login.php">Already have an account? Login</a>
        </div>
    </div>

    
</body>

</html>


