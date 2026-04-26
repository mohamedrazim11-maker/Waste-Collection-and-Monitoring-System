<?php
session_start();

$conn=mysqli_connect("localhost","root","","waste_managment");

if (isset($_POST['login'])) {

    $nic = $_POST['nic'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM households WHERE nic='$nic'";
    $result = mysqli_query($conn, $sql);
    if(!$result){
        echo "error";
    }

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        if ($row['password']==$password) {

             $name=$row['name'];
             $district=$row['district'];
             header("Location: complaint.php?nic=".$nic."&name=".
                     $name."&district=".$district);

        } else {
             header("Location:login.php?msg=pwd");
        }


    } else {
        
            header("Location: login.php?msg=nic");
    }
}
?>