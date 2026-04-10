<?php
include "../db.php";

$msg = "";

if (isset($_POST['register'])) {

    $nic = $_POST['nicNUM'];
    $district = $_POST['district'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // insert with district selection
    $stmt = $conn->prepare("INSERT INTO citizens (nic, district, username, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nic, $district, $username, $password);

    if ($stmt->execute()) {
        $msg = "Registered Successfully!";
    } else {
        $msg = "NIC already exists!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Municipal Waste Collection System | Citizen Registration</title>
    <link rel="stylesheet" href="Citizen.css">
    <style>
        body{
            text-align: center;
        }
        .msg{
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="reg_box">

    <h2>Citizen Registration</h2>

    <p class="msg"><?php echo $msg; ?></p>

    <form method="POST">

        <input type="text" name="nicNUM" placeholder="Enter NIC Number" required><br><br>

        <select name="district" required>
            <option value="">Select District</option>
            <option value="Colombo">Colombo</option>
            <option value="Kurunegala">Kurunegala</option>
            <option value="Kalutara">Kalutara</option>
            <option value="Puttalam">Puttalam</option>
            <option value="Galle">Galle</option>
        </select>
        <br><br>

        <input type="text" name="username" placeholder="Enter Username" required><br><br>

        <input type="password" name="password" placeholder="Enter Password" required><br><br>

        <button type="submit" name="register">Register</button>

    </form>

</div>

</body>
</html>