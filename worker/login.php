

<!DOCTYPE html>
<html>
<head>
    <title>Worker Login</title>
    <style>
        body {
            font-family: Arial;
            text-align: center;
        }

        
    </style>
</head>
<body>

<div class="login_box">
    <h2>Worker Login</h2>


    <form method="POST" action="login_process.php">
        <input type="text" name="username" placeholder="Enter Username" ><br><br>
        <input type="password" name="password" placeholder="Enter Password" ><br><br>
        <button type="submit">Login</button>
    </form>
</div>
<br>
<a href="register.php" style="color:blue;">Create an Account</a>
</body>
</html>