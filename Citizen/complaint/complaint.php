<?php
session_start();

include "../../db/db.php";

// check login
if (!isset($_SESSION['nic'])) {
    header("Location:/login.php");
    exit();
}

$nic = $_SESSION['nic'];
$name = $_SESSION['name'];
$district = $_SESSION['district'];
$contact = $_SESSION['phone'];

include('../../loader.php');
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Submit Complaint</title>
    <link rel="stylesheet" href="complaint.css">

    
</head>

<body>

    <!-- NAVBAR -->
    <?php
    $_SESSION['nic'] = $nic;
    $_SESSION['name'] = $name;
    $_SESSION['district'] = $district;
    $_SESSION['phone'] = $contact;

    ?>

    <div class="navbar">
        <div class="nav-brand"><b>Complaint System</b></div>

        <div class="nav-right">
            <a href="../../Main.php">Home</a>
            <a href="../login/logout.php">Logout</a>
            <div class="icon">
                <a href="../profile/profile.php"><img src="../../assets/profile.png" alt="Profile" class="profile"></a>
            </div>



        </div>
    </div>



    <!-- FORM -->
    <div class="container">
        <div class="logo">
            <img src="../../assets/logo.png" alt="Municipal Waste logo" class="comp-logo">
        </div>

        <h2>Citizen Complaint Form</h2>

        <form action="submit_complaint.php" method="POST" id="form">


            <label>NIC Number</label>
            <input type="text" name="nic" value="<?php echo $nic ?>" readonly>

            <label>Name</label>
            <input type="text" name="name" value="<?php echo $name ?>" readonly>





            <label>Contact Number</label>
            <input type="text" name="contact" id="contact" value="<?php echo $contact ?>">
            <span id="contactError" style="color:red; font-size:12px; display:block;"></span>

            <label>District</label>
            <select name="district">
                <option value="<?php echo $district ?>"><?php echo $district ?> </option>
            </select>


            <label>Area</label>
            <input type="text" name="area" id="area">
            <span id="areaError" style="color:red; font-size:12px; display:block;"></span>

            <label>Complaint</label>
            <textarea name="complaint" rows="5" id="complaint"></textarea>
            <span id="complaintError" style="color:red; font-size:12px; display:block;"></span>


            <button type="submit">Submit Complaint</button>

        </form>

    </div>
<script src="complaint.js"></script>
</body>

</html>