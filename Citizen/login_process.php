<?php
// login_process.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Collect Data safely using null coalescing to avoid "Undefined Index" errors
    $nic = isset($_POST['nicNUM']) ? trim($_POST['nicNUM']) : '';
    $district = isset($_POST['district']) ? $_POST['district'] : '';
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    $errors = [];

    // 2. Validation Logic
    // FIXED: Changed $nicNUM to $nic to match the variable above
    if (empty($nic) || !preg_match("/^([0-9]{9}[Vv]|[0-9]{12})$/", $nic)) {
        $errors[] = "A valid NIC is required.";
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
        // Secure the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        //You can now add your SQL INSERT code here
        echo "<h2>Registration Successful!</h2>";
        echo "Welcome, " . htmlspecialchars($username) . " from " . htmlspecialchars($district);
        echo '<br><br><a href="login.php">Click here to Login</a>';
    } else {
        // FAILURE: Show errors
        echo "<div style='text-align:center; margin-top:50px;'>";
        foreach ($errors as $error) {
            echo "<p style='color:red;'>⚠️ $error</p>";
        }
        echo '<a href="registration.php">Go back and try again</a>';
        echo "</div>";
    }
} else {
    // Redirect if someone tries to access this file directly
    header("Location: registration.php");
    exit();
}
?>