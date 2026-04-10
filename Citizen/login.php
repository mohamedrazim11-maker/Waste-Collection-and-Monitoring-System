<?php
session_start();
<<<<<<< HEAD
include "../db.php";
?>

<?php
include "../db.php";

$msg = "";

if (isset($_POST['login'])) {

    $nic = $_POST['nic'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM citizens WHERE nic=? AND username=?");
    $stmt->bind_param("ss", $nic, $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['citizen'] = $user['username'];
            header("Location: complaint.php"); // IMPORTANT

        } else {
            $msg = "Wrong Password!";
        }

    } else {
        $msg = "Invalid NIC or Username!";
    }
}
?>
=======
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $con = mysqli_connect("localhost", "root", "", "waste_management");
    $nic = mysqli_real_escape_string($con, $_POST['nicNUM']);
    $password = $_POST['password'];
>>>>>>> a0fbd10f2c5cb72e1f77a4920058434358217222

    $result = mysqli_query($con, "SELECT * FROM citizens WHERE nic='$nic'");
    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else { $error = "Invalid Password!"; }
    } else { $error = "User not found!"; }
    mysqli_close($con);
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Citizen Login</title>
<<<<<<< HEAD

    <style>
        body {
            font-family: Arial;
            text-align: center;
        }

        .login_box {
            width: 300px;
            margin: 100px auto;
            padding: 20px;
            background: #f4f4f4;
            border-radius: 10px;
        }

        input {
            width: 90%;
            padding: 10px;
        }

        button {
            padding: 10px;
            width: 100%;
            background: green;
            color: white;
            border: none;
        }

        .msg {
            color: red;
        }
    </style>
=======
    <link rel="stylesheet" href="Citizen.css">
>>>>>>> a0fbd10f2c5cb72e1f77a4920058434358217222
</head>

<body>
<<<<<<< HEAD

<div class="login_box">

    <h2>Citizen Login</h2>

    <p class="msg"><?php echo $msg; ?></p>

    <form method="POST">

        <input type="text" name="nic" placeholder="Enter NIC Number" required><br><br>

        <input type="text" name="username" placeholder="Enter Username" required><br><br>

        <input type="password" name="password" placeholder="Enter Password" required><br><br>

        <button type="submit" name="login">Login</button>

    </form>

    <a href="Registration.php">Register Here</a>

</div>

=======
    <div class="reg_box">
        <h2>Citizen Login</h2>
        <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST" action="login.php">
            <label>NIC Number:</label>
            <input type="text" name="nicNUM" placeholder="Enter NIC Number" required>
            <label>Password:</label>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit">Login</button>
        </form>
    </div>
>>>>>>> a0fbd10f2c5cb72e1f77a4920058434358217222
</body>

</html>