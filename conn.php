<?php
$servername = 'localhost';
$username = 'root';
$password = 'Amjad@302';
$dbname = 'waste_managment';


$con = mysqli_connect($servername, $username, $password, $dbname);

if (!$con) {
    die('Connection failed: ' . mysqli_connect_error());
}
