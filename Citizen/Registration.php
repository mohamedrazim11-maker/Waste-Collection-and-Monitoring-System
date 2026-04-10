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
</body>
</html>