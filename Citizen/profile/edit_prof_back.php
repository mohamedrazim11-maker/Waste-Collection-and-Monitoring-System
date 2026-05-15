<?php
session_start();
include '../../db/db.php';

$nic = $_POST['nic'];
$name = $_POST['up_name'];
$district = $_POST['up_district'];
$phone = $_POST['up_contact'];

$update = "UPDATE households 
           SET name='$name',
               district='$district',
               phone='$phone'
           WHERE nic='$nic'";

$result = mysqli_query($conn, $update);

if($result){
    header("Location: ../login/login.php?msg=updt");
    exit();
} else {
    echo "Update Failed: " . mysqli_error($conn);
}

mysqli_close($conn);
?>