<?php
session_start();

$error = '';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $con=mysqli_connect("localhost","root","","waste_managment");
    $nic = mysqli_real_escape_string($con, $_POST['nicNUM']);
    $password = md5($_POST['password']);

    $result = mysqli_query($con, "SELECT * FROM households WHERE nic='$nic'");
    if ($row = mysqli_fetch_assoc($result)) {
        if ($password==$row['password']) {
            $_SESSION['user'] = $row['name'];
            header("Location: complaint.php");
            exit();
        } else {
            $error = "Invalid Password!";
        }
    } else {
        $error = "User not found!";
    }
    mysqli_close($con);
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Citizen Login</title>
    <link rel="stylesheet" href="Citizen.css">
</head>

<body>
    <div class="reg_box">
        <h2>Citizen Login</h2>
        <?php if ($error !== '') echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST" action="login.php">
            <label>NIC Number:</label>
            <input type="text" name="nicNUM" placeholder="Enter NIC Number" required>
            <label>Password:</label>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit">Login</button><br><br>
           <a href="main.php"> <button type="button">Main</button></a>
            </form>
        </form>
    </div>
</body>

</html>