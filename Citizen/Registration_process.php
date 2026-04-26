<?php

include '../db.php';

$nic=$_POST['nic'];
$district=$_POST['district'];
$username=$_POST['name'];
$password=md5($_POST['password']);

 $confirm="SELECT * FROM households WHERE nic='$nic' and Registered = FALSE";
 $result=mysqli_query($conn,$confirm);

 if(!$result){
    
       die("Table not found");
 }

 if(mysqli_num_rows($result) > 0){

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