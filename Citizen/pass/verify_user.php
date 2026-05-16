<?php
session_start();
require_once __DIR__ . '/../../db/db.php';

if (isset($_POST['verify'])) {
    $nic = $_POST['nic'];
    $phone = $_POST['phone'];
    $name = $_POST['name'];

    $stmt = $conn->prepare("SELECT * FROM households WHERE name=? AND phone=? AND nic=?");
    $stmt->bind_param("sss", $name, $phone, $nic);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['reset_nic'] = $nic;
        header("Location: reset_password.php");
    } else {
        echo "<script>alert('Details do not match!'); window.location='../pass/forgot_password.php';</script>";
    }
    $stmt->close();
}
