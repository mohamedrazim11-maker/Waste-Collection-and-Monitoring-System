<?php
session_start();
include '../db.php';

$worker_nic = $_SESSION['nic'];

$sql = "SELECT * FROM complaints WHERE status='completed' AND worker_nic='$worker_nic'";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>My Tasks</title>
    <link rel="stylesheet" href="">
    <style>


    </style>
</head>

<body>
    <div class="banner">
        <nav class="navbar">
            <div class="nav-brand">
                <img src="../assets/logo.png" class="logo" alt="Logo">
                <div class="nav-brand-text">
                    <div class="brand-name">MUNCIPAL WASTE</div>
                    <div class="brand-sub">MANAGEMENT SYSTEM</div>
                </div>
            </div>
            <div class="nav-right">
                <ul>
                    <li><a href="../worker.php">Dashboard</a></li>
                    <li><a href="worker_tasks.php">My Tasks</a></li>
                    <li><a href="../index.php">Logout</a></li>
                </ul>
            </div>
        </nav>
    </div>
    <div class="content-container">
        <h2>My Completed Tasks</h2>
        <table border="1" cellpadding="10">
            <tr>
                <th>Name</th>
                <th>District</th>
                <th>Area</th>
                <th>Contact</th>
                <th>Status</th>
            </tr>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['household_name'] . "</td>";
                echo "<td>" . $row['district'] . "</td>";
                echo "<td>" . $row['area'] . "</td>";
                echo "<td>" . $row['contact'] . "</td>";
                echo "<td>" . $row['status'] . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</body>

</html>