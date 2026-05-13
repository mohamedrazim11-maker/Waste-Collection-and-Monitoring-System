<?php
include 'conn.php';

$conn = $con;

$sql = "create database IF NOT EXISTS waste_managment";
if (mysqli_query($conn, $sql)) {
} else {
}

$conn = mysqli_connect("127.0.0.1", "root", "Amjad@302", "waste_managment", 3306);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
