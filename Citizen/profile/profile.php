<?php
session_start();
include "../../db/db.php";

$nic = $_SESSION['nic'];
$name = $_SESSION['name'];
$district = $_SESSION['district'];
$contact = $_SESSION['phone'];

if (!isset($_SESSION['nic'])) {
    header("Location: login.php");
    exit();
}


?>



<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="profilestyle.css">
    <title>Profile</title>
</head>

<body>


    <div class="container">
        <div class="logo">
            <img src="../../assets/logo.png" alt="Municipal Waste logo" class="logo">
        </div>
        <div class="icon">
            <img src="../../assets/profile.png" alt="Municipal Waste logo" class="icon">
        </div>
        <h2>My Profile</h2>


        <form method="POST" action="edit_prof.php">

            <label>NIC</label>
            <input value="<?php echo $nic ?> " readonly>

            <?php
            $_SESSION['nic'] = $nic;
            ?>

            <label>Name</label>
            <input name="name" id="name" value="<?php echo $name ?>" readonly>

            <label>District</label>
            <input value="<?php echo $district ?>" readonly>

            <label>contact number</label>
            <input value="<?php echo $contact ?>" readonly>


            <button type="submit" name="update">Edit Profile</button>
            <a href="../complaint/complaint.php"> <button type="button" class="return">Return</button></a>
        </form>
        <script src="profile.js"></script>

</body>

</html>