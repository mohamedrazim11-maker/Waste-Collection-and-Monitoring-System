<?php
$servername = '127.0.0.1';
$username = 'root';
$password = 'Rsn@4478';


$con = mysqli_connect($servername, $username, $password);

if (!$con) {
    die('Connection failed: ' . mysqli_connect_error());
}
