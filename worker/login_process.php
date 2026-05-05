<?php include('../loader.php'); ?>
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
           
             $_SESSION['nic']=$nic;
             $_SESSION['name']=$$row['staff_name'];
             $_SESSION['district']=$row['district'];
            
           header("Location: worker.php");// if password matches

        } else {
            header("Location:login.php?msg=pwd");// if password wrong
        }


    } 
else {
            header("Location: login.php?msg=nic");//if nic not entered by admingit
    }

?>