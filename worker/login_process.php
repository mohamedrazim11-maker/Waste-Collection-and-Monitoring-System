<?php
session_start();

include '../db.php';



 $nic = $_POST['nic'];
 $password = md5($_POST['password']);

$sql = "SELECT * FROM staff WHERE nic='$nic'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {

     $row = mysqli_fetch_assoc($result);
     if ($row['password']==$password) {

           header("Location: Workers.php");

        } else {
            header("Location:login.php?msg=pwd");
        }


    } 
else {
            header("Location: login.php?msg=nic");
    }

?>