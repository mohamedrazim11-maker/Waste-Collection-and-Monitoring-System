<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$port = 3306;


$con = mysqli_connect($servername, $username, $password);

if (!$con) {
    die('Connection failed: ' . mysqli_connect_error());
}
