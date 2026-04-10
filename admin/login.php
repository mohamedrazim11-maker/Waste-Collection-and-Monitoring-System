<?php
session_start();
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Municipal Waste Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.55)),
                        url('../assets/background.png') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #fff;
            border-radius: 18px;
            padding: 46px 40px 38px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 24px 64px rgba(0,0,0,0.45);
            text-align: center;
        }
        .login-logo { width: 58px; border-radius: 12px; margin-bottom: 10px; }
        .brand-name { font-size: 15px; font-weight: 800; letter-spacing: 2px; color: #2eb032; }
        .brand-sub { font-size: 9px; letter-spacing: 3px; color: #888; margin-bottom: 22px; }
        h2 { font-size: 21px; font-weight: 700; color: #1a1a1a; margin-bottom: 4px; }
        .sub-title { font-size: 13px; color: #999; margin-bottom: 28px; }
        .input-group { margin-bottom: 18px; text-align: left; }
        .input-group label {
            display: block; font-size: 11px; font-weight: 700;
            color: #555; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 7px;
        }
        .input-group input {
            width: 100%; padding: 13px 14px;
            border: 1.5px solid #e0e0e0; border-radius: 10px;
            font-size: 14px; outline: none;
            transition: border-color 0.25s;
            font-family: 'Poppins', sans-serif;
            color: #222;
        }
        .input-group input:focus { border-color: #2eb032; box-shadow: 0 0 0 3px rgba(46,176,50,0.12); }
        .login-btn {
            width: 100%; padding: 14px;
            background: #2eb032; color: white;
            border: none; border-radius: 12px;
            font-size: 14px; font-weight: 700; letter-spacing: 1px;
            text-transform: uppercase; cursor: pointer;
            transition: all 0.25s; margin-top: 6px;
            font-family: 'Poppins', sans-serif;
        }
        .login-btn:hover {
            background: #259c29;
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(46,176,50,0.35);
        }
        .error-msg {
            background: #fff0f0; color: #c0392b;
            border-radius: 8px; padding: 11px 14px;
            font-size: 13px; margin-bottom: 20px;
            border-left: 4px solid #e74c3c; text-align: left;
        }
        .back-link {
            display: inline-block; margin-top: 22px;
            color: #aaa; font-size: 13px; text-decoration: none;
            transition: color 0.2s;
        }
        .back-link:hover { color: #2eb032; }
        .divider { border: none; border-top: 1px solid #f0f0f0; margin: 20px 0 0; }
    </style>
</head>
<body>
<div class="login-card">
    <img src="../assets/administrative.png" class="login-logo" alt="Admin">
    <div class="brand-name">MUNICIPAL WASTE</div>
    <div class="brand-sub">MANAGEMENT SYSTEM</div>
    <h2>Admin Portal</h2>
    <p class="sub-title">Sign in to access the admin dashboard</p>

    <?php if (!empty($_GET['error'])): ?>
        <div class="error-msg">⚠️ <?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <form method="POST" action="login_process.php">
        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter admin username" required autocomplete="username">
        </div>
        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required autocomplete="current-password">
        </div>
        <button type="submit" class="login-btn">Sign In</button>
    </form>

    <hr class="divider">
    <a href="../Main.php" class="back-link">← Back to Main Page</a>
</div>
</body>
</html>