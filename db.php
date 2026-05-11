<?php
require_once __DIR__ . '/conn.php';

$conn = $con;

$sql = "create database IF NOT EXISTS waste_managment";
if (mysqli_query($conn, $sql)) {
} else {
}

<<<<<<< HEAD
$conn = mysqli_connect("127.0.0.1", "root", "Rsn@4478", "waste_managment");
=======
$conn = mysqli_connect("127.0.0.1", "root", "", "waste_managment");
>>>>>>> 87f80fca06af81b979f7b884d768d9d6568da69d

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
