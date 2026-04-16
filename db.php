<?php
require_once __DIR__ . '/conn.php';

// Keep backward compatibility for files that use $conn.
$conn = $con;

session_start();


//wokers database connection
$conn = mysqli_connect("localhost", "root", "", "waste_managment");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>