<?php
session_start();

include '../db.php';
$nic = $_POST['nic'];
$password = $_POST['password'];

$enc_password = md5($password);

$sql = "SELECT * FROM staff WHERE nic='$nic'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {

    $row = mysqli_fetch_assoc($result);
    if ($row['password'] == $enc_password) {

        $_SESSION['nic'] = $nic;
        $_SESSION['name'] = $row['staff_name'];
        $_SESSION['district'] = $row['district'];

        header("Location: ../functions/worker.php"); // if password matches
        exit();
    } else {
        header("Location:login.php?msg=pwd"); // if password wrong
        exit();
    }
} else {
    header("Location: login.php?msg=nic"); //if nic not entered by admingit
    exit();
}
