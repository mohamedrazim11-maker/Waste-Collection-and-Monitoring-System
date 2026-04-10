<?php
// db_connect.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "waste_management"; // Ensure this matches your DB name

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>