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
<<<<<<< HEAD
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

=======
    <title>Citizen Registration</title>
    <link rel="stylesheet" href="Citizen.css">
</head>
<body>
    <div class="reg_box">
        <h2>Registration</h2>
        <form method="POST" action="Registration.php">
            <label>NIC Number:</label>
            <input type="text" name="nicNUM" placeholder="Enter NIC Number" value="<?php echo htmlspecialchars($nic); ?>">
            
            <label>District:</label>
            <select name="district">
                <option value="">Select District</option>
                <option value="Colombo" <?php if($district == 'Colombo') echo 'selected'; ?>>Colombo</option>
                <option value="Kurunegala" <?php if($district == 'Kurunegala') echo 'selected'; ?>>Kurunegala</option>
                <option value="Kalutara" <?php if($district == 'Kalutara') echo 'selected'; ?>>Kalutara</option>
                <option value="Puttalam" <?php if($district == 'Puttalam') echo 'selected'; ?>>Puttalam</option>
                <option value="Hambantota" <?php if($district == 'Hambantota') echo 'selected'; ?>>Hambantota</option>
                <option value="Galle" <?php if($district == 'Galle') echo 'selected'; ?>>Galle</option>
            </select>
            
            <label>Username:</label>
            <input type="text" name="username" placeholder="Enter Username" value="<?php echo htmlspecialchars($username); ?>">
            
            <label>Password:</label>
            <input type="password" name="password" placeholder="Enter Password">
            
            <button type="submit">Register</button>
        </form>
    </div>
    <script src="Registration.js"></script>
>>>>>>> a0fbd10f2c5cb72e1f77a4920058434358217222
</body>
</html>