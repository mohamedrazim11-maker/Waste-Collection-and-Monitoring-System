<?php

$conn=mysqli_connect("localhost","root","","waste_managment");
if(!$conn){
    die("Connection error : ".$conn->error);

}
$nic=$_POST['nic'];
$district=$_POST['district'];
$username=$_POST['name'];
$password=md5($_POST['password']);

 $confirm="SELECT * FROM households WHERE nic='$nic'";
 $result1=mysqli_query($conn,$confirm);
 if(mysqli_num_rows($result1)==0){

     $sql="INSERT INTO households (nic,name,district,password)
                                     VALUES ('$nic','$username','$district','$password')";
       if(mysqli_query($conn,$sql)){
          
          header("Location: login.php");
            
            //registration successfull
       }                              
       else{
           //error while register
           echo "error";
       }                              
 }
 else{
    //nic is already entered
  //  echo "error";
 }

?>