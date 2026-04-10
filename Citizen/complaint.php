<?php
session_start();
include "../db.php";
?>

<?php
session_start();
include "../db.php";

if (!isset($_SESSION['citizen'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Complaint</title>
    <!-- <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
            text-align: center;
        }
        
    </style> -->
    <link rel="stylesheet" href="Citizen.css">
</head>
<body>

<div class="container">
    <h2>Citizen Complaint Form</h2>
    <form action="submit_complaint.php" method="POST">
        
        <label>NIC Number</label>
        <input type="text" name="nic"><br><br>

        <label>Full Name</label>
        <input type="text" name="name"><br>

        <label>Contact Number</label>
        <input type="text" name="contact"><br><br>

        <label>District</label>
        <select name="district" required>
            <option value="Colombo">Colombo</option>
            <option value="Gampaha">Gampaha</option>
            <option value="Kurunegala">Kurunegala</option>
            <option value="Kalutara">Kalutara</option>
            <option value="Kandy">Kandy</option>
            <option value="Puttalam">Puttalam</option>
            <option value="Galle">Galle</option>
        </select>
        <br><br>
        <label>Area</label>
        <input type="text" name="area">
        <br><br>
        <label>Complaint</label>
        <textarea name="complaint" rows="5" ></textarea><br><br>

        <button type="submit">Submit Complaint</button>

    </form>
</div>

</body>
</html>
