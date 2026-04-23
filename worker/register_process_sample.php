<?php

//alternative created by razim//dont remove this pages
include "../db.php";
$nic=$_POST['nicNUM'];
$district=$_POST['district'];
$username=$_POST['username'];
$email=$_POST['email'];
$age=$_POST['age'];
$password=md5($_POST['password']);

$sql="SELECT * FROM staff WHERE nic='$nic'";
$sql1="SELECT * FROM staff WHERE nic='$nic' and district='$district'";
$result=mysqli_query($conn,$sql);
$result1=mysqli_query($conn,$sql1);
if(!$result1){
    die("Connection error");
}

if(mysqli_num_rows($result1)==0){

    if(mysqli_num_rows($result)>0){

        $insert="UPDATE staff set staff_name='$username',district='$district',email='$email',age=$age,password='$password' WHERE nic='$nic'";
        if(mysqli_query($conn,$insert)){
  
              header("Location: register.php?msg=Reg");

        }      
     else{
          
              header("Location: register.php?msg=error"); 

    }
    
}

else{
         header("Location: register.php?msg=not_found"); 

}}

else{
         header("Location: register.php?msg=allreg"); 

}
         





?>