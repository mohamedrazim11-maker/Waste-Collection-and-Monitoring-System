<?php

include '../db.php';

$nic=$_POST['nic'];
$phone=$_POST['phone'];
$district=$_POST['district'];
$username=$_POST['name'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

 $confirm="SELECT * FROM households WHERE nic='$nic'";
 $result1=mysqli_query($conn,$confirm);

 if(!$result1){
   echo "database connect error : ";
   // header("Location: Registration.php?msg=notfound");
   exit();
 }

 if(mysqli_num_rows($result1)==0){

     $sql="INSERT INTO households (nic,phone,name,district,password)
                                     VALUES ('$nic','$phone','$username','$district','$password')";
     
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