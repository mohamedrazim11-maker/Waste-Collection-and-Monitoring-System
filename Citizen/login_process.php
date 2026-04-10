<?php
session_start();
include('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nic = mysqli_real_escape_string($conn, $_POST['nicNUM']);
    $password = $_POST['password'];

    // 1. Find the user by NIC
    $sql = "SELECT * FROM citizens WHERE nic = '$nic'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // 2. Verify the hashed password
        if (password_verify($password, $user['password'])) {
            // SUCCESS: Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            // Redirect to the Citizen Dashboard or Complaint form
            header("Location: complaint.html"); 
            exit();
        } else {
            echo "<script>alert('Incorrect Password!'); window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('No user found with this NIC!'); window.location='login.php';</script>";
    }
}
?>