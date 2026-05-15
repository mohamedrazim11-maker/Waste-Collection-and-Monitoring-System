<!DOCTYPE html>
<html>

<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="../Citizen.css">
</head>

<body>
    <?php
    session_start();
    include '../../db.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if (isset($_POST['nic']) && !isset($_POST['new_password'])) {
            $nic = $_POST['nic'];
            $sql = "SELECT * FROM staff WHERE nic='$nic'";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                $_SESSION['reset_nic'] = $nic;
            } else {
                $error = "No account found with that NIC.";
            }
        }

        if (isset($_POST['new_password'])) {
            $new_password     = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];

            if (strlen($new_password) < 6) {
                $error = "Password must be at least 6 characters!";
            } elseif ($new_password !== $confirm_password) {
                $error = "Passwords do not match!";
            } else {
                $hashed = md5($new_password);
                $nic    = $_SESSION['reset_nic'];
                $sql    = "UPDATE staff SET password='$hashed' WHERE nic='$nic'";
                mysqli_query($conn, $sql);
                unset($_SESSION['reset_nic']);
                session_destroy();
                header("Location: ../login/login.php?msg=reset_success");
                exit();
            }
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Forgot Password</title>
        <link rel="stylesheet" href="../login/login.css">
    </head>

    <body>

        <div class="overlay"></div>

        <div class="login_wrapper">
            <div class="login_box">

                <div class="logo">
                    <img src="../../assets/logo.png" alt="Municipal Waste logo" class="login-logo">
                </div>

                <?php if (isset($error)): ?>
                    <p style="color:red;"><?php echo $error; ?></p>
                <?php endif; ?>

                <?php if (!isset($_SESSION['reset_nic'])): ?>

                    <h2>Forgot Password</h2>
                    <p class="subtitle">Enter your NIC to continue</p>

                    <form method="POST" action="forgot_password.php">
                        <div class="form_group">
                            <label for="nic">NIC Number</label>
                            <input type="text" id="nic" name="nic"
                                placeholder="Enter your NIC Number">
                        </div>
                        <button type="submit" class="btn_login">FIND MY ACCOUNT</button>
                        <a href="../login/login.php" class="btn_back">BACK TO LOGIN</a>
                    </form>

                <?php else: ?>

                    <h2>Reset Password</h2>
                    <p class="subtitle">Enter your new password</p>

                    <form method="POST" action="forgot_password.php">
                        <div class="form_group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" name="new_password"
                                placeholder="Enter new password">
                        </div>
                        <div class="form_group">
                            <label for="confirm_password">Confirm Password</label>
                            <input type="password" id="confirm_password" name="confirm_password"
                                placeholder="Confirm new password">
                        </div>
                        <button type="submit" class="btn_login">RESET PASSWORD</button>
                        <a href="../login/login.php" class="btn_back">CANCEL</a>
                    </form>

                <?php endif; ?>

            </div>
        </div>

    </body>

    </html>