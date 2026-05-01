<?php
session_start();
include "../db.php";

// check login
if(!isset($_SESSION['nic'])) {
    header("Location: login.php");
    exit();
}

$nic = $_SESSION['nic'];
$name = $_SESSION['name'];
$district = $_SESSION['district'];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Submit Complaint</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
            margin: 0;
        }

        
        .navbar {
            background: #333;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
        }

        .navbar a {
            color: white;
            margin-left: 15px;
            text-decoration: none;
        }

        .navbar a:hover {
            text-decoration: underline;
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
        }

        button:hover {
            background: darkgreen;
        }
    </style>
</head>
<<<<<<< HEAD
=======


>>>>>>> 75351fe4a94d85cc08c77d5a3bc0dc4e973888ee

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div><b>Complaint System</b></div>

    <div>
        Welcome, <?php echo $name; ?>
        <a href="complain.php">Home</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- FORM -->
<div class="container">

    <h2>Citizen Complaint Form</h2>

    <form action="submit_complaint.php" method="POST" id="form">
<?php

$nic = $_GET['nic'] ?? '';
$contact = $_GET['contact'] ?? '';
$district = $_GET['district'] ?? '';
$name = $_GET['name'] ?? '';

?>
        
        <label>NIC Number</label>
<<<<<<< HEAD
        <input type="text" name="nic" value="<?php echo $nic ?>" readonly>

        <label>Name</label>
        <input type="text" name="name" value="<?php echo $name ?>" readonly>
=======
        <input type="text" name="nic" value="<?php echo $nic?>" required>

        <label>Name</label>
        <input type="text" name="name" value="<?php echo $name ?>" required>
>>>>>>> 75351fe4a94d85cc08c77d5a3bc0dc4e973888ee

        <label>Contact Number</label>
        <input type="text" name="contact" value="<?php echo $contact ?>" required>

        <label>District</label>
<<<<<<< HEAD
        <input type="text" name="district" value="<?php echo $district ?>" readonly>
=======
        <select name="district" >
            <option value="<?php echo $district ?>" required><?php echo $district ?> </option>
        </select>
>>>>>>> 75351fe4a94d85cc08c77d5a3bc0dc4e973888ee

        <label>Area</label>
        <input type="text" name="area" id="area" required>
         <span id="areaError" style="color:red; font-size:12px; display:block;"></span>

        <label>Complaint</label>
        <textarea name="complaint" rows="5" id="complaint" required></textarea>
         <span id="complaintError" style="color:red; font-size:12px; display:block;"></span>

        <button type="submit">Submit Complaint</button>

    </form>

</div>

</body>
</html>