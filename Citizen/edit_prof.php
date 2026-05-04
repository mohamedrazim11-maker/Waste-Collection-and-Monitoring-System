<?php
session_start();
$nic= $_SESSION['nic'];

?>

<form method="POST" action="edit_prof_back.php">

    <label>NIC</label>
    <input value="<?php echo $nic ?>" readonly>

    <label>Name</label>
    <input type="text" name="up_name" >

    <label>District</label>
    <input  type="text" name="up_district">

    <label>contact number</label>
    <input  type="text" name="up_contact"> 
    

    <button type="submit" name="update">Update Profile</button>
</form>

