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
$sql1="SELECT * FROM staff WHERE nic='$nic' AND district='$district'";
$avoidReupload=mysqli_query($conn,$sql1);
$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($avoidReupload)!=0){
if(mysqli_num_rows($result)>0){

    $insert="UPDATE staff set staff_name='$username',district='$district',email='$email',age=$age,password='$password' WHERE nic='$nic'";
    if(mysqli_query($conn,$insert)){
  
          //registraion successfull

    }      
    else{
          
         //tell error registering 

    }
    
}
}
else{

}
         





?>