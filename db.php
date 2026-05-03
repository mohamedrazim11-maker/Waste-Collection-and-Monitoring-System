<?php
require_once __DIR__ . '/conn.php';

$conn = $con;

$sql = "create database IF NOT EXISTS waste_managment";
if (mysqli_query($conn, $sql)) {
} else {
}

$conn = mysqli_connect("localhost", "root", "Amjad@302", "waste_managment");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

$con = $conn;
