<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Worker Login</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>

    <div class="overlay"></div>

    <div class="login_wrapper">
        <div class="login_box">

            <div class="logo">
                <img src="../../assets/logo.png" alt="Municipal Waste logo" class="login-logo">
            </div>

            <h2>Worker Login</h2>
            <p class="subtitle">Municipal Waste Management Command Center</p>
            <?php // Starts PHP backend section for error handling.
            if (isset($_GET['msg'])) {  // Checks whether an error message
                if ($_GET['msg'] == "pwd") {  // Checks whether an error password
                    echo "<p style='color:red;'>Invalid Password!</p>";
                } elseif ($_GET['msg'] == "nic") {
                    echo "<p style='color:red;'>Invalid NIC Number !</p>";
                }
            }
            ?>

            <!-- Creates the login form and securely sends user data to login_process.php using POST method. -->

            <form id="loginForm" method="POST" action="login_process.php" novalidate>

                <div class="form_group">
                    <label for="nic">NIC Number</label> 
                    <input type="text" id="nic" name="nic" placeholder="Enter NIC Number">
                </div>

                <div class="form_group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter Password">
                </div>

                <button type="submit" class="btn_login">LOGIN</button>

                <a href="../pass/forgot_password.php" class="btn_forgot">Forgot Password?</a>

                <a href="../../Main.php" class="btn_back">BACK TO MAIN</a>

            </form>

            <p class="demo_note">Temporary credentials enabled for demo.</p>

            <div class="register_link">
                <a href="../register/register.php">Create an Account</a>
            </div>

        </div>
    </div>

    <script src="login.js"></script>
</body>

</html>