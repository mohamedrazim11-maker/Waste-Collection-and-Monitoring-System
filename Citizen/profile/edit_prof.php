<?php
session_start();
$nic = $_SESSION['nic'];


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../editstyle.css">
    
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

        <form method="POST" action="edit_prof_back.php" id="edit_prof">

            <label>NIC</label>
            <input name='nic' s value="<?php echo $nic ?>" readonly>


            <label>Name</label>
            <input type="text" name="up_name" id="up_name">
            <span id="nameError" style="color:red; font-size 12px; display:block;"></span>


            <label>District:</label>
            <select name="up_district" id="up_district">
                <option value="">Select District</option>
                <option value="Colombo">Colombo</option>
                <option value="Kurunegala">Kurunegala</option>
                <option value="Kalutara">Kalutara</option>
                <option value="Puttalam">Puttalam</option>
                <option value="Hambantota">Hambantota</option>
                <option value="Galle">Galle</option>
            </select>
            <span id="districtError" style="color:red; font-size 12px; display:block;"></span>

            <label>contact number</label>
            <input type="text" name="up_contact" id="up_contact">
            <span id="contactError" style="color:red; font-size 12px; display:block;"></span>


            <button type="submit" name="update">Update Profile</button>
            <a href="../complaint/complaint.php"> <button type="button" class="return">Return</button></a>
        </form>
    </div>

    <button type="submit" name="update">Update Profile</button>
    <a href="../complaint/complaint.php"> <button type="button" class="return">Return</button></a>
</form>
</div>
    
</body>

</html>