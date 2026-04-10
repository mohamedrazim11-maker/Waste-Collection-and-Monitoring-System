<?php
session_start();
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

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citizen Login</title>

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
</head>
<body>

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

</body>
</html>