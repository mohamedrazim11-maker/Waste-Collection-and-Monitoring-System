<!-- profile reset page -->
<?php
session_start();
include "../db.php";

if(!isset($_SESSION['nic'])) {
    header("Location: login.php");
    exit();
}

$nic = $_SESSION['nic'];

if(isset($_POST['update'])) {

    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "UPDATE users SET name='$name', password='$password' WHERE nic='$nic'";
    mysqli_query($conn, $sql);

    $_SESSION['name'] = $name;

    echo "<script>alert('Profile Updated Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
</head>
<body>

<h2>Update Profile</h2>

<form method="POST">
    <label>Name</label>
    <input type="text" name="name" id="name" >
    <span id="nameError" style="color:red; font-size:12px; display:block;"></span>

    <label>New Password</label>
    <input type="password" name="password" id="password" >
    <span id="passwordError" style="color:red; font-size:12px; display:block;"></span>

    <button type="submit" name="update">Update</button>
</form>
<script src="profile.js"></script>

</body>
</html>