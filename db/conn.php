<?php
$servername = 'localhost';
$username = 'root';
<<<<<<< HEAD:conn.php
$password = 'Rsn@4478';
=======
$password = '';
$port = 3306;
>>>>>>> c07e073d7a6a5c4fbddaf7b89e02cfea63f28bce:db/conn.php


$con = mysqli_connect($servername, $username, $password);

if (!$con) {
    die('Connection failed: ' . mysqli_connect_error());
}
