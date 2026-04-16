<!--store the data into the workers table-->
<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "your_database_name");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get form data
$nic = $_POST['nicNUM'];
$district = $_POST['district'];
$username = $_POST['username'];
$email = $_POST['email'];
$age = $_POST['age'];

// Hash password (important for security)
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Insert query
$sql = "INSERT INTO workers (nic, district, username, email, age, password)
        VALUES ('$nic', '$district', '$username', '$email', '$age', '$password')";

// Execute query
if (mysqli_query($conn, $sql)) {
    echo "Registration successful!";
    // Redirect (optional)
    // header("Location: login.php");
} else {
    echo "Error: " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>