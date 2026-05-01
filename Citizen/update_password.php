<?php
session_start();
include '../db.php';

if(isset($_POST['updatepassword']) && isset($_SESSION['reset_nic'])){
    $pass1 = $_POST['new_password'];
    $pass2 = $_POST['confirm_password'];
    $nic = $_SESSION['reset_nic'];

    if($pass1 === $pass2){

        $hashed_password = password_hash($pass1, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE households SET password=? WHERE nic=?");
        $stmt->bind_param("ss", $hashed_password, $nic);

        if($stmt->execute()){

            session_destroy();

            header("Location: login.php?msg=success");
            exit();
        } else {
            echo "Error updating password: " . $conn->error;
        }
        $stmt->close();
    } else {
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
    }
} else {
    header("Location: forgot_password.php");
    exit();
}
?>
