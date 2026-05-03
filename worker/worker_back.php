<?php

include '../db.php';

 
        
        if(isset($_GET['submit'])){

             $sql="UPDATE complaints SET status='Picked' ";
             $update=mysqli_query($conn,$sql);

             $_SESSION['remove']="remove";
             header("Location: worker.php");

        };
        if(isset($_GET['submit_r'])){

             $sql="UPDATE complaints SET status='Pending' ";
             $update=mysqli_query($conn,$sql);
             header("Location: worker.php");

              };
         if(isset($_GET['completed'])){

             $sql="UPDATE complaints SET status='completed' ";
             $update=mysqli_query($conn,$sql);
             header("Location: worker.php");

              };     
             







?>