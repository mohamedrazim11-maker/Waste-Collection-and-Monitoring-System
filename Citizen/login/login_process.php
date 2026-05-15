<?php
session_start();

include('../../db/db.php');


if (isset($_POST['login'])) {

    $nic = trim($_POST['nic']);
    $password = md5($_POST['password']);

    $stmt = mysqli_prepare($conn, "SELECT nic, name, district, phone, password FROM households WHERE nic = ?");
    mysqli_stmt_bind_param($stmt, "s", $nic);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result->num_rows > 0) {
        $row = mysqli_fetch_assoc($result);

        if ($password == $row['password']) {

            $name = $row['name'];
            $district = $row['district'];
            $phone = $row['phone'];

            $_SESSION['nic'] = $nic;
            $_SESSION['name'] = $name;
            $_SESSION['district'] = $district;
            $_SESSION['phone'] = $phone;

            header("Location: ../complaint/complaint.php?nic=" . $nic . "&name=" . $name . "&district=" . $district . "&phone=" . $phone);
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
