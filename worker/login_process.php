<!-- This is the login processing script for wrkers.-->
<?php
session_start();

include "db.php";

if (isset($_POST['login'])) {

    $username = $_POST['username'];

    $password = $_POST['password'];

    $sql = "SELECT * FROM workers WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {

            $_SESSION['worker'] = $username;
            echo "Login Successful!";


            // header("Location: dashboard.php");

        } else {
            echo "Wrong Password!";
        }


    } else {
        echo "User Not Found!";
    }
}
?>