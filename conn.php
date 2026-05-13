<?php
$servername = '127.0.0.1';
$username = 'root';
$password = 'Amjad@302';
$port = 3306;


$con = mysqli_connect($servername, $username, $password, null, $port);

if (!$con) {
    die('Connection failed: ' . mysqli_connect_error());
}
