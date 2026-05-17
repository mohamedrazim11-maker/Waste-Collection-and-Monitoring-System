<?php
session_start();
$nic = $_SESSION['nic'];
$name = $_SESSION['name'];
$district = $_SESSION['district'];



include '../db.php';

$sql = "select c.complaint_id,c.household_name, c.district, c.Area ,c.worker_nic,c.contact ,c.status ,c.submited_at from complaints c 
 where c.district='$district'";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
};
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Worker Dashboard - Municipal Waste Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="func.css">
    <link rel="stylesheet" href="worker.css">
</head>

<body>
    <div class="banner">

        <nav class="navbar">
            <div class="nav-brand">
                <img src="../../assets/logo.png" class="logo" alt="Logo">
                <div class="nav-brand-text">
                    <div class="brand-name">MUNCIPAL WASTE</div>
                    <div class="brand-sub">MANAGEMENT SYSTEM</div>
                </div>
            </div>
            <div class="nav-right">
                <ul>
                    
                    <li><a href="worker_tasks.php">My Tasks</a></li>
                    <li><a href="../../index.php">Logout</a></li>
                    <li><div class="icon">
                    <a href="../profile/worker_profile.php"><img src="../../assets/profile.png" alt="Profile" class="profile"></a>
                    </div></li>
                </ul>
            </div>
        </nav>
        <?php


        echo  "<div class='content-container'><h2>Complaint Details Table</h2>";
        echo  "<table border='1' cellpadding='10'>";



        echo  "<tr>
         <th>Complaint Name</th>
          <th>District</th>
          <th>Area</th>
          <th>Contact Number</th>
          <th>Status</th>
          <th>Submitted_on</th>
          <th>do\t</th>            
          <th>Remove</th>
          <th>Completed</th>";
        echo "</tr>";
        while ($row = mysqli_fetch_assoc($result)) {

            if (($row['worker_nic'] == $nic && $row['status'] == 'Picked') || ($row['status'] != "completed" && $row['status'] != 'Picked')) {      //if one worker picked one job
                //it wont show to others        

                echo "<tr>";
                echo "<td>" . $row['household_name'] . "</td>";
                echo "<td>" . $row['district'] . "</td>";
                echo "<td>" . $row['Area'] . "</td>";
                echo "<td>" . $row['contact'] . "</td>";
                echo "<td>" . $row['status'];
                "</td>";
                echo "<td>" . $row['submited_at'];
                "</td>";

                echo "<form method='GET' action='worker_back.php' onsubmit='return confirm(\"Are You Want To Proceed\")'>";
                echo "<input type='hidden' name='complaint_id' value='" . $row['complaint_id'] . "'>";

                echo "<td> <button   name='submit_process' id='process' class='btn-action btn-do' >Process</button></td>";

                echo "<td> <button   name='submit_r' class='btn-action btn-rem'>Remove</button></td>";

                echo "<td> <button   name='completed' class='btn-action btn-comp'>Completed</button></td>";

                echo "</form>";
                echo "</tr>";
            }
        };
        echo "</table>";

        ?>