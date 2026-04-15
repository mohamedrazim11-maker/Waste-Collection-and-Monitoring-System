<?php
mysqli_report(MYSQLI_REPORT_OFF); 
$servername = 'localhost';
$username = 'root';
$password = '123';

// Canonical project DB name used by Main.php and admin/dashboard_data.php.
$primaryDbName = 'waste_managment';
$fallbackDbNames = ['waste_management', 'waste_system'];

$con = mysqli_connect($servername, $username, $password);

if (!$con) {
    die('Connection failed: ' . mysqli_connect_error());
}

$selected = false;
if (mysqli_select_db($con, $primaryDbName)) {
    $selected = true;
} else {
    foreach ($fallbackDbNames as $dbName) {
        if (mysqli_select_db($con, $dbName)) {
            $selected = true;
            break;
        }
    }
}

if (!$selected) {
    if (!mysqli_query($con, "CREATE DATABASE IF NOT EXISTS $primaryDbName")) {
        die('Database setup failed: ' . mysqli_error($con));
    }

    if (!mysqli_select_db($con, $primaryDbName)) {
        die('Database selection failed: ' . mysqli_error($con));
    }
}
