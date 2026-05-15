<?php
session_start();

if (!isset($_SESSION['nic'])) {
    header("Location: login.php");
    exit();
}

include '../../db.php';
$nic = $_SESSION['nic'];

$sql = "SELECT * FROM staff WHERE nic = '$nic'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $name = $row['staff_name'];
    $district = $row['district'];
    $contact = $row['phone'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Worker Profile - Municipal Waste Management</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="../../main/main.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
        }

        .content-container {
            padding: 30px 40px;
            background: white;
            margin: 50px auto;
            width: 100%;
            max-width: 400px;
            /* Standard card width */
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        /* Small Logo at the top */
        .top-logo {
            width: 50px;
            margin-bottom: 15px;
        }

        /* The circular Profile Icon - Matched to your image */
        .profile-icon-circle {
            width: 100px;
            height: 100px;
            background-color: #2eb032;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 15px;
        }

        .icon img {
            width: 100px;
            /* Size of the white icon inside the green circle */
            height: auto;
        }

        h2 {
            margin: 0 0 25px 0;
            font-size: 22px;
            color: #333;
        }

        .profile-row {
            text-align: left;
            margin-bottom: 18px;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 8px;
        }

        .profile-label {
            font-size: 10px;
            color: #999;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .profile-value {
            font-size: 15px;
            color: #444;
            font-weight: 600;
            margin-top: 4px;
        }
    </style>
</head>

<body>
    <div class="banner">
        <nav class="navbar">
            <div class="nav-brand">
                <img src="../../assets/logo.png" class="logo" alt="Logo">
                <div class="nav-brand-text">
                    <div class="brand-name">MUNICIPAL WASTE</div>
                    <div class="brand-sub">MANAGEMENT SYSTEM</div>
                </div>
            </div>
            <div class="nav-right">
                <ul>
                    <li><a href="../worker.php">Dashboard</a></li>
                    <li><a href="../worker_tasks.php">My Tasks</a></li>
                    <li><a href="../index.php">Logout</a></li>
                </ul>
            </div>
        </nav>

        <div class="content-container">
            <img src="../../assets/logo.png" alt="Logo" class="top-logo">

            <!-- Green circular icon -->
            <div class="icon">
                <img src="../../assets/profile.png" alt="Municipal Waste logo" class="icon">
            </div>

            <h2>My Profile</h2>

            <div class="profile-row">
                <div class="profile-label">NIC Number</div>
                <div class="profile-value"><?php echo htmlspecialchars($nic); ?></div>
            </div>

            <div class="profile-row">
                <div class="profile-label">Full Name</div>
                <div class="profile-value"><?php echo htmlspecialchars($name); ?></div>
            </div>

            <div class="profile-row">
                <div class="profile-label">District</div>
                <div class="profile-value"><?php echo htmlspecialchars($district); ?></div>
            </div>
            <div class="profile-row">
                <div class="profile-label">Contact Number</div>
                <div class="profile-value"><?php echo htmlspecialchars($contact); ?></div>

                <a href="edit_profile.php"> <button type="button">Edit Profile</button></a>
                <a href="../worker.php"> <button type="button" class="return">Return</button></a>


            </div>
        </div>
</body>

</html>