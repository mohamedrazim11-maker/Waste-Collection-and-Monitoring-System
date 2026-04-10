<?php
<<<<<<< HEAD
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$error = "";

if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']); 
}
?>
=======

declare(strict_types=1);
>>>>>>> a0fbd10f2c5cb72e1f77a4920058434358217222

require_once __DIR__ . '/auth.php';

start_admin_session();
if (is_admin_authenticated()) {
    header('Location: dashboard.php');
    exit();
}

$errorKey = (string)($_GET['error'] ?? '');
$messageKey = (string)($_GET['message'] ?? '');

$errorMessage = '';
if ($errorKey === 'auth_required') {
    $errorMessage = 'Please login to access the admin dashboard.';
} elseif ($errorKey === 'empty_fields') {
    $errorMessage = 'Username and password are required.';
} elseif ($errorKey === 'invalid_credentials') {
    $errorMessage = 'Invalid credentials. Use the temporary admin credentials provided.';
} elseif ($errorKey === 'invalid_method') {
    $errorMessage = 'Invalid request method.';
}

$infoMessage = '';
if ($messageKey === 'logged_out') {
    $infoMessage = 'You have been logged out.';
}
?>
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

            <?php if ($errorMessage !== ''): ?>
                <div class="notice notice-error"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <?php if ($infoMessage !== ''): ?>
                <div class="notice notice-info"><?php echo htmlspecialchars($infoMessage, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

<<<<<<< HEAD
<?php if($error != ""): ?>
    <p style="color:red;">
        <?php echo $error; ?>
    </p>
<?php endif; ?>


<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$error = "";

if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']); // remove after showing
}
?>
=======
            <form method="POST" action="login_process.php" class="login-form">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" placeholder="Enter username" required>

                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="Enter password" required>

                <button type="submit">Login</button>
            </form>

            <div class="hint-box">
                <span>Temporary credentials enabled for demo.</span>
            </div>
        </div>
    </section>
>>>>>>> a0fbd10f2c5cb72e1f77a4920058434358217222
</body>

</html>