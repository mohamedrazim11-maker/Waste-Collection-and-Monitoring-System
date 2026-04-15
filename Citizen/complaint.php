<?php
/*session_start();
include "../db.php";

// Check login
if (!isset($_SESSION['citizen'])) {
    header("Location: login.php");
    exit();
}*/
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Complaint</title>
    <script src="complaint.js" defer></script>

    <link rel="stylesheet" href="Citizen.css">

    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
            text-align: center;
        }

        .container {
            width: 400px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }

        input, select, textarea {
            width: 95%;
            padding: 10px;
            margin: 8px 0;
        }

        button {
            padding: 10px;
            width: 100%;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: darkgreen;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Citizen Complaint Form</h2>

    <form action="submit_complaint.php" method="POST">
        
        <label>NIC Number</label>
        <input type="text" name="nic" required>

        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>Contact Number</label>
        <input type="text" name="contact" required>

        <label>District</label>
        <select name="district" required>
            <option value="">Select District</option>
            <option value="Colombo">Colombo</option>
            <option value="Gampaha">Gampaha</option>
            <option value="Kurunegala">Kurunegala</option>
            <option value="Kalutara">Kalutara</option>
            <option value="Kandy">Kandy</option>
            <option value="Puttalam">Puttalam</option>
            <option value="Galle">Galle</option>
        </select>

        <label>Area</label>
        <input type="text" name="area" required>

        <label>Complaint</label>
        <textarea name="complaint" rows="5" required></textarea>

        <button type="submit" >Submit Complaint</button>

    </form>

</div>

</body>
</html>

