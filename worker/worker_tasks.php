<?php
session_start();
include './db.php';

$worker_nic = $_SESSION['nic'];

$sql = "SELECT * FROM complaints WHERE status='completed' AND worker_nic='$worker_nic'";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>My Tasks</title>
    <link rel="stylesheet" href="../main/main.css">
    <style>
        .content-container {
            padding: 40px;
            background: white;
            margin: 20px auto;
            width: 90%;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .banner {
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        h2 {
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background-color: #2eb032;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        .navbar {
            width: 90%;
            margin: 0 auto;
            padding: 2px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 2px;
        }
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