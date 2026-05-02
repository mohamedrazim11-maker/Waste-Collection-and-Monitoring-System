<?php

include '../db.php';

$nic=$_POST['nic'];
$phone=$_POST['phone'];
$district=$_POST['district'];
$username=$_POST['name'];
$password=md5($_POST['password']);

 $confirm="SELECT * FROM households WHERE nic='$nic'";
 $result=mysqli_query($conn,$confirm);

 $check=mysqli_fetch_assoc($result);

 if(mysqli_num_rows($result) > 0 && $check['Registered']==FALSE){
  

        $sql="INSERT INTO households (nic,name,district,password,Registered)
                                     VALUES ('$nic','$username','$district','$password',TRUE)";
     
         if(mysqli_query($conn,$sql)){
          header("Location: Registration.php?msg=success");
          exit();  
       }                              
       else{
         header("Location: Registration.php?msg=error");
         exit();
       }                              
 }
else{
    
    header("Location: Registration.php?msg=avail");
   exit();
     }

?>