<?php
session_start();
<<<<<<< HEAD


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $con = mysqli_connect("localhost", "root", "", "waste_management");
    $nic = mysqli_real_escape_string($con, $_POST['nicNUM']);
    $password = $_POST['password'];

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
=======
include "../db.php"; // make sure this file has $conn

$msg = "";

if (isset($_POST['login'])) {

    $nic = $_POST['nic'];
    $password = $_POST['password'];

    // Prepared statement (secure)
    $stmt = $conn->prepare("SELECT * FROM citizens WHERE nic=?");
    $stmt->bind_param("s", $nic);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['citizen'] = $user['username'];

            header("Location: dashboard.php");
            exit();

        } else {
            $msg = "Wrong Password!";
        }

    } else {
        $msg = "User not found!";
    }
}
?>

>>>>>>> 61d4fb53a86d029e693a9b2cd20859223d38d0d4
<!DOCTYPE html>
<html>

<head>
    <title>Citizen Login</title>
<<<<<<< HEAD
    <link rel="stylesheet" href="Citizen.css">
</head>

<body>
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
=======

    <style>
        body {
            font-family: Arial;
            text-align: center;
            background: #f0f2f5;
        }

        .login_box {
            width: 320px;
            margin: 100px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }

        input {
            width: 95%;
            padding: 10px;
            margin: 8px 0;
        }

        button {
            padding: 10px;
            width: 100%;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: darkgreen;
        }

        .msg {
            color: red;
        }

        a {
            display: block;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="login_box">

    <h2>Citizen Login</h2>

    <?php if ($msg != "") { ?>
        <p class="msg"><?php echo $msg; ?></p>
    <?php } ?>

    <form method="POST">

        <input type="text" name="nic" placeholder="Enter NIC Number" required>

        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit" name="login">Login</button>

    </form>

    <a href="Registration.php">Register Here</a>

</div>

>>>>>>> 61d4fb53a86d029e693a9b2cd20859223d38d0d4
</body>
</html>