<?php
session_start();
$nic = $_SESSION['nic'];


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Citizen/editstyle.css">

</head>

<body>
    <div class="container">
        <div class="logo">
            <img src="../../assets/logo.png" alt="Municipal Waste logo" class="logo">
        </div>
        <div class="icon">
            <img src="../../assets/profile.png" alt="Municipal Waste logo" class="icon">
        </div>
        <h2>Update Profile</h2>

        <form method="POST" action="edit_prof_back.php">

            <label>NIC</label>
            <input name='nic' s value="<?php echo $nic ?>" readonly>


            <label>Name</label>
            <input type="text" name="up_name">

            <label>District:</label>
            <select name="up_district" id="district">
                <option value="">Select District</option>
                <option value="Colombo">Colombo</option>
                <option value="Kurunegala">Kurunegala</option>
                <option value="Kalutara">Kalutara</option>
                <option value="Puttalam">Puttalam</option>
                <option value="Hambantota">Hambantota</option>
                <option value="Galle">Galle</option>
            </select>

            <label>contact number</label>
            <input type="text" name="up_contact">


            <button type="submit" name="update">Update Profile</button>
            <a href="worker_profile.php"> <button type="button" class="return">Cancel</button></a>
        </form>
    </div>
<script src="edit_profile.js"></script>
</body>

</html>