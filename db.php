<?php

<<<<<<< HEAD
require_once __DIR__ . '/db/db.php';
=======
$conn = $con;

$sql = "create database IF NOT EXISTS waste_managment";
if (mysqli_query($conn, $sql)) {
} else {
}

$conn = mysqli_connect("localhost", "root", "", "waste_managment");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
>>>>>>> 523d3f28be78675e48124968798df684c045076b
