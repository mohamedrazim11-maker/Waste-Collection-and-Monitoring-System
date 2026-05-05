<?php
session_start();

include '../db.php';
include '../loader.php'; 

if (isset($_POST['login'])) {

    $nic = $_POST['nic'];
    $password =md5($_POST['password']); 

    $sql ="SELECT * FROM households WHERE nic =$nic";
    $result=mysqli_query($conn,$sql);
    
    if ($result->num_rows > 0) {
        $row = mysqli_fetch_assoc($result);

        if ($password == $row['password']) {
             
             $name = $row['name'];
             $district = $row['district'];
             $phone = $row['phone'];
             
             $_SESSION['nic']=$nic;
             $_SESSION['name']=$name;
             $_SESSION['district']=$district;
             $_SESSION['phone']=$phone;
             
             header("Location: complaint.php?nic=".$nic."&name=".$name."&district=".$district."&phone=".$phone);
             exit();

        } else {
             header("Location: login.php?msg=pwd");
             exit();
        }

    } else {
        header("Location: login.php?msg=nic");
        exit();
    }
}
?>
