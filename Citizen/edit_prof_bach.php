<?php

include '../db.php';

$name=$_POST['up_name'];
$district=$_POST['up_district'];
$phone=$_POST['up_phone'];

$update='update households set name=$name,
         district=$district,phone=$phone
        where nic=$nic';

$result=mysqli_query($conn,$update);

    



?>