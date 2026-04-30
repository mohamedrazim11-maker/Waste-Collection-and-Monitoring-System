<?php
session_start();

include '../db.php'; 

if (isset($_POST['login'])) {

    $nic = $_POST['nic'];
    $password = $_POST['password']; 

    $stmt = $conn->prepare("SELECT * FROM households WHERE nic = ?");
    $stmt->bind_param("s", $nic);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
             
             $name = $row['name'];
             $district = $row['district'];
         
             header("Location: complaint.php?nic=".$nic."&name=".$name."&district=".$district);
             exit();

        } else {
             header("Location: login.php?msg=pwd");
             exit();
        }

    } else {
        header("Location: login.php?msg=nic");
        exit();
    }
}
?>
