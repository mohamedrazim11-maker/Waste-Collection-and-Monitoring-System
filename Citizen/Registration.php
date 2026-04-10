<?php
// Initialize variables and error array
$errors = [];
$nic = '';
$district = '';
$username = '';

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Collect and sanitize data
    $nic = $_POST['nicNUM'] ?? '';
    $district = $_POST['district'] ?? '';
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // 2. Validation Logic
    if (empty($nic) || !preg_match("/^([0-9]{9}[Vv]|[0-9]{12})$/", $nic)) {
        $errors[] = "A valid NIC is required (9 digits + V or 12 digits).";
    }
    if (empty($district)) {
        $errors[] = "District selection is required.";
    }
    if (empty($username)) {
        $errors[] = "Username is required.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    // 3. Process Results
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Success Message - You can also add your DB INSERT here
        echo "<div style='text-align:center; margin-top:50px; font-family:Arial;'>";
        echo "<h2 style='color:green;'>Registration Successful!</h2>";
        echo "Welcome, " . htmlspecialchars($username) . " from " . htmlspecialchars($district);
        echo '<br><br><a href="login.php">Click here to Login</a>';
        echo "</div>";
        exit(); // Stop showing the form after success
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
    <script src="Registration.js" defer></script>
    <style>
        body { text-align: center; font-family: Arial, sans-serif; }
        .reg_box { margin-top: 50px; display: inline-block; text-align: left; }
        .error-msg { color: red; margin-bottom: 15px; }
    </style>
</head>
<body>

    <div class="reg_box">
        <h2>Citizen Registration</h2>

        <?php if (!empty($errors)): ?>
            <div class="error-msg">
                <?php foreach ($errors as $error): ?>
                    <p>⚠️ <?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            
            <label>NIC Number:</label><br>
            <input type="text" name="nicNUM" placeholder="Enter NIC Number" value="<?php echo htmlspecialchars($nic); ?>"><br><br>
            
            <label>District:</label><br>
            <select name="district" required>
                <option value="">Select District</option>
                <option value="Colombo" <?php if($district == 'Colombo') echo 'selected'; ?>>Colombo</option>
                <option value="Kurunegala" <?php if($district == 'Kurunegala') echo 'selected'; ?>>Kurunegala</option>
                <option value="Kalutara" <?php if($district == 'Kalutara') echo 'selected'; ?>>Kalutara</option>
                <option value="Puttalam" <?php if($district == 'Puttalam') echo 'selected'; ?>>Puttalam</option>
                <option value="Hambantota" <?php if($district == 'Hambantota') echo 'selected'; ?>>Hambantota</option>
                <option value="Galle" <?php if($district == 'Galle') echo 'selected'; ?>>Galle</option>
            </select>
            <br><br>
            
            <label>Username:</label><br>
            <input type="text" name="username" placeholder="Enter Username" value="<?php echo htmlspecialchars($username); ?>"><br><br>
            
            <label>Password:</label><br>
            <input type="password" name="password" placeholder="Enter Password"><br><br>
            
            <button type="submit">Register</button>
        </form>
    </div>
    
</body>
</html>