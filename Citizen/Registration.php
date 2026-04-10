<?php
$nic = ''; $district = ''; $username = '';
$db_error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $con = mysqli_connect("localhost", "root", "", "waste_management");
    
    if (!$con) { die("Connection failed: " . mysqli_connect_error()); }

    // Sanitize data
    $nic = mysqli_real_escape_string($con, $_POST['nicNUM']);
    $district = mysqli_real_escape_string($con, $_POST['district']);
    $username = mysqli_real_escape_string($con, trim($_POST['username']));
    $password = $_POST['password'];

    // Securely hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO citizens (nic, district, username, password) VALUES ('$nic', '$district', '$username', '$hashedPassword')";
    
    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Database Record Created!'); window.location='login.php';</script>";
        exit();
    } else {
        if (mysqli_errno($con) == 1062) {
            echo "<script>alert('Error: This NIC is already registered.');</script>";
        } else {
            $db_error = "Error: " . mysqli_error($con);
    $nic = $_POST['nicNUM'];
    $district = $_POST['district'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if NIC already exists
    $check = $conn->prepare("SELECT * FROM citizens WHERE nic=?");
    $check->bind_param("s", $nic);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $msg = "NIC already exists!";
    } else {

        // Insert new user
        $stmt = $conn->prepare("INSERT INTO citizens (nic, district, username, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nic, $district, $username, $password);

        if ($stmt->execute()) {
            $msg = "Registered Successfully!";
        } else {
            $msg = "Registration Failed!";
        }
    }
    mysqli_close($con);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

    <style>
        body {
            text-align: center;
            font-family: Arial;
            background: #f0f2f5;
        }

        .reg_box {
            width: 350px;
            margin: 80px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }

        input, select {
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

        .msg {
            color: green;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="reg_box">

    <h2>Citizen Registration</h2>

    <?php if ($msg != "") { ?>
        <p class="msg"><?php echo $msg; ?></p>
    <?php } ?>

    <form method="POST">

        <input type="text" name="nicNUM" placeholder="Enter NIC Number" required>

        <select name="district" required>
            <option value="">Select District</option>
            <option value="Colombo">Colombo</option>
            <option value="Kurunegala">Kurunegala</option>
            <option value="Kalutara">Kalutara</option>
            <option value="Puttalam">Puttalam</option>
            <option value="Galle">Galle</option>
        </select>

        <input type="text" name="username" placeholder="Enter Username" required>

        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit" name="register">Register</button>

    </form>

    <a href="login.php">Already have an account? Login</a>

</div>

</body>
</html>