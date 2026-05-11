<?php
$servername = '127.0.0.1';
$username = 'root';
<<<<<<< HEAD
$password = 'Rsn@4478';
=======
$password = '';
>>>>>>> 87f80fca06af81b979f7b884d768d9d6568da69d


$con = mysqli_connect($servername, $username, $password);

if (!$con) {
    die('Connection failed: ' . mysqli_connect_error());
}
