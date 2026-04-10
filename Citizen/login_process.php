<?php
// login_process.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Collect Data using null coalescing
    $nic = $_POST['nicNUM'] ?? '';
    $district = $_POST['district'] ?? '';
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $errors = [];

    // 2. Validation Logic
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
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Success Message
        echo "<div style='text-align:center; margin-top:50px; font-family:Arial;'>";
        echo "<h2 style='color:green;'>Registration Successful!</h2>";
        echo "Welcome, " . htmlspecialchars($username) . " from " . htmlspecialchars($district);
        echo '<br><br><a href="login.php">Click here to Login</a>';
        echo "</div>";
    } else {
        // Show errors if validation fails
        echo "<div style='text-align:center; margin-top:50px; font-family:Arial;'>";
        foreach ($errors as $error) {
            echo "<p style='color:red;'>⚠️ $error</p>";
        }
        echo '<a href="registration.php">Go back and try again</a>';
        echo "</div>";
    }
} else {
    header("Location: registration.php");
    exit();
}
?>