<?php
session_start();
require_once __DIR__ . '/../../db/db.php';

if (isset($_POST['updatepassword']) && isset($_SESSION['reset_nic'])) {
    $pass1 = $_POST['new_password'];
    $pass2 = $_POST['confirm_password'];
    $nic = $_SESSION['reset_nic'];

    if ($pass1 === $pass2) {

        $hashed_password = md5($pass1);

        $stmt = $conn->prepare("UPDATE households SET password=? WHERE nic=?");
        $stmt->bind_param("ss", $hashed_password, $nic);

        if ($stmt->execute()) {

            session_destroy();

            header("Location: http://localhost/Waste-Collection-and-Monitoring-System/Citizen/login/login.php?msg=success");
            exit();
        } else {
            echo "Error updating password: " . $conn->error;
        }
        $stmt->close();
    } else {
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
    }
} else {
    header("Location: ../pass/forgot_password.php");
    exit();
}
