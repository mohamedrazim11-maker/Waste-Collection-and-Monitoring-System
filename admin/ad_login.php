<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Municipal Waste Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
</head>

<body class="login-page">
    <section class="login-shell">
        <div class="login-card">
            <img src="../assets/logo.png" alt="Municipal Waste logo" class="login-logo">
            <h1>Administrator Login</h1>
            <p>Municipal Waste Management Command Center</p>
            <?php
            $loginMessageKey = (string)($_GET['msg'] ?? $_GET['error'] ?? '');
            $loginMessage = '';
            $loginMessageColor = 'red';

            if ($loginMessageKey === 'pwd') {
                $loginMessage = 'Wrong password.';
            } elseif ($loginMessageKey === 'usr') {
                $loginMessage = 'Wrong username.';
            } elseif ((string)($_GET['message'] ?? '') === 'logged_out') {
                $loginMessage = 'You have been logged out.';
                $loginMessageColor = 'green';
            }

            if ($loginMessage !== '') {
                echo "<p style='color:{$loginMessageColor};'>{$loginMessage}</p>";
            }
            ?>

            <form method="POST" action="ad_log_process.php" class="login-form">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" placeholder="Enter username">
                <span id="usernameError" style="color:red; font-size:12px; display:block;"></span>

                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="Enter password">
                <span id="passwordError" style="color:red; font-size:12px; display:block;"></span>

                <button type="submit">Login</button>
                <a href="../Main.php"> <button type="button" class="main">Main</button></a>
            </form>


        </div>
    </section>
    <script src="admin_login.js"></script>
</body>

</html>