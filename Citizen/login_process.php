<?php
// login_process.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Collect and Clean Data
    $nic = trim($_POST['nicNUM']);
    $district = $_POST['district'];
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $errors = [];

    // 2. Server-Side Validation Logic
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
        // SUCCESS: Hash the password for security
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // TODO: Insert into your database here
        echo "Registration successful for user: " . htmlspecialchars($username);
    } else {
        // FAILURE: Display errors
        foreach ($errors as $error) {
            echo "<p style='color:red;'>⚠️ $error</p>";
        }
        echo '<a href="Registration.php">Go back and try again</a>';
    }
}
?>