<?php
require_once __DIR__ . '/conn.php';

$conn = $con;

$sql = "create database IF NOT EXISTS waste_managment";
if (mysqli_query($conn, $sql)) {
} else {
}

<<<<<<< HEAD
$conn = mysqli_connect("localhost", "root", "Rsn@4478", "waste_managment");
=======
$conn = mysqli_connect("127.0.0.1", "root", "", "waste_managment");
>>>>>>> 4efbfd15c95a9fa27b4ea98d9b2069320ab0dd28

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
