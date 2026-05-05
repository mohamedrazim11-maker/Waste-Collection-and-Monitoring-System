<?php include('../loader.php'); ?>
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
$contact = $_SESSION['phone'];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Submit Complaint</title>

    <style>
        body {
            font-family: Arial;
            background:linear-gradient(130deg, rgba(27, 44, 29, 0.82), rgba(27, 44, 29, 0.6)),
            url('../assets/background.png') center/cover no-repeat;
            margin: 0;
            height: 170vh;
        }

        
        .navbar {
            background: #fff;
            color: white;
            padding: 12px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.5);
        }

        .nav-brand {
            color: #333;
            font-size: 16px;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-right a {
            color: #333;
            text-decoration: none;
            font-size: 15px;
            transition: color 0.2s;
        }

        .nav-right a:hover {
            color: #2eb032;
        }

        .profile {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
            cursor: pointer;
            border: 2px solid #2eb032;
            display: block;
        }

        .user-dropdown {
            position: relative;
            display: flex;
            align-items: center;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 10px);
            background: white;
            color: #333;
            padding: 12px 16px;
            border-radius: 8px;
            width: 220px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 100;
        }

        .dropdown-content p {
            margin: 6px 0;
            font-size: 13px;
        }

        .user-dropdown:hover .dropdown-content {
            display: block;
        }
        .container {
            width: 100%;
            max-width: 400px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.5);
        }

        .container h2{
            font-size: 1.6rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 0.8rem;
            text-align: center;
        }
        .comp-logo {
            width: 70px;
            border-radius: 12px;
            display: block;
            margin: 0 auto 4px;
        }

        .container label {
            display: block;
            text-align: left;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #555;
        }

        .container input {
            width: 90%;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            color: #211f1f;
            border: 1.5px solid #d0d0d0;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            background-color: #ffffff;
        }

        .container input::placeholder {
            color: #aaaaaa;
        }

        .container input:focus {
            border-color: #2eb032;
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.12);
        }

/* ── Validation: red border on input ── */
        .container input.input-error {
            border-color: #c62828;
            box-shadow: 0 0 0 3px rgba(198, 40, 40, 0.1);
        }

/* ── Validation: error message ── */
        .error {
            display: block;
            font-size: 0.78rem;
            color: #c62828;
            margin-top: 0.3rem;
            padding-left: 2px;
        }

        select {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        transition: border-color 0.3s;
        }

        input:focus, select:focus {
        border-color: #2eb032; 
        }

       input, select, textarea {
            width: 95%;
            padding: 10px;
            margin: 8px 0;
        }

        textarea{
            width: 90%;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            color: #211f1f;
            border: 1.5px solid #d0d0d0;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            background-color: #ffffff;
        }

        textarea:focus {
            border-color: #2eb032;
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.12);
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #2eb032; 
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
            text-transform: uppercase;
            
        }

        button:hover {
            transform: translateY(-2px);
            background-color: #2eb032;
            box-shadow: 0 8px 20px rgba(15, 134, 21, 0.35);
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
 <?php
 $_SESSION['nic']=$nic;
$_SESSION['name']=$name;
$_SESSION['district']=$district;
$_SESSION['phone']=$contact;

?>

<div class="navbar">
    <div class="nav-brand"><b>Complaint System</b></div>

    <div class="nav-right">
        <a href="../Main.php">Home</a>
        <a href="logout.php">Logout</a>
        <div class="icon">
        <a href="profile.php"><img src="../assets/profile.png" alt="Profile" class="profile"></a>
        </div>
        

       
    </div>
</div>



<!-- FORM -->
<div class="container">
     <div class="logo">
        <img src="../assets/logo.png" alt="Municipal Waste logo" class="comp-logo">
     </div>

    <h2>Citizen Complaint Form</h2>

    <form action="submit_complaint.php" method="POST" id="form">

        
        <label>NIC Number</label>
        <input type="text" name="nic" value="<?php echo $nic ?>" readonly>

        <label>Name</label>
        <input type="text" name="name" value="<?php echo $name ?>" readonly>
=======
        <input type="text" name="nic" value="<?php echo $nic?>" >

        <label>Name</label>
        <input type="text" name="name" value="<?php echo $name ?>" >
>>>>>>> 75351fe4a94d85cc08c77d5a3bc0dc4e973888ee

        <label>Contact Number</label>
        <input type="text" name="contact" value="<?php echo $contact ?>" >
        <input type="text" name="contact" value="<?php echo $contact ?>" >

        <label>District</label>
        <select name="district" >
            <option value="<?php echo $district ?>" ><?php echo $district ?> </option>
            <option value="<?php echo $district ?>" ><?php echo $district ?> </option>
        </select>


        <label>Area</label>
        <input type="text" name="area" id="area" >
        <input type="text" name="area" id="area" >
         <span id="areaError" style="color:red; font-size:12px; display:block;"></span>
        
        <label>Complaint</label>
        <textarea name="complaint" rows="5" id="complaint" ></textarea>
        <textarea name="complaint" rows="5" id="complaint" ></textarea>
         <span id="complaintError" style="color:red; font-size:12px; display:block;"></span>


        <button type="submit">Submit Complaint</button>

    </form>

</div>

</body>
</html>