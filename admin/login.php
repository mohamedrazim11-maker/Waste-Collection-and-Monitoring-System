<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$error = "";

if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']); 
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        body {
            font-family: Arial;

            text-align: center;
        }

        
    </style>
</head>
<body>

<div class="login_box">
    <h2>Admin Login</h2>


    <form method="POST" action="login_process.php">
        <input type="text" name="username" placeholder="Enter Username" ><br><br>
        <input type="password" name="password" placeholder="Enter Password" ><br><br>
        <button type="submit">Login</button>
    </form>
</div>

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
</body>
</html>