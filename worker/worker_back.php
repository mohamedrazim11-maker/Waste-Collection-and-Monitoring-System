<?php
session_start();
include '../db.php';

 
        
        if(isset($_GET['submit_process'])){
          if(isset($_GET['complaint_id'])){
             $c_id=$_GET['complaint_id'];
             $worker_nic=$_SESSION['nic'];

             $sql="UPDATE complaints SET status='Picked', worker_nic='$worker_nic' where
             complaint_id=$c_id";
             $update=mysqli_query($conn,$sql);

             $_SESSION['remove']="remove";
             header("Location: worker.php");
          }

        };
        if(isset($_GET['submit_r'])){
          if(isset($_GET['complaint_id'])){
            $c_id=$_GET['complaint_id'];

             $sql="UPDATE complaints SET status='Pending' where
             complaint_id=$c_id";
             $update=mysqli_query($conn,$sql);
             header("Location: worker.php");

        }};
        if(isset($_GET['completed'])){
   if(isset($_GET['complaint_id'])){
    
     $c_id=$_GET['complaint_id'];
     $worker_nic=$_SESSION['nic'];

     $sql="UPDATE complaints SET status='completed', worker_nic='$worker_nic' WHERE complaint_id=$c_id";
     $update=mysqli_query($conn,$sql);
     header("Location: worker.php");
   }
};    
             







?>