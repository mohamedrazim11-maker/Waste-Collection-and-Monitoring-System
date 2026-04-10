<?php
    $servername = getenv('DB_HOST') ?: 'localhost';
    $username = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASS') ?: 'Amjad@302';
    $port = (int) (getenv('DB_PORT') ?: 3306);

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $con = mysqli_connect($servername, $username, $password, null, $port);
        mysqli_set_charset($con, 'utf8mb4');
    } catch (mysqli_sql_exception $e) {
        die("Connection failed: " . $e->getMessage() . "<br>");
    }
?>