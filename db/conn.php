<?php
$servername = 'localhost';
$username = 'root';
$password = '';
<<<<<<< HEAD
$port = 3306;
=======
>>>>>>> 523d3f28be78675e48124968798df684c045076b


$con = mysqli_connect($servername, $username, $password);

if (!$con) {
    die('Connection failed: ' . mysqli_connect_error());
}
