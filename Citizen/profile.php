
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
    <style>
        body {
            font-family: Arial;
            background:linear-gradient(130deg, rgba(27, 44, 29, 0.82), rgba(27, 44, 29, 0.6)),
            url('../assets/background.png') center/cover no-repeat;
            margin: 0;
            height: 100vh;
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

        .logo {
            width: 70px;
            border-radius: 12px;
            display: block;
            margin: 0 auto 4px;
        }

        .container h2{
            font-size: 1.6rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 0.8rem;
            text-align: center;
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
    <title>Profile</title>
</head>
<body>


<div class="container">
    <div class="logo">
        <img src="../assets/logo.png" alt="Municipal Waste logo" class="logo">
    </div>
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
</div>

</body>
</html>