<?php
session_start();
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

<!DOCTYPE html>
<html>

<head>
    <title>Citizen Login</title>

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

</body>
</html>