<?php

<<<<<<< HEAD
$conn = $con;

$sql = "create database IF NOT EXISTS waste_managment";
if (mysqli_query($conn, $sql)) {
} else {
}

$conn = mysqli_connect("localhost", "root", "Rsn@4478", "waste_managment");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
=======
require_once __DIR__ . '/db/db.php';
>>>>>>> c07e073d7a6a5c4fbddaf7b89e02cfea63f28bce
