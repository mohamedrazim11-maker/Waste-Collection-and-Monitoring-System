
<?php
session_start();
include "../db.php";

$nic = $_SESSION['nic'];
$name = $_SESSION['name'];
$district = $_SESSION['district'];
$contact = $_SESSION['phone'];

if(!isset($_SESSION['nic'])) {
    header("Location: login.php");
    exit();
}


?>



<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
</head>
<body>



<h2>My Profile</h2>

<form method="POST" action="edit_prof.php">

    <label>NIC</label>
    <input value="<?php echo $nic ?> "readonly>
    
    <?php
    $_SESSION['nic']=$nic;
    ?>

    <label>Name</label>
    <input  value="<?php echo $name ?>">

    <label>District</label>
    <input  value="<?php echo $district ?>">

    <label>contact number</label>
    <input  value="<?php echo $contact ?>"> 

    <button type="submit" name="update">Edit Profile</button>
</form>

</body>
</html>